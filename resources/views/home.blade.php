<!doctype html>
<html lang="en">
    <head>
        <title>Restaurant — Home</title>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="Fresh, seasonal meals from local chefs." />

        <!-- Bootstrap CSS v5.3 -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous" />

        <style>
            .hero {
                background: linear-gradient(90deg, rgba(14,165,164,0.95), rgba(20,184,166,0.95));
                color: #fff;
                padding: 5rem 0;
            }
            .meal-img { height: 200px; object-fit: cover; }
            .card-title { min-height: 3rem; }
            .truncate-3 { display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
        </style>
    </head>

    <body>
        <!-- Navbar -->
        <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
            <div class="container">
                <a class="navbar-brand fw-bold" href="#">Laravel Restaurant</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu" aria-controls="navMenu" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navMenu">
                    <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="#menu">Menu</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#contact">Contact</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <!-- Hero -->
        <header class="hero">
            <div class="container text-center">
                <h1 class="display-5 fw-bold">Delicious meals, made fresh</h1>
                <p class="lead mb-4">Handpicked dishes from local chefs — fresh ingredients, bold flavours, and seasonal specials.</p>
                <a href="#menu" class="btn btn-light btn-lg shadow">See the Menu</a>
            </div>
        </header>

        <!-- Main -->
        <main class="container my-5">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <h2 class="h4 mb-0">Menu</h2>
                <small class="text-muted">Showing {{ $meals->count() }} dishes</small>
            </div>

            <div id="menu" class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-4">
                @foreach ($meals as $meal)
                <div class="col">
                    <div class="card h-100 meal-card shadow-sm">
                        <img src="{{ asset('images/' . $meal->image) }}" class="card-img-top meal-img" alt="{{ $meal->name }}">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">{{ $meal->name }}</h5>
                            <p class="card-text text-muted mb-2 truncate-3">{{ $meal->description }}</p>
                            <div class="mt-auto d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="badge bg-" style="background-color:#e6fffa;color:#065f46">${{ $meal->price }}</span>
                                    <small class="text-muted ms-2">{{ $meal->category->name ?? '-' }}</small>
                                </div>
                                <div>
                                    <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#mealModal-{{ $meal->id }}">Details</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Modal -->
                    <div class="modal fade" id="mealModal-{{ $meal->id }}" tabindex="-1" aria-labelledby="mealModalLabel-{{ $meal->id }}" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="mealModalLabel-{{ $meal->id }}">{{ $meal->name }}</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <img src="{{ asset('images/' . $meal->image) }}" alt="{{ $meal->name }}" class="img-fluid rounded mb-3">
                                    <p>{{ $meal->description }}</p>
                                    <p class="mb-0"><strong>Price:</strong> ${{ $meal->price }}</p>
                                    <p class="mb-0"><strong>Category:</strong> {{ $meal->category->name ?? '-' }}</p>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    <a href="#" class="btn btn-primary">Order now</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

        </main>

        <!-- Footer -->
        <footer id="contact" class="bg-light py-4 mt-5">
            <div class="container d-flex justify-content-between small">
                <div>© {{ date('Y') }} Restaurant App</div>
                <div>Made with <span class="text-danger">♥</span> — <a href="#" class="text-decoration-none">Contact</a></div>
            </div>
        </footer>

        <!-- Bootstrap JavaScript Libraries -->
        <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js" integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+" crossorigin="anonymous"></script>
    </body>
</html>
