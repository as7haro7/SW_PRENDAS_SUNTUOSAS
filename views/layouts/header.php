<?php
// ============================================
// views/layouts/header.php
// ============================================
$baseUrl = defined('BASE_URL') ? BASE_URL : 'index.php';

// Determina la página actual para la clase 'active'
$currentPage = $_GET['page'] ?? 'dashboard';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title ?? 'Dashboard'; ?> - Prendas Suntuosas</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <!-- Tu CSS personalizado (Corregido) -->
    <link rel="stylesheet" href="<?php echo rtrim(dirname(BASE_URL), '/') . '/css/style.css'; ?>">

    <style>
        /* Estilos para que el sidebar funcione correctamente */
        body {
            min-height: 100vh;
            background-color: #f8f9fa;
        }
        .sidebar {
            width: 260px;
            min-height: calc(100vh - 56px); /* Altura de 100vh menos la navbar */
        }
        @media (max-width: 768px) {
            /* En móviles, el sidebar podría ocultarse o cambiar */
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
                min-height: auto;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold text-primary " href="#">Prendas Suntuosas</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-center">
                    <li class="nav-item">
                        <span class="navbar-text me-3">
                            👤 <?php echo htmlspecialchars(Session::getUsername()); ?> (<?php echo htmlspecialchars(ucfirst(Session::getUserRole())); ?>)
                        </span>
                    </li>
                    <li class="nav-item">
                        <a href="index.php?page=logout" class="btn btn-outline-danger btn-sm">
                            <i class="bi bi-box-arrow-right"></i> Cerrar Sesión
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    
    <div class="d-flex">
        <aside class="sidebar d-flex flex-column flex-shrink-0 p-3 bg-white shadow-sm">
            <ul class="nav nav-pills flex-column mb-auto">
                <li class="nav-item">
                    <a href="index.php?page=dashboard" class="nav-link <?php echo ($currentPage == 'dashboard') ? 'active' : 'link-dark'; ?>">
                        <i class="bi bi-grid-1x2-fill me-2"></i> Dashboard
                    </a>
                </li>
                <li>
                    <a href="index.php?page=ventas" class="nav-link <?php echo ($currentPage == 'ventas') ? 'active' : 'link-dark'; ?>">
                        <i class="bi bi-cash-coin me-2"></i> Ventas
                    </a>
                </li>
                <?php if (Session::isAdmin()): ?>
                <li>
                    <a href="index.php?page=compras" class="nav-link <?php echo ($currentPage == 'compras') ? 'active' : 'link-dark'; ?>">
                        <i class="bi bi-truck me-2"></i> Compras
                    </a>
                </li>
                <?php endif; ?>
                <li>
                    <a href="index.php?page=prendas" class="nav-link <?php echo ($currentPage == 'prendas') ? 'active' : 'link-dark'; ?>">
                        <i class="bi bi-box-seam-fill me-2"></i> Prendas
                    </a>
                </li>
                <li>
                    <a href="index.php?page=clientes" class="nav-link <?php echo ($currentPage == 'clientes') ? 'active' : 'link-dark'; ?>">
                        <i class="bi bi-people-fill me-2"></i> Clientes
                    </a>
                </li>
                <?php if (Session::isAdmin()): ?>
                <li>
                    <a href="index.php?page=proveedores" class="nav-link <?php echo ($currentPage == 'proveedores') ? 'active' : 'link-dark'; ?>">
                        <i class="bi bi-building-fill me-2"></i> Proveedores
                    </a>
                </li>
                <li>
                    <a href="index.php?page=usuarios" class="nav-link <?php echo ($currentPage == 'usuarios') ? 'active' : 'link-dark'; ?>">
                        <i class="bi bi-key-fill me-2"></i> Usuarios
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </aside>
        
        <main class="main-content flex-grow-1 p-4">