<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class ListController extends Controller
{
    // admin list page
    public function index(){
        $userData = User::select('id','name','email','phone','address','gender')
                            ->when( request('searchKey'),function($query){
                                    $query->whereAny([
                                            'name',
                                            'email',
                                            'phone',
                                            'address',
                                            'gender',
                                    ],'like','%'.request('searchKey').'%');
                            })
                            ->get();
        return view('admin.adminList.index',compact('userData'));
    }

    // delete admin account
    public function deleteAcc($id){
        User::where('id',$id)->delete();
        return back();
    }
}
