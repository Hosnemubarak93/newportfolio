<!DOCTYPE html>
<html>

<head>
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-dark bg-dark">
        <div class="container-fluid">

            <a class="navbar-brand" href="#">Admin Panel</a>

            <ul class="navbar-nav flex-row " style="background-color: rgb(62, 9, 196)">

                <li class="nav-item me-3">
                    <a class="nav-link bg-primary text-white" href="/admin/dashboard">Dashboard</a>
                </li>

                <li class="nav-item me-3">
                    <a class="nav-link bg-primary text-white" href="/admin/blogs">blogs</a>
                </li>

                <li class="nav-item me-3">
                    <a class="nav-link bg-primary text-white" href="/admin/portfolio">portfolio</a>


                </li>



                <li class="nav-item">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn btn-danger btn-sm">Logout</button>
                    </form>
                </li>

            </ul>

        </div>
    </nav>

    <div class="container mt-4">
        @yield('content')
    </div>

</body>

</html>
