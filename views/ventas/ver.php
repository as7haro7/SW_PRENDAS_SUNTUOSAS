<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="container-fluid">
    <h2>Detalle de Venta #<?php echo htmlspecialchars($venta['id']); ?></h2>

    <?php
    if (Session::get('success_message')) {
        echo '<div class="alert alert-success">' . Session::pull('success_message') . '</div>';
    }
    ?>

    <a href="index.php?page=ventas" class="btn btn-secondary mb-3">
        <i class="fas fa-arrow-left"></i> Volver al Listado
    </a>
    
    <div class="card">
        <div class="card-body">
            <div class="row mb-4">
                <div class="col-md-6">
                    <h5>Datos del Cliente</h5>
                    <p><strong>Nombre:</strong> <?php echo htmlspecialchars($venta['cliente_nombre']); ?></p>
                    <p><strong>CI/NIT:</strong> <?php echo htmlspecialchars($venta['cliente_ci']); ?></p>
                </div>
                <div class="col-md-6 text-md-end">
                    <h5>Datos de la Venta</h5>
                    <p><strong>Vendedor:</strong> <?php echo htmlspecialchars($venta['usuario_nombre']); ?></p>
                    <p><strong>Fecha:</strong> <?php echo date("d/m/Y H:i", strtotime($venta['fecha'])); ?></p>
                    <p><strong>Método de Pago:</strong> <?php echo ucfirst(htmlspecialchars($venta['metodo_pago'])); ?></p>
                    <p><strong>Estado:</strong> <span class="badge bg-success"><?php echo ucfirst(htmlspecialchars($venta['estado'])); ?></span></p>
                </div>
            </div>

            <hr>

            <h5 class="mt-4">Prendas Vendidas</h5>
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID Prenda</th>
                            <th>Nombre de Prenda</th>
                            <th>Cantidad</th>
                            <th>Precio Unitario</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($detalles as $detalle): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($detalle['prenda_id']); ?></td>
                                <td>
                                    <?php echo htmlspecialchars($detalle['prenda_nombre']); ?>
                                    <small class="d-block text-muted">
                                        (Talla: <?php echo htmlspecialchars($detalle['talla']); ?>, 
                                        Color: <?php echo htmlspecialchars($detalle['color']); ?>)
                                    </small>
                                </td>
                                <td><?php echo htmlspecialchars($detalle['cantidad']); ?></td>
                                <td>Bs. <?php echo number_format($detalle['precio_unitario'], 2); ?></td>
                                <td>Bs. <?php echo number_format($detalle['subtotal'], 2); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="4" class="text-end"><h4>Total Venta:</h4></th>
                            <th><h4>Bs. <?php echo number_format($venta['total'], 2); ?></h4></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>