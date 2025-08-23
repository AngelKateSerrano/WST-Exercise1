<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EBillsController extends Controller
{
     public function getbasebill()
    {
        //declaration of variable
        $cusfname =" ";
        $consumption= 20;
        $custype='Regular';
        $discount=0;    
        $fixcharge=0;

 
        //use elseif condition
        if($custype=='Lifeline')
        {
            $rateperkhp=5.00;
            $discount=0.20;
           
        }
        elseif($custype=='Regular')
        {
            $rateperkhp=9.40;
            $fixcharge=50;
         
        }
        elseif($custype=='Commercial')
        {
            $rateperkhp=12.00;
            $fixcharge=200;
            $discount=0.05;
            
        }
        else{
            echo"Invalid Customer Type";
            return;
        }

            //to compute base bill
        $basebill=$consumption*$rateperkhp;
            if($custype=='Lifeline')
            {
                  $totalbills=($basebill- $basebill*$discount);
            } 
            elseif($custype=='Regular')
            {
                $totalbills=($basebill + $fixcharge);
            }
              elseif($custype=='Commercial')
            {
                  $totalbills=($basebill+$fixcharge)-($basebill*$discount);
            }else{
                $totalbills=0;
            }
                 return view('ebills',[
                    'fullname' => $cusfname,
                    'custype' => $custype,
                    'consumption' => $consumption,
                    'rate'=>$rateperkhp,
                    'fixcharge' => $fixcharge,
                    'discount' => $discount,
                    'basebill' => $basebill,
                   'totalbill' => $totalbills]);
            
    }
}
