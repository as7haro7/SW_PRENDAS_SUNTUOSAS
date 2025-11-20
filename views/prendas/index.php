<div class="container-fluid">
    <h1 class="h3 mb-3"><?php echo $title; ?></h1>

    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Listado de Prendas</h5>
                    <a href="index.php?page=prendas&action=crear" class="btn btn-primary btn-sm">
                        <i class="bi bi-plus-lg"></i> Nueva Prenda
                    </a>
                </div>
                <div class="card-body">
                    
                    <?php if (Session::get('success')): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <?php echo Session::get('success'); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        <?php Session::remove('success'); ?>
                    <?php endif; ?>
                    <?php if (Session::get('error')): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?php echo Session::get('error'); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        <?php Session::remove('error'); ?>
                    <?php endif; ?>

                    <div class="row">
                        <?php if (!empty($prendas)): ?>
                            <?php foreach ($prendas as $prenda): ?>
                                
                                <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                                    <div class="card h-100 shadow-sm card-clickable" 
                                         style="cursor: pointer;"
                                         data-bs-toggle="modal" 
                                         data-bs-target="#detalleModal"
                                         
                                         data-nombre="<?php echo htmlspecialchars($prenda['nombre']); ?>"
                                         data-foto="<?php echo !empty($prenda['foto']) ? (PRENDAS_IMG_URL . htmlspecialchars($prenda['foto'])) : ''; ?>"
                                         data-tipo="<?php echo htmlspecialchars($prenda['tipo']); ?>"
                                         data-talla="<?php echo htmlspecialchars($prenda['talla']); ?>"
                                         data-color="<?php echo htmlspecialchars($prenda['color']); ?>"
                                         data-precio="<?php echo number_format($prenda['precio'], 2); ?>"
                                         data-stock="<?php echo $prenda['stock']; ?>"
                                         data-stock-class="<?php echo ($prenda['stock'] <= 5) ? 'bg-danger' : 'bg-success'; ?>"
                                         data-edit-url="index.php?page=prendas&action=editar&id=<?php echo $prenda['id']; ?>"
                                         data-delete-url="index.php?page=prendas&action=eliminar&id=<?php echo $prenda['id']; ?>"
                                    >
                                        
                                        <?php if (!empty($prenda['foto'])): ?>
                                            <img src="<?php echo PRENDAS_IMG_URL . htmlspecialchars($prenda['foto']); ?>" 
                                                 class="card-img-top" 
                                                 alt="<?php echo htmlspecialchars($prenda['nombre']); ?>"
                                                 style="height: 250px; object-fit: cover;">
                                        <?php else: ?>
                                            <div class="card-img-top d-flex align-items-center justify-content-center bg-light" style="height: 250px;">
                                                <span class="text-muted">Sin foto</span>
                                            </div>
                                        <?php endif; ?>
                                        
                                        <div class="card-body d-flex flex-column">
                                            <h5 class="card-title"><?php echo htmlspecialchars($prenda['nombre']); ?></h5>
                                            <p class="card-text mb-1">
                                                <strong>Tipo:</strong> <?php echo htmlspecialchars($prenda['tipo']); ?><br>
                                                <strong>Talla:</strong> <?php echo htmlspecialchars($prenda['talla']); ?><br>
                                                <strong>Color:</strong> <?php echo htmlspecialchars($prenda['color']); ?>
                                            </p>
                                            
                                            <h6 class="card-subtitle my-2 text-danger">
                                                <strong><?php echo number_format($prenda['precio'], 2); ?> Bs.</strong>
                                            </h6>
                                            
                                            <div class="mt-auto">
                                                <p class="mb-2">
                                                    <strong>Stock:</strong> 
                                                    <span class="badge <?php echo ($prenda['stock'] <= 5) ? 'bg-danger' : 'bg-success'; ?>">
                                                        <?php echo $prenda['stock']; ?>
                                                    </span>
                                                </p>

                                                <div>
                                                    <a href="index.php?page=prendas&action=editar&id=<?php echo $prenda['id']; ?>" class="btn btn-warning btn-sm" title="Editar" onclick="event.stopPropagation();">
                                                        <i class="bi bi-pencil-fill"></i>
                                                    </a>
                                                    <form action="index.php?page=prendas&action=eliminar&id=<?php echo $prenda['id']; ?>" method="POST" class="d-inline" onsubmit="return confirm('¿Está seguro de que desea eliminar esta prenda?');" onclick="event.stopPropagation();">
                                                        <button type="submit" class="btn btn-danger btn-sm" title="Eliminar">
                                                            <i class="bi bi-trash-fill"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>

                                        </div> </div> </div> <?php endforeach; ?>
                        <?php else: ?>
                            <div class="col-12">
                                <p class="text-center">No hay prendas registradas.</p>
                            </div>
                        <?php endif; ?>
                  <div class="modal fade" id="detalleModal" tabindex="-1" aria-labelledby="detalleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered"> <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="detalleModalLabel">Detalle de la Prenda</h5> <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            

            
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6 mb-3 mb-md-0"> <div class="border rounded p-2 bg-light d-flex align-items-center justify-content-center" style="min-height: 350px;">
                            <img id="detalleModalFoto" src="" class="img-fluid rounded" alt="Foto de la prenda" style="max-height: 350px; object-fit: contain; width: 100%; display: none;">
                            <div id="fotoPlaceholder" class="text-muted text-center" style="font-size: 1.2em; display: none;">
                                <i class="bi bi-image d-block mb-2" style="font-size: 3em;"></i>
                                Sin foto disponible
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <h2 class="text-danger mb-3" id="detalleModalPrecio"></h2> <div class="mb-3">
                            <h6 class="text-muted mb-1">Stock disponible:</h6>
                            <span class="badge fs-5" id="detalleModalStock"></span> </div>

                        <hr> <div id="detalleModalDescripcion" class="mt-3">
                            <p class="mb-1"><strong>Tipo:</strong> <span id="modalPrendaTipo"></span></p>
                            <p class="mb-1"><strong>Talla:</strong> <span id="modalPrendaTalla"></span></p>
                            <p class="mb-1"><strong>Color:</strong> <span id="modalPrendaColor"></span></p>
                        </div>
                        
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-lg"></i> Cerrar
                </button>
                
                <a id="detalleModalEditarBtn" href="#" class="btn btn-warning" title="Editar">
                    <i class="bi bi-pencil-fill"></i> Editar
                </a>
                <form id="detalleModalEliminarForm" action="#" method="POST" class="d-inline" onsubmit="return confirm('¿Está seguro de que desea eliminar esta prenda?');">
                    <button type="submit" class="btn btn-danger" title="Eliminar">
                        <i class="bi bi-trash-fill"></i> Eliminar
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
                    </div> </div> </div> </div> </div> <script>
document.addEventListener("DOMContentLoaded", function() {
    
    var detalleModal = document.getElementById('detalleModal');
    
    // Escucha el evento 'show.bs.modal'
    detalleModal.addEventListener('show.bs.modal', function (event) {
        
        var card = event.relatedTarget; // La tarjeta que disparó el modal
        
        // Obtenemos todos los datos desde los atributos 'data-*'
        var nombre = card.getAttribute('data-nombre');
        var fotoUrl = card.getAttribute('data-foto');
        var tipo = card.getAttribute('data-tipo');
        var talla = card.getAttribute('data-talla');
        var color = card.getAttribute('data-color');
        var precio = card.getAttribute('data-precio');
        var stock = card.getAttribute('data-stock');
        var stockClass = card.getAttribute('data-stock-class');
        var editUrl = card.getAttribute('data-edit-url');
        var deleteUrl = card.getAttribute('data-delete-url');

        // Seleccionamos los elementos DENTRO del modal
        var modalTitle = detalleModal.querySelector('.modal-title');
        var modalFoto = detalleModal.querySelector('#detalleModalFoto');
        var modalFotoPlaceholder = detalleModal.querySelector('#fotoPlaceholder');
        var modalPrecio = detalleModal.querySelector('#detalleModalPrecio');
        var modalStock = detalleModal.querySelector('#detalleModalStock');
        var modalDescripcion = detalleModal.querySelector('#detalleModalDescripcion');
        var modalEditBtn = detalleModal.querySelector('#detalleModalEditarBtn');
        var modalDeleteForm = detalleModal.querySelector('#detalleModalEliminarForm');

        // Rellenamos el modal con los datos
        modalTitle.textContent = nombre;
        modalPrecio.textContent = precio + " Bs.";
        
        modalStock.textContent = stock;
        modalStock.className = 'badge ' + stockClass;
        
        modalDescripcion.innerHTML = '<strong>Tipo:</strong> ' + tipo + '<br>' +
                                    '<strong>Talla:</strong> ' + talla + '<br>' +
                                    '<strong>Color:</strong> ' + color;
        
        modalEditBtn.setAttribute('href', editUrl);
        modalDeleteForm.setAttribute('action', deleteUrl);
        
        if (fotoUrl) {
            modalFoto.setAttribute('src', fotoUrl);
            modalFoto.style.display = 'block';
            modalFotoPlaceholder.style.display = 'none';
        } else {
            modalFoto.style.display = 'none';
            modalFotoPlaceholder.style.display = 'flex';
        }
    });
});
</script>