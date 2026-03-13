<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">

    <a class="navbar-brand" href="#">Admin Panel</a>

    <ul class="navbar-nav">

        <li class="nav-item">
            <a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="#">Skills</a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="#">Portfolio</a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="#">Contact</a>
        </li>

    </ul>

  </div>
</nav>


<div class="container mt-4">

    @yield('content')

</div>

</body>
</html>