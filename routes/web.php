<?php
use App\Http\Controllers\BudgetController;
use App\Http\Controllers\ExpenseController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\adminController;
use App\Http\Controllers\StudentController;

// 🟢 NO guest middleware here — it's handled in controller
Route::get('/', [AuthController::class, 'showLoginForm'])->name('login');

// 🟢 These can remain in guest
Route::middleware('guest')->group(function () {
    Route::get('Student/Register',[AuthController::class,'Register'])->name('Register');
    Route::post('Student/Register',[AuthController::class,'StudentRegister']);
    Route::post('Student/login',[AuthController::class,'studentlogin']);
});

// 🟢 Authenticated routes
Route::middleware('auth')->group(function () {
    Route::get('logout', [AuthController::class, 'logout'])->name('logout');
});

// 🟢 Admin routes
Route::middleware(['auth','role:admin'])->group(function(){
    Route::get('admin/dashboard',[adminController::class,'dashboard'])->name('admindashboard');
});

// 🟢 Student routes
Route::middleware(['auth','role:student'])->group(function(){
    Route::get('Student/dashboard',[StudentController::class,'dashboard'])->name('studentdashboard');

    Route::get('student/expense',[ExpenseController::class,'showstudent'])->name('shwo');
   ROute::post('student/addstudent',[ExpenseController::class,'addexpense'])->middleware('auth');
   Route::get('delete/{id}',[ExpenseController::class,'delete']);
   Route::get('edit/{id}',[ExpenseController::class,'edit']);
   Route::post('update/{id}',[ExpenseController::class,'update']);
   Route::get('searchdata',[ExpenseController::class,'searchdata']);
   Route::get('addbudget',[BudgetController::class,'addbudget'])->name
   ('budgetadd');
   Route::post('addbudgets',[BudgetController::class,'addbudgets']);
   Route::get('deletebudget/{id}',[BudgetController::class,'deletebudget'])
;});
