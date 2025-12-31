<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;


class AuthContoller extends Controller
{
    //
    public function showregister(){
        return view("auth.signup");
    }

    public function register(Request $request){
        $validated = $request->validate([
            "name" => "required|string",
            "email" => "required|email|unique:users",
            "password" => "required|min:8|confirmed",
        ]);

        $user = User::create([
            'name'=> $validated['name'],
            'email'=> $validated['email'],
            'password'=> Hash::make($validated['password']),
        ]);

        Auth::login($user); 
        return redirect('/');
    }

    public function viewlogin(){
        return view('auth.login');
    }

    public function login(Request $request){
        $cenditails = $request->validate([
            'email' => 'required',
            'password' => 'required',
        ]);

        if(Auth::attempt($cenditails)){
            $request->session()->regenerateToken();
            return redirect('/');
        }

        return 'EMAIL SAHII DAL OR PASSWORD BHI SAMJHA KAMINEY!';
    }

}
