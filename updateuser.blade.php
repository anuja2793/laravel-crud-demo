<!DOCTYPE html>
<html>
<head>
    <title> Update User Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light py-5">

<div class="container d-flex justify-content-center">
    <div class="card shadow-lg border-0 rounded-3" style="max-width: 500px; width: 100%;">
        <div class="card-header bg-primary text-white">
            <h3 class="mb-0" style="text-align: center"> Update User Information</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('update.user',$data->id) }}" method="POST">
                @csrf
                
                <!-- Name -->
                <div class="mb-3">
                    <label for="name" class="form-label">Full Name</label>
                    <input type="text" value="{{ $data->name }}" class="form-control" id="name" name="name" placeholder="Enter full name" required>
                </div>

                <!-- Email -->
                <div class="mb-3">
                    <label for="email" class="form-label">Email Address</label>
                    <input type="email" value="{{ $data->email }}" class="form-control" id="email" name="email" placeholder="Enter email" required>
                    
                </div>

                <!-- Age -->
                <div class="mb-3">
                    <label for="age" class="form-label">Age</label>
                    <input type="number" value="{{ $data->age }}" class="form-control" id="age" name="age" placeholder="Enter age" min="1" required>
                </div>

                <!-- City -->
                <div class="mb-2">
                    <label for="city" class="form-label">City</label>
                    <input type="text" value="{{ $data->city }}" class="form-control" id="city" name="city" placeholder="Enter city" required>
                </div>

                 <div class="text-center">
                    <button type="submit" class="btn btn-primary px-5">Update</button>
                </div>

                <!-- Back button below -->
                <div class="text-center mt-3">
                    <a href="{{ route('Home') }}" class="btn btn-secondary">Back</a>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>
