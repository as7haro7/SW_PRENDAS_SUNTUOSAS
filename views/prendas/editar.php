<div class="container-fluid">
    <h1 class="h3 mb-3"><?php echo $title; ?>: <?php echo htmlspecialchars($prenda['nombre']); ?></h1>

    <div class="row">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow-sm">
                <div class="card-header">
                    <h5 class="card-title mb-0">Datos de la Prenda</h5>
                </div>
                <div class="card-body">
                    
                    <form action="index.php?page=prendas&action=editar&id=<?php echo $prenda['id']; ?>" method="POST" enctype="multipart/form-data">
                        
                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre</label>
                            <input type="text" class="form-control" id="nombre" name="nombre" value="<?php echo htmlspecialchars($prenda['nombre']); ?>" required>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="tipo" class="form-label">Tipo</label>
                                <input type="text" class="form-control" id="tipo" name="tipo" value="<?php echo htmlspecialchars($prenda['tipo']); ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="talla" class="form-label">Talla</label>
                                <input type="text" class="form-control" id="talla" name="talla" value="<?php echo htmlspecialchars($prenda['talla']); ?>">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="color" class="form-label">Color</label>
                            <input type="text" class="form-control" id="color" name="color" value="<?php echo htmlspecialchars($prenda['color']); ?>">
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="precio" class="form-label">Precio (Bs.)</label>
                                <input type="number" class="form-control" id="precio" name="precio" step="0.01" min="0" value="<?php echo htmlspecialchars($prenda['precio']); ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="stock" class="form-label">Stock Actual</label>
                                <input type="number" class="form-control" id="stock" name="stock" min="0" value="<?php echo htmlspecialchars($prenda['stock']); ?>" required>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="foto" class="form-label">Cambiar Foto (Opcional)</label>
                            <input class="form-control" type="file" id="foto" name="foto" accept="image/png, image/jpeg, image/jpg">
                            <small class="form-text text-muted">Suba un archivo solo si desea reemplazar la imagen actual.</small>
                            
                            <?php if (!empty($prenda['foto'])): ?>
                                <div class="mt-2">
                                    <label class="form-label">Foto Actual:</label><br>
                                    <img src="<?php echo PRENDAS_IMG_URL . htmlspecialchars($prenda['foto']); ?>" 
                                         alt="Foto actual" class="img-fluid rounded" style="max-height: 100px;">
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <hr>
                        
                        <div class="d-flex justify-content-end">
                            <a href="index.php?page=prendas" class="btn btn-secondary me-2">Cancelar</a>
                            <button type="submit" class="btn btn-primary">Actualizar Prenda</button>
                        </div>
                    </form>
                    
                </div>
            </div>
        </div>
    </div>
</div>