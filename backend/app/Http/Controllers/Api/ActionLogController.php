<?php

namespace App\Http\Controllers\Api;

use App\Models\ActionLog;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ActionLogController extends Controller
{
    // view count
    public function viewCount(Request $request){
        ActionLog::create([
            'user_id' => $request->user_id,
            'post_id' => $request->post_id
        ]);

        $viewCount = ActionLog::where('post_id',$request->post_id)->get();
        return response()->json([
            'viewCount' => count($viewCount)
        ]);
    }
}
