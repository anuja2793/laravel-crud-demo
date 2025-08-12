<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"/>
    <title>All Users</title>
</head>
<body>
    <div class="container mt-4">
        <h1 class="mb-4">All User Data</h1>
        <div class="row">
            <div class="col-10">
                <!-- Responsive table wrapper -->
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover ">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Age</th>
                                <th>City</th>
                                <th>Actions</th>
                                <th>Actions</th>
                                <th>Actions</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($data as $user)
                            <tr>
                                <td>{{ $user->id }}</td>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->age }}</td>
                                <td>{{ $user->city }}</td>
                                
                                <td><a href="{{ route('view.user',$user->id) }}" class="btn btn-primary btn-sm">View</a></td>
                                <td><a href="{{ route('delet.user',$user->id) }}" class="btn btn-danger btn-sm">Delete</a></td>
                                <td><a href=" {{ route('update.page',$user->id) }}", class="btn btn-warning btn-sm">Update</a></td>
                                <td><a href="/newuser", class="btn btn-success btn-sm">Add User</a></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS (optional for some features) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
