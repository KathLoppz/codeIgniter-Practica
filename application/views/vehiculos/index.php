<!DOCTYPE html>
<html lang="en">
<head>  
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <title>Vehiculos</title>
</head>
<style>
    body {
        background-color: #f0f4f8;
        font-family: 'Segoe UI', sans-serif;
    }
    .navbar-custom {
        background-color: #1a3c5e;
    }
</style>
<body>
    <nav class="navbar navbar-dark navbar-custom px-4 py-3">
        <span class="navbar-brand fw-bold text-center">
            <h2 class="fw-bold">Lista de Vehículos</h2>
        </span>
    </nav>
    <div class="d-flex justify-content-between align-items-center px-3 my-3">
        <button class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#crearModal">
            + Nuevo Vehículo
        </button>
    </div>
    <div class="table-responsive mx-auto p-2" style="max-width:800px;">
        <table class="table table-striped table-hover align-middle border">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Marca</th>
                    <th>Modelo</th>
                    <th>Placa</th>
                    <th>Año Fabricación</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($vehiculos as $p): ?>
                <tr>
                    <td><?= $p['id'] ?></td>
                    <td><?= $p['marca'] ?></td>
                    <td><?= $p['modelo'] ?></td>
                    <td><?= $p['placa'] ?></td>
                    <td><?= $p['anio_fabricacion'] ?></td>
                    <td>
                        <button 
                            class="btn btn-outline-dark"
                            data-bs-toggle="modal"
                            data-bs-target="#editarModal<?= $p['id'] ?>">
                            EDITAR
                        </button>
                        <a href="#"
                        onclick="confirmarEliminar(<?= $p['id'] ?>)"
                        class="btn btn-outline-danger">
                            ELIMINAR
                        </a>
                    </td>
                </tr>
                
                <div class="modal fade" id="editarModal<?= $p['id'] ?>" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <form action="<?= site_url('vehiculos/actualizar/'.$p['id']) ?>" method="post">
                                <div class="modal-header">
                                    <h5 class="modal-title">Editar Vehículo</h5>
                                    <button type="button"
                                            class="btn-close"
                                            data-bs-dismiss="modal">
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label">Marca</label>
                                        <input type="text"
                                            name="marca"
                                            class="form-control"
                                            value="<?= $p['marca'] ?>"
                                            required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Modelo</label>
                                        <input type="text"
                                            name="modelo"
                                            class="form-control"
                                            value="<?= $p['modelo'] ?>"
                                            required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Placa</label>
                                        <input type="text"
                                            name="placa"
                                            class="form-control"
                                            value="<?= $p['placa'] ?>"
                                            required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Año Fabricación</label>
                                        <input type="number"
                                            name="anio_fabricacion"
                                            class="form-control"
                                            value="<?= $p['anio_fabricacion'] ?>"
                                            required>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                    <button type="submit" class="btn btn-dark">Guardar cambios</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
   
    <div class="modal fade" id="crearModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="<?= site_url('vehiculos/guardar') ?>" method="post">
                    <div class="modal-header">
                        <h5 class="modal-title">Nuevo Vehículo</h5>
                        <button type="button" class="btn-close"data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Marca</label>
                            <input type="text" name="marca" class="form-control"required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Modelo</label>
                            <input type="text" name="modelo" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Placa</label>
                            <input type="text" name="placa" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Año Fabricación</label>
                            <input type="number" name="anio_fabricacion" class="form-control" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-dark">Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script>
    function confirmarEliminar(id){
        Swal.fire({
            title: '¿Estás seguro?',
            text: "No podrás recuperar este vehículo",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#212529',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed){
                window.location.href =
                "<?= site_url('vehiculos/eliminar/') ?>" + id;
            }
        });
    }
    </script>

</body>
</html>