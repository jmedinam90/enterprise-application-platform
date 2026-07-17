<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EAP | Acceso</title>
    <link rel="stylesheet" href="/assets/css/libraries/bootstrap/bootstrap.min.css">
    <link rel="stylesheet" href="/assets/css/index.css">

    <style>
        body { margin: 0; min-height: 100vh; font-family: Arial, Helvetica, sans-serif; background-color: #031633; }
        .portal-selector {
            min-height: 100vh;
            background-image: linear-gradient(to bottom, transparent, rgba(255, 255, 255, 0.25), transparent), url('/assets/img/core/logo-bg.png');
            background-size: 80vh;
            background-position: center;
        }
        .portal-title { font-size: clamp(2.25rem, 7vw, 3.5rem); font-weight: 800; letter-spacing: 1px; }
        .portal-subtitle { font-size: clamp(1rem, 3vw, 1.625rem); }
        .portal-unit { font-size: clamp(.95rem, 2.5vw, 1.375rem); }
        .portal-message { font-size: .95rem; font-weight: 600; }
        .portal-action { min-width: 230px; padding: 14px 24px; border-radius: 10px; font-weight: 600; }

        @media (max-width: 576px) {
            .portal-selector { background-size: 145vw; background-position: center 42%; padding-left: 1.25rem; padding-right: 1.25rem; }
            .portal-action { width: 100%; min-width: 0; }
        }
    </style>
</head>
<body>
    <main class="portal-selector d-flex align-items-center justify-content-center px-3 py-5">
        <section class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-sm-10 col-md-8 col-lg-7 col-xl-6 text-center text-white">
                    <h1 class="portal-title mb-3"> Portal Selector </h1>
                    
                    <p class="portal-subtitle mb-2">Plataforma de Administración Centralizada</p>
                    <p class="portal-message mb-3">Elegir a dónde quiere acceder</p>

                    <div class="row g-3 justify-content-center">
                        <div class="col-6">
                            <a href="/sistemas/login.php" class="btn btn-primary portal-action w-100">Sistemas</a>
                        </div>

                        <div class="col-6 ">
                            <a href="/rh/login.php" class="btn btn-primary portal-action w-100">Recursos Humanos</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
</body>
</html>