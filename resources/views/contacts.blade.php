<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contatti</title>
    @vite(['resources/js/app.js'])
    @vite(['resources/css/app.css'])
</head>

<header>
    <nav class="bg-dark">
        <div class="container-fluid d-flex justify-content-between align-items-center">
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
    <div class="container py-5 flex-grow-1 d-flex align-items-center justify-content-center">
        <div class="col-md-6 text-center">
            <h1 class="display-3 mb-4">CONTATTI</h1>
            
            <p class="display-6 mb-5 text-muted">Puoi trovarmi sui miei canali social o scrivermi direttamente via mail.</p>

            <div class="d-flex justify-content-center gap-4 mb-5">
                <a href="#" class="btn btn-outline-dark btn-lg px-4">LinkedIn</a>
                <a href="https://github.com/gabrieletodaroo9?tab=repositories" class="btn btn-outline-dark btn-lg px-4">GitHub</a>
            </div>

            <div class="bg-light p-4 rounded shadow-sm">
                <h5 class="text-uppercase text-muted">E-mail</h5>
                <a href="mailto:info@example.com" class="display-6 text-dark text-decoration-none">gabrieletodaroo9@gmail.com</a>
            </div>
        </div>
    </div>

    <footer class="bg-dark">
        <div class="d-flex justify-content-center align-items-center">
            <p class="text-white p-3 m-0">&copy; MyFirstLaravelProject 2026</p>
        </div>
    </footer>

</body>

</html>