<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="container-fluid">
    <h2>Gestión de Ventas</h2>
    <a href="index.php?page=ventas&action=crear" class="btn btn-primary mb-3">
        <i class="fas fa-plus"></i> Nueva Venta
    </a>

    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Historial de Ventas</h5>
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>ID Venta</th>
                            <th>Cliente</th>
                            <th>Vendedor</th>
                            <th>Fecha</th>
                            <th>Total</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($ventas)): ?>
                            <tr>
                                <td colspan="7" class="text-center">No hay ventas registradas.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($ventas as $venta): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($venta['id']); ?></td>
                                    <td><?php echo htmlspecialchars($venta['cliente_nombre']); ?></td>
                                    <td><?php echo htmlspecialchars($venta['usuario_nombre']); ?></td>
                                    <td><?php echo date("d/m/Y H:i", strtotime($venta['fecha'])); ?></td>
                                    <td>Bs. <?php echo number_format($venta['total'], 2); ?></td>
                                    <td>
                                        <span class="badge bg-success"><?php echo ucfirst(htmlspecialchars($venta['estado'])); ?></span>
                                    </td>
                                    <td>
                                        <a href="index.php?page=ventas&action=ver&id=<?php echo $venta['id']; ?>" class="btn btn-info btn-sm">
                                            <i class="fas fa-eye"></i> Ver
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

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>