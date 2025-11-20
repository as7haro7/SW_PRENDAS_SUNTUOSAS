<?php 
$title = 'Editar Usuario'; 
require_once __DIR__ . '/../layouts/header.php'; 
?>

<div class="container-fluid">

    <h1 class="h3 mb-3 text-gray-800"><?php echo $title; ?>: <?php echo htmlspecialchars($usuario['nombre']); ?></h1>

    <?php if (Session::hasFlash('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?php echo Session::getFlash('error'); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="index.php?page=usuarios&action=editar&id=<?php echo $usuario['id']; ?>" method="POST">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="nombre" class="form-label">Nombre Completo <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nombre" name="nombre" value="<?php echo htmlspecialchars($usuario['nombre']); ?>" required>
                    </div>

                    <div class="col-md-6">
                        <label for="usuario" class="form-label">Nombre de Usuario <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="usuario" name="usuario" value="<?php echo htmlspecialchars($usuario['usuario']); ?>" required>
                    </div>

                    <div class="col-md-6">
                        <label for="contrasena" class="form-label">Nueva Contraseña</label>
                        <input type="password" class="form-control" id="contrasena" name="contrasena">
                        <div class="form-text">Dejar en blanco para no cambiar la contraseña actual.</div>
                    </div>

                    <div class="col-md-6">
                        <label for="rol" class="form-label">Rol <span class="text-danger">*</span></label>
                        <select id="rol" name="rol" class="form-select" required 
                            <?php if ($usuario['id'] == 1) echo 'disabled'; // No permitir cambiar rol del admin principal ?> >
                            
                            <option value="vendedor" <?php if ($usuario['rol'] == 'vendedor') echo 'selected'; ?>>
                                Vendedor
                            </option>
                            <option value="administrador" <?php if ($usuario['rol'] == 'administrador') echo 'selected'; ?>>
                                Administrador
                            </option>
                        </select>
                        <?php if ($usuario['id'] == 1): ?>
                            <div class="form-text text-warning">No se puede cambiar el rol del administrador principal.</div>
                            <input type="hidden" name="rol" value="administrador" />
                        <?php endif; ?>
                    </div>
                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-end">
                    <a href="index.php?page=usuarios" class="btn btn-secondary me-2">
                        Cancelar
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-floppy-fill me-1"></i> Actualizar Usuario
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>