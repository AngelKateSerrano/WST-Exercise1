<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EBillsController extends Controller
{
    public function getbasebill(Request $request)
    {
        $cusfname = 'Angel Kate';
        $consumption = 100;

        // Customer type array
        $custype = [
            'lifeline'   => ['rate'=>5.00,  'fixcharge'=>0,   'discount'=>0.20],
            'regular'    => ['rate'=>9.50,  'fixcharge'=>50,  'discount'=>0],
            'commercial' => ['rate'=>12.00, 'fixcharge'=>200, 'discount'=>0.05]
        ];
        
        $Custype = $request->input('custype','lifeline');  


        $rate      = $custype[$Custype]['rate'];
        $fixcharge = $custype[$Custype]['fixcharge'];
        $discount  = $custype[$Custype]['discount'];

        // to compute base bill
        $basebill = $consumption * $rate;

        // to compute total bill
        if ($Custype === 'lifeline') {
            $totalbills = $basebill - ($basebill * $discount);
        } elseif ($Custype === 'regular') {
            $totalbills = $basebill + $fixcharge;
        } elseif ($Custype === 'commercial') {
            $totalbills = ($basebill + $fixcharge) - ($basebill * $discount);
        } else {
            $totalbills = 0;
        }

        return view('ebills', [
            'fullname'   => $cusfname,
            'custype'    => $Custype,
            'consumption'=> $consumption,
            'rate'       => $rate,
            'fixcharge'  => $fixcharge,
            'discount'   => $discount,
            'basebill'   => $basebill,
            'totalbill'  => $totalbills
        ]);
    }
}
