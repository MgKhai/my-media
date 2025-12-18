<?php

namespace App\Http\Controllers\Api;

use App\Models\Post;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CategoryController extends Controller
{
    // get all categories
    public function getAllCategory(){
        $categories = Category::get();
        return response()->json([
            'categories' => $categories
        ]);
    }

    // search category
    public function searchCategory(Request $request){
        $searchData = Post::where('category_id',$request->key)->get();
        return response()->json([
            'searchData' => $searchData
        ]);
    }
}
