<style>
    .table-menus .td-number { width: 5%; text-align: center; }
    .table-menus .td-title { width: 20%; }
    .table-menus .td-view { width: 25%; }
    .table-menus .td-rute { width: 35%; }
    .table-menus .td-actions { width: 10%; text-align: center; }

    @media (max-width: 992px) {
        .table-menus .td-number { width: 10%; text-align: center; }
        .table-menus .td-title { width: 20%; }
        .table-menus .td-view { width: 20%; }
        .table-menus .td-rute { width: 30%; }
        .table-menus .td-actions { width: 20%; text-align: center; }
    }

    @media (max-width: 576px) {
        .table-menus .td-number { width: 10%; text-align: center; }
        .table-menus th.td-title { width: 70%; text-align: center; }
        .table-menus .td-title { width: 70%; }
        .table-menus .td-actions { width: 20%; text-align: center; }
    }
</style>
<div class="card mb-4" id="div-menus-add">
    <input type="hidden" id="idMenu" value="">
    <div class="card-header" id="menu-title"><i class="fa-solid fa-plus me-2"></i>Agregar Menu</div>
    <div class="card-body">
        <div class="uai-required-note"><span>*</span>Campos obligatorios</div>
        <div class="row g-4">
            <div class="col-12">
                <div class="uai-section-title">
                    <span><i class="fa-solid fa-diagram-project me-2"></i></i>Sistema y Colocación</span>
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

            <!-- Orden / Nivel -->
            <div class="col-12 col-md-6 col-lg-4 form-floating-uai">
                <select class="form-select" id="orden">
                    <option value="" selected>Seleccione Nivel</option>
                    <option value="0">Menú Principal</option>
                    <option value="1">Submenú / opción menú</option>
                    <option value="2">Opción menú</option>
                </select>

                <label for="orden" class="required">Nivel</label>
                <i class="fa-solid fa-building form-icon"></i>
            </div>

            <!-- Menu Padre -->
            <div class="col-12 col-md-6 col-lg-4 form-floating-uai" id="div-menu-padre">
                <select class="form-select" id="menu-padre">
                    <option value="0" selected>Seleccione Menu Padre</option>
                </select>

                <label for="menu-padre" class="required">Menu Padre</label>
                <i class="fa-solid fa-folder-tree form-icon"></i>
            </div>

            <div class="col-12">
                <div class="uai-section-title">
                    <span><i class="fa-solid fa-bars me-2"></i>Datos del Menu</span>
                </div>
            </div>

            <!-- Titulo/Nombre Menu -->
            <div class="col-12 col-md-6 col-lg-4">
                <div class="form-floating-uai">
                    <input type="text" class="form-control" id="titulo" placeholder=" ">
                    <label for="titulo" class="required">Título</label>
                    <i class="fa-solid fa-bars form-icon"></i>
                </div>
            </div>

            <!-- Vista Menu -->
            <div class="col-12 col-md-6 col-lg-4">
                <div class="form-floating-uai">
                    <input type="text" class="form-control" id="vista" placeholder=" ">
                    <label for="vista" id="lblView" class="required">Vista</label>
                    <i class="fa-solid fa-code form-icon"></i>
                </div>
            </div>

            <!-- Ruta Menu -->
            <div class="col-12 col-md-6 col-lg-4">
                <div class="form-floating-uai">
                    <input type="text" class="form-control" id="ruta" placeholder=" ">
                    <label for="ruta" id="lblRute" class="required">Ruta</label>
                    <i class="fa-solid fa-route form-icon"></i>
                </div>
            </div>

            <!-- Icono Menu -->
            <div class="col-12 col-md-6 col-lg-4">
                <div class="form-floating-uai">
                    <input type="text" class="form-control" id="icono" placeholder=" ">
                    <label for="icono" class="required">Icono</label>
                    <i class="fa-solid fa-icons form-icon"></i>
                </div>
            </div>

            <!-- Botones -->
            <div class="col-12 d-flex justify-content-center gap-2 flex-nowrap uai-actions">
                <button class="btn btn-danger" id="btn-menu-clean">
                    <i class="fa-solid fa-eraser"></i>
                    <span>Limpiar</span>
                </button>

                <?php if (($VIEW_PERMISOS['D'] ?? 'N') === 'S') { ?>
                    <button class="btn btn-danger" id="btn-menu-delete">
                        <i class="fa-solid fa-trash"></i>
                        <span>Eliminar</span>
                    </button>
                <?php } ?>

                <?php if (($VIEW_PERMISOS['C'] ?? 'N') === 'S') { ?>
                    <button class="btn btn-success" id="btn-menu-save">
                        <i class="fa-solid fa-save"></i>
                        <span>Guardar</span>
                    </button>
                <?php } ?>

                <?php if (($VIEW_PERMISOS['R'] ?? 'N') === 'S') { ?>
                    <button class="btn btn-primary" id="btn-menu-change">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <span>Consultar</span>
                    </button>
                <?php } ?>
            </div>
        </div>
    </div>
