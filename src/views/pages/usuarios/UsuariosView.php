<style>
    .is-valid { border-color: #22c55e !important; }
    .is-invalid { border-color: rgba(255, 255, 255, 0.28) !important; }

    /* ===== TABLA PERFILES ASIGNADOS ===== */
    #div-user-add .table { width: 55%; margin: 0 auto; }
    .table-user-profiles .td-perfil { width: 60%; text-align: left; }
    .table-user-profiles .td-perfil { width: 30%; text-align: center; }
    .table-user-profiles .td-delete { width: 10%; text-align: center; }

    /* ===== TABLA USUARIOS ===== */
    #div-users-search .card-body { width: 80%; margin: 0 auto; }
    .table-users .td-number { width: 5%; text-align: center; }
    .table-users .td-user { width: 10%; text-align: center; }
    .table-users .td-name { width: 30%; }
    .table-users .td-ads { width: 30%; }
    .table-users .td-actions { width: 10%; text-align: center; }
    #btn-add-perfil { min-width: 150px; }

    @media (max-width: 992px) {
        #div-users-search .card-body { width: 100%; margin: 0 auto; }

        /* ===== TABLA USUARIOS ===== */
        #div-users-search .table { width: 100%; margin: 0 auto; }
        .table-users .td-number { width: 10%; text-align: center; }
        .table-users .td-user { width: 10%; text-align: center; }
        .table-users .td-name { width: 30%; }
        .table-users .td-ads { width: 30%; }
        .table-users .td-actions { width: 20%; text-align: center; }
    }

    @media (max-width: 576px) {
        .table-user-profiles { width: 100%; }
        .div-btn-perfil { justify-content: end; }

        /* ===== TABLA USUARIOS ===== */
        .table-users .td-number { width: 10% !important; text-align: center; }
        .table-users .td-name { width: 60% !important; }
        .table-users .td-actions { width: 20% !important; text-align: center; }
    }
</style>
<div class="card mb-4" id="div-user-add">
    <input type="hidden" id="idUsuario" value="">
    <div class="card-header" id="user-title"><i class="fa-solid fa-user-plus me-2"></i>Agregar Usuario</div>
    <div class="card-body">
        <div class="uai-required-note"><span>*</span>Campos obligatorios</div>

        <div class="row g-4">
            <div class="col-12">
                <div class="uai-section-title">
                    <span><i class="fa-solid fa-user me-2"></i>Datos Personales</span>
                </div>
            </div>

            <!-- Nombre Completo -->
            <div class="col-12 col-md-6 col-lg-4">
                <div class="form-floating-uai">
                    <input type="text" class="form-control text-uppercase" id="nombre" placeholder=" ">
                    <label for="nombre" class="required">Nombre (s)</label>
                    <i class="fa-solid fa-user form-icon"></i>
                </div>
            </div>

            <div class="col-12 col-md-6 col-lg-4">
                <div class="form-floating-uai">
                    <input type="text" class="form-control text-uppercase" id="paterno" placeholder=" ">
                    <label for="paterno" class="required">Apellido Paterno</label>
                    <i class="fa-solid fa-user form-icon"></i>
                </div>
            </div>

            <div class="col-12 col-md-6 col-lg-4">
                <div class="form-floating-uai">
                    <input type="text" class="form-control text-uppercase" id="materno" placeholder=" ">
                    <label for="materno" class="required">Apellido Materno</label>
                    <i class="fa-solid fa-user form-icon"></i>
                </div>
            </div>

            <!-- Sexo -->
            <div class="col-12 col-md-6 col-lg-4">
                <div class="uai-radio-field">
                    <span class="uai-radio-label required">Sexo</span>
                    <div class="uai-radio-options">
                        <input type="radio" class="btn-check" name="sexo" id="sexoH" value="H">
                        <label class="uai-radio-option" for="sexoH">
                            <i class="fa-solid fa-mars"></i>
                            <span class="uai-radio-option-text">Hombre</span>
                        </label>

                        <input type="radio" class="btn-check" name="sexo" id="sexoM" value="M">
                        <label class="uai-radio-option" for="sexoM">
                            <i class="fa-solid fa-venus"></i>
                            <span class="uai-radio-option-text">Mujer</span>
                        </label>
                    </div>
                </div>
            </div>

            <!-- CURP -->
            <div class="col-12 col-md-6 col-lg-4">
                <div class="form-floating-uai">
                    <input type="text" class="form-control text-uppercase" id="curp" placeholder=" ">
                    <label for="curp">CURP</label>
                    <i class="fa-solid fa-user form-icon"></i>
                </div>
            </div>

            <!-- RFC -->
            <div class="col-12 col-md-6 col-lg-4">
                <div class="form-floating-uai">
                    <input type="text" class="form-control text-uppercase" id="rfc" placeholder=" ">
                    <label for="rfc">RFC</label>
                    <i class="fa-solid fa-user form-icon"></i>
                </div>
            </div>

            <!-- Fecha Nacimiento -->
            <div class="col-12 col-md-6 col-lg-4">
                <div class="form-floating-uai">
                    <input type="text" class="form-control" id="fechaNacimiento" placeholder=" ">
                    <label for="fechaNacimiento">Fecha de Nacimiento</label>
                    <i class="fa-solid fa-calendar-days form-icon"></i>
                </div>
            </div>

            <div class="col-12">
                <div class="uai-section-title">
                    <span><i class="fa-solid fa-address-book me-2"></i> Datos de Contacto Personal</span>
                </div>
            </div>

            <!-- Correo -->
            <div class="col-12 col-md-6 col-lg-4">
                <div class="form-floating-uai">
                    <input type="email" class="form-control" id="correo" placeholder=" ">
                    <label for="correo" class="">Correo electrónico</label>
                    <i class="fa-solid fa-envelope form-icon"></i>
                </div>
            </div>

            <!-- Telefono -->
            <div class="col-12 col-md-6 col-lg-4">
                <div class="form-floating-uai">
                    <input type="text" class="form-control" id="telefono" placeholder=" ">
                    <label for="telefono">Teléfono</label>
                    <i class="fa-solid fa-phone form-icon"></i>
                </div>
            </div>

            <div class="col-12">
                <div class="uai-section-title">
                    <span><i class="fa-solid fa-briefcase me-2"></i>Datos del Empleo </span>
                </div>
            </div>

            <!-- Clave del Servidor Publico -->
            <div class="col-12 col-md-6 col-lg-4">
                <div class="form-floating-uai">
                    <input type="text" class="form-control" id="cveServidorp" placeholder=" ">
                    <label for="cveServidorp">Clave Servidor Público</label>
                    <i class="fa-solid fa-id-card form-icon"></i>
                </div>
            </div>

            <!-- Adscripcion -->
            <div class="col-12 col-md-6 col-lg-4 form-floating-uai">
                <select class="form-select" id="adscripciones">
                    <option value="0" selected>Seleccione Adscripción</option>
                </select>

                <label for="adscripciones" class="required">Adscripción</label>
                <i class="fa-solid fa-building form-icon"></i>
            </div>

            <div class="col-12">
                <div class="uai-section-title">
                    <span><i class="fa-solid fa-user-shield me-2"></i> Usuario para Sistemas </span>
                </div>
            </div>

            <!-- Habilitar usuario -->
            <div class="col-12 col-md-6 col-lg-2" id="div-enable-user">
                <div class="form-floating-uai uai-switch-field">
                    <span class="uai-switch-label">Habilitar Usuario</span>

                    <div class="form-check form-switch m-0">
                        <input class="form-check-input switch-lg" type="checkbox" id="switchEnable">
                    </div>
                </div>
            </div>

            <!-- Desbloqueo Usuario -->
            <div class="col-12 col-md-6 col-lg-2" id="div-blocked-user">
                <div class="form-floating-uai uai-switch-field">
                    <span class="uai-switch-label">Usuario Bloqueado</span>

                    <div class="form-check form-switch m-0">
                        <input class="form-check-input switch-lg" type="checkbox" id="switchBlocked">
                    </div>
                </div>
            </div>

            <!-- Usuario -->
            <div class="col-12 col-md-6 col-lg-4">
                <div class="form-floating-uai">
                    <input type="text" class="form-control" id="usuario" placeholder=" ">
                    <label for="usuario" class="required">Usuario</label>
                    <i class="fa-solid fa-user form-icon"></i>
                </div>
            </div>

            <!-- Contraseña - Usuario Nuevo -->
            <div class="col-12 col-md-6 col-lg-4" id="div-passwd">
                <div class="form-floating-uai">
                    <input type="text" class="form-control" id="passwd" placeholder=" ">
                    <label for="passwd" class="required">Contraseña</label>
                    <i class="fa-solid fa-key form-icon"></i>
                </div>
            </div>

            <!-- Apartado de Cambio Contraseña - Usuario ya registrado -->
            <div class="col-12 col-md-6 col-lg-2" id="div-change-passwd">
                <div class="form-floating-uai uai-switch-field">
                    <span class="uai-switch-label">Cambiar contraseña</span>

                    <div class="form-check form-switch m-0">
                        <input class="form-check-input switch-lg" type="checkbox" id="change-passwd">
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6 col-lg-2" id="div-sugerir-passwd">
                <div class="form-floating-uai uai-switch-field">
                    <span class="uai-switch-label">Sugerir contraseña</span>

                    <div class="form-check form-switch m-0">
                        <input class="form-check-input switch-lg" type="checkbox" id="switchSuggest">
                    </div>
                </div>
            </div>


            <div class="col-12 col-md-6 col-lg-4 d-flex align-items-center gap-2 change-passwd" id="div-btn-passwd">
                <button class="btn btn-success" id="btn-passwd-save">
                    <i class="fa-solid fa-save"></i>
                    <span>Guardar Contraseña</span>
                </button>

                <button class="btn btn-success" id="btn-passwd-validate">
                    <i class="fa-solid fa-check"></i>
                    <span>Validar Contraseña</span>
                </button>
            </div>

            <div class="col-12">
                <div class="uai-section-title">
                    <span><i class="fa-solid fa-user-gear me-2"></i>Asignar Perfiles de Usuario</span>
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
                    <select class="form-select" id="perfiles"></select>

                    <label for="perfiles" class="required">Perfiles</label>
                    <i class="fa-solid fa-building form-icon"></i>
                </div>
            </div>

            <div class="col-12 col-lg-4 d-flex align-items-center gap-2 div-btn-perfil">
                <button class="btn btn-success order-last order-md-first" id="btn-add-perfil">
                    <i class="fa-solid fa-plus"></i>
                    <span>Agregar Perfil</span>
                </button>

                <div id="descripcionPerfil" class="uai-select-description d-none">
                    <i class="fa-solid fa-circle-info"></i>
                    <span></span>
                </div>
            </div>

            <div class="col-12 justify-content-center">
                <div class="table-responsive">
                    <table class="table table-uai table-user-profiles">
                        <thead>
                            <tr class="text-center">
                                <th class="td-sistema">Sistema</th>
                                <th class="td-perfil">Perfil</th>
                                <th class="td-delete">Eliminar</th>
                            </tr>
                        </thead>

                        <tbody id="tbody-perfiles-user"></tbody>
                    </table>
                </div>
            </div>

            <!-- Botones -->
            <div class="col-12 d-flex justify-content-center gap-2 flex-nowrap uai-actions">
                <button class="btn btn-danger" id="btn-user-clean">
                    <i class="fa-solid fa-trash"></i>
                    <span>Limpiar</span>
                </button>

                <?php if (($VIEW_PERMISOS['C'] ?? 'N') === 'S') { ?>
                    <button class="btn btn-success" id="btn-user-save">
                        <i class="fa-solid fa-save"></i>
                        <span>Guardar</span>
                    </button>
                <?php } ?>

                <?php if (($VIEW_PERMISOS['R'] ?? 'N') === 'S') { ?>
                    <button class="btn btn-primary" id="btn-user-change">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <span>Consultar</span>
                    </button>
                <?php } ?>
            </div>

        </div>
    </div>
</div>

<div class="card mb-4" id="div-users-search">
    <div class="card-header d-flex justify-content-between">
        <div>Consultar Usuarios</div>

        <button class="btn btn-primary" id="btn-user-return">
            <i class="fa-solid fa-arrow-rotate-left"></i><span>Regresar</span>
        </button>
    </div>

    <div class="card-body">
        <div class="row">
            <!-- FILTROS -->
            <div class="col-12 mb-3">
                <div class="row g-4">
                    <div class="col-12 mb-3">
                        <div class="uai-section-title">
                            <span><i class="fa-solid fa-user me-2"></i>Filtros de Busqueda </span>
                        </div>
                    </div>

                    <div class="col-12 col-md-6 col-lg-4 form-floating-uai">
                        <select class="form-select" id="tipo-busqueda">
                            <option value="0">Seleccione Tipo de Busqueda</option>
                            <option value="1" selected>Nombre Completo</option>
                            <option value="2">Adscripción</option>
                            <option value="3">Clave de Servidor Público</option>
                            <option value="4">Sistema</option>
                        </select>
                        <label for="tipo-busqueda">Tipo de Búsqueda</label>
                        <i class="fa-solid fa-filter form-icon"></i>
                    </div>

                    <div class="col-12 col-md-6 col-lg-4" id="div-search">
                        <div class="form-floating-uai">
                            <input type="text" class="form-control text-uppercase" id="busqueda" placeholder=" ">
                            <label for="busqueda" id="lblBusqueda">Busqueda</label>
                            <i class="fa-regular fa-pen-to-square form-icon"></i>
                        </div>
                    </div>

                    <!-- Adscripcion Consulta -->
                    <div class="col-12 col-md-6 col-lg-4 form-floating-uai d-none" id="div-search-ads">
                        <select class="form-select" id="adscripciones-consulta">
                            <option value="0" selected>Seleccione Adscripción</option>
                        </select>

                        <label for="adscripciones-consulta" class="required">Adscripción</label>
                        <i class="fa-solid fa-building form-icon"></i>
                    </div>

                    <!-- Sistemas Consulta -->
                    <div class="col-12 col-md-6 col-lg-4 form-floating-uai d-none" id="div-search-sistemas">
                        <select class="form-select" id="sistemas-consulta">
                            <option value="0" selected>Seleccione Sistema</option>
                        </select>

                        <label for="sistemas-consulta" class="required">Sistema</label>
                        <i class="fa-solid fa-building form-icon"></i>
                    </div>

                    <div class="col-12 col-lg-2 d-flex justify-content-end justify-content-md-center justify-content-lg-start gap-2 flex-nowrap uai-actions">
                        <button class="btn btn-primary" id="btn-filter-user-search">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <span>Consultar</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- USUARIOS -->
            <div class="col-12">
                <div class="row align-items-center mb-3" id="users-pagination-header">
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
                    <table class="table table-uai align-middle table-users">
                        <thead>
                            <tr>
                                <th class="td-number">#</th>
                                <th class="d-none d-md-table-cell td-user">Usuario</th>
                                <th class="td-name">Nombre Completo</th>
                                <th class="d-none d-md-table-cell td-ads">Adscripción</th>
                                <th class="td-actions">Acciones</th>
                            </tr>
                        </thead>
                        <tbody id="tbody-users"></tbody>
                    </table>
                </div>

                <div class="mt-3 d-flex justify-content-center">
                    <nav id="users-pagination-nav">
                        <ul class="pagination pagination-sm mb-0 pagination-uai"></ul>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="../assets/js/pages/usuarios/usuarios.js"></script>
<script>
    var permisosView = <?= json_encode($VIEW_PERMISOS); ?>;

    $(function() {
        let usuario = new Usuarios();
        window.usuario = usuario;
        usuario.init();
    });
</script>