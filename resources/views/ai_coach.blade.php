<!DOCTYPE html>
<html>
<head>
    <title>Fitness Coach</title>
</head>
<body>
    <h1>Ask a Fitness Question</h1>
    <form method="POST" action="{{ route('coach.ask') }}">
        @csrf
        <input type="text" name="input" placeholder="e.g. How do I lose belly fat?" required>
        <button type="submit">Ask</button>
    </form>
    @isset($output)
        <h2>Coach’s Response:</h2>
        <pre>{{ $output }}</pre>
    @endisset
</body>
</html>