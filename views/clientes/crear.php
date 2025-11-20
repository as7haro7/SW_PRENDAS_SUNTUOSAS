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
        <h1>Crear Nuevo Cliente</h1>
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
            <form action="<?php echo BASE_URL; ?>?page=clientes&action=crear" method="POST">
                
                <div class="form-group">
                    <label for="nombre">Nombre Completo:</label>
                    <input type="text" id="nombre" name="nombre" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label for="ci">CI (Cédula de Identidad):</label>
                    <input type="text" id="ci" name="ci" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label for="telefono">Teléfono:</label>
                    <input type="text" id="telefono" name="telefono" class="form-control">
                </div>
                
                <div class="form-group">
                    <label for="direccion">Dirección:</label>
                    <textarea id="direccion" name="direccion" class="form-control" rows="3"></textarea>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Guardar Cliente</button>
                </div>
                
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form');
    const STORAGE_KEY = 'draft_cliente_nuevo';

    const savedData = localStorage.getItem(STORAGE_KEY);
    if (savedData) {
        const data = JSON.parse(savedData);
        if(document.getElementById('nombre').value === '') document.getElementById('nombre').value = data.nombre || '';
        if(document.getElementById('ci').value === '') document.getElementById('ci').value = data.ci || '';
        if(document.getElementById('telefono').value === '') document.getElementById('telefono').value = data.telefono || '';
        if(document.getElementById('direccion').value === '') document.getElementById('direccion').value = data.direccion || '';
    }

    form.addEventListener('input', function(e) {
        const formData = {
            nombre: document.getElementById('nombre').value,
            ci: document.getElementById('ci').value,
            telefono: document.getElementById('telefono').value,
            direccion: document.getElementById('direccion').value
        };
        localStorage.setItem(STORAGE_KEY, JSON.stringify(formData));
    });

    form.addEventListener('submit', function() {

        localStorage.removeItem(STORAGE_KEY);
    });
});
</script>

<?php

require_once __DIR__ . '/../layouts/footer.php';
?>