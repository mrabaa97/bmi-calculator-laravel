<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BMICalculatorController extends Controller
{
    public function index()
    {
        return view('bmi-calculator');
    }

    public function calculate(Request $request)
    {
        $request->validate([
            'weight' => 'required|numeric|min:1|max:500',
            'height' => 'required|numeric|min:0.5|max:3',
            'unit' => 'required|in:metric,imperial'
        ]);

        $weight = $request->weight;
        $height = $request->height;
        $unit = $request->unit;

        // Convert to metric if imperial is selected
        if ($unit === 'imperial') {
            // Convert pounds to kg (1 lb = 0.453592 kg)
            $weight = $weight * 0.453592;
            // Convert inches to meters (1 inch = 0.0254 meters)
            $height = $height * 0.0254;
        }

        // Calculate BMI
        $bmi = $weight / ($height * $height);
        $bmi = round($bmi, 1);

        // Determine BMI category
        if ($bmi < 18.5) {
            $category = 'Underweight';
            $color = 'text-primary';
            $message = 'You may need to gain some weight. Consider consulting with a healthcare provider.';
        } elseif ($bmi >= 18.5 && $bmi < 25) {
            $category = 'Normal weight';
            $color = 'text-success';
            $message = 'Great! You have a healthy body weight.';
        } elseif ($bmi >= 25 && $bmi < 30) {
            $category = 'Overweight';
            $color = 'text-warning';
            $message = 'You may need to lose some weight. Consider a balanced diet and exercise.';
        } else {
            $category = 'Obese';
            $color = 'text-danger';
            $message = 'You should consider losing weight for better health. Please consult a healthcare provider.';
        }

        return view('bmi-calculator', compact('bmi', 'category', 'color', 'message'));
    }
}
