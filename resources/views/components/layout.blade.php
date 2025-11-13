<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Presto</title>
</head>
<body>
    <x-navbar />


    {{-- MESSAGGIO DI SUCCESSO DA SESSIONE (Copiamo il codice fornito) --}}
    @if (session()->has('success'))
        <div class="container my-4">
            <div class="row justify-content-center">
                <div class="col-12 col-md-8">
                    <div class="alert alert-success text-center">
                        {{ session('success') }}
                    </div>
                </div>
            </div>
        </div>
    @endif



    <div class="min-vh-100">
        {{ $slot }}
    </div>

    <x-footer />
</body>
</html>