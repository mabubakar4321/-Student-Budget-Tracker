<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use App\Models\Expense;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BudgetController extends Controller
{
    //

    public function addbudget(){
        $userid=Auth::user()->id;
        $budget=Budget::where('user_id',$userid)->first();
        return view('student.addbudget',compact('budget'));
    }
    public function addbudgets(Request $request){
    $request->validate([
            'amount'=>'required',
        ]);
          $useid=Auth::user()->id;
          $existing=Budget::where('user_id',$useid)->first();
          if( $existing){
              return redirect()->back()->with('error', 'You have already set a budget.');
          }
           Budget::create([
        'user_id' =>$useid,
        'amount' => $request->amount,
    ]);

    return redirect()->route('shwo')->with('success', 'Budget set successfully!');
}

public function deletebudget($id){
    $userid=Auth::user()->id;
    // $budget=Budget::find($id);
    // $budget->delete()
    $budget=Budget::where('user_id',$userid)->delete();
    $exense=Expense::where('user_id',$userid)->delete()
;;
return redirect()->back();

}

    }

