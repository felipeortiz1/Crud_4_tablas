<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <title>ViewLive</title>
    <style>
        body {
        font-family: 'Poppins', sans-serif;
        /* Fondo degradado */
        background: linear-gradient(135deg, #68afffff, #efefefff );
        min-height: 100vh;
        margin: 0;
        color: #fff;
        }

        .titulo-fondo {
        text-align: center;
        font-size: 3rem;
        font-weight: 600;
        color: #000000ff;
        margin-bottom: 50px;
        text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.2);
        }

        .card {
        border-radius: 15px;
        transition: transform 0.2s ease-in-out;
        }

        .card:hover {
        transform: translateY(-5px);
        }

        .btn-custom {
        background: #0d6efd;
        border: none;
        border-radius: 30px;
        padding: 10px 20px;
        font-weight: 500;
        transition: all 0.3s ease;
        }

        .btn-custom:hover {
        background: #0b5ed7;
        transform: scale(1.05);
        }
    </style>
    </head>

    <body>

    <div class="container d-flex flex-column align-items-center justify-content-center min-vh-100">
        <h1 class="titulo-fondo">ViewLive</h1>

        <div class="row justify-content-center g-4">
        <div class="col-md-3">
            <div class="card h-100 shadow text-dark">
            <div class="card-body text-center">
                <h5 class="card-title fw-bold">Gestión de Usuarios</h5>
                <p class="card-text">Aqui se administran y controlan los usuarios de la plataforma.</p>
                <a href="{{ route('Usuarios.index')}}" class="btn btn-custom" >Gestionar Usuarios</a>
            </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card h-100 shadow text-dark">
            <div class="card-body text-center">
                <h5 class="card-title fw-bold">Clasificación</h5>
                <p class="card-text">Aqui se gestionan las clasificaciones y categorías que hay dentro del sistema.</p>
                <a href="{{ route('Clasificacion.index')}}" class="btn btn-custom">Gestionar Clasificación</a>
            </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card h-100 shadow text-dark">
            <div class="card-body text-center">
                <h5 class="card-title fw-bold">Contenido</h5>
                <p class="card-text">Aqui se organiza y gestiona el contenido disponible.</p>
                <a href="{{ route('Contenido.index')}}" class="btn btn-custom">Gestionar Contenido</a>
            </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card h-100 shadow text-dark">
            <div class="card-body text-center">
                <h5 class="card-title fw-bold">Visualizaciones</h5>
                <p class="card-text">Aqui se consultan y administran las visualizaciones registradas dentro del sistema.</p>
                <a href="{{ route('Visualizaciones.index')}}" class="btn btn-custom">Gestionar Visualizaciones</a>
            </div>
            </div>
        </div>
        </div>
    </div>

</body>

</html>
