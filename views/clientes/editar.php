<?php
// Incluir el encabezado y la barra lateral
require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../layouts/sidebar.php';

if (!defined('BASE_URL')) {
    define('BASE_URL', 'index.php');
}
?>

<div class="main-content">
    <div class="content-header">
        <h1>Editar Cliente</h1>
        <a href="<?php echo BASE_URL; ?>?page=clientes" class="btn btn-secondary">
            &larr; Volver al Listado
        </a>
    </div>

    <?php if (Session::hasFlash('error')): ?>
        <div class="alert alert-danger">
            <?php echo Session::getFlash('error'); ?>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body">
            <form action="<?php echo BASE_URL; ?>?page=clientes&action=editar&id=<?php echo htmlspecialchars($cliente['id']); ?>" method="POST">
                
                <div class="form-group">
                    <label for="nombre">Nombre Completo:</label>
                    <input type="text" id="nombre" name="nombre" class="form-control" 
                           value="<?php echo htmlspecialchars($cliente['nombre']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="ci">CI (Cédula de Identidad):</label>
                    <input type="text" id="ci" name="ci" class="form-control" 
                           value="<?php echo htmlspecialchars($cliente['ci']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="telefono">Teléfono:</label>
                    <input type="text" id="telefono" name="telefono" class="form-control"
                           value="<?php echo htmlspecialchars($cliente['telefono'] ?? ''); ?>">
                </div>
                
                <div class="form-group">
                    <label for="direccion">Dirección:</label>
                    <textarea id="direccion" name="direccion" class="form-control" rows="3"><?php echo htmlspecialchars($cliente['direccion'] ?? ''); ?></textarea>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Actualizar Cliente</button>
                </div>
                
            </form>
        </div>
    </div>
</div>

<script>
    // Guardamos el nombre del cliente actual en SessionStorage

    const clienteActual = "<?php echo addslashes($cliente['nombre']); ?>";
    
    if(clienteActual) {
        sessionStorage.setItem('ultimoClienteEditado', clienteActual);
        sessionStorage.setItem('horaUltimaEdicion', new Date().toLocaleTimeString());
    }
</script>

<?php
require_once __DIR__ . '/../layouts/footer.php';
?>