<?php

namespace App\Http\Controllers\Api;

use App\Models\Post;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class PostController extends Controller
{
    // get all post
    public function getAllPost(){
        $posts = Post::get();
        return response()->json([
            'status' => 'success',
            'posts' => $posts
        ]);
    }

    // search post
    public function searchPost(Request $request){

        $searchData = Post::where('posts.title','like','%'.$request->key.'%')->get();
        return response()->json([
            'searchData' => $searchData,
            'success' => 'ok'
        ]);
    }

    // post detail
    public function postDetail(Request $request){
        $postDetail = Post::where('post_id',$request->post_id)->first();
        return response()->json([
            'post' => $postDetail
        ]);
    }
}
