{{-- resources/views/welcome.blade.php --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Laravel Welcome</title>

    <!-- Vite compiled CSS -->
    @vite('resources/css/app.scss')
</head>
<body class="bg-light">

    <div class="container-fluid min-vh-100 d-flex flex-column justify-content-center align-items-center text-center p-3 p-md-5">
        {{-- Main Heading --}}
        <h1 class="display-4 fw-bold mb-3">Welcome to Laravel!</h1>

        {{-- Subheading --}}
        <p class="lead mb-4 px-2 px-md-5">
            This is a modern responsive Laravel welcome page using Bootstrap and Vite.
        </p>

        <div class="container text-center my-4">
            <div class="row align-items-start">
                <div class="col-12 col-lg-4 p-3 border">
                One of three columns
                </div>
                <div class="col-12 col-lg-4 p-3 border">
                One of three columns
                </div>
                <div class="col-12 col-lg-4 p-3 border">
                One of three columns
                </div>
            </div>
        </div>


        {{-- Footer Note --}}
        <small class="text-muted mt-4">
            &copy; {{ date('Y') }} Laravel Application
        </small>
    </div>

    <!-- Vite compiled JS -->
    @vite('resources/js/app.ts')
    @vite('resources/js/welcome.ts')
</body>
</html>