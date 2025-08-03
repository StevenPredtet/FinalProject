@extends('layouts.app')

@section('content')
<div class="container mx-auto mt-6">
    <h1 class="text-2xl font-bold mb-4">Ask the AI Coach</h1>

    <form method="POST" action="{{ route('generate.coach') }}">
        @csrf
        <label for="prompt">Ask a question:</label>
        <input type="text" name="prompt" id="prompt" class="border w-full p-2 mb-2" required>
        <button type="submit" class="bg-green-600 text-white px-4 py-2">Submit</button>
    </form>

    @error('error')
        <div class="text-red-600 mt-4">{{ $message }}</div>
    @enderror

    @isset($output)
        <div class="mt-6 p-4 border bg-gray-50">
            <h2 class="text-xl font-semibold">AI Response:</h2>
            <pre class="mt-2 whitespace-pre-wrap">{{ $output }}</pre>
        </div>
    @endisset
</div>
@endsection