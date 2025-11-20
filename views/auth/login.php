<?php
Session::start();
// BASE_URL se define en public/index.php y debería estar disponible aquí
// Si no, usamos un fallback, pero la ruta correcta depende de BASE_URL
$cssPath = defined('BASE_URL') ? rtrim(dirname(BASE_URL), '/') . '/css/style.css' : 'css/style.css';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Prendas Suntuosas</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <link rel="stylesheet" href="<?php echo $cssPath; ?>">

    <style>
        body {
            background-color: #f8f9fa; /* Fondo gris claro */
        }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100 bg-light">

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5 col-xl-4">
                
                <div class="card shadow-lg border-0 rounded-4">
                    <div class="card-header bg-black text-white text-center p-4 rounded-top-4">
                        <h1 class="h3 mb-1 fw-bold">Prendas Suntuosas</h1>
                        <p class="mb-0 small">Sistema de Gestión de Inventario</p>
                    </div>
                    
                    <div class="card-body p-4 p-md-5">
                        
                        <?php if (Session::hasFlash('error')): ?>
                            <div class="alert alert-danger d-flex align-items-center" role="alert">
                                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                <div>
                                    <?php echo Session::getFlash('error'); ?>
                                </div>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (Session::hasFlash('success')): ?>
                            <div class="alert alert-success d-flex align-items-center" role="alert">
                                <i class="bi bi-check-circle-fill me-2"></i>
                                <div>
                                    <?php echo Session::getFlash('success'); ?>
                                </div>
                            </div>
                        <?php endif; ?>
                        
                        <form action="index.php?page=login&action=process" method="POST">
                            <div class="mb-3">
                                <label for="usuario" class="form-label fw-medium">
                                    <i class="bi bi-person-fill"></i> Usuario
                                </label>
                                <input 
                                    type="text" 
                                    class="form-control form-control-lg"
                                    id="usuario" 
                                    name="usuario" 
                                    required 
                                    autofocus
                                    placeholder="Ingrese su usuario"
                                >
                            </div>
                            
                            <div class="mb-3">
                                <label for="contrasena" class="form-label fw-medium">
                                    <i class="bi bi-lock-fill"></i> Contraseña
                                </label>
                                <input 
                                    type="password" 
                                    class="form-control form-control-lg"
                                    id="contrasena" 
                                    name="contrasena" 
                                    required
                                    placeholder="Ingrese su contraseña"
                                >
                            </div>
                            
                            <button type="submit" class="btn btn-dark btn-lg w-100 mt-3 fw-bold">
                                Iniciar Sesión
                            </button>
                        </form>
                    </div>
                   
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
</body>
</html>