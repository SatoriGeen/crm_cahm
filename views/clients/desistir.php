<!-- modal para realizar gestiones -->
<div class="offcanvas offcanvas-start" tabindex="-1" id="desistir" aria-labelledby="offcanvasExampleLabel">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="offcanvasExampleLabel">Desistimiento del proceso</h5>
        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        
          <form action="../../app/clients/desist.php?id=<?php echo $id; ?>" method="POST">
        

          <div class="col mb-3">
            <label  class="form-label mt-4">Causa</label>
            <input type="texto" class="form-control" name="CAUSA_DES" placeholder="ingresa la causa del desistimiento">
          </div>
            
          <div>
            <br><br><br><br>
            <input type="submit" value="Guardar" class="btn btn-success">
          </div>

        </form>
    </div>
</div>