<!DOCTYPE html>
<html>
<head>
    <title>Welcome - Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container text-center mt-5">

    <h1 class="mb-4">Welcome to Our Store</h1>
    <p class="lead">Please login or register to continue.</p>

    <div class="mt-4">
        <a href="{{ route('user.login') }}" class="btn btn-primary btn-lg me-2">Login</a>
        <a href="{{ route('user.register') }}" class="btn btn-success btn-lg">Register</a>
    </div>

</div>

</body>
</html>
