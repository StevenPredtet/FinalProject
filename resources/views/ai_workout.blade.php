<!DOCTYPE html>
<html>
<head>
    <title>Workout Generator</title>
</head>
<body>
    <h1>Workout Generator</h1>
    <form method="POST" action="{{ route('workout.generate') }}">
        @csrf
        <input type="text" name="input" placeholder="e.g. Full-body, 3 days/week" required>
        <button type="submit">Generate</button>
    </form>
    @isset($output)
        <h2>Suggested Workout:</h2>
        <pre>{{ $output }}</pre>
    @endisset
</body>
</html>