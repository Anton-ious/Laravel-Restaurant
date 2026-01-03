<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'Admin Dashboard')</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .sidebar { min-height: 100vh; }
    .sidebar .nav-link.active { background: #e6fffa; color: #0f766e; border-radius: .375rem; }
    main { min-height: 70vh; }
  </style>
</head>
<body class="bg-light">
  <!-- Top navbar -->
  <nav class="navbar navbar-expand-lg navbar-white bg-white border-bottom shadow-sm">
    <div class="container-fluid">
      <button class="btn btn-outline-secondary d-md-none me-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasSidebar" aria-controls="offcanvasSidebar">
        <span class="navbar-toggler-icon"></span>
      </button>
      <a class="navbar-brand fw-bold me-auto" href="{{ route('dashboard') }}">Restaurant Admin</a>
      <div class="dropdown">
        <a class="d-flex align-items-center text-decoration-none dropdown-toggle" href="#" id="adminMenu" data-bs-toggle="dropdown" aria-expanded="false">
          <strong>{{ Auth::user()->name ?? 'Admin' }}</strong>
        </a>
        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="adminMenu">
          <li><hr class="dropdown-divider"></li>
          <li>
            <form method="POST" action="{{ route('logout') }}" class="px-3">
              @csrf
              <button class="btn btn-sm btn-danger w-100" type="submit">Log out</button>
            </form>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <div class="container-fluid">
    <div class="row">
      <!-- Sidebar for md+ -->
      <nav class="col-md-3 col-lg-2 d-none d-md-block bg-white sidebar py-4 border-end">
        <div class="px-3">
          <ul class="nav nav-pills flex-column">
            <li class="nav-item"><a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a></li>
            <li class="nav-item"><a href="{{ route('categories.index') }}" class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">Categories</a></li>
            <li class="nav-item"><a href="{{ route('meals.index') }}" class="nav-link {{ request()->routeIs('meals.*') ? 'active' : '' }}">Meals</a></li>
          </ul>

          <div class="mt-4">
            <a href="{{ route('meals.create') }}" class="btn btn-primary w-100">Add Meal</a>
          </div>
        </div>
      </nav>

      <!-- Offcanvas sidebar for small screens -->
      <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasSidebar" aria-labelledby="offcanvasSidebarLabel">
        <div class="offcanvas-header">
          <h5 class="offcanvas-title" id="offcanvasSidebarLabel">Menu</h5>
          <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
          <ul class="nav nav-pills flex-column">
            <li class="nav-item"><a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a></li>
            <li class="nav-item"><a href="{{ route('categories.index') }}" class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">Categories</a></li>
            <li class="nav-item"><a href="{{ route('meals.index') }}" class="nav-link {{ request()->routeIs('meals.*') ? 'active' : '' }}">Meals</a></li>
          </ul>
          <div class="mt-3">
            <a href="{{ route('meals.create') }}" class="btn btn-primary w-100">Add Meal</a>
          </div>
        </div>
      </div>

      <!-- Content -->
      <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
        @yield('content')
      </main>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js" integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+" crossorigin="anonymous"></script>
</body>
</html>