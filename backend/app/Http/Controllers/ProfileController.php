<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use RealRashid\SweetAlert\Facades\Alert;

class ProfileController extends Controller
{
    public function index(){
        $userData = User::select('name','email','phone','address','gender')->where('id',Auth::user()->id)->first();
        return view('admin.profile.index',compact('userData'));
    }

    // profile update
    public function profileUpdate(Request $request){

        $this->checkProfileValidation($request);
        $userData = $this->getUserData($request);

        User::where('id',Auth::user()->id)->update($userData);
        Alert::success('Success!', 'Profile Updated Successfully.');
        return back();
    }

    // change password page
    public function changePasswordPage(){
        return view('admin.profile.changePassword');
    }

    // change password
    public function changePassword(Request $request){
        if(Hash::check($request->oldPassword, Auth::user()->password)){
            $this->checkPasswordValidation($request);
            User::where('id',Auth::user()->id)->update([
                'password' => Hash::make($request->newPassword)
            ]);
            Alert::success('Success!','Password Changed Successfully.');
        }else{
            Alert::error('Error','The credientials do not match our records!');
        }

        return back();
    }

    // check profile validatiion
    private function checkProfileValidation($request){
        $request->validate([
            'name' => 'required',
            'email' => 'required',
        ]);
    }

    // get user data
    private function getUserData($request){
        return [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'gender' => $request->gender
        ];
    }

    // password validation
    public function checkPasswordValidation($request){
        $request->validate([
            'oldPassword' => 'required|min:8',
            'newPassword' => 'required|min:8',
            'confirmPassword' => 'required|min:8|same:newPassword'
        ]);
    }


}
