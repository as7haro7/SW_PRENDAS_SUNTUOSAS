<?php
// ============================================
// views/dashboard/index.php
// ============================================

$title = 'Dashboard';
ob_start();
?>

<?php if (Session::hasFlash('success')): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>
        <?php echo Session::getFlash('success'); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<h1 class="h2 mb-4">Panel de Control</h1>

<div class="row g-4 mb-4">
    <!-- Total Clientes -->
    <div class="col-md-6 col-xl-3">
        <div class="card shadow-sm border-0 rounded-3 h-100">
            <div class="card-body d-flex align-items-center">
                <div class="flex-shrink-0">
                    <div class="d-flex align-items-center justify-content-center bg-primary bg-opacity-10 text-primary rounded-circle" style="width: 50px; height: 50px;">
                        <i class="bi bi-people-fill fs-4"></i>
                    </div>
                </div>
                <div class="flex-grow-1 ms-3">
                    <h3 class="card-title text-muted small mb-1">Total Clientes</h3>
                    <div class="h3 fw-bold mb-0"><?php echo $stats['total_clientes']; ?></div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Total Prendas -->
    <div class="col-md-6 col-xl-3">
        <div class="card shadow-sm border-0 rounded-3 h-100">
            <div class="card-body d-flex align-items-center">
                <div class="flex-shrink-0">
                    <div class="d-flex align-items-center justify-content-center bg-info bg-opacity-10 text-info rounded-circle" style="width: 50px; height: 50px;">
                        <i class="bi bi-box-seam-fill fs-4"></i>
                    </div>
                </div>
                <div class="flex-grow-1 ms-3">
                    <h3 class="card-title text-muted small mb-1">Total Prendas</h3>
                    <div class="h3 fw-bold mb-0"><?php echo $stats['total_prendas']; ?></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Ventas -->
    <div class="col-md-6 col-xl-3">
        <div class="card shadow-sm border-0 rounded-3 h-100">
            <div class="card-body d-flex align-items-center">
                <div class="flex-shrink-0">
                    <div class="d-flex align-items-center justify-content-center bg-success bg-opacity-10 text-success rounded-circle" style="width: 50px; height: 50px;">
                        <i class="bi bi-cash-coin fs-4"></i>
                    </div>
                </div>
                <div class="flex-grow-1 ms-3">
                    <h3 class="card-title text-muted small mb-1">Total Ventas</h3>
                    <div class="h3 fw-bold mb-0"><?php echo $stats['total_ventas']; ?></div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Total Compras (Admin) -->
    <?php if (Session::isAdmin()): ?>
    <div class="col-md-6 col-xl-3">
        <div class="card shadow-sm border-0 rounded-3 h-100">
             <div class="card-body d-flex align-items-center">
                <div class="flex-shrink-0">
                    <div class="d-flex align-items-center justify-content-center bg-warning bg-opacity-10 text-warning rounded-circle" style="width: 50px; height: 50px;">
                        <i class="bi bi-truck fs-4"></i>
                    </div>
                </div>
                <div class="flex-grow-1 ms-3">
                    <h3 class="card-title text-muted small mb-1">Total Compras</h3>
                    <div class="h3 fw-bold mb-0"><?php echo $stats['total_compras']; ?></div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<!-- Alerta de Stock Bajo -->
<?php if (!empty($stats['stock_bajo'])): ?>
<div class="card shadow-sm border-0 rounded-3">
    <div class="card-header bg-white py-3">
        <h2 class="h5 mb-0 text-danger">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> Prendas con Stock Bajo
        </h2>
    </div>
    <div class="table-responsive">
        <table class="table table-striped table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th scope="col">Prenda</th>
                    <th scope="col">Tipo</th>
                    <th scope="col">Talla</th>
                    <th scope="col">Color</th>
                    <th scope="col">Stock</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($stats['stock_bajo'] as $prenda): ?>
                <tr>
                    <td><?php echo htmlspecialchars($prenda['nombre']); ?></td>
                    <td><?php echo htmlspecialchars($prenda['tipo']); ?></td>
                    <td><?php echo htmlspecialchars($prenda['talla']); ?></td>
                    <td><?php echo htmlspecialchars($prenda['color']); ?></td>
                    <td class="text-danger fw-bold"><?php echo $prenda['stock']; ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<?php
$content = ob_get_clean();


include __DIR__ . '/../layouts/header.php';
echo $content;
include __DIR__ . '/../layouts/footer.php';
?>