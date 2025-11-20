<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800"><?php echo $title ?? 'Detalle de Compra'; ?></h1>

    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">
                Compra ID #<?php echo htmlspecialchars($compra['id']); ?>
            </h6>
            <a href="index.php?page=compras" class="btn btn-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i>
                Volver al Listado
            </a>
        </div>
        <div class="card-body">
            
            <div class="row mb-4">
                <div class="col-md-6">
                    <h5 class="mb-3">Información del Proveedor</h5>
                    <p>
                        <strong>Nombre:</strong> 
                        <?php echo htmlspecialchars($compra['proveedor_nombre']); ?>
                    </p>
                    </div>
                <div class="col-md-6">
                    <h5 class="mb-3">Información de la Compra</h5>
                    <p>
                        <strong>Fecha:</strong> 
                        <?php echo date('d/m/Y H:i:s', strtotime($compra['fecha'])); ?>
                    </p>
                    <p class="h4">
                        <strong>Total Pagado:</strong> 
                        Bs. <?php echo number_format($compra['total'], 2); ?>
                    </p>
                </div>
            </div>

            <hr>

            <h5 class="mb-3">Prendas Adquiridas</h5>
            <div class="table-responsive">
                <table class="table table-bordered table-striped" width="100%" cellspacing="0">
                    <thead class="table-light">
                        <tr>
                            <th>ID Prenda</th>
                            <th>Prenda</th>
                            <th>Cantidad</th>
                            <th>Precio Compra (Bs.)</th>
                            <th>Subtotal (Bs.)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($detalles as $detalle): ?>
                        <tr>
                            <td><?php echo $detalle['prenda_id']; ?></td>
                            <td>
                                <?php echo htmlspecialchars($detalle['prenda_nombre']); ?>
                                <small class="text-muted d-block">
                                    (Talla: <?php echo htmlspecialchars($detalle['talla']); ?>, Color: <?php echo htmlspecialchars($detalle['color']); ?>)
                                </small>
                            </td>
                            <td class="text-center"><?php echo $detalle['cantidad']; ?></td>
                            <td class="text-end"><?php echo number_format($detalle['precio_compra'], 2); ?></td>
                            <td class="text-end"><?php echo number_format($detalle['subtotal'], 2); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot class="table-light">
                        <tr>
                            <td colspan="4" class="text-end fw-bold">TOTAL:</td>
                            <td class="text-end fw-bold">
                                <?php echo number_format($compra['total'], 2); ?>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>

        </div>
    </div>
</div>