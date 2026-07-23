<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Usuarios</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow">
                <div class="card-header text-center">
                    <h3>Registro de Usuario</h3>
                </div>

                <div class="card-body">
                    <!-- mostrar flashdata -->
                    <?php if ($this->session->flashdata('error')){?>
                        <div class="alert alert-danger">
                            <?php echo $this->session->flashdata('error'); ?>
                        </div>
                    <?php } ?>
                    <form id="formRegistro" method="post" action="<?php echo base_url(); ?>usuarios/registrar_usuario">

                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre</label>
                            <input
                                type="text"
                                class="form-control"
                                id="nombre"
                                name="nombre"
                                placeholder="Ingresa tu nombre"
                                required>
                        </div>

                        <div class="mb-3">
                            <label for="correo" class="form-label">Correo electrónico</label>
                            <input
                                type="email"
                                class="form-control"
                                id="correo"
                                name="correo"
                                placeholder="ejemplo@correo.com"
                                required>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            Registrarse
                        </button>

                    </form>

                    <div id="mensaje" class="mt-3"></div>

                </div>
            </div>

        </div>
    </div>
</div>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

<script>
$(document).ready(function () {

    $("#formRegistro").on("submit", function (e) {

        let nombre = $("#nombre").val().trim();
        let correo = $("#correo").val().trim();

        if (nombre === "" || correo === "") {
            $("#mensaje").html(`
                <div class="alert alert-danger">
                    Todos los campos son obligatorios.
                </div>
            `);
            return false;
        }
    });

});
</script>

</body>
</html>
