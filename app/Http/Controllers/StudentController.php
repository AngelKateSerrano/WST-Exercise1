<?php

namespace App\Http\Controllers;
use App\Models\Student;
use Illuminate\Support\Str;

use Illuminate\Http\Request;

class StudentController extends Controller
{
    //User difined function (conventional name in laravel)
    public function index(){

        //return Student::all();

      /*  $fname="Angel Kate";

        $formatted=$this->formatname($fname);
        return response()->json([
            'original'=>$fname,
            'formatted'=>$formatted
        ]); */

        $students = Student::all()->map(
            function($student){
                $student->name=Str::ucfirst(Str::lower($student->name));
                return $student;
            }
        );
        

     /*   $addressURL="Laravel String Function Example";
         $slug=Str::slug($addressURL,'_');

        return response()->json([
        'address'=> $addressURL,
        'slug'=>$slug
        ]); */

       /* $addressURL="Mema";
        $slug=Str::upper($addressURL,'_');

        return response()->json([
            'address'=>$addressU,
            'slug'=>$slug
        ]); */

        /* $addressURL="Laravel String Function Example";
        $slugs=Str::ucfirst($addressURL,'_');

        return response()->json([
            'address'=>$addressURL,
            'slugs'=>$slugs
        ]);*/

      /*  $addressURL="Laravel String Function Example";
        $slugs=Str::ucfirst($addressURL,'_');

        return response()->json([
            'address'=>$addressURL,
            'slugs'=>$slugs
        ]);

          $addressURL="Laravel String Function Example";
         $slugs=Str::HONOR($addressURL,'_');

        return response()->json([
            'address'=>$addressURL,
            'slugs'=>$slugs
        ]);

         $name="Laravel String Function Example";
         $slugs=Str::HONOR($addressURL,'_');

        return response()->json([
            'address'=>$name,
            'slugs'=>$slugs
        ]); */


    }

    public function show(){
        //Indexed Array
        $name = array("Apple", "Banana", "Cherry");
        return response()->json($fruits);
        //Associative Array
        $person=[ "name"=>"Angel Kate",
                  "age"=>21,
                  "city"=>"Manila"];
        //Multidimensional Array

        $students=[
            ["name"=>"Angel Kate", "email"=>"angelkate@gmail.com"],
            ["name"=>"Denver", "email"=>"denver@gmail.com"],
        ];
    }

    //this function will store data on database
    //in inserting data to laravel there should be a parameter
    //request is the input need
    //request is from client response is the one send to client
    public function store(Request $request)
    {
        //dapat kung ano ang controller yon din ang model

        $student = Student::create([
            'name' => $request->name,
            'email' => $request->email,
        ]);

    //response is the status
    return response()->json($student);
    }

    private function formatname($name){


        return strtoupper($name);


    }
        

    
    
}
