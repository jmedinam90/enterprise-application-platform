<style>
    #div-adscripciones-search .table { width: 90%; margin: 0 auto; }
    @media (max-width: 992px) { #div-adscripciones-search .table { width: 100%; } }
    @media (max-width: 576px) { #div-adscripciones-search .table { width: 100%; } }
</style>
<div class="card mb-4" id="div-adscripciones-form">
    <div class="card-header" id="user-title"><i class="fa-solid fa-plus me-2"></i>Agregar Adscripción</div>
    <div class="card-body">
        <div class="uai-required-note mb-2"><span>*</span>Campos obligatorios </div>
        <input type="hidden" id="idAdscripcion">
        <div class="row g-4 justify-content-center">
            <div class="col-12">
                <div class="uai-section-title">
                    <span><i class="fa-solid fa-user me-2"></i>Tipo de Adscipción </span>
                </div>
            </div>

            <!-- Tipo Adcripción -->
            <div class="col-12 col-md-6 col-lg-4 mx-auto form-floating-uai">
                <select class="form-select" id="tipo-adscripcion">
                    <option selected>Seleccione Tipo Adscripción</option>
                </select>

                <label for="tipo-adscripcion" class="required">Tipo de Adscripción</label>
                <i class="fa-solid fa-sitemap form-icon"></i>
            </div>

            <div class="col-12 d-none" id="div-lbl-info">
                <div class="uai-section-title">
                    <span><i class="fa-solid fa-user me-2"></i>Datos de la Adscipción</span>
                </div>
            </div>

            <!-- Select Adscripciones Padre -->
            <div class="col-12 col-md-6 col-lg-4 form-floating-uai d-none" id="div-select-adscripcion">
                <select class="form-select" id="adscripciones">
                    <option value="0" selected>Seleccione Adcripción Padre</option>
                </select>

                <label for="adscripciones" class="required">Tipo de Adscripción</label>
                <i class="fa-solid fa-sitemap form-icon"></i>
            </div>

            <!-- Adscripción -->
            <div class="col-12 col-md-6 col-lg-4 d-none" id="div-adscripcion">
                <div class="form-floating-uai">
                    <input type="text" class="form-control text-uppercase" id="adscripcion" placeholder=" ">

                    <label for="adscripcion" id="lblAdscripcion" class="required">Adscripción</label>
                    <i class="fa-solid fa-building form-icon"></i>
                </div>
            </div>

            <!-- Nomenclatura -->
            <div class="col-12 col-md-6 col-lg-4 d-none" id="div-nomenclatura">
                <div class="form-floating-uai">
                    <input type="text" class="form-control text-uppercase" id="nomenclatura" placeholder=" ">
                    <label for="nomenclatura" id="lblNomenclatura" class="required">Nomenclatura de Adscripción</label>
                    <i class="fa-solid fa-signature form-icon"></i>
                </div>
            </div>

            <!-- Botones -->
            <div class="col-12 d-flex justify-content-center gap-2 flex-nowrap uai-actions">
                <button class="btn btn-danger" id="btn-ads-clean">
                    <i class="fa-solid fa-trash"></i><span>Limpiar</span>
                </button>

                <?php if (($VIEW_PERMISOS['C'] ?? 'N') === 'S') { ?>
                    <button class="btn btn-success" id="btn-ads-save">
                        <i class="fa-solid fa-save"></i><span>Guardar</span>
                    </button>
                <?php } ?>

                <?php if (($VIEW_PERMISOS['R'] ?? 'N') === 'S') { ?>
                    <button class="btn btn-primary" id="btn-ads-change">
                        <i class="fa-solid fa-magnifying-glass"></i><span>Consultar</span>
                    </button>
                <?php } ?>
            </div>
        </div>
    </div>
</div>

<div class="card mb-4 d-none" id="div-adscripciones-search">
    <div class="card-header d-flex justify-content-between">
        <div>Consultar Adscripciones</div>

        <button class="btn btn-primary" id="btn-ads-return">
            <i class="fa-solid fa-arrow-rotate-left"></i><span>Regresar</span>
        </button>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-uai align-middle">
                <thead>
                    <tr class="text-center">
                        <th>#</th>
                        <th>Adscripción</th>
                        <th class="d-none d-md-table-cell">Tipo Adscripción</th>
                        <th class="d-none d-md-table-cell">Adscripción Superior</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody id="tbody-ads"></tbody>
            </table>
        </div>
    </div>
</div>
<script src="../assets/js/pages/adscripciones/adscripciones.js"></script>
<script>
    var permisosView = <?= json_encode($VIEW_PERMISOS); ?>;

    $(function() {
        let adscripcion = new Adscripciones();
        window.adscripcion = adscripcion;
        adscripcion.init();
    });
</script>