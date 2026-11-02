<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>New signup</title>
</head>
<body>
    <h1>New signup</h1>

    <p>A new user has registered:</p>

    <ul>
        <li><strong>Name:</strong> {{ $user->name }}</li>
        <li><strong>Email:</strong> {{ $user->email }}</li>
        <li><strong>Registered:</strong> {{ $user->created_at?->toDayDateTimeString() }}</li>
    </ul>
</body>
</html>
