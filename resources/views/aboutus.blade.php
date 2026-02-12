<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chi sono</title>
    @vite(['resources/js/app.js'])
    @vite(['resources/css/app.css'])
</head>

<body class="d-flex flex-column min-vh-100">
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

    <main class="flex-grow-1 d-flex align-items-center">
        <div class="container text-center">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <h1 class="display-3 mb-4 text-uppercase mb-5">Chi Sono</h1>
                    <p class="display-6"> Benvenuti nel mio primo progetto Laravel. Questa è la prima rotta che creo.
                    </p>
                    <a href="{{ route('home') }}" class="btn btn-outline-dark btn-lg px-4 mt-5">Torna agli Articoli</a>
                </div>
            </div>
        </div>
    </main>

    <footer class="bg-dark">
        <div class="d-flex justify-content-center align-items-center">
            <p class="text-white p-3 m-0">&copy; MyFirstLaravelProject 2026</p>
        </div>
    </footer>

</body>

</html>