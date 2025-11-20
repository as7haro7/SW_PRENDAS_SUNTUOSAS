<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800"><?php echo $title ?? 'Compras'; ?></h1>
    
    <?php if (Session::has('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php echo Session::get('success'); Session::remove('success'); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <?php if (Session::has('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?php echo Session::get('error'); Session::remove('error'); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Listado de Compras</h6>
            <a href="index.php?page=compras&action=crear" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-circle me-1"></i>
                Nueva Compra
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Proveedor</th>
                            <th>Fecha</th>
                            <th>Total (Bs.)</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($compras)): ?>
                            <tr>
                                <td colspan="5" class="text-center">No hay compras registradas.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($compras as $compra): ?>
                            <tr>
                                <td><?php echo $compra['id']; ?></td>
                                <td><?php echo htmlspecialchars($compra['proveedor_nombre']); ?></td>
                                <td><?php echo date('d/m/Y H:i', strtotime($compra['fecha'])); ?></td>
                                <td class="text-end"><?php echo number_format($compra['total'], 2); ?></td>
                                <td class="text-center">
                                    <a href="index.php?page=compras&action=ver&id=<?php echo $compra['id']; ?>" class="btn btn-info btn-sm" title="Ver Detalle">
                                        <i class="bi bi-eye-fill"></i>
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
</div>