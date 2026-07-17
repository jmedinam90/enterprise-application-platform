<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Login | Sistemas UAI</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="assets/img/core/favicon-uai.ico" type="image/x-icon">

    <!-- Bootstrap -->
    <link rel="stylesheet" href="assets/css/libraries/bootstrap/bootstrap.min.css">
    <!-- Icons -->
    <link rel="stylesheet" href="assets/css/libraries/fontawesome/all.min.css">

    <!-- CSS base -->
    <link rel="stylesheet" href="assets/css/core/base.css">
    <link rel="stylesheet" href="assets/css/core/theme.css">
    <link rel="stylesheet" href="assets/css/core/components.css">
    <link rel="stylesheet" href="assets/css/core/login.css">
</head>

<body class="login-page">
    <main class="login-wrapper">
        <!-- PANEL IZQUIERDO -->
        <section class="login-hero">
            <div class="login-hero-overlay"></div>

            <div class="login-hero-content">
                <h1>EAP - UAI</h1>
                <p>Sistema Integral de Administración de Personal <br> Unidad de Asuntos Internos</p>
            </div>
        </section>

        <!-- PANEL DERECHO -->
        <section class="login-panel">
            <div class="login-card">
                <div class="login-card-header">
                    <img src="assets/img/core/logo-3i.gif" alt="Logo" class="login-logo">
                    <h2>Iniciar sesión</h2>
                    <p>Ingresa tus credenciales para continuar</p>
                </div>

                <p class="login-required-note"><span class="required-mark">*</span> Campos obligatorios</p>

                <form autocomplete="off">
                    <div class="form-floating-uai">
                        <input type="text" class="form-control" id="usuario" name="usuario" placeholder=" ">
                        <label for="usuario" class="required">Usuario</label>
                        <i class="fa-solid fa-user form-icon"></i>
                    </div>

                    <div class="form-floating-uai">
                        <input type="password" class="form-control" id="password" name="password" placeholder=" ">
                        <label for="password" class="required">Contraseña</label>
                        <i class="fa-solid fa-lock form-icon"></i>
                    </div>

                    <button type="button" class="btn btn-primary w-100 justify-content-center">
                        <i class="fa-solid fa-right-to-bracket"></i>
                        Ingresar
                    </button>
                </form>

                <div class="login-footer"> © <?= date('Y') ?> Sistemas UAI </div>
            </div>
        </section>
    </main>

    <script src="assets/js/libraries/jquery/jquery.min.js"></script>
    <script src="assets/js/core/main.js"></script>
    <script src="assets/js/pages/auth/login.js"></script>
</body>

</html>