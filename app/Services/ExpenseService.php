<?php

namespace App\Services;
use App\Http\Requests\UpdateExpenseRequest;
use App\Repositories\ExpenseRepository;

class ExpenseService
{
    /**
     * Create a new class instance.
     */
    public $ExpenseRepository;
    public function __construct()
    {
        $this->ExpenseRepository=new ExpenseRepository();
    }
    public function addexpense($request){
        return $this->ExpenseRepository->addexpense($request);
    }
    public function showexpense(){
        return $this->ExpenseRepository->showexpense();
    }
    public function delete($id){
        return $this->ExpenseRepository->delete($id);
    }
    public function edit($id){
        return $this->ExpenseRepository->edit($id);
    }

    public function update( UpdateExpenseRequest  $request,$id){
        return $this->ExpenseRepository->update($request,$id);
    }
   
}
