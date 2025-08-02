<?php

namespace App\Repositories;

use App\Http\Requests\UpdateExpenseRequest;
use App\Http\Requests\updateRequest;
use App\Models\Expense;
use Illuminate\Support\Facades\Auth;

class ExpenseRepository
{
    public function __construct()
    {
        //
    }

    public function addexpense($request)
    {
        // if (!Auth::check()) {
        //     abort(403, 'Unauthorized');
        // }
        //  \Log::info('User ID', ['id' => Auth::id()]); 

        return Expense::create([
            'user_id' => Auth::id(),
            'title'   => $request->title,
            'amount'  => $request->amount,
            'date'    => $request->date,
            'note'    => $request->note,
        ]);
    }
    public function showexpense(){
       
        $userid=Auth::id();     
        $expense=   Expense::where('user_id', $userid)->latest()->paginate(3);

         $totalexpenses=Expense::where('user_id', $userid)->sum('amount');
          
          return 
          [
            'expense'=>$expense,
            'totalexpenses'=>$totalexpenses,
            
          ];
    }
    public function delete($id){
        $userid=Expense::find($id);
        if($userid){
            return $userid->delete();
        }else{
            return false;
        }
    }

    public function edit($id){
        return Expense::findOrFail($id);
    }
    public function update(UpdateExpenseRequest $request , $id){
        $userid=Expense::find($id);
        if($userid){
            return $userid->update([
                'title'=>$request->title,
                'amount'=>$request->amount,
                'date'=>$request->date,
                'note'=>$request->note,
            ]);
        }else{
            return false;
        }
    }

   
}