</div>

<div class="card mb-4" id="div-menus-search">
    <div class="card-header d-flex justify-content-between">
        <div>Consultar Menu</div>

        <button class="btn btn-primary" id="btn-menu-return">
            <i class="fa-solid fa-arrow-rotate-left"></i><span>Regresar</span>
        </button>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-12 mb-3">
                <div class="row g-4">
                    <div class="col-12 mb-3">
                        <div class="uai-section-title">
                            <span><i class="fa-solid fa-user me-2"></i>Filtros de Busqueda </span>
                        </div>
                    </div>

                    <!-- Sistemas Consultas-->
                    <div class="col-12 col-md-6 col-lg-4 form-floating-uai">
                        <select class="form-select" id="sistemas-search">
                            <option value="0" selected>Seleccione Sistema</option>
                        </select>

                        <label for="sistemas-search" class="required">Sistema</label>
                        <i class="fa-solid fa-building form-icon"></i>
                    </div>

                    <!-- Orden / Nivel Consulta -->
                    <div class="col-12 col-md-6 col-lg-4 form-floating-uai">
                        <select class="form-select" id="orden-search">
                            <option value="" selected>Todo</option>
                            <option value="0">Menú Principal</option>
                            <option value="1">Submenú / opción menú</option>
                            <option value="2">Opción menú</option>
                        </select>

                        <label for="orden-search" class="required">Nivel</label>
                        <i class="fa-solid fa-building form-icon"></i>
                    </div>

                    <!-- Botones de busqueda -->
                    <div class="col-12 col-lg-4 d-flex justify-content-end justify-content-md-center justify-content-lg-start gap-2 flex-nowrap uai-actions">
                        <button class="btn btn-primary" id="btn-filter-menu-search">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <span>Consultar</span>
                        </button>
                        <button class="btn btn-danger" id="btn-filter-menu-clean">
                            <i class="fa-solid fa-eraser"></i>
                            <span>Limpiar Consulta</span>
                        </button>
                    </div>

                    <div class="col-12">
                        <div class="row align-items-center mb-3" id="menu-pagination-header">
                            <div class="col-12 col-md-4 text-center text-md-start mb-2 mb-md-0">
                                <div class="uai-pagination-info-box">
                                    <span class="uai-pagination-info-label">
                                        Mostrando <strong id="pagination-start">0</strong>
                                        a <strong id="pagination-end">0</strong>
                                        de <strong id="pagination-total">0</strong>
                                        registros
                                    </span>
                                </div>
                            </div>

                            <div class="col-12 col-md-4 text-center mb-2 mb-md-0">
                                <div class="uai-pagination-limit-box">
                                    <label for="pagination-limit">Registros por página</label>

                                    <select id="pagination-limit">
                                        <option value="10" selected>10</option>
                                        <option value="15">15</option>
                                        <option value="25">25</option>
                                        <option value="50">50</option>
                                        <option value="100">100</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-12 col-md-4"></div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-uai align-middle table-menus">
                                <thead>
                                    <tr>
                                        <th class="td-number">#</th>
                                        <th class="td-title">Titulo</th>
                                        <th class="d-none d-md-table-cell">Vista</th>
                                        <th class="d-none d-md-table-cell">Ruta</th>
                                        <th>Tipo Menu</th>
                                        <th class="td-actions">Acciones</th>
                                    </tr>
                                </thead>
                                
                                <tbody id="tbody-menus"></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="../assets/js/pages/menus/menus.js"></script>
<script>
    var permisosView = <?= json_encode($VIEW_PERMISOS); ?>;

    $(function() {
        let menu = new Menus();
        window.menu = menu;
        menu.init();
    });
</script>