<?php

namespace App\Repositories;
use App\Models\User;
use Auth;
use Illuminate\Support\Facades\Hash;
class StudentRepository
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        
    }
    public function register($request){
           return User::create([
            "name"=>$request->name,
            "email"=>$request->email,
            "password"=>Hash::make($request->password),
           ]);
    }

    public function login($request){
       $credentials=[
        'email'=>$request->email,
                'password'=>$request->password,


       ];
       if(Auth::attempt( $credentials)){
        return true;
       }else{
        return false;
       }
    }

    public function logout(){
        Auth::logout();    }
}
