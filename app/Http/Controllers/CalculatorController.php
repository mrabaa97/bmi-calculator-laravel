<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CalculatorController extends Controller
{
    public function index()
    {
        return view('calculator');
    }

    public function result(Request $request)
    {
        $request->validate([
            'num1' => 'required|numeric',
            'num2' => 'required|numeric',
        ]);

        $num1 = $request->num1;
        $num2 = $request->num2;

        // You can change this to other operations later
        $result = $num1 + $num2;
        $operation = '+';

        return view('calculator', compact('result', 'num1', 'num2', 'operation'));
    }
}
