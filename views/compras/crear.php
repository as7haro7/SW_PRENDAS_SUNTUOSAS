<?php
/**
 * Vista: Crear Nueva Compra
 * SW Prendas Suntuosas
 */

$title = "Nueva Compra";
// Asumiendo que el layout está en una ruta similar
// require_once __DIR__ . '/../layouts/header.php'; 
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h2><i class="bi bi-bag-plus"></i> Nueva Compra</h2>
                <a href="index.php?page=compras" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Volver al Listado
                </a>
            </div>
        </div>
    </div>

    <?php 
    // Adaptado al estilo de Alerta de Ventas (usa getFlash)
    // Si tu Session usa has/get/remove, vuelve a tu bloque original
    if (Session::getFlash('error')): 
    ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle"></i> <?php echo htmlspecialchars(Session::getFlash('error')); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <form action="index.php?page=compras&action=crear" method="POST" id="formCompra">

        <div class="row">
            <div class="col-md-4">
                <div class="card shadow-sm mb-3">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="bi bi-info-circle"></i> Información de Compra</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="proveedor_id" class="form-label">Proveedor <span class="text-danger">*</span></label>
                            <select name="proveedor_id" id="proveedor_id" class="form-select" required>
                                <option value="">Seleccione un proveedor</option>
                                <?php foreach ($proveedores as $proveedor): ?>
                                    <option value="<?php echo $proveedor['id']; ?>">
                                        <?php echo htmlspecialchars($proveedor['nombre']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="form-text">
                                <a href="index.php?page=proveedores&action=crear" target="_blank">
                                    <i class="bi bi-plus-circle"></i> Crear nuevo proveedor
                                </a>
                            </div>
                        </div>

                     

                        <div class="mb-3">
                            <label class="form-label">Comprador</label>
                            <input type="text" class="form-control" 
                                   value="<?php echo htmlspecialchars(Session::getUsername()); ?>" 
                                   readonly>
                            <div class="form-text">
                                <i class="bi bi-person-badge"></i> Usuario actual <?php echo htmlspecialchars(Session::getUserId()); ?>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Total</label>
                            <div class="input-group">
                                <span class="input-group-text">Bs.</span>
                                <input type="text" class="form-control form-control-lg fw-bold text-success" 
                                       id="totalCompra" value="0.00" readonly>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="bi bi-box-seam"></i> Prendas a Comprar</h5>
                        <div>
                            <button type="button" class="btn btn-success btn-sm" id="btnAgregarPrenda">
                                <i class="bi bi-plus-lg"></i> Agregar Prenda
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div id="prendasContainer">
                            </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-3">
                    <a href="index.php?page=compras" class="btn btn-secondary">
                        <i class="bi bi-x-circle"></i> Cancelar
                    </a>
                    <button type="submit" class="btn btn-primary btn-lg" id="btnGuardar">
                        <i class="bi bi-save"></i> Registrar Compra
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
                    <input type="text" id="filtroPrendas" class="form-control" placeholder="Buscar por nombre, talla o color...">
                </div>

                <div id="cardsPrendasContainer" class="row row-cols-1 row-cols-md-3 g-4">
                    <?php foreach ($prendas as $prenda): 
                        // Combinamos nombre, talla y color para el filtro
                        $filtro_nombre = strtolower(htmlspecialchars($prenda['nombre'] . ' ' . $prenda['talla'] . ' ' . $prenda['color']));
                    ?>
                        <div class="col prenda-card-item" data-nombre="<?php echo $filtro_nombre; ?>">
                            <div class="card h-100 shadow-sm prenda-card-select"
                                 style="cursor: pointer;"
                                 data-id="<?php echo $prenda['id']; ?>">
                                
                                <?php // --- Lógica de Imagen (de Ventas) ---
                                // Puedes quitar esto si tus prendas para compra no tienen fotos
                                if (!empty($prenda['foto'])): ?>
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
                                        <?php if (!empty($prenda['talla'])): ?>
                                            <strong>Talla:</strong> <?php echo htmlspecialchars($prenda['talla']); ?><br>
                                        <?php endif; ?>
                                        <?php if (!empty($prenda['color'])): ?>
                                            <strong>Color:</strong> <?php echo htmlspecialchars($prenda['color']); ?>
                                        <?php endif; ?>
                                        <?php if (empty($prenda['talla']) && empty($prenda['color'])): ?>
                                            <span class="text-muted">Detalles no especificados</span>
                                        <?php endif; ?>
                                    </p>
                                </div>
                                
                                <div class="card-footer text-end">
                                    <span class="btn btn-primary btn-sm">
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

<template id="templatePrenda">
    <div class="prenda-row card mb-3">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-md-5">
    <label class="form-label">Prenda</label>
    
    <input type="text" class="form-control prenda-nombre" readonly required>

    <input type="hidden" name="prenda_id[]" class="form-control prenda-id" required>

    <select class="form-select select-prenda d-none" 
            aria-hidden="true" 
            tabindex="-1">
        
        <option value="">Seleccione una prenda</option>
        <?php foreach ($prendas as $prenda): ?>
            <option value="<?php echo $prenda['id']; ?>">
                <?php 
                echo htmlspecialchars($prenda['nombre']); 
                if (!empty($prenda['talla'])) echo ' (' . htmlspecialchars($prenda['talla']) . ')';
                if (!empty($prenda['color'])) echo ' (' . htmlspecialchars($prenda['color']) . ')';
                ?>
            </option>
        <?php endforeach; ?>
    </select>
</div>
                <div class="col-md-2">
                    <label class="form-label">Cantidad</label>
                    <input type="number" name="cantidad[]" class="form-control input-cantidad" min="1" value="1" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Precio Compra</label>
                    <input type="number" name="precio_compra[]" class="form-control input-precio" step="0.01" min="0.01" value="1.00" required>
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
    // --- Selectores del DOM ---
    const prendasContainer = document.getElementById('prendasContainer');
    const btnAgregarPrenda = document.getElementById('btnAgregarPrenda');
    const templatePrenda = document.getElementById('templatePrenda');
    const totalCompraInput = document.getElementById('totalCompra'); // <-- CAMBIO
    const form = document.getElementById('formCompra'); // <-- CAMBIO

    const modalElement = document.getElementById('modalSeleccionarPrenda');
    const modalPrenda = new bootstrap.Modal(modalElement);
    const filtroInput = document.getElementById('filtroPrendas');

    // --- Lógica de Borrador (Draft) ---
    const STORAGE_KEY = 'compra_draft'; // <-- CAMBIO
    const proveedorSelect = document.getElementById('proveedor_id'); // <-- CAMBIO
    const metodoSelect = document.getElementById('metodo_pago');

    function formatMoney(v){ return parseFloat(v||0).toFixed(2); }

    // --- Cálculo de Totales ---
    function calcularSubtotal(row){
        const cantidad = parseFloat(row.querySelector('.input-cantidad').value) || 0;
        // El precio se toma del input editable, no de data-attributes
        const precio = parseFloat(row.querySelector('.input-precio').value) || 0; // <-- CAMBIO (lógica)
        const subtotal = cantidad * precio;
        row.querySelector('.subtotal-display').value = subtotal ? 'Bs. ' + subtotal.toFixed(2) : '';
        calcularTotal();
    }

    function calcularTotal(){
        let total = 0;
        prendasContainer.querySelectorAll('.prenda-row').forEach(row => {
            const cantidad = parseFloat(row.querySelector('.input-cantidad').value) || 0;
            // El precio se toma del input editable
            const precio = parseFloat(row.querySelector('.input-precio').value) || 0; // <-- CAMBIO (lógica)
            total += cantidad * precio;
        });
        totalCompraInput.value = total.toFixed(2); // <-- CAMBIO
    }

    function existePrendaEnLista(id){
    if (!id) return false;
    // Buscamos en el nuevo campo <input hidden> en lugar del <select>
    return Array.from(document.querySelectorAll('.prenda-id')).some(s => s.value === String(id));
}

    // --- Gestión de Filas ---
    // REEMPLAZA esta función en tu <script>
function crearFila(){
    const clone = templatePrenda.content.cloneNode(true);
    const prendaRow = clone.querySelector('.prenda-row');
    
    // Referencias a los campos
    const selectPrenda = prendaRow.querySelector('.select-prenda'); // El <select> oculto
    const inputNombre = prendaRow.querySelector('.prenda-nombre'); // El <input> visible
    const inputId = prendaRow.querySelector('.prenda-id');         // El <input hidden>
    
    const inputCantidad = prendaRow.querySelector('.input-cantidad');
    const inputPrecio = prendaRow.querySelector('.input-precio');
    const btnEliminar = prendaRow.querySelector('.btn-eliminar');

    // --- ¡NUEVA LÓGICA! ---
    // Cuando el <select> oculto cambie...
    selectPrenda.addEventListener('change', function(){
        if (this.selectedIndex > 0) {
            // 1. Pone el ID en el input oculto
            inputId.value = this.value;
            // 2. Pone el Texto en el input visible
            inputNombre.value = this.options[this.selectedIndex].text.trim();
        } else {
            inputId.value = '';
            inputNombre.value = '';
        }
        saveDraft(); // Guardamos el borrador
    });
    // --- FIN DE LA NUEVA LÓGICA ---

    inputCantidad.addEventListener('input', function(){
        calcularSubtotal(prendaRow);
        saveDraft();
    });
    
    inputPrecio.addEventListener('input', function() {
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
        alert('Esta prenda ya ha sido agregada a la compra.');
        return;
    }

    let fila = crearFila();
    const select = fila.querySelector('.select-prenda'); // El <select> oculto

    if (prendaId) {
        select.value = prendaId;
        
        // --- ¡LÍNEA AÑADIDA! ---
        // Disparamos 'change' para que se actualicen los campos visibles (nombre e ID)
        select.dispatchEvent(new Event('change', { bubbles: true }));
        // --- FIN DE LÍNEA AÑADIDA ---
        
        calcularSubtotal(fila);
    }
    saveDraft();
}

    // --- Event Handlers (Modal y Filtro) ---
    btnAgregarPrenda.addEventListener('click', function(){
        modalPrenda.show();
    });

    modalElement.addEventListener('click', function(e){
        const card = e.target.closest('.prenda-card-select');
        if (!card) return;
        const prendaId = card.dataset.id;
        
        // En compras, no hay validación de stock para agregar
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

    // --- Lógica de Guardado/Carga de Borrador ---
    function saveDraft(){
        const prendas = [];
        document.querySelectorAll('.prenda-row').forEach(row => {
            const prenda = row.querySelector('.select-prenda').value || '';
            const cantidad = row.querySelector('.input-cantidad').value || '';
            const precio = row.querySelector('.input-precio').value || ''; // Guardamos el precio editable
            if (prenda) prendas.push({ id: prenda, cantidad, precio });
        });

        const draft = {
            proveedor_id: proveedorSelect ? proveedorSelect.value : '', // <-- CAMBIO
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

        if (proveedorSelect && draft.proveedor_id) proveedorSelect.value = draft.proveedor_id; // <-- CAMBIO
        if (metodoSelect && draft.metodo_pago) metodoSelect.value = draft.metodo_pago;

        prendasContainer.innerHTML = '';
       if (Array.isArray(draft.prendas) && draft.prendas.length > 0) {
            draft.prendas.forEach(item => {
                if (!item.id) return;
                const fila = crearFila();
                const select = fila.querySelector('.select-prenda'); // El <select> oculto
                const inputCant = fila.querySelector('.input-cantidad');
                const inputPrecio = fila.querySelector('.input-precio'); 

                select.value = item.id;
                
                // --- ¡LÍNEA AÑADIDA! ---
                // Disparamos 'change' para que se actualicen los campos visibles
                select.dispatchEvent(new Event('change', { bubbles: true }));
                // --- FIN DE LÍNEA AÑADIDA ---
                
                if (item.cantidad) {
                    inputCant.value = item.cantidad;
                }
                if (item.precio) {
                    inputPrecio.value = item.precio; 
                }
            });
        }
        calcularTotal(); // Recalculamos todo al final
    }

    // Guardar en borrador en cualquier cambio del formulario
    ['change','input'].forEach(evt => {
        form.addEventListener(evt, function(e){
            if (form.contains(e.target)) saveDraft();
        }, { passive: true });
    });

    // --- Validación de Envío ---
    form.addEventListener('submit', function(e){
        const total = parseFloat(totalCompraInput.value) || 0; // <-- CAMBIO
        if (total <= 0) {
            e.preventDefault();
            alert('El total de la compra debe ser mayor a 0');
            return;
        }

        let valido = true;
        let algunaPrenda = false;
        document.querySelectorAll('.prenda-row').forEach(row => {
            const prenda = row.querySelector('.select-prenda').value;
            const cantidad = parseFloat(row.querySelector('.input-cantidad').value) || 0;
            const precio = parseFloat(row.querySelector('.input-precio').value) || 0; // <-- CAMBIO (validación)

            if (prenda) {
                algunaPrenda = true;
                // Validamos que cantidad Y precio sean mayores a 0
                if (!cantidad || cantidad <= 0 || !precio || precio <= 0) { // <-- CAMBIO (validación)
                    valido = false;
                }
            }
        });

        if (!algunaPrenda) {
            e.preventDefault();
            alert('Debe agregar al menos una prenda a la compra'); // <-- CAMBIO
            return;
        }

        if (!valido) {
            e.preventDefault();
            alert('Por favor, complete correctamente las cantidades y precios de las prendas'); // <-- CAMBIO
            return;
        }

        // Limpiar borrador al enviar
        try { localStorage.removeItem(STORAGE_KEY); } catch(e){}
        try { sessionStorage.removeItem(STORAGE_KEY); } catch(e){}
    });

    // --- Inicialización ---
    loadDraft();
    calcularTotal();
});
</script>

<?php 
// Asumiendo que el layout está en una ruta similar
// require_once __DIR__ . '/../layouts/footer.php'; 
?>