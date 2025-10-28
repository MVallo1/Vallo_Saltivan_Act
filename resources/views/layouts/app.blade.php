{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Library Management System')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .navbar-pastel-pink {
            background-color: #8b6c5c !important;
        }
        .navbar-pastel-pink .navbar-brand,
        .navbar-pastel-pink .nav-link {
            color: #d8cbc4 !important;
        }
        .navbar-pastel-pink .navbar-brand:hover,
        .navbar-pastel-pink .nav-link:hover {
            color: #d8cbc4 !important;
        }
        .navbar-pastel-pink .navbar-toggler {
            border-color: #d8cbc4;
        }
        .navbar-pastel-pink .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%2833, 37, 41, 0.75%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
        }

        body {
    background: url("{{ asset('images/library.jpg') }}") no-repeat center center fixed;
    background-size: cover;
    /* Enhance Navbar Icons */
.navbar-nav .nav-link i {
    font-size: 1.2rem;
    margin-right: 6px;
    transition: transform 0.3s ease, color 0.3s ease, text-shadow 0.3s ease;
}

/* Hover Effects - lively look */
.navbar-nav .nav-link:hover i {
    color: #f8d7a4; /* subtle warm highlight */
    transform: scale(1.2) rotate(-5deg);
    text-shadow: 0 0 6px rgba(255, 223, 150, 0.7);
}

/* Active Link Icon */
.navbar-nav .nav-link.active i {
    color: #ffd37b;
    text-shadow: 0 0 8px rgba(255, 200, 100, 0.9);
}

}

    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-pastel-pink">
        <div class="container">
            <a class="navbar-brand" href="/">
                <i class="fas fa-book"></i> Scholar's Gateway
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <div class="navbar-nav ms-auto">
                    <a class="nav-link" href="{{ route('students.index') }}">
                        <i class="fas fa-users"></i> Students
                    </a>
                    <a class="nav-link" href="{{ route('books.index') }}">
                        <i class="fas fa-book"></i> Books
                    </a>
                    <a class="nav-link" href="{{ route('borrowings.index') }}">
                        <i class="fas fa-exchange-alt"></i> Borrowers
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
