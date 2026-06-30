<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Students;

class StudentsController extends Controller
{
    public function getStudents(){
        // $students = Students::all();
        // $students = Students::orderBy('id','desc')->get();
        // $students = Students::where('batch','S1')->get();

        // $students = Students::insert(['id'=>4,'name'=>'ravi Kumar','email'=>'ravi@gmail.com','batch'=>'S2','created_at'=>now(),'updated_at'=>now()]);
        // if ($students) {
        //     return "Data inserted successfully";
        // } else {
        //     return "Failed to insert data";
        // }
        
        $students = Students::where('name','sunil')->update(['batch'=>'S3']);
        $students = Students::all();
        return view('students',['data'=>$students]);
        // return "this is students Controller and this is getStudents method"; 
    }
} 
