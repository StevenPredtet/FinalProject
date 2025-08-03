@extends('layouts.app')

@section('content')
    <h1 class="text-2xl font-bold mb-4">Workout Generator</h1>

    <form method="POST" action="{{ route('generate.workout') }}">
        @csrf
        <label for="goal" class="block mb-2">Enter your fitness goal:</label>
        <input type="text" name="goal" id="goal" class="w-full p-2 border border-gray-300 rounded" required>
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 mt-4">Generate Workout</button>
    </form>

    @error('error')
        <div class="text-red-600 mt-4">{{ $message }}</div>
    @enderror

    @isset($output)
        <div class="mt-6 p-4 bg-white rounded shadow">
            <h2 class="text-xl font-semibold mb-2">AI-Generated Workout:</h2>
            <pre class="whitespace-pre-wrap">{{ $output }}</pre>
        </div>
    @endisset
@endsection