<style>
    #tbl-users-search { width: 80%; margin: 0 auto; }
    #div-permisos-add .td-number { width: 5%; text-align: center; }
    .btn-select-user { cursor: pointer; transition: all .2s ease; }
    .btn-select-user:hover { background: linear-gradient(135deg, #0f766e, #14b8a6); color: #fff; }
    .btn-select-user.selected { background: linear-gradient(135deg, #071f45, #0b3b75); font-weight: 600; }
    .table-menus-user .td-crud { width: 10%; text-align: center !important; vertical-align: middle !important; }
    .table-menus-user .td-crud .form-check {
        min-height: auto;
        padding-left: 0;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .table-menus-user .td-crud .form-check-input { margin-left: 0; margin-top: 0; }
    #sticky-header-container {
        position: fixed;
        top: calc(var(--navbar-height) - 24px);
        display: none;
        z-index: 1199;
        overflow: hidden;
    }
    #sticky-header-container table, #sticky-header-container .table-menus-user {
        min-width: 100%;
        margin-bottom: 0;
        background: transparent;
        box-shadow: none;
        border-radius: 12px;
    }
    #sticky-header-container .td-crud { width: 10%; text-align: center !important; vertical-align: middle !important; }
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
    <div class="card-header" id="permiso-usuario-title"><i class="fa-solid fa-plus me-2"></i>Agregar Permisos al Usuario</div>
    <div class="card-body">
        <div class="row g-4 justify-content-center">
            <div class="col-12">
                <div class="uai-section-title">
                    <span><i class="fa-solid fa-user me-2"></i>Buscar Usuario</span>
                </div>
            </div>

            <!-- Nombre Completo -->
            <div class="col-12 col-md-6 col-lg-3">
                <div class="form-floating-uai">
                    <input type="text" class="form-control text-uppercase" id="nombre" placeholder=" ">
                    <label for="nombre">Nombre Completo</label>
                    <i class="fa-solid fa-user form-icon"></i>
                </div>
            </div>

            <!-- Clave del Servidor Publico -->
            <div class="col-12 col-md-6 col-lg-3">
                <div class="form-floating-uai">
                    <input type="text" class="form-control" id="cveServidorp" placeholder=" ">
                    <label for="cveServidorp">Clave Servidor Público</label>
                    <i class="fa-solid fa-id-card form-icon"></i>
                </div>
            </div>

            <!-- Usuario -->
            <div class="col-12 col-md-6 col-lg-3">
                <div class="form-floating-uai">
                    <input type="text" class="form-control" id="usuario" placeholder=" ">
                    <label for="usuario">Usuario</label>
                    <i class="fa-solid fa-user form-icon"></i>
                </div>
            </div>

            <div class="col-12 col-md-6 col-lg-3 form-floating-uai">
                <select class="form-select" id="adscripciones">
                    <option value="0" selected>Seleccione Adscripción</option>
                </select>

                <label for="adscripciones" class="required">Adscripción</label>
                <i class="fa-solid fa-building form-icon"></i>
            </div>

            <!-- Botones de busqueda -->
            <div class="col-12 d-flex justify-content-start justify-content-md-center gap-2 flex-nowrap uai-actions">
                <button class="btn btn-danger" id="btn-filter-user-clean">
                    <i class="fa-solid fa-eraser"></i>
                    <span>Limpiar</span>
                </button>

                <button class="btn btn-primary" id="btn-filter-user-search">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <span>Consultar</span>
                </button>
            </div>

            <div class="col-12" id="title-users-search">
                <div class="uai-section-title">
                    <span><i class="fa-solid fa-users me-2"></i>Resultados</span>
                </div>
            </div>

            <div class="table-responsive mb-4" id="div-tbl-users-search">
                <input type="hidden" id="idUsuario" value="">
                <table class="table table-uai align-middle table-menus-user" id="tbl-users-search">
                    <thead id="thead-users">
                        <tr>
                            <th class="td-number">#</th>
                            <th class="">Usuario</th>
                            <th class="">Nombre Completo</th>
                            <th class="">Cve Servidor P.</th>
                            <th class="">Adscripción</th>
                        </tr>
                    </thead>
                    <tbody id="tbody-users"></tbody>
                </table>
            </div>

            <!-- Sistemas -->
            <div class="col-12 col-md-6 col-lg-4 form-floating-uai" id="div-sistemas-search">
                <select class="form-select" id="sistemas">
                    <option value="0" selected>Seleccione Sistema</option>
                </select>

                <label for="sistemas" class="required">Sistema</label>
                <i class="fa-solid fa-building form-icon"></i>
            </div>

            <!-- Perfiles -->
            <div class="col-12 col-md-6 col-lg-4" id="div-perfiles-search">
                <div class="form-floating-uai">
                    <select class="form-select" id="perfiles">
                        <option value="0">Seleccione Perfil</option>
                    </select>

                    <label for="perfiles" class="required">Perfiles</label>
                    <i class="fa-solid fa-building form-icon"></i>
                </div>
            </div>

            <div class="col-12" id="title-menus-add">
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
                <table class="table table-uai align-middle table-menus-user" id="table-menus-user">
                    <thead id="thead-menus-user">
                        <tr>
                            <th class="td-number">#</th>
                            <th class="nombre_menu">Nombre Menú</th>
                            <th class="td-crud">Todo</th>
                            <th class="td-crud">Insertar</th>
                            <th class="td-crud">Consultar</th>
                            <th class="td-crud">Actualizar</th>
                            <th class="td-crud">Eliminar</th>
                            <th class="td-crud">Permitido</th>
                            <th class="td-crud">Guardar</th>
                        </tr>
                    </thead>
                    
                    <tbody id="tbody-menu-user"></tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<script src="../assets/js/pages/permisos/permisosusuarios.js"></script>
<script>
    var permisosView = <?= json_encode($VIEW_PERMISOS); ?>;
    
    $(function() {
        let permisosu = new Permisosusuarios();
        window.permisosu = permisosu;
        permisosu.init();
    });
</script>