var Permisosperfiles = function () {
    return {
        permisos: permisosView || { C: 'N', R: 'N', U: 'N', D: 'N' },
        URLservice: '../src/services/menusperfiles/MenusperfilesService.php',
        array_permisos: new Array(),
        crearHeaderSticky: function () {
            $('#sticky-thead').html($('#thead-menus-perfil').html());
        },
        controlarHeaderSticky: function () {
            const navbarHeight = $('.app-navbar').outerHeight() || 0;

            const $table = $('#table-menus-perfil');
            const $thead = $('#thead-menus-perfil');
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
        selectSistemas: function () {
            $('#sistemas').empty();

            let selectHtml = '<option value="0" selected>Seleccione Sistema</option>';
            $.ajax({
                type: 'POST',
                url: '../src/services/sistemas/SistemasService.php',
                async: true,
                dataType: 'json',
                data: { accion: 'selectSistemas', activo: 'S' },
                beforeSend: function () {},
                success: function (json) {
                    if (json.status == 'success' && parseInt(json.totalCount) > 0) {
                        let data = json.data;
                        for (let i = 0; i < parseInt(json.totalCount); i++) {
                            selectHtml +=
                                '<option value="' +
                                data[i].idSistema +
                                '">' +
                                data[i].claveSistema +
                                ' - ' +
                                data[i].nombreSistema +
                                '</option>';
                        }
                    }
                    $('#sistemas').html(selectHtml);
                },
                error: function () {
                    console.log('Ocurrio un error al consultar los sistemas');
                }
            });
        },
        selectPerfiles: function () {
            let self = this;
            let htmlSelect = '<option value="0" selected>Seleccione Perfil</option>';
            let idSistema = parseInt($('#sistemas').val());

            $('#perfiles').empty();
            if (idSistema <= 0) {
                $('#perfiles').html(htmlSelect);
                return;
            }

            $.ajax({
                type: 'POST',
                url: '../src/services/perfiles/PerfilesService.php',
                async: true,
                dataType: 'json',
                data: {
                    accion: 'selectPerfiles',
                    idSistema: idSistema,
                    activo: 'S'
                },
                beforeSend: function () {
                    showLoader('Cargando Perfiles...');
                },
                success: function (json) {
                    if (json.status === 'success') {
                        let data = json.data;
                        for (let i = 0; i < parseInt(json.totalCount); i++) {
                            htmlSelect +=
                                '<option value="' +
                                data[i].idPerfil +
                                '" data-descripcion="' +
                                data[i].descripcion +
                                '">' +
                                data[i].nombrePerfil +
                                '</option>';
                        }

                        $('#perfiles').html(htmlSelect);
                    } else {
                        $('#perfiles').html(htmlSelect);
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
            if (idSistema <= 0) {
                $('#tbody-menu-perfil').empty();
                return;
            }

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

                            let btnGuardar = '';

                            if (self.permisos.U === 'S') {
                                btnGuardar = `<button class="btn btn-success btn-sm btn-menu-perfil js-save-menu-perfil" id="btn-save_${menu.idMenu}" data-id-menu="${menu.idMenu}">
                                                <i class="fa-solid fa-save"></i>
                                            </button>`;
                            }

                            tableHtml += `<td class="td-crud">${btnGuardar}</td>`;
                            tableHtml += '</tr>';
                        }

                        $('#tbody-menu-perfil').html(tableHtml);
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
            $('.js-save-menu-perfil').addClass('d-none');
            this.array_permisos = [];
        },
        mostrarPermisos: function () {
            let self = this;
            let idPerfil = parseInt($('#perfiles').val());
            self.limpiarPermisos();

            if (idPerfil <= 0) {
                return;
            }

            $.ajax({
                type: 'POST',
                url: self.URLservice,
                async: true,
                dataType: 'json',
                data: {
                    accion: 'selectMenusperfiles',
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
                                D: permiso.D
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
                D: 'N'
            };

            let actual = {
                C: $('#switch-C_' + idMenu).is(':checked') ? 'S' : 'N',
                R: $('#switch-R_' + idMenu).is(':checked') ? 'S' : 'N',
                U: $('#switch-U_' + idMenu).is(':checked') ? 'S' : 'N',
                D: $('#switch-D_' + idMenu).is(':checked') ? 'S' : 'N'
            };

            let cambio =
                original.C !== actual.C ||
                original.R !== actual.R ||
                original.U !== actual.U ||
                original.D !== actual.D;

            if (cambio) {
                $('#btn-save_' + idMenu).removeClass('d-none');
            } else {
                $('#btn-save_' + idMenu).addClass('d-none');
            }
        },
        controlarSwitchAll: function (idMenu, checked) {
            $('#switch-C_' + idMenu).prop('checked', checked);
            $('#switch-R_' + idMenu).prop('checked', checked);
            $('#switch-U_' + idMenu).prop('checked', checked);
            $('#switch-D_' + idMenu).prop('checked', checked);

            this.validarCambioFila(idMenu);
        },
        controlarSwitchCrud: function (idMenu) {
            let todosActivos =
                $('#switch-C_' + idMenu).is(':checked') &&
                $('#switch-R_' + idMenu).is(':checked') &&
                $('#switch-U_' + idMenu).is(':checked') &&
                $('#switch-D_' + idMenu).is(':checked');

            $('#switch-all_' + idMenu).prop('checked', todosActivos);

            this.validarCambioFila(idMenu);
        },
        guardarPermisosMenu: function (idPerfil, idMenu) {
            let self = this;
            let permisos = {
                C: $('#switch-C_' + idMenu).is(':checked') ? 'S' : 'N',
                R: $('#switch-R_' + idMenu).is(':checked') ? 'S' : 'N',
                U: $('#switch-U_' + idMenu).is(':checked') ? 'S' : 'N',
                D: $('#switch-D_' + idMenu).is(':checked') ? 'S' : 'N'
            };

            $.ajax({
                type: 'POST',
                url: self.URLservice,
                async: true,
                dataType: 'json',
                data: {
                    accion: 'guardarMenuperfil',
                    idPerfil: idPerfil,
                    idMenu: idMenu,
                    C: permisos.C,
                    R: permisos.R,
                    U: permisos.U,
                    D: permisos.D
                },
                beforeSend: function () {
                    showLoader('Guardando permisos...');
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
            console.log('Permisos perfiles');
            let self = this;

            // ----------------------------- FUNCIONES INICIALES ------------------------------
            self.crearHeaderSticky();

            $(window).on('scroll resize', function () {
                self.controlarHeaderSticky();
            });

            $('#permisos-perfiles-table-wrap').on('scroll', function () {
                self.controlarHeaderSticky();
            });

            self.controlarHeaderSticky();

            self.selectSistemas();

            $('#sistemas').on('change', function () {
                showLoader('Cargando información del sistema...');

                self.selectPerfiles();
                self.mostrarMenus();

                hideLoader();
            });

            $('#perfiles').on('change', function () {
                self.limpiarPermisos();
                self.mostrarPermisos();
            });

            $('#tbody-menu-perfil').on('change', '.js-permiso-menu[data-permiso="ALL"]', function () {
                let idMenu = $(this).data('id-menu');
                let checked = $(this).is(':checked');

                self.controlarSwitchAll(idMenu, checked);
            });

            $('#tbody-menu-perfil').on('change', '.js-permiso-menu:not([data-permiso="ALL"])', function () {
                let idMenu = $(this).data('id-menu');

                self.controlarSwitchCrud(idMenu);
            });

            $('#tbody-menu-perfil').on('click', '.js-save-menu-perfil', function () {
                let idMenu = $(this).data('id-menu');
                let idPerfil = parseInt($('#perfiles').val());

                if (idPerfil <= 0) {
                    showToast('error', 'Error', 'Seleccione un perfil antes de guardar permisos');
                    return;
                }

                confirmFunction('Esta seguro de guardar el permiso', '', function () {
                    self.guardarPermisosMenu(idPerfil, idMenu);
                });
            });
        }
    };
};
