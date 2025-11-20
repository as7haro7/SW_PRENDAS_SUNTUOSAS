<?php
/**
 * Vista: Crear Nueva Venta
 * SW Prendas Suntuosas
 */

$title = "Nueva Venta";
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h2><i class="bi bi-cart-plus"></i> Nueva Venta</h2>
                <a href="index.php?page=ventas" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Volver al Listado
                </a>
            </div>
        </div>
    </div>

    <?php if (Session::getFlash('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle"></i> <?php echo htmlspecialchars(Session::getFlash('error')); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <form action="index.php?page=ventas&action=crear" method="POST" id="formVenta">

        <div class="row">
            <!-- Columna Izquierda: Información de la Venta -->
            <div class="col-md-4">
                <div class="card shadow-sm mb-3">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="bi bi-info-circle"></i> Información de Venta</h5>
                    </div>
                    <div class="card-body">
                        <!-- Cliente -->
                        <div class="mb-3">
                            <label for="cliente_id" class="form-label">Cliente <span class="text-danger">*</span></label>
                            <select name="cliente_id" id="cliente_id" class="form-select" required>
                                <option value="">Seleccione un cliente</option>
                                <?php foreach ($clientes as $cliente): ?>
                                    <option value="<?php echo $cliente['id']; ?>">
                                        <?php echo htmlspecialchars($cliente['nombre']); ?> - <?php echo htmlspecialchars($cliente['ci']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="form-text">
                                <a href="index.php?page=clientes&action=crear" target="_blank">
                                    <i class="bi bi-plus-circle"></i> Crear nuevo cliente
                                </a>
                            </div>
                        </div>

                        <!-- Método de Pago -->
                        <div class="mb-3">
                            <label for="metodo_pago" class="form-label">Método de Pago <span class="text-danger">*</span></label>
                            <select name="metodo_pago" id="metodo_pago" class="form-select" required>
                                <option value="efectivo" selected>💵 Efectivo</option>
                                <option value="tarjeta">💳 Tarjeta</option>
                                <option value="transferencia">🏦 Transferencia</option>
                            </select>
                        </div>

                        <!-- Vendedor (readonly) -->
                        <div class="mb-3">
                            <label class="form-label">Vendedor</label>
                            <input type="text" class="form-control" 
                                   value="<?php echo htmlspecialchars(Session::getUsername()); ?>" 
                                   readonly>
                            <div class="form-text">
                                <i class="bi bi-person-badge"></i> Usuario actual <?php echo htmlspecialchars(Session::getUserId()); ?>
                            </div>
                        </div>

                        <!-- Total (se calcula automáticamente) -->
                        <div class="mb-3">
                            <label class="form-label">Total</label>
                            <div class="input-group">
                                <span class="input-group-text">Bs.</span>
                                <input type="text" class="form-control form-control-lg fw-bold text-success" 
                                       id="totalVenta" value="0.00" readonly>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Columna Derecha: Detalle de Prendas -->
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="bi bi-basket"></i> Prendas a Vender</h5>
                        <div>
                            <button type="button" class="btn btn-success btn-sm" id="btnAgregarPrenda">
                                <i class="bi bi-plus-lg"></i> Agregar Prenda
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div id="prendasContainer">
                            <!-- Aquí se agregarán dinámicamente las filas de prendas -->
                        </div>
                    </div>
                </div>

                <!-- Botones de Acción -->
                <div class="d-flex justify-content-end gap-2 mt-3">
                    <a href="index.php?page=ventas" class="btn btn-secondary">
                        <i class="bi bi-x-circle"></i> Cancelar
                    </a>
                    <button type="submit" class="btn btn-primary btn-lg" id="btnGuardar">
                        <i class="bi bi-save"></i> Registrar Venta
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>


<div class="modal fade" id="modalSeleccionarPrenda" tabindex="-1" 
     aria-labelledby="modalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalLabel"><i class="bi bi-search"></i> Buscar Prenda</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <div class="modal-body">
                <div class="mb-3">
                    <input type="text" id="filtroPrendas" class="form-control" placeholder="Buscar por nombre...">
                </div>

                <div id="cardsPrendasContainer" class="row row-cols-1 row-cols-md-3 g-4">
                    <?php foreach ($prendas as $prenda): ?>
                        <div class="col prenda-card-item" data-nombre="<?php echo htmlspecialchars(strtolower($prenda['nombre'])); ?>">
                            <div class="card h-100 shadow-sm prenda-card-select"
                                 style="cursor: pointer;"
                                 data-id="<?php echo $prenda['id']; ?>"
                                 data-stock="<?php echo $prenda['stock']; ?>"
                                 data-foto="<?php echo !empty($prenda['foto']) ? (defined('PRENDAS_IMG_URL') ? PRENDAS_IMG_URL : rtrim(dirname($_SERVER['SCRIPT_NAME']), '/') . '/img/prendas/') . htmlspecialchars($prenda['foto']) : ''; ?>">
                                
                                <?php if (!empty($prenda['foto'])): ?>
                                    <img src="<?php echo (defined('PRENDAS_IMG_URL') ? PRENDAS_IMG_URL : rtrim(dirname($_SERVER['SCRIPT_NAME']), '/') . '/img/prendas/') . htmlspecialchars($prenda['foto']); ?>"
                                         class="card-img-top"
                                         alt="<?php echo htmlspecialchars($prenda['nombre']); ?>"
                                         style="height:150px; object-fit:cover;">
                                <?php else: ?>
                                    <div class="card-img-top d-flex align-items-center justify-content-center bg-light"
                                         style="height:150px;">
                                        <span class="text-muted">Sin foto</span>
                                    </div>
                                <?php endif; ?>

                                <div class="card-body">
                                    <h5 class="card-title"><?php echo htmlspecialchars($prenda['nombre']); ?></h5>
                                    <p class="card-text mb-0">
                                        <strong>Stock:</strong>
                                        <span class="badge <?php echo ($prenda['stock'] <= 5) ? 'bg-danger' : 'bg-success'; ?>">
                                            <?php echo $prenda['stock']; ?>
                                        </span>
                                        <br>
                                        <strong>Precio:</strong> Bs. <?php echo number_format($prenda['precio'], 2); ?>
                                    </p>
                                </div>
                                
                                <div class="card-footer text-end">
                                    <span class="btn btn-primary btn-sm <?php echo ($prenda['stock'] <= 0) ? 'disabled' : ''; ?>">
                                        <i class="bi bi-check-lg"></i> Seleccionar
                                    </span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Template para Fila de Prenda -->
<template id="templatePrenda">
    <div class="prenda-row card mb-3">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-md-5">
                    <label class="form-label">Prenda</label>
                    <select name="prenda_id[]" class="form-select select-prenda" required>
                        <option value="">Seleccione una prenda</option>
                        <?php foreach ($prendas as $prenda): ?>
                            <option value="<?php echo $prenda['id']; ?>" 
                                    data-precio="<?php echo $prenda['precio']; ?>"
                                    data-stock="<?php echo $prenda['stock']; ?>">
                                <?php echo htmlspecialchars($prenda['nombre']); ?> 
                                (Stock: <?php echo $prenda['stock']; ?>) - 
                                Bs. <?php echo number_format($prenda['precio'], 2); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Cantidad</label>
                    <input type="number" name="cantidad[]" class="form-control input-cantidad" min="1" value="1" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Precio Unit.</label>
                    <input type="number" name="precio[]" class="form-control input-precio" step="0.01" min="0" readonly>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Subtotal</label>
                    <input type="text" class="form-control subtotal-display fw-bold" readonly>
                </div>
                <div class="col-md-1 text-center">
                    <label class="form-label d-block">&nbsp;</label>
                    <button type="button" class="btn btn-danger btn-sm btn-eliminar">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const prendasContainer = document.getElementById('prendasContainer');
    const btnAgregarPrenda = document.getElementById('btnAgregarPrenda');
    const templatePrenda = document.getElementById('templatePrenda');
    const totalVentaInput = document.getElementById('totalVenta');
    const form = document.getElementById('formVenta');

    const modalElement = document.getElementById('modalSeleccionarPrenda');
    const modalPrenda = new bootstrap.Modal(modalElement);
    const filtroInput = document.getElementById('filtroPrendas');

    const STORAGE_KEY = 'venta_draft';
    const clienteSelect = document.getElementById('cliente_id');
    const metodoSelect = document.getElementById('metodo_pago');

    function formatMoney(v){ return parseFloat(v||0).toFixed(2); }

    function calcularSubtotal(row){
        const cantidad = parseFloat(row.querySelector('.input-cantidad').value) || 0;
        const precio = parseFloat(row.querySelector('.input-precio').value) || 0;
        const subtotal = cantidad * precio;
        row.querySelector('.subtotal-display').value = subtotal ? 'Bs. ' + subtotal.toFixed(2) : '';
        calcularTotal();
    }

    function calcularTotal(){
        let total = 0;
        prendasContainer.querySelectorAll('.prenda-row').forEach(row => {
            const cantidad = parseFloat(row.querySelector('.input-cantidad').value) || 0;
            const precio = parseFloat(row.querySelector('.input-precio').value) || 0;
            total += cantidad * precio;
        });
        totalVentaInput.value = total.toFixed(2);
    }

    function existePrendaEnLista(id){
        if (!id) return false;
        return Array.from(document.querySelectorAll('.select-prenda')).some(s => s.value === String(id));
    }

    function crearFila(){
        const clone = templatePrenda.content.cloneNode(true);
        const prendaRow = clone.querySelector('.prenda-row');
        const selectPrenda = prendaRow.querySelector('.select-prenda');
        const inputCantidad = prendaRow.querySelector('.input-cantidad');
        const inputPrecio = prendaRow.querySelector('.input-precio');
        const btnEliminar = prendaRow.querySelector('.btn-eliminar');

        selectPrenda.addEventListener('change', function(){
            const option = this.options[this.selectedIndex];
            const precio = parseFloat(option.dataset.precio) || 0;
            const stock = parseInt(option.dataset.stock) || 0;

            inputPrecio.value = precio ? formatMoney(precio) : '';
            inputCantidad.max = stock;
            if (parseInt(inputCantidad.value) > stock) inputCantidad.value = stock;
            if (stock <= 0) inputCantidad.value = 0;
            if (!inputCantidad.value) inputCantidad.value = (stock > 0 ? 1 : 0);

            calcularSubtotal(prendaRow);
            saveDraft();
        });

        inputCantidad.addEventListener('input', function(){
            const max = parseInt(this.max) || null;
            if (max !== null && this.value !== '' && parseInt(this.value) > max) {
                this.value = max;
            }
            calcularSubtotal(prendaRow);
            saveDraft();
        });

        btnEliminar.addEventListener('click', function(){
            prendaRow.remove();
            calcularTotal();
            saveDraft();
        });

        prendasContainer.appendChild(clone);
        return prendasContainer.querySelector('.prenda-row:last-child');
    }

    function agregarPrenda(prendaId = null){
        if (prendaId && existePrendaEnLista(prendaId)) {
            alert('Esta prenda ya ha sido agregada a la venta.');
            return;
        }

        let fila = crearFila();
        const select = fila.querySelector('.select-prenda');
        const inputCant = fila.querySelector('.input-cantidad');

        if (prendaId) {
            select.value = prendaId;
            select.dispatchEvent(new Event('change', { bubbles: true }));
            if (parseInt(inputCant.value) === 0 && parseInt(inputCant.max) > 0) inputCant.value = 1;
            calcularSubtotal(fila);
        }
        saveDraft();
    }

    btnAgregarPrenda.addEventListener('click', function(){
        modalPrenda.show();
    });

    modalElement.addEventListener('click', function(e){
        const card = e.target.closest('.prenda-card-select');
        if (!card) return;
        const prendaId = card.dataset.id;
        const stock = parseInt(card.dataset.stock) || 0;
        if (stock <= 0) {
            alert('No hay stock disponible para esta prenda.');
            return;
        }
        agregarPrenda(prendaId);
        modalPrenda.hide();
    });

    filtroInput && filtroInput.addEventListener('input', function(){
        const filtro = this.value.trim().toLowerCase();
        document.querySelectorAll('.prenda-card-item').forEach(card => {
            const nombre = card.dataset.nombre || '';
            card.style.display = nombre.includes(filtro) ? '' : 'none';
        });
    });

    function saveDraft(){
        const prendas = [];
        document.querySelectorAll('.prenda-row').forEach(row => {
            const prenda = row.querySelector('.select-prenda').value || '';
            const cantidad = row.querySelector('.input-cantidad').value || '';
            const precio = row.querySelector('.input-precio').value || '';
            if (prenda) prendas.push({ id: prenda, cantidad, precio });
        });

        const draft = {
            cliente_id: clienteSelect ? clienteSelect.value : '',
            metodo_pago: metodoSelect ? metodoSelect.value : '',
            prendas: prendas,
            saved_at: new Date().toISOString()
        };
        try { localStorage.setItem(STORAGE_KEY, JSON.stringify(draft)); }
        catch(e){ try { sessionStorage.setItem(STORAGE_KEY, JSON.stringify(draft)); } catch(ignore){} }
    }

    function loadDraft(){
        let draft = null;
        try { draft = JSON.parse(localStorage.getItem(STORAGE_KEY)); } catch(e){}
        if (!draft) {
            try { draft = JSON.parse(sessionStorage.getItem(STORAGE_KEY)); } catch(e){}
        }
        if (!draft) return;

        if (clienteSelect && draft.cliente_id) clienteSelect.value = draft.cliente_id;
        if (metodoSelect && draft.metodo_pago) metodoSelect.value = draft.metodo_pago;

        prendasContainer.innerHTML = '';
        if (Array.isArray(draft.prendas) && draft.prendas.length > 0) {
            draft.prendas.forEach(item => {
                if (!item.id) return;
                const fila = crearFila();
                const select = fila.querySelector('.select-prenda');
                const inputCant = fila.querySelector('.input-cantidad');
                select.value = item.id;
                select.dispatchEvent(new Event('change', { bubbles: true }));
                if (item.cantidad) {
                    inputCant.value = item.cantidad;
                    inputCant.dispatchEvent(new Event('input', { bubbles: true }));
                }
            });
        }
        calcularTotal();
    }

    ['change','input'].forEach(evt => {
        form.addEventListener(evt, function(e){
            if (form.contains(e.target)) saveDraft();
        }, { passive: true });
    });

    form.addEventListener('submit', function(e){
        const total = parseFloat(totalVentaInput.value) || 0;
        if (total <= 0) {
            e.preventDefault();
            alert('El total de la venta debe ser mayor a 0');
            return;
        }

        let valido = true;
        let algunaPrenda = false;
        document.querySelectorAll('.prenda-row').forEach(row => {
            const prenda = row.querySelector('.select-prenda').value;
            const cantidad = parseFloat(row.querySelector('.input-cantidad').value) || 0;
            if (prenda) {
                algunaPrenda = true;
                if (!cantidad || cantidad <= 0) valido = false;
            }
        });

        if (!algunaPrenda) {
            e.preventDefault();
            alert('Debe agregar al menos una prenda a la venta');
            return;
        }

        if (!valido) {
            e.preventDefault();
            alert('Por favor, complete correctamente las cantidades de las prendas');
            return;
        }

        try { localStorage.removeItem(STORAGE_KEY); } catch(e){}
        try { sessionStorage.removeItem(STORAGE_KEY); } catch(e){}
    });

    // Inicializar
    loadDraft();
    calcularTotal();
});
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>