<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Laravel Home</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body class="p-4">

<div class="container">
    <h1 class="mb-4 text-primary" style="text-align: center;">Welcome to Laravel</h1>


    <div class="mb-4">
        <p>
            Laravel is a modern PHP framework designed to make web development easier, faster, and more enjoyable. 
            Created by Taylor Otwell in 2011, Laravel follows the MVC (Model-View-Controller) architectural pattern, 
            which helps organize your application into clear, manageable parts.
        </p>

        <p>
            It provides a clean, elegant syntax and powerful tools such as routing, authentication, migrations, and a templating engine called Blade. 
            Laravel also comes with Artisan, a command-line interface that speeds up common development tasks.
        </p>

        <p>
            Its Eloquent ORM simplifies database interactions, while built-in security features protect your application against common threats. 
            Laravel supports unit testing, making it easier to write reliable code. With a large community and extensive documentation, 
            it is a great choice for both beginners and professionals.
        </p>

        <ul>
            <li>Supports MySQL, PostgreSQL, SQLite, and SQL Server databases</li>
            <li>Powerful routing and middleware system</li>
            <li>Robust authentication and authorization</li>
            <li>Event broadcasting and queues support</li>
        </ul>
    </div>

    <h3 class="text-success">What is CRUD?</h3>
    <p>
        CRUD stands for Create, Read, Update, and Delete — the four fundamental operations you perform when managing data in an application.
        For example:
    </p>
    <ul>
        <li><strong>Create</strong> – Adding new records, such as a new user or post.</li>
        <li><strong>Read</strong> – Viewing or retrieving data, like listing users.</li>
        <li><strong>Update</strong> – Editing existing information.</li>
        <li><strong>Delete</strong> – Removing data from the database.</li>
    </ul>

    <div class="mt-4">
        <a href="{{ route('showUsers') }}" class="btn btn-primary me-2">Show Users</a>
        <a href="{{ route('addUserForm') }}" class="btn btn-success">Add User</a>
    </div>
</div>

<!-- Toast Message -->
@if(session('success') || session('error'))
    <div class="position-fixed top-0 end-0 p-3" style="z-index: 1100;">
        <div id="toastMsg"
             class="toast align-items-center text-white {{ session('success') ? 'bg-success' : 'bg-danger' }} border-0 shadow"
             role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body">
                    {{ session('success') ?? session('error') }}
                </div>
            </div>
        </div>
    </div>
@endif

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var toastEl = document.getElementById('toastMsg');
        if (toastEl) {
            var toast = new bootstrap.Toast(toastEl, { delay: 5000 });
            toast.show();
        }
    });
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
