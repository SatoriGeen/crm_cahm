<?php
require_once("../../config/conexion.php");

session_start();
if (!isset($_SESSION['rol'])) {
  echo '<script> window.location="../../index.php"; </script>';
  session_destroy();
  die();
} else if ((int)$_SESSION['estado'] !== 1) {
  echo '<script> window.location="../../index.php"; </script>';
  session_destroy();
  die();
} else if ((int)$_SESSION['rol'] !== 1) {
  echo '<script>alert("Sin permisos para esta vista."); window.location="../../index.php";</script>';
  die();
}

?>

<?php

include("../inc/links.php");
include("../inc/navbar.php");

?>
<script>
  document.addEventListener("DOMContentLoaded", () => {
    const milisegundos = 5 * 10000;
    setInterval(() => {
      fetch("../refresh.php");
    }, milisegundos);

  });
</script>

<br>

<section class="container p-5 ">

  <!-- opciones  usuarios -->

  <div class="d-flex flex-row">
    <div class="btn-group" role="group" aria-label="Basic example">
      <button type="button" class="btn btn-success" data-bs-toggle="offcanvas" href="#usuarios" role="button" aria-controls="offcanvasExample">Registrar Usuario</button>
    </div>
  </div> <br>

  <?php include("users_in.php"); ?>


  <!-- tabla  roles -->

  <div class="card text-center">
    <div class="card-header">
      USUARIOS
    </div>
    <div class="card-body">

      <div class="table-responsive">
