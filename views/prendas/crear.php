<div class="container-fluid">
    <h1 class="h3 mb-3"><?php echo $title; ?></h1>

    <div class="row">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow-sm">
                <div class="card-header">
                    <h5 class="card-title mb-0">Datos de la Prenda</h5>
                </div>
                <div class="card-body">
                    
                    <form action="index.php?page=prendas&action=crear" method="POST" enctype="multipart/form-data">
                        
                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre</label>
                            <input type="text" class="form-control" id="nombre" name="nombre" required>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="tipo" class="form-label">Tipo</label>
                                <input type="text" class="form-control" id="tipo" name="tipo" placeholder="Ej: Blusa, Pantalón" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="talla" class="form-label">Talla</label>
                                <input type="text" class="form-control" id="talla" name="talla" placeholder="Ej: M, L, 38">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="color" class="form-label">Color</label>
                            <input type="text" class="form-control" id="color" name="color">
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="precio" class="form-label">Precio (Bs.)</label>
                                <input type="number" class="form-control" id="precio" name="precio" step="0.01" min="0" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="stock" class="form-label">Stock Inicial</label>
                                <input type="number" class="form-control" id="stock" name="stock" min="0" required>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="foto" class="form-label">Foto de la Prenda</label>
                            <input class="form-control" type="file" id="foto" name="foto" accept="image/png, image/jpeg, image/jpg">
                            <small class="form-text text-muted">Formatos permitidos: JPG, JPEG, PNG. Tamaño máx: 5MB.</small>
                        </div>
                        
                        <hr>
                        
                        <div class="d-flex justify-content-end">
                            <a href="index.php?page=prendas" class="btn btn-secondary me-2">Cancelar</a>
                            <button type="submit" class="btn btn-primary">Guardar Prenda</button>
                        </div>
                    </form>
                    
                </div>
            </div>
        </div>
    </div>
</div>