<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostController extends Controller
{
    public $school = "Mindoro State University";

    public function index(){
        $student = "Carl";
        $message = "hi po. $student";


        return response()->json([
            'student' => $student,
            'message' => $message,
        ]);
    }

    public function read(){

        $message = "Hello, $this->school";

         return response()->json([
            'message' => $message,
        ]);
    }

    public function greet($name){
        $message = "Hello, $name";

        return response()->json([
            'name' => $name,
            'message' => $message,
        ]);
    }
}