<table id="roltable" class="table  table-bordered table-sm">
        <thead>
          <tr>
            <th>Acciones</th>
            <th>ID</th>
            <th>Estatus</th>
            <th>Rol</th>
            <th>Usuario</th>
            <th>Nombre</th>
            <th>Cuenta bancaria</th>
            <th>Salario</th>
            <th>Fecha</th>



          </tr>
        </thead>
        <tbody>
          <?php
          $user_q = mysqli_query($conexion, "SELECT * FROM vistausuario");

          while ($user = mysqli_fetch_assoc($user_q)) {

          ?>
            <tr>
              <td>

                <!-- boton actualizar -->
                <button class="btn btn-secondary" data-bs-toggle="offcanvas" role="button" aria-controls="offcanvasExample"
                  href="#del<?php echo $user['id_usuario']; ?>">
                  <span class="material-symbols-outlined">
                    update
                  </span>
                </button>

                <!-- boton eliminar -->
                <button class="btn btn-danger" data-bs-toggle="modal"
                  data-bs-target="#eliminar<?php echo $user['id_usuario']; ?>">
                  <span class="material-symbols-outlined">
                    delete_forever</span>
                </button>

                <!-- boton actualizar pasword -->
                <button class="btn btn-warning" data-bs-toggle="modal"
                  data-bs-target="#pass<?php echo $user['id_usuario']; ?>">
                  <span class="material-symbols-outlined">
                    key</span>
                </button>


                <?php include("users_up.php"); ?>

                <!-- modal de elimiar usuario -->
                <!-- Modal -->
                <div class="modal" tabindex="-1" id="eliminar<?php echo $user['id_usuario'] ?>">
                  <div class="modal-dialog modal-dialog-scrollable">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Desea eliminar este usuario?</h5>
                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                          <span aria-hidden="true">&times;</span>
                        </button>
                      </div>
                      <div class="modal-body">
                        si lo elimina no podra recuperar la información prueba
                      </div>
                      <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <a href="../../app/users/del_user.php?id=<?php echo $user['id_usuario']; ?>" class="link">
                          <button type="button" class="btn btn-danger">Eliminar</button> </a>
                      </div>
                    </div>
                  </div>
                </div>
                <!-- fin  modal de elimiar usuario -->


                <!-- modal de actualizar contraseña -->
                <!-- Modal -->
                <div class="modal" tabindex="-1" id="pass<?php echo $user['id_usuario'] ?>">
                  <div class="modal-dialog modal-dialog-scrollable">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Actualizar contraseña</h5>
                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                          <span aria-hidden="true">&times;</span>
                        </button>
                      </div>
                      <div class="modal-body">
                        <form action="../../app/users/pass_user.php?id=<?php echo $user['id_usuario']; ?>" method="post">

                          <div class="form-group">
                            <label class="form-label mt-4">Contraseña </label>
                            <input type="password" class="form-control" name="password" minlength="1" maxlength="30" placeholder="Ingresa la contraseña">
                          </div> <br>

                          <button type="submit" class="btn btn-warning" name="up">Actualizar</button>

                        </form>
                      </div>
                      <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>


                      </div>
                    </div>
                  </div>
                </div>
                <!-- fin  modal de actualizar contraseña-->



                <!-- modal de actualizar rol -->
                <!-- Modal -->
                <div class="modal" tabindex="-1" id="rol<?php echo $user['id_usuario'] ?>">
                  <div class="modal-dialog modal-dialog-scrollable">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Actualizar rol</h5>
                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                          <span aria-hidden="true">&times;</span>
                        </button>
                      </div>
                      <div class="modal-body">
                        <form action="../../app/users/rol_user.php?id=<?php echo $user['id_usuario']; ?>" method="post">


                          <!-- funcion para mostrar los roles desde la db -->
                          <div class="form-group">
                            <label class="form-label mt-4">Selecciona el rol</label>
                            <select class="form-select" id="inputGroupSelect01" name="rol">
                              <option selected>Selecciona...</option>
                              <?php
                              /* este while  recorre todos los datos existentes llamados por el metodo mysqli_query, sirve para 
            mostrar un  listado de opciones en este formulario */
                              $roles = mysqli_query($conexion, "SELECT * FROM ROLES");
                              while ($rol = mysqli_fetch_assoc($roles)) {
                              ?>

                                <option value="<?php echo $rol['id_rol']; ?>"><?php echo $rol['nom_rol']; ?></option>

                              <?php } ?>
                            </select>
                          </div>
                          <br>

                          <button type="submit" class="btn btn-warning" name="up">Actualizar</button>

                        </form>
                      </div>
                      <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>


                      </div>
                    </div>
                  </div>
                </div>
                <!-- fin  modal de actualizar rol -->



                <!-- modal de actualizar status -->
                <!-- Modal -->
                <div class="modal" tabindex="-1" id="status<?php echo $user['id_usuario'] ?>">
                  <div class="modal-dialog modal-dialog-scrollable">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Actualizar Status</h5>
                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                          <span aria-hidden="true">&times;</span>
                        </button>
                      </div>
                      <div class="modal-body">
                        <form action="../../app/users/status_user.php?id=<?php echo $user['id_usuario']; ?>" method="post">


                          <!-- funcion para mostrar los roles desde la db -->
                          <div class="form-group">
                            <label class="form-label mt-4">Selecciona el status</label>
                            <select class="form-select" id="inputGroupSelect01" name="status">
                              <option selected>Selecciona...</option>


                              <option value="1">Activo</option>
                              <option value="0">Inactivo</option>

                            </select>
                          </div>
                          <br>

                          <button type="submit" class="btn btn-warning" name="up">Actualizar</button>

                        </form>
                      </div>
                      <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>


                      </div>
                    </div>
                  </div>
                </div>
                <!-- fin  modal de actualizar status -->


              </td>

              <td><?php echo $user['id_usuario']; ?></td>
              <td><?php
                  //funcion para mostrar con nombre si la cuenta esta activa o  no 
                  if ($user['activo_u'] == 1) { ?> <span class="badge bg-success"
                    data-bs-toggle="modal"
                    data-bs-target="#status<?php echo $user['id_usuario']; ?>">Activo</span> <?php } else if ($user['activo_u'] == 0) { ?><span class="badge bg-danger"
                    data-bs-toggle="modal"
                    data-bs-target="#status<?php echo $user['id_usuario']; ?>">Inactivo</span><?php } ?>
              </td>
              <td><span class="badge bg-warning text-dark" data-bs-toggle="modal"
                  data-bs-target="#rol<?php echo $user['id_usuario']; ?>"> <?php echo $user['nom_rol']; ?> </span> </td>
              <td><?php echo $user['usuario']; ?></td>
              <td><?php echo $user['nom_u'] . $user['apellidop_u'] . $user['apellidom_u']; ?></td>
              <td><?php echo $user['cuenta_bancaria_u']; ?></td>
              <td><?php echo $user['salario_u']; ?></td>
              <td><?php echo $user['fecha_creacion_u']; ?></td>

            </tr>
          <?php  } ?>
        </tbody>
      </table>
</div>

      <script src="../../public/js/tables.js" onload="rolesTables()"></script>

    </div>
    <div class="card-footer text-muted">

    </div>
  </div>







  <!-- fin opciones  usuarios -->

</section>







<?php
include("../inc/scripts.php")
?>