<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    //registration

    public function register(Request $request){

        //GET + POST

        //echo "<h1>Register Method</h1>";
        if($request->isMethod("post")){
            //from submitted

           $request->validate([
             'name' => 'required|String',
             'email' => 'required|email|unique:users',
             'phone' => 'required',
             'password' => 'required'
           ]);

          User::create([
          "name"=> $request->name,
          "email"=> $request->email,
          "password"=> bcrypt($request->password),
          "phone"=> $request->phone
          ]);

//redirect autologin to dashboard

        if(Auth::attempt([
            "email" => $request->email,
            "password"=> $request->password
        ])){
            return to_route('dashboard');
        }else{
            return to_route('login');
        }

        }



        return view('auth.register');

    }
    
    //login

    public function login(Request $request){
        //GET + POST
       // echo "<h1>LOGIN Method</h1>";
       if($request->isMethod('post')){
        $request->validate([
            "email" => "required|email",
            "password" => "required"

        ]);

        if(Auth::attempt([
            "email" => $request ->email,
            "password" => $request ->password
        ])){
            return to_route('dashboard');
        }else{
            return to_route('login')->with("error", "Invalid Login Details");
        }
       }
       return view('auth.login');

    }

    //Dashboard

    public function dashboard(){
        //After Login
        //echo "<h1>Dashboard</h1>";

        return view('auth.dashboard');

    }

    //Profile

    public function profile(Request $request){

        //After Login
       // echo "<h1>Profile</h1>";
       if($request->isMethod('post')){
        $request->validate([
            "name" => "required|String",
            "phone" => "required"
        ]);
$id = auth()->user()->id;  //logged in userId

$user = User::find($id);
$user->name = $request->name;
$user->phone = $request->phone;
$user->save();

return to_route('profile')->with('success', 'Successfully, Profile Updated');


       }
       return view('auth.profile');

    }

    //logout

    public function logout(){

        //After Login
        Session::flush();

        Auth::logout();

        return to_route('login')->with('success', 'Successfully logout');
       

    }

}
