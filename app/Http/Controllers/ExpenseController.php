<?php

namespace App\Http\Controllers;

use App\Http\Requests\ExpenseRequest;
use App\Http\Requests\UpdateExpenseRequest;
use App\Http\Requests\updateRequest;
use App\Models\Budget;
use App\Models\Expense;
use App\Services\ExpenseService;
use Illuminate\Http\Request;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class ExpenseController extends Controller
{
    public $ExpenseService;
   public function __construct(ExpenseService $expenseService)
{
    
    $this->ExpenseService =  new ExpenseService; // ✅ Dependency injected
}

    public function showstudent(){
        $userid=Auth::user()->id;
        $budget=Budget::where('user_id',$userid)->first();
        if(!$budget){
            return redirect()->route('budgetadd');
        }
       $data= $this->ExpenseService->showexpense();
        return view('student.showexpense',[
            'expense'=>$data['expense'],
            'totalexpenses'=>$data['totalexpenses'],
            'budget'=>$budget->amount,
            'remaining'=>$budget->amount - $data['totalexpenses'],
        ]);
    }
    public function addexpense(ExpenseRequest $request){
        if($this->ExpenseService->addexpense($request)) {
return redirect()->route('shwo');
        }else{
            return redirect()->back()->with('error','Some Error , Try again');
        }
         
    }
    public function delete($id){
        if($this->ExpenseService->delete($id)){
            return redirect()->back()->with('success','Expenses Deleted Successfully');
        }else{
            return redirect()->back()->with('error','Some error in the code');
        }
    }

    public function edit($id){
        $data=$this->ExpenseService->edit($id);
        return view('student.update',compact('data')
    );
    }
    public function update(UpdateExpenseRequest $request,$id){
       if($this->ExpenseService->update($request,$id)) {
        return redirect()->route('shwo');
       }else{
        return redirect()->back();
       }
    }
   public function  searchdata(Request $request){
    $userid=Auth::user()->id;
    $search=$request->search;
    $expense = Expense::where('user_id', $userid)
    ->where('date', 'LIKE', '%' . $search . '%') // ✅ RIGHT
    ->latest()
    ->paginate(3);

    $totalexpenses=Expense::where('user_id',$userid)->sum('amount');
    return view('student.showexpense',[
        'expense'=>$expense,
        'totalexpenses'=>$totalexpenses,
    ]);

   }
}
