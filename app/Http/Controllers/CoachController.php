<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\AIService;

class CoachController extends Controller
{
    public function showForm()
    {
        return view('coach');
    }

    public function generate(Request $request, AIService $aiService)
    {
        $request->validate([
            'prompt' => 'required|string|min:5|max:255',
        ]);

        try {
            $response = $aiService->generateText($request->input('prompt'));
            return view('coach', ['output' => $response]);
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'AI request failed: ' . $e->getMessage()]);
        }
    }
}
