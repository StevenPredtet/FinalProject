<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\AIService;

class AIController extends Controller
{
    public function showWorkoutForm()
    {
        return view('ai_workout');
    }

    public function showCoachForm()
    {
        return view('ai_coach');
    }

    public function generateWorkout(Request $request, AIService $ai)
    {
        $request->validate(['input' => 'required|string|min:5']);
        $output = $ai->generateWorkout($request->input('input'));
        return view('ai_workout', ['output' => $output]);
    }

    public function askCoach(Request $request, AIService $ai)
    {
        $request->validate(['input' => 'required|string|min:5']);
        $output = $ai->askCoach($request->input('input'));
        return view('ai_coach', ['output' => $output]);
    }
}