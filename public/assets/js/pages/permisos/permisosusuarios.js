var Permisosusuarios = function () {
    return {
        permisos: permisosView || { C: 'N', R: 'N', U: 'N', D: 'N' },
        URLservice: '../src/services/menususuarios/MenususuariosService.php',
        array_permisos: new Array(),
        crearHeaderSticky: function () {
            $('#sticky-thead').html($('#thead-menus-user').html());
        },
        controlarHeaderSticky: function () {
            const navbarHeight = $('.app-navbar').outerHeight() || 0;

            const $table = $('#table-menus-user');
            const $thead = $('#thead-menus-user');
            const $sticky = $('#sticky-header-container');

            const $wrap = $('#permisos-perfiles-table-wrap');

            if (!$table.length) {
                return;
            }

            const tableTop = $thead.offset().top;

            const tableBottom = tableTop + $table.outerHeight();

            const scrollTop = $(window).scrollTop();

            const activar = scrollTop + navbarHeight >= tableTop && scrollTop + navbarHeight < tableBottom;

            if (activar) {
                $sticky.show();

                const left = $wrap.offset().left;
                const width = $wrap.outerWidth();

                $sticky.css({
                    left: left + 'px',
                    width: width + 'px'
                });

                $sticky.find('table').css({
                    width: $table.outerWidth() + 'px',
                    transform: 'translateX(-' + $wrap.scrollLeft() + 'px)'
                });
            } else {
                $sticky.hide();
            }
        },
        limpiarCampos: function () {
            $('#nombre').val('');
            $('#cveServidorp').val('');
            $('#usuario').val('');
            $('#adscripciones').val(0);

            this.limpiarResultados();
            this.limpiarMenus();
        },
        selectAdscripciones: function () {
            $('#adscripciones').empty();
            $('#adscripciones-consulta').empty();
            let selectHtml = '<option value="0" selected>Seleccione Adscripción</option>';

            $.ajax({
                type: 'POST',
                url: '../src/services/adscripciones/AdscripcionesService.php',
                async: true,
                dataType: 'json',
                data: {
                    accion: 'selectAdscripciones',
                    activo: 'S'
                },
                beforeSend: function () {},
                success: function (json) {
                    if (json.status == 'success' && parseInt(json.totalCount) > 0) {
                        let data = json.data;
                        for (let i = 0; i < parseInt(json.totalCount); i++) {
                            selectHtml +=
                                '<option value="' +
                                data[i].idAdscripcion +
                                '">' +
                                data[i].nombreAdscripcion +
                                '</option>';
                        }
                    }
                    $('#adscripciones').html(selectHtml);
                    $('#adscripciones-consulta').html(selectHtml);
                },
                error: function () {
                    console.log('Ocurrió un error al consultar las adscripciones');
                },
                complete: function () {}
            });
        },
        limpiarResultados: function () {
            $('#title-users-search').addClass('d-none');
            $('#div-tbl-users-search').addClass('d-none');
            $('#div-sistemas-search').addClass('d-none');
            $('#div-perfiles-search').addClass('d-none');
            $('#idUsuario').val('');
        },
        mostrarUsuarios: function () {
            let self = this;
            let error = false;
            let msj = new Array();

            let nombre = $('#nombre').val().trim();
            let cveServidorp = $('#cveServidorp').val().trim();
            let usuario = $('#usuario').val().trim();
            let idAdscripcion = parseInt($('#adscripciones').val());

            if (nombre === '' && cveServidorp === '' && usuario === '' && idAdscripcion <= 0) {
                showToast('info', 'Información', 'Necesita ingresar al menos un filtro para Buscar Usuario');
                return;
            }

            if (nombre !== '') {
                if (nombre.trim().length < 5) {
                    error = true;
                    msj.push('El Nombre completo debe contener al menos 5 caracteres');
                } else if (!validarTexto(nombre)) {
                    error = true;
                    msj.push('Campo Nombre completo con caracteres no permitidos');
                }
            }

            if (cveServidorp !== '') {
                if (cveServidorp.trim().length < 4) {
                    error = true;
                    msj.push('La Clave del Servidor Público debe contener al menos 4 caracteres');
                } else if (!validarNumeros(cveServidorp)) {
                    error = true;
                    msj.push('La Clave del Servidor Público no es válida');
                }
            }

            if (usuario !== '') {
                if (usuario.trim().length < 4) {
                    error = true;
                    msj.push('El Usuario debe contener al menos 4 caracteres');
                } else if (!validarTexto(usuario, true)) {
                    error = true;
                    msj.push('Campo Usuario con caracteres no permitidos');
                }
            }

            if (error) {
                for (let i = 0; i < msj.length; i++) {
                    showToast('error', 'Error', msj[i], 9000);
                }
                return;
            }

            self.limpiarResultados();
            $('#title-users-search').removeClass('d-none');
            $('#div-tbl-users-search').removeClass('d-none');

            $.ajax({
                type: 'POST',
                url: self.URLservice,
                async: true,
                dataType: 'json',
                data: {
                    accion: 'mostrarUsuarios',
                    nombre: nombre.toUpperCase(),
                    cveServidorp: cveServidorp,
                    usuario: usuario,
                    idAdscripcion: idAdscripcion
                },
                beforeSend: function () {
                    showLoader('Consultando usuarios...');
                },
                success: function (json) {
                    if (json.status === 'success' && parseInt(json.totalCount) > 0) {
                        let data = json.data;
                        let tableHtml = '';

                        for (let i = 0; i < data.length; i++) {
                            let usuario = data[i];

                            tableHtml +=
                                '<tr id="tr_' +
                                usuario.idUsuario +
                                '" class="btn-select-user" data-id-usuario="' +
                                usuario.idUsuario +
                                '">';
                            tableHtml += '<td class="td-number">' + (i + 1) + '</td>';
                            tableHtml += '<td class="">' + usuario.usuario + '</td>';
                            tableHtml += '<td class="">' + usuario.nombreCompleto + '</td>';
                            tableHtml += '<td class="">' + (usuario.cveServidorp || '') + '</td>';
                            tableHtml += '<td class="">' + usuario.nombreAdscripcion + '</td>';
                            tableHtml += '</tr>';
                        }
                        $('#tbody-users').html(tableHtml);
                    } else {
                        $('#tbody-users').html(
                            '<tr><td class="text-center" colspan="5">Sin registros a mostrar</td></tr>'
                        );
                        Swal.fire(json.msj, '', 'error');
                    }
                },
                error: function () {
                    $('#tbody-users').html('<tr><td class="text-center" colspan="5">Sin registros a mostrar</td></tr>');
                    Swal.fire('Ocurrio un error al consultar los usuarios, volver a intentarlo');
                },
                complete: function () {
                    hideLoader();
                }
            });
        },
        selectSistemasUsuario: function (idUsuario) {
            let self = this;
            $('#div-sistemas-search').removeClass('d-none');
            $('#div-perfiles-search').removeClass('d-none');
            $('#sistemas').empty();
            self.limpiarMenus();

            let selectHtml = '<option value="0" selected>Seleccione Sistema</option>';
            let selectPerfiles = '<option value="0" selected>Seleccione Perfil</option>';

            $.ajax({
                type: 'POST',
                url: '../src/services/sistemas/SistemasService.php',
                async: true,
                dataType: 'json',
                data: {
                    accion: 'selectSistemasusuario',
                    idUsuario: idUsuario
                },
                beforeSend: function () {
                    showLoader('Consultando sistemas...');
                },
                success: function (json) {
                    if (json.status == 'success' && parseInt(json.totalCount) > 0) {
                        let data = json.data;
                        for (let i = 0; i < parseInt(json.totalCount); i++) {
                            let sistema = data[i];
                            selectHtml +=
                                '<option value="' + sistema.idSistema + '">' + sistema.sistema + ' - ' + '</option>';

                            if (sistema.perfiles && sistema.perfiles.length > 0) {
                                for (let j = 0; j < sistema.perfiles.length; j++) {
                                    let perfil = sistema.perfiles[j];
                                    selectPerfiles +=
                                        '<option value="' +
                                        perfil.idPerfil +
                                        '" class="d-none sistema_' +
                                        sistema.idSistema +
                                        '">' +
                                        perfil.nombrePerfil +
                                        '</option>';
                                }
                            }
                        }
                    } else {
                        Swal.fire('El usuario no cuenta con sistemas', '', 'info');
                    }
                    $('#sistemas').html(selectHtml);
                    $('#perfiles').html(selectPerfiles);
                },
                error: function () {
                    console.log('Ocurrio un error al consultar los sistemas');
                },
                complete: function () {
                    hideLoader();
                }
            });
        },
        mostrarPerfilesSistema: function () {
            let idSistema = parseInt($('#sistemas').val());

            $('#perfiles option').addClass('d-none');
            $('#perfiles option[value="0"]').removeClass('d-none').prop('selected', true);

            if (idSistema <= 0) {
                return;
            }

            $('#perfiles .sistema_' + idSistema).removeClass('d-none');
        },
        limpiarMenus: function () {
            $('#title-menus-add').addClass('d-none');
            $('#permisos-perfiles-table-wrap').addClass('d-none');
            $('#tbody-menu-user').empty();
        },
        formatearRutaMenu: function (rutaVisual) {
            let partes = rutaVisual.split(' / ');
            let ultimo = partes.pop();
            if (partes.length === 0) {
                return '<strong>' + ultimo + '</strong>';
            }

            return partes.join(' / ') + ' / <strong>' + ultimo + '</strong>';
        },
        mostrarMenus: function () {
            let self = this;

            let idSistema = parseInt($('#sistemas').val());
            self.limpiarMenus();

            if (idSistema <= 0) {
                $('#tbody-menu-user').empty();
                return;
            }

            $('#title-menus-add').removeClass('d-none');
            $('#permisos-perfiles-table-wrap').removeClass('d-none');

            let tableHtml = '';
            $.ajax({
                type: 'POST',
                url: '../src/services/menus/MenusService.php',
                async: true,
                dataType: 'json',
                data: {
                    accion: 'consultarMenusSistema',
                    idSistema: idSistema,
                    activo: 'S'
                },
                beforeSend: function () {
                    showLoader('Cargando Menus...');
                },
                success: function (json) {
                    if (json.status === 'success') {
                        let data = json.data;
                        for (let i = 0; i < parseInt(json.totalCount); i++) {
                            let menu = data[i];

                            tableHtml += '<tr>';
                            tableHtml += '<td class="td-number">' + (i + 1) + '</td>';

                            tableHtml += '<td class="td-menu">';
                            tableHtml +=
                                menu.esContenedor === 'S'
                                    ? '<i class="fa-solid fa-folder me-2"></i>'
                                    : '<i class="fa-regular fa-file-lines me-2"></i>';

                            tableHtml += self.formatearRutaMenu(menu.rutaVisual);
                            tableHtml += '</td>';
                            tableHtml += `<td class="td-crud">
                                            <div class="form-check form-switch m-0">
                                                <input class="form-check-input switch-lg js-permiso-menu" type="checkbox"
                                                    id="switch-all_${menu.idMenu}" data-id-menu="${menu.idMenu}" data-permiso="ALL">
                                            </div>
                                        </td>`;
                            tableHtml += `<td class="td-crud">
                                            <div class="form-check form-switch m-0">
                                                <input class="form-check-input switch-lg js-permiso-menu" type="checkbox"
                                                    id="switch-C_${menu.idMenu}" data-id-menu="${menu.idMenu}" data-permiso="C">
                                            </div>
                                        </td>`;
                            tableHtml += `<td class="td-crud">
                                            <div class="form-check form-switch m-0">
                                                <input class="form-check-input switch-lg js-permiso-menu" type="checkbox"
                                                    id="switch-R_${menu.idMenu}" data-id-menu="${menu.idMenu}" data-permiso="R">
                                            </div>
                                        </td>`;
                            tableHtml += `<td class="td-crud">
                                            <div class="form-check form-switch m-0">
                                                <input class="form-check-input switch-lg js-permiso-menu" type="checkbox"
                                                    id="switch-U_${menu.idMenu}" data-id-menu="${menu.idMenu}" data-permiso="U">
                                            </div>
                                        </td>`;
                            tableHtml += `<td class="td-crud">
                                            <div class="form-check form-switch m-0">
                                                <input class="form-check-input switch-lg js-permiso-menu" type="checkbox"
                                                    id="switch-D_${menu.idMenu}" data-id-menu="${menu.idMenu}" data-permiso="D">
                                            </div>
                                        </td>`;
                            tableHtml += `<td class="td-crud">
                                            <div class="form-check form-switch m-0">
                                                <input class="form-check-input switch-lg js-permiso-menu" type="checkbox"
                                                    id="switch-P_${menu.idMenu}" data-id-menu="${menu.idMenu}" data-permiso="P">
                                            </div>
                                        </td>`;

                            let btnGuardar = '';

                            if (self.permisos.U === 'S') {
                                btnGuardar = `<button class="btn btn-success btn-sm btn-menu-user js-save-menu-user" id="btn-save_${menu.idMenu}" data-id-menu="${menu.idMenu}">
                                                <i class="fa-solid fa-save"></i>
                                            </button>`;
                            }

                            tableHtml += `<td class="td-crud">${btnGuardar}</td>`;
                            tableHtml += '</tr>';
                        }

                        $('#tbody-menu-user').html(tableHtml);
                    }
                },
                error: function () {
                    Swal.fire('Ocurrió un error al consultar los perfiles', '', 'error');
                },
                complete: function () {
                    hideLoader();
                }
            });
        },
        limpiarPermisos: function () {
            $('.js-permiso-menu').prop('checked', false);
            $('.js-save-menu-user').addClass('d-none');
            this.array_permisos = [];
        },
        mostrarPermisos: function () {
            let self = this;
            self.limpiarPermisos();

            let idUsuario =
                $('#idUsuario').val().trim() !== ''
                    ? parseInt($('#idUsuario').val().trim())
                    : $('#idUsuario').val().trim();
            let idPerfil = parseInt($('#perfiles').val());

            if (idUsuario <= 0 || idUsuario === '') {
                showToast('error', 'Error', 'No se agrego la referencia correcta, volver a seleccionar');
                return;
            }

            if (idPerfil <= 0) {
                return;
            }

            $.ajax({
                type: 'POST',
                url: self.URLservice,
                async: true,
                dataType: 'json',
                data: {
                    accion: 'selectMenususuarios',
                    idUsuario: idUsuario,
                    idPerfil: idPerfil
                },
                beforeSend: function () {
                    showLoader('Cargando permisos del perfil...');
                },
                success: function (json) {
                    if (json.status === 'success' && parseInt(json.totalCount) > 0) {
                        let data = json.data;

                        for (let i = 0; i < data.length; i++) {
                            let permiso = data[i];
                            let idMenu = permiso.idMenu;

                            self.array_permisos[idMenu] = {
                                idMenuPerfil: permiso.idMenuPerfil,
                                cvePermiso: permiso.cvePermiso,
                                C: permiso.C,
                                R: permiso.R,
                                U: permiso.U,
                                D: permiso.D,
                                P: permiso.P
                            };

                            if (permiso.C === 'S') {
                                $('#switch-C_' + idMenu).prop('checked', true);
                            }

                            if (permiso.R === 'S') {
                                $('#switch-R_' + idMenu).prop('checked', true);
                            }

                            if (permiso.U === 'S') {
                                $('#switch-U_' + idMenu).prop('checked', true);
                            }

                            if (permiso.D === 'S') {
                                $('#switch-D_' + idMenu).prop('checked', true);
                            }

                            if ((permiso.C === 'S') & (permiso.R === 'S') & (permiso.U === 'S') & (permiso.D === 'S')) {
                                $('#switch-all_' + idMenu).prop('checked', true);
                            }

                            if (permiso.P === 'S') {
                                $('#switch-P_' + idMenu).prop('checked', true);
                            }
                        }
                    } else {
                        Swal.fire('No tiene menus guardados el perfil', '', 'info');
                    }
                },
                error: function () {
                    Swal.fire('Ocurrió un error al consultar los permisos del perfil', '', 'error');
                },
                complete: function () {
                    hideLoader();
                }
            });
        },
        validarCambioFila: function (idMenu) {
            let original = this.array_permisos[idMenu] || {
                C: 'N',
                R: 'N',
                U: 'N',
                D: 'N',
                P: 'N'
            };

            let actual = {
                C: $('#switch-C_' + idMenu).is(':checked') ? 'S' : 'N',
                R: $('#switch-R_' + idMenu).is(':checked') ? 'S' : 'N',
                U: $('#switch-U_' + idMenu).is(':checked') ? 'S' : 'N',
                D: $('#switch-D_' + idMenu).is(':checked') ? 'S' : 'N',
                P: $('#switch-P_' + idMenu).is(':checked') ? 'S' : 'N'
            };

            let cambio =
                original.C !== actual.C ||
                original.R !== actual.R ||
                original.U !== actual.U ||
                original.D !== actual.D ||
                original.P !== actual.P;

            $('#btn-save_' + idMenu).toggleClass('d-none', !cambio);
        },
        controlarSwitchAll: function (idMenu, checked) {
            $('#switch-C_' + idMenu).prop('checked', checked);
            $('#switch-R_' + idMenu).prop('checked', checked);
            $('#switch-U_' + idMenu).prop('checked', checked);
            $('#switch-D_' + idMenu).prop('checked', checked);
            $('#switch-P_' + idMenu).prop('checked', checked);

            this.validarCambioFila(idMenu);
        },
        controlarSwitchCrud: function (idMenu) {
            let c = $('#switch-C_' + idMenu).is(':checked');
            let r = $('#switch-R_' + idMenu).is(':checked');
            let u = $('#switch-U_' + idMenu).is(':checked');
            let d = $('#switch-D_' + idMenu).is(':checked');

            let todosActivos = c && r && u && d;

            $('#switch-all_' + idMenu).prop('checked', todosActivos);

            // Permitido depende únicamente de C y R
            let permitido = c || r;

            $('#switch-P_' + idMenu).prop('checked', permitido);

            this.validarCambioFila(idMenu);
        },
        controlarSwitchPermitido: function (idMenu, checked) {
            if (!checked) {
                $('#switch-all_' + idMenu).prop('checked', false);
            } else {
                this.controlarSwitchCrud(idMenu);
            }

            this.validarCambioFila(idMenu);
        },
        guardarPermisosMenu: function (idUsuario, idMenu, idPerfil) {
            let self = this;
            let permisos = {
                C: $('#switch-C_' + idMenu).is(':checked') ? 'S' : 'N',
                R: $('#switch-R_' + idMenu).is(':checked') ? 'S' : 'N',
                U: $('#switch-U_' + idMenu).is(':checked') ? 'S' : 'N',
                D: $('#switch-D_' + idMenu).is(':checked') ? 'S' : 'N'
            };

            let permitido = $('#switch-P_' + idMenu).is(':checked') ? 'S' : 'N';

            $.ajax({
                type: 'POST',
                url: self.URLservice,
                async: true,
                dataType: 'json',
                data: {
                    accion: 'guardarMenuusuario',
                    idUsuario: idUsuario,
                    idMenu: idMenu,
                    idPerfil: idPerfil,
                    permitido: permitido,
                    C: permisos.C,
                    R: permisos.R,
                    U: permisos.U,
                    D: permisos.D
                },
                beforeSend: function () {
                    showLoader('Guardando permisos del usuario...');
                },
                success: function (json) {
                    if (json.status === 'success') {
                        $('#btn-save_' + idMenu).addClass('d-none');

                        Swal.fire(json.msj, '', 'success');
                        self.mostrarPermisos();
                    } else {
                        Swal.fire(json.msj, '', 'error');
                    }
                },
                error: function () {
                    Swal.fire('Ocurrió un error al guardar los permisos', '', 'error');
                },
                complete: function () {
                    hideLoader();
                }
            });
        },
        init: function () {
            console.log('Permisos usuarios');
            let self = this;

            // ----------------------------- HEAD MENUS USUARIOS ------------------------------
            self.crearHeaderSticky();

            $(window).on('scroll resize', function () {
                self.controlarHeaderSticky();
            });

            $('#permisos-perfiles-table-wrap').on('scroll', function () {
                self.controlarHeaderSticky();
            });

            self.controlarHeaderSticky();

            // ----------------------------- FUNCIONES INICIALES ------------------------------
            self.limpiarCampos();
            self.selectAdscripciones();

            $('#btn-filter-user-clean').on('click', function () {
                self.limpiarCampos();
            });
            $('#btn-filter-user-search').on('click', function () {
                self.mostrarUsuarios();
            });

            // ----------------------------- RESULTADOS USUARIOS ------------------------------
            $('#tbody-users').on('click', '.btn-select-user', function () {
                $('.btn-select-user').removeClass('selected');

                $(this).addClass('selected');
                let idUsuario = parseInt($(this).data('id-usuario'));

                $('#idUsuario').val(idUsuario);
                self.selectSistemasUsuario(idUsuario);
            });

            $('#sistemas').on('change', function () {
                self.mostrarPerfilesSistema();
                self.mostrarMenus();
            });

            $('#perfiles').on('change', function () {
                self.mostrarPermisos();
            });

            // ----------------------------- TABLA MENUS USUARIOS ------------------------------
            $('#tbody-menu-user').on('change', '.js-permiso-menu[data-permiso="ALL"]', function () {
                let idMenu = $(this).data('id-menu');
                let checked = $(this).is(':checked');

                self.controlarSwitchAll(idMenu, checked);
            });

            $('#tbody-menu-user').on('change', '.js-permiso-menu[data-permiso="P"]', function () {
                let idMenu = $(this).data('id-menu');
                let checked = $(this).is(':checked');

                self.controlarSwitchPermitido(idMenu, checked);
            });

            $('#tbody-menu-user').on(
                'change',
                '.js-permiso-menu[data-permiso="C"], .js-permiso-menu[data-permiso="R"], .js-permiso-menu[data-permiso="U"], .js-permiso-menu[data-permiso="D"]',
                function () {
                    let idMenu = $(this).data('id-menu');

                    self.controlarSwitchCrud(idMenu);
                }
            );

            $('#tbody-menu-user').on('click', '.js-save-menu-user', function () {
                let idMenu = $(this).data('id-menu');
                let idUsuario =
                    $('#idUsuario').val().trim() !== '' ? parseInt($('#idUsuario').val()) : $('#idUsuario').val();
                let idPerfil = parseInt($('#perfiles').val());

                if (idUsuario <= 0 || idUsuario === '') {
                    showToast('error', 'Error', 'Seleccione un usuario antes de guardar permisos');
                    return;
                }

                if (idPerfil <= 0) {
                    showToast('error', 'Error', 'Seleccione un perfil antes de guardar permisos');
                    return;
                }

                confirmFunction('Esta seguro de guardar el permiso', '', function () {
                    self.guardarPermisosMenu(idUsuario, idMenu, idPerfil);
                });
            });
        }
    };
};
