<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\AIService;

class WorkoutController extends Controller
{
    public function showForm()
    {
        return view('workout');
    }

    public function generate(Request $request, AIService $aiService)
    {
        $request->validate([
            'goal' => 'required|string|min:5|max:255'
        ]);

        try {
            $prompt = "You are a certified personal trainer. Create a custom weekly workout plan based on this goal: " . $request->input('goal');
            $response = $aiService->generateText($prompt);

            return view('workout', ['output' => $response]);
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Workout generation failed: ' . $e->getMessage()]);
        }
    }
}
