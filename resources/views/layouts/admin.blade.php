<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Online Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { margin: 0; }
        .sidebar {
            min-height: 100vh;
            background: #2c3e50;
            color: #ecf0f1;
            padding: 20px 0;
        }
        .sidebar a {
            color: #ecf0f1;
            display: block;
            padding: 10px 20px;
            text-decoration: none;
        }
        .sidebar a:hover, .sidebar a.active {
            background: #1abc9c;
        }
        .sidebar .brand {
            padding: 10px 20px;
            font-size: 1.3rem;
            font-weight: bold;
            border-bottom: 1px solid #34495e;
            margin-bottom: 10px;
        }
        .topbar {
            background: #ecf0f1;
            padding: 10px 20px;
            border-bottom: 1px solid #bdc3c7;
            text-align: right;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-2 sidebar">
                <div class="brand">Admin Panel</div>
                <a href="{{ route('admin.home') }}">- Admin - Home</a>
                <a href="{{ route('admin.products.index') }}">- Admin - Products</a>
                <a href="{{ route('home') }}" class="btn btn-primary btn-sm mt-3 ms-3 me-3 text-white">Go back to the home page</a>
            </div>
            <div class="col-md-10 p-0">
                <div class="topbar">
                    <span class="me-3">Admin</span>
                </div>
                <div class="p-4">
                    @yield('content')
                </div>
            </div>
        </div>
    </div>
    <footer class="bg-dark text-white text-center py-3">
        Copyright - Daniel Correa - Paola Vallejo
    </footer>
</body>
</html>