<!DOCTYPE html>
<html>
<head>
    <title>User Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light py-5">

<div class="container">
    <div class="card shadow-lg border-0 rounded-3">
        <div class="card-header bg-primary text-white">
            <h3 class="mb-0">User Detail</h3>
        </div>
        <div class="card-body">
            @foreach ($data as $user)
            <p><strong>Name:</strong> {{ $user->name }}</p>
            <p><strong>Email:</strong> {{ $user->email }}</p>
            <p><strong>Age:</strong> {{ $user->age }}</p>
            <p><strong>City:</strong> {{ $user->city }}</p>
            @endforeach
        </div>
        <div class="card-footer text-end">
            <a href="{{ route('Home') }}" class="btn btn-info btn-sm">Home</a>
        </div>
    </div>
</div>

</body>
</html>
