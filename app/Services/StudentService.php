<?php

namespace App\Services;
use App\Repositories\StudentRepository;

class StudentService
{
    /**
     * Create a new class instance.
     */
    public $StudentRepository;
    public function __construct()
    {
        $this->StudentRepository=new StudentRepository();
    }
    public function Register($request){
        $this->StudentRepository->register($request);
    }
    public function login($request){
        return $this->StudentRepository->login($request);
    }
    public function logout(){
        return $this->StudentRepository->logout();
    }
}
