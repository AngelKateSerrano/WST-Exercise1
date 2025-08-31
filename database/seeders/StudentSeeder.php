<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $name = array("Apple", "Banana", "Cherry");

         foreach($name as $names){
            DB::table('students')->insert([
                'name'=>$names,
                'email'=> strlower($names).'@minsu.com',
            ]);
         }

         //Associative array (single insert)\

             $students=[ 
                "name"=>"Angel Kate",
                  'email'=> strlower($names).'@minsu.com',
                ];
        
        DB::table('students')->insert($students);


        //Multidimensional Array (multiple insert)
        
           $students=[
            ["name"=>"Angel Kate", "email"=>"angelkate@gmail.com"],
            ["name"=>"Denver", "email"=>"denver@gmail.com"],
        ];
        DB::table('students')->insert($students);

    }
}
