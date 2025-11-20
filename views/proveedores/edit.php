<?php // Vistas/proveedores/edit.php ?>

<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?php echo $title; ?></h1>
    </div>

    <?php if (Session::has('error')): ?>
        <div class="alert alert-danger" role="alert">
            <?php echo Session::get('error'); Session::remove('error'); ?>
        </div>
    <?php endif; ?>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Actualizar Datos del Proveedor</h6>
        </div>
        <div class="card-body">
            
            <form action="index.php?page=proveedores&action=editar&id=<?php echo $proveedor['id']; ?>" method="POST">
                <div class="mb-3">
                    <label for="nombre" class="form-label">Nombre del Proveedor <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="nombre" name="nombre" value="<?php echo htmlspecialchars($proveedor['nombre']); ?>" required>
                </div>
                <div class="mb-3">
                    <label for="telefono" class="form-label">Teléfono</label>
                    <input type="text" class="form-control" id="telefono" name="telefono" value="<?php echo htmlspecialchars($proveedor['telefono']); ?>">
                </div>
                <div class="mb-3">
                    <label for="direccion" class="form-label">Dirección</label>
                    <textarea class="form-control" id="direccion" name="direccion" rows="3"><?php echo htmlspecialchars($proveedor['direccion']); ?></textarea>
                </div>

                <hr>
                
                <a href="index.php?page=proveedores" class="btn btn-secondary">
                    <i class="bi bi-x-circle me-1"></i> Cancelar
                </a>
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-save-fill me-1"></i> Actualizar Proveedor
                </button>
            </form>

        </div>
    </div>
</div>