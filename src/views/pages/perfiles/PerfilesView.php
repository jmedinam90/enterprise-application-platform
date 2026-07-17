<style>
    #div-perfiles-search .table { margin: 0 auto; }
    #div-perfiles-search .td-number { width: 5%; text-align: center; }
    #div-perfiles-search .td-actions { width: 10%; text-align: center; }

    @media (max-width: 992px) {
        #div-perfiles-search .td-number { width: 10%; text-align: center; }
        #div-perfiles-search .td-actions { width: 20%; text-align: center; }
    }

    @media (max-width: 576px) {
        #div-perfiles-search .td-number { width: 10% !important; text-align: center; }
        #div-perfiles-search .td-actions { width: 40% !important; text-align: center; }
    }
</style>
<div class="card mb-4" id="div-perfiles-form">
    <div class="card-header" id="perfiles-title"><i class="fa-solid fa-plus me-2"></i>Agregar Perfil</div>

    <div class="card-body">
        <div class="uai-required-note mb-2"><span>*</span>Campos obligatorios </div>
        <input type="hidden" id="idPerfil">
        <div class="row g-4 justify-content-center">
            <div class="col-12">
                <div class="uai-section-title">
                    <span><i class="fa-solid fa-user me-2"></i>Datos del Perfil </span>
                </div>
            </div>

            <!-- Sistema -->
            <div class="col-12 col-md-6 col-lg-4 form-floating-uai">
                <select class="form-select" id="sistemas">
                    <option value="0" selected>Seleccione Sistema</option>
                </select>

                <label for="tipo-adscripcion" class="required">Sistemas</label>
                <i class="fa-solid fa-desktop form-icon"></i>
            </div>

            <!-- Perfil -->
            <div class="col-12 col-md-6 col-lg-4">
                <div class="form-floating-uai">
                    <input type="text" class="form-control text-uppercase" id="perfil" placeholder=" ">

                    <label for="perfil" id="lblPerfil" class="required">Perfil</label>
                    <i class="fa-solid fa-user-tag form-icon"></i>
                </div>
            </div>

            <!-- Descripción -->
            <div class="col-12 col-md-8">
                <div class="form-floating-uai textarea">
                    <textarea class="form-control" id="descripcion" placeholder=" "></textarea>

                    <label for="descripcion" id="lblDescripcion">Descripción del Perfil</label>
                    <i class="fa-solid fa-note-sticky form-icon"></i>
                </div>
            </div>

            <!-- Botones -->
            <div class="col-12 d-flex justify-content-center gap-2 flex-nowrap uai-actions">
                <button class="btn btn-danger" id="btn-perfil-clean">
                    <i class="fa-solid fa-eraser"></i><span>Limpiar</span>
                </button>

                <?php if (($VIEW_PERMISOS['C'] ?? 'N') === 'S') { ?>
                    <button class="btn btn-success" id="btn-perfil-save">
                        <i class="fa-solid fa-save"></i><span>Guardar</span>
                    </button>
                <?php } ?>

                <?php if (($VIEW_PERMISOS['R'] ?? 'N') === 'S') { ?>
                    <button class="btn btn-primary" id="btn-perfil-change">
                        <i class="fa-solid fa-magnifying-glass"></i><span>Consultar</span>
                    </button>
                <?php } ?>
            </div>
        </div>
    </div>
</div>
<div class="card mb-4 d-none" id="div-perfiles-search">
    <div class="card-header d-flex justify-content-between">
        <div>Consultar Perfiles</div>

        <button class="btn btn-primary" id="btn-perfil-return">
            <i class="fa-solid fa-arrow-rotate-left"></i><span>Regresar</span>
        </button>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-uai align-middle">
                <thead>
                    <tr class="text-center">
                        <th class="td-number">#</th>
                        <th>Perfil</th>
                        <th class="d-none d-md-table-cell">Descripción</th>
                        <th class="d-none d-md-table-cell">Sistema</th>
                        <th class="td-actions">Acciones</th>
                    </tr>
                </thead>

                <tbody id="tbody-perfiles"></tbody>
            </table>
        </div>
    </div>
</div>
<script src="../assets/js/pages/perfiles/perfiles.js"></script>
<script>
    var permisosView = <?= json_encode($VIEW_PERMISOS); ?>;

    $(function() {
        let perfiles = new Perfiles();
        perfiles.init();
    });
</script>