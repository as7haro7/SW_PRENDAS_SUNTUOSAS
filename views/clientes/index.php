<?php
require_once __DIR__ . '/../layouts/header.php';

if (!defined('BASE_URL')) {
    define('BASE_URL', 'index.php'); // Fallback
}

$busqueda = $busqueda ?? ''; 
?>

<div class="main-content">
   <div class="content-header">
        <h1>Módulo de Clientes</h1>
        
        <div id="alertaUltimaVisita" class="alert alert-info" style="display: none; margin-top: 10px; font-size: 0.9em;">
            <i class="bi bi-clock-history"></i> 
            Continuar trabajando con: <strong id="nombreUltimoCliente"></strong> 
            (Visto a las <span id="horaUltimoCliente"></span>)
        </div>

        <a href="<?php echo BASE_URL; ?>?page=clientes&action=crear" class="btn btn-primary">
            + Nuevo Cliente
        </a>
    </div>

    <?php if (Session::hasFlash('success')): ?>
        <div class="alert alert-success">
            <?php echo Session::getFlash('success'); ?>
        </div>
    <?php endif; ?>
    <?php if (Session::hasFlash('error')): ?>
        <div class="alert alert-danger">
            <?php echo Session::getFlash('error'); ?>
        </div>
    <?php endif; ?>

    <div class="card mb-3">
    <div class="card-body">
        <form action="<?php echo BASE_URL; ?>" method="GET" class="row g-2 align-items-center">
            <input type="hidden" name="page" value="clientes">
            <input type="hidden" name="action" value="index">

            <div class="col-auto flex-grow-1">
                <input type="text" 
                       name="q" 
                       class="form-control" 
                       placeholder="Buscar por Nombre o CI..." 
                       value="<?php echo htmlspecialchars($busqueda); ?>">
            </div>
            
            <div class="col-auto">
                <button type="submit" class="btn btn-secondary">
                    <i class="bi bi-search"></i> Buscar
                </button>
            </div>

            <?php if (!empty($busqueda)): ?>
                <div class="col-auto">
                    <a href="<?php echo BASE_URL; ?>?page=clientes&action=index&limpiar=1" class="btn btn-outline-secondary">
                        Limpiar Búsqueda
                    </a>
                </div>
            <?php endif; ?>
        </form>
    </div>
</div>
    <div class="card">
        <div class="card-body">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre Completo</th>
                        <th>CI</th>
                        <th>Teléfono</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($clientes)): ?>
                        <tr>
                            <td colspan="5" style="text-align: center;">
                                <?php if (!empty($busqueda)): ?>
                                    No se encontraron resultados para "<strong><?php echo htmlspecialchars($busqueda); ?></strong>".
                                <?php else: ?>
                                    No hay clientes registrados.
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($clientes as $cliente): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($cliente['id']); ?></td>
                                <td><?php echo htmlspecialchars($cliente['nombre']); ?></td>
                                <td><?php echo htmlspecialchars($cliente['ci']); ?></td>
                                <td><?php echo htmlspecialchars($cliente['telefono'] ?? '-'); ?></td>
                                <td>
                                    <a href="<?php echo BASE_URL; ?>?page=clientes&action=editar&id=<?php echo $cliente['id']; ?>" class="btn btn-warning btn-sm">
                                        <i class="bi bi-pencil-fill"></i>
                                    </a>
                                    
                                    <a href="<?php echo BASE_URL; ?>?page=clientes&action=eliminar&id=<?php echo $cliente['id']; ?>" 
                                       class="btn btn-danger btn-sm" 
                                       onclick="return confirm('¿Estás seguro de que deseas eliminar a este cliente?');">
                                       <i class="bi bi-trash-fill"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>


    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ultimoCliente = sessionStorage.getItem('ultimoClienteEditado');
            const ultimaHora = sessionStorage.getItem('horaUltimaEdicion');

            if (ultimoCliente) {
                const alerta = document.getElementById('alertaUltimaVisita');
                document.getElementById('nombreUltimoCliente').textContent = ultimoCliente;
                document.getElementById('horaUltimoCliente').textContent = ultimaHora;
                
                // Mostrar la alerta
                alerta.style.display = 'block';
            }
        });
    </script>