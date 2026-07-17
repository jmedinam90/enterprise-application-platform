<style>
    .table-menus-perfil .td-number { width: 5%; text-align: center !important; }
    .nombre_menu { width: 30%; }
    .table-menus-perfil .td-crud { width: 10%; text-align: center !important; vertical-align: middle !important; }
    .table-menus-perfil .td-crud .form-check {
        min-height: auto;
        padding-left: 0;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .table-menus-perfil .td-crud .form-check-input { margin-left: 0; margin-top: 0; }
    #sticky-header-container {
        position: fixed;
        top: calc(var(--navbar-height) - 24px);
        display: none;
        z-index: 1199;
        overflow: hidden;
    }
    #sticky-header-container table, #sticky-header-container .table-menus-perfil {
        min-width: 100%;
        margin-bottom: 0;
        background: transparent;
        box-shadow: none;
        border-radius: 12px;
    }
    body.theme-default #sticky-header-container th {
        background: linear-gradient(135deg, #071f45, #0b3b75) !important;
        color: #ffffff !important;
    }
    body.theme-blue #sticky-header-container th {
        background: var(--uai-blue-light) !important;
        color: var(--theme-text) !important;
    }
    body.theme-green #sticky-header-container th {
        background: var(--uai-green) !important;
        color: var(--theme-text) !important;
    }
</style>
<div class="card mb-4" id="div-permisos-add">
    <div class="card-header" id="permiso-perfil-title"><i class="fa-solid fa-plus me-2"></i>Agregar Permisos al Perfil</div>
    <div class="card-body">
        <div class="row g-4 justify-content-center">
            <div class="col-12">
                <div class="uai-section-title">
                    <span><i class="fa-solid fa-user me-2"></i>Busqueda del Perfil del Sistema</span>
                </div>
            </div>
            <!-- Sistemas -->
            <div class="col-12 col-md-6 col-lg-4 form-floating-uai">
                <select class="form-select" id="sistemas">
                    <option value="0" selected>Seleccione Sistema</option>
                </select>

                <label for="sistemas" class="required">Sistema</label>
                <i class="fa-solid fa-building form-icon"></i>
            </div>

            <!-- Perfiles -->
            <div class="col-12 col-md-6 col-lg-4">
                <div class="form-floating-uai">
                    <select class="form-select" id="perfiles">
                        <option value="0" selected>Seleccione Perfil</option>
                    </select>

                    <label for="perfiles" class="required">Perfiles</label>
                    <i class="fa-solid fa-building form-icon"></i>
                </div>
            </div>

            <div class="col-12">
                <div class="uai-section-title">
                    <span><i class="fa-solid fa-bars-staggered me-2"></i>Menus del Sistema</span>
                </div>
            </div>

            <div id="sticky-header-container">
                <table class="table table-uai align-middle table-menus-perfil">
                    <thead id="sticky-thead"></thead>
                </table>
            </div>

            <div class="table-responsive permisos-perfiles-table-wrap" id="permisos-perfiles-table-wrap">
                <table class="table table-uai align-middle table-menus-perfil" id="table-menus-perfil">
                    <thead id="thead-menus-perfil">
                        <tr>
                            <th class="td-number">#</th>
                            <th class="nombre_menu">Nombre Menú</th>
                            <th class="td-crud">Todo</th>
                            <th class="td-crud">Insertar</th>
                            <th class="td-crud">Consultar</th>
                            <th class="td-crud">Actualizar</th>
                            <th class="td-crud">Eliminar</th>
                            <th class="td-crud">Guardar</th>
                        </tr>
                    </thead>

                    <tbody id="tbody-menu-perfil"></tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<script src="../assets/js/pages/permisos/permisosperfiles.js"></script>
<script>
    var permisosView = <?= json_encode($VIEW_PERMISOS); ?>;

    $(function() {
        let permisosp = new Permisosperfiles();
        window.permisosp = permisosp;
        permisosp.init();
    });
</script>