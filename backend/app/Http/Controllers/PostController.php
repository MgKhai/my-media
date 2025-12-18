<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;
use App\Models\ActionLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;

class PostController extends Controller
{
    // post page
    public function index(){
        $categories = Category::select('category_id','name')->get();
        $posts = Post::select('post_id','title','posts.description as post_description','categories.category_id as category_id','categories.name as category_name','image')
                            ->leftJoin('categories','posts.category_id','=','categories.category_id')
                            ->when(request('searchKey'),function($query){
                                $query->whereAny([
                                    'posts.title',
                                    'posts.description',
                                    'categories.name',
                                ], 'LIKE', '%'.request('searchKey').'%');
                            })
                            ->get();
        return view('admin.post.index',compact('categories','posts'));
    }

    // post create
    public function postCreate(Request $request){
        $this->checkPostValidation($request,'create');
        $postData = $this->postData($request);
        if($request->hasFile('image')){

            $imgName = uniqid().$request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('postImages'),$imgName);
            $postData['image'] = $imgName;
        }

        Post::create($postData);
        Alert::success('Success!','Post Created Successfully.');
        return back();

    }

    // post delete
    public function postDelete($id){
        $imgName = Post::where('post_id',$id)->value('image');
        unlink(public_path('/postImages/'.$imgName));
        Post::where('post_id',$id)->delete();

        return back();
    }

    // post edit page
    public function postEditPage($id){
        $post = Post::where('post_id',$id)
                            ->select('post_id','title','posts.description as post_description','categories.category_id as category_id','categories.name as category_name','image')
                            ->leftJoin('categories','posts.category_id','=','categories.category_id')
                            ->first();

        $categories = Category::select('category_id','name')->get();

        return view('admin.post.edit',compact('post','categories'));
    }

    // post edit
    public function postEdit(Request $request){
        $this->checkPostValidation($request,'edit');
        $postData = $this->postData($request);
        $oldImage = Post::where('post_id',$request->postId)->value('image');

        if($request->hasFile('image')){
            if(file_exists(public_path('/postImages/'.$oldImage))){
                unlink(public_path('/postImages/'.$oldImage));
            }
            $imgName = uniqid().$request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('postImages'),$imgName);
            $postData['image'] = $imgName;
        }else{
            $postData['image'] = $oldImage;
        }

        Post::where('post_id',$request->postId)->update($postData);
        Alert::success('Success!','Post Updated Successfully.');
        return to_route('admin#postPage');
    }

    // trend post page
    public function trendPostPage(){
        $trendPostData = $trendPostData = ActionLog::select(
            'action_logs.post_id',
            'posts.title',
            'posts.description',
            'posts.image',
            'posts.category_id',
            DB::raw('COUNT(action_logs.post_id) as view_count')
        )
        ->leftJoin('posts','action_logs.post_id','=','posts.post_id')
        ->groupBy('action_logs.post_id','posts.title','posts.description','posts.image','posts.category_id')
        ->orderBy('view_count','desc')
        ->get();

        return view('admin.trendPost.index',compact('trendPostData'));
    }

    // check post validation
    private function checkPostValidation($request,$status){
        $request->validate([
            'title' => 'required',
            'image' => $status == 'create' ? 'required':'',
            'categoryId' => 'required',
            'description' => 'required'
        ]);
    }

    // get post data
    private function postData($request){
        return [
            'title' => $request->title,
            'description' => $request->description,
            'category_id' => $request->categoryId
        ];
    }
}
