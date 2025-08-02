<?php

namespace App\Http\Controllers;

use App\Http\Requests\loginRequest;
use App\Http\Requests\StudentCategoryRequest;
use App\Services\StudentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public $StudentService;
    public function __construct(){
        $this->StudentService=new StudentService();
    }
   public function showLoginForm()
{
    if (Auth::check()) {
        return match (Auth::user()->role) {
            'admin' => redirect()->route('admindashboard'),
            'student' => redirect()->route('studentdashboard'),
            default => abort(403, 'Unauthorized'),
        };
    }

    return view('welcome'); // login form
}

    public function Register(){
        return view('auth.register');
    }
    public function StudentRegister(StudentCategoryRequest $request){
        $this->StudentService->Register($request);
      return redirect()->back()->with('success', 'Student registered successfully!');

    }
    public function studentlogin(loginRequest $request){
           if($this->StudentService->login($request)){
           $user= Auth::user();
          return match($user->role){
               'admin' => redirect()->route('admindashboard'),
            'student' => redirect()->route('studentdashboard'),
            default => redirect()->back()->with('error', 'Unauthorized role.'),
          };
          
           }
            return redirect()->back()->with('error', 'Invalid credentials');
          
    }

    public function logout(){
        $this->StudentService->logout();
        return redirect()->route('login');
    }

}
