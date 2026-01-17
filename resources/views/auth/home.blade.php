<!DOCTYPE html>
<html>
<head>
    <title>User Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="#">User Dashboard</a>

        <form action="{{ route('user.logout') }}" method="POST">
            @csrf
            <button class="btn btn-outline-light">Logout</button>
        </form>
    </div>
</nav>

<div class="container mt-5">

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <h2>Welcome, {{ auth()->user()->name }} 👋</h2>

    <p class="lead mt-3">
        You're successfully logged in.  
    </p>

    <div class="card mt-4 shadow-sm">
        <div class="card-body">
            <h5 class="card-title">Quick Links</h5>

            <a href="{{ url('/cart') }}" class="btn btn-secondary mt-2">My Cart</a>
            <a href="{{ url('/products') }}" class="btn btn-success mt-2">Products</a>
        </div>
    </div>

</div>

</body>
</html>
