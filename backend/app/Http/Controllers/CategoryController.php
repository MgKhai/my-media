<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class CategoryController extends Controller
{
    // category page
    public function index(){
        $categoriesData = Category::select('category_id','name','description')
                                        ->when( request('searchKey'),function($query){
                                            $query->whereAny([
                                                'name',
                                                'description'
                                            ],'like','%'.request('searchKey').'%');
                                        })
                                        ->orderBy('created_at','desc')
                                        ->get();
        return view('admin.category.index',compact('categoriesData'));
    }

    // category create
    public function categoryCreate(Request $request){
        $this->checkCategoryValidation($request);

        Category::create([
            'name' => $request->title,
            'description' => $request->description
        ]);

        Alert::success('Success!','Category Created Successfully.');
        return back();
    }

    // category delete
    public function categoryDelete($id){

        Category::where('category_id',$id)->delete();
        return back();
    }

    // category edit page
    public function categoryEditPage($id){
        $editCategory = Category::where('category_id',$id)
                                    ->first();
        return view('admin.category.edit',compact('editCategory'));
    }

    // category edit
    public function categoryEdit(Request $request){
        $this->checkCategoryValidation($request);
        Category::where('category_id',$request->category_id)
                    ->update([
                        'name' => $request->title,
                        'description' => $request->description
                    ]);

        Alert::success('Success!','Category Updated Successfully.');
        return to_route('admin#categoryPage');

    }

    // check category validation
    private function checkCategoryValidation($request){
        $request->validate([
            'title' => 'required',
            'description' => 'required'
        ]);
    }
}
