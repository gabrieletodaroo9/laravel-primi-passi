<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    @vite(['resources/js/app.js'])
    @vite(['resources/css/app.css'])
</head>

<header>
    <nav class="bg-dark">
        <div class="container-fluid d-flex justify-content between align-items-center">
            <h1 class="display-5 ps-5 text-center text-white">FIRST LARAVEL PROJECT</h1>
            <ul class="text-white ms-auto pe-5 d-flex justify-content-center align-items-center gap-4 list-unstyled text-uppercase m-0">
                <li class="nav-item">
                    <a href="{{ route('home') }}" class="text-white text-decoration-none">Home</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('aboutus') }}" class="text-white text-decoration-none">Chi sono</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('contacts') }}" class="text-white text-decoration-none">Contatti</a>
                </li>
            </ul>

        </div>
    </nav>
</header>


<body class="d-flex flex-column min-vh-100">
    <div class="container py-5 flex-grow-1">
        <h1 class="display-3 mb-4 ps-0">I MIEI ARTICOLI</h1>

        <div class="row g-4">
            @foreach ($articles as $article)
            <div class="col-md-6">
                <div class="card h-100 shadow-sm">
                    <img src="{{ $article->immagine_url }}" class="card-img-top" style="height: 250px;" alt="{{ $article->titolo }}">

                    <a href="#" class="">
                        <div class="card-body">
                            <h5 class="card-title text-dark ">{{ $article->titolo }}</h5>

                            <h6 class="card-subtitle mb-2 text-muted">{{ $article->abstract }}</h6>

                        </div>
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <footer class="bg-dark">
        <div class="d-flex justify-content-center align-items-center">
            <p class="text-white p-3 m-0">&copy; MyFirstLaravelProject 2026</p>
        </div>
    </footer>

</body>

</html>