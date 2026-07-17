var Menus = function () {
    return {
        permisos: permisosView || { C: 'N', R: 'N', U: 'N', D: 'N' },
        URLservice: '../src/services/menus/MenusService.php',
        selectSistemas: function () {
            $('#sistemas').empty();
            $('#sistemas-search').empty();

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
                    $('#sistemas-search').html(selectHtml);
                },
                error: function () {
                    console.log('Ocurrio un error al consultar los sistemas');
                }
            });
        },
        selectPadre: function (orden, sistema) {
            let selectHtml = '<option value="0" selected>Seleccione Menu Padre</option>';
            $.ajax({
                type: 'POST',
                url: this.URLservice,
                async: true,
                dataType: 'json',
                data: { accion: 'selectMenus', activo: 'S', orden: orden, idSistema: sistema },
                beforeSend: function () {},
                success: function (json) {
                    if (json.status == 'success' && parseInt(json.totalCount) > 0) {
                        let data = json.data;
                        for (let i = 0; i < parseInt(json.totalCount); i++) {
                            if (data[i].ruta === null || data[i].ruta === '') {
                                selectHtml += '<option value="' + data[i].idMenu + '">' + data[i].titulo + '</option>';
                            }
                        }
                    }
                    $('#menu-padre').html(selectHtml);
                },
                error: function () {
                    console.log('Ocurrio un error al consultar los sistemas');
                }
            });
        },
        mostrarPadre: function (orden) {
            orden = orden === '' ? '' : parseInt(orden);

            // Estado inicial
            $('#div-menu-padre').addClass('d-none');
            $('#lblView').removeClass('required');
            $('#lblRute').removeClass('required');
            if (orden === '') {
                return;
            }

            // Nivel principal
            if (orden === 0) {
                $('#menu-padre').empty().html('<option value="0" selected>Seleccione Menu Padre</option>');
                return;
            }

            // Validar sistema
            let idSistema = parseInt($('#sistemas').val());
            if (idSistema === 0) {
                showToast('info', 'Información:', 'Seleccione primero el sistema');

                $('#orden').val('');
                return;
            }

            $('#div-menu-padre').removeClass('d-none');
            if (orden === 2) {
                $('#lblView').addClass('required');
                $('#lblRute').addClass('required');
            }

            // Cargar padres permitidos
            this.selectPadre(orden - 1, idSistema);
        },
        mostrarMenu: function (idMenu, op = false) {
            let self = this;
            console.log(idMenu);

            $.ajax({
                type: 'POST',
                url: this.URLservice,
                async: true,
                dataType: 'json',
                data: {
                    accion: 'selectMenus',
                    idMenu: idMenu,
                    activo: 'S'
                },
                beforeSend: function () {
                    if (op) {
                        showLoader('Consultando información...');
                    }
                },
                success: function (json) {
                    if (json.status == 'success' && parseInt(json.totalCount) > 0) {
                        self.changeDiv(0);

                        let data = json.data[0];
                        $('#idMenu').val(data.idMenu);

                        $('#sistemas').prop('disabled', true);
                        $('#sistemas').val(data.idSistema);

                        $('#orden').prop('disabled', true);
                        $('#orden').val(data.orden);
                        $('#orden').trigger('change');

                        setTimeout(() => {
                            if (data.idMenuPadre !== null) {
                                $('#menu-padre').prop('disabled', true);
                                $('#menu-padre').val(data.idMenuPadre);
                            }
                        }, 1000);

                        $('#titulo').val(data.titulo);
                        $('#vista').val(data.vista || '');
                        $('#ruta').val(data.ruta || '');
                        $('#icono').val(data.icono);

                        $('#btn-menu-delete').removeClass('d-none');
                        $('#btn-menu-save > span').empty().html('Editar');
                    }
                },
                error: function () {
                    console.log('Ocurrio un error al consultar los menus');
                },
                complete: function () {
                    if (op) {
                        hideLoader();
                    }
                }
            });
        },
        limpiarCampos: function () {
            $('#idMenu').val('');

            $('#titulo').val('');
            $('#vista').val('');
            $('#ruta').val('');
            $('#icono').val('');

            $('#sistemas').prop('disabled', false);
            $('#sistemas').val(0);

            $('#orden').prop('disabled', false);
            $('#orden').val('');

            $('#menu-padre').prop('disabled', false);
            $('#menu-padre').html('<option value="0" selected>Seleccione Menu Padre</option>');

            $('#div-menu-padre').addClass('d-none');
            $('#div-menu-enable').addClass('d-none');

            $('#orden').trigger('change');

            $('#lblView').addClass('required');
            $('#lblRute').addClass('required');

            $('#btn-menu-delete').addClass('d-none');
            $('#btn-menu-save > span').empty().html('Guardar');
        },
        guardarMenu: function (data) {
            let self = this;

            $.ajax({
                type: 'POST',
                url: self.URLservice,
                async: true,
                dataType: 'json',
                data: data,
                beforeSend: function () {
                    showLoader('Guardando información del menú...');
                },
                success: function (json) {
                    if (json.status === 'success') {
                        let data = json.data;
                        self.mostrarMenu(data[0].idMenu);

                        Swal.fire(json.msj);
                    } else {
                        Swal.fire(json.msj, '', 'error');
                    }
                },
                error: function () {
                    Swal.fire('Ocurrió un error al guardar el menú', '', 'error');
                },
                complete: function () {
                    hideLoader();
                }
            });
        },
        validarCampos: function () {
            let self = this;

            let error = false;
            let msj = [];

            let accion = 'insertMenu';
            let idMenu = $('#idMenu').val() !== '' ? parseInt($('#idMenu').val().trim()) : '';
            let sistema = parseInt($('#sistemas').val());
            let titulo = $('#titulo').val().trim();
            let vista = $('#vista').val().trim();
            let ruta = $('#ruta').val().trim();
            let icono = $('#icono').val().trim();
            let orden = $('#orden').val() !== '' ? parseInt($('#orden').val()) : '';
            let menuPadre = parseInt($('#menu-padre').val());

            let esContenedor = 'N';

            if (orden === 0 || orden === 1) {
                esContenedor = vista === '' && ruta === '' ? 'S' : 'N';
            }

            if (orden === 2) {
                esContenedor = 'N';
            }

            let requiereVistaRuta = esContenedor === 'N';

            if (sistema === 0) {
                error = true;
                msj.push('Seleccione el sistema');
            }

            if (titulo === '') {
                error = true;
                msj.push('Ingrese el título del menú');
            }

            if (orden === '') {
                error = true;
                msj.push('Seleccione el nivel del menú');
            }

            if (orden >= 1 && menuPadre === 0) {
                error = true;
                msj.push('Seleccione el menú padre');
            }

            if (requiereVistaRuta) {
                if (vista === '') {
                    error = true;
                    msj.push('Ingrese la vista del menú');
                }

                if (ruta === '') {
                    error = true;
                    msj.push('Ingrese la ruta del menú');
                }

                if (icono === '') {
                    error = true;
                    msj.push('Ingrese el ícono del menú');
                }
            }

            if (error) {
                for (let i = 0; i < msj.length; i++) {
                    showToast('error', 'Error', msj[i], 9000);
                }
                return;
            }

            if (idMenu !== '') {
                accion = 'updateMenu';
            }

            let data = {
                accion: accion,
                idMenu: idMenu,
                idSistema: sistema,
                idMenuPadre: orden === 0 ? '' : menuPadre,
                titulo: titulo,
                vista: vista,
                ruta: ruta,
                icono: icono,
                orden: orden,
                esContenedor: esContenedor,
                activo: 'S'
            };

            let msjConf =
                accion === 'insertMenu'
                    ? 'Está seguro de guardar el Menú'
                    : 'Está seguro de actualizar la información del Menú';

            confirmFunction(msjConf, '', function () {
                self.guardarMenu(data);
            });
        },
        changeDiv: function (op) {
            if (op === 1) {
                $('#div-menus-add').addClass('d-none');
                $('#div-menus-search').removeClass('d-none');

                this.limpiarCampos();
                this.limpiarFiltro();
            } else {
                $('#div-menus-add').removeClass('d-none');
                $('#div-menus-search').addClass('d-none');
            }
        },
        limpiarFiltro: function () {
            $('#sistemas-search').val(0);
            $('#orden-search').val('');

            this.limpiarPaginacion();
            $('#pagination-limit').val(10);

            $('#tbody-menus').empty();
        },
        limpiarPaginacion: function () {
            $('#pagination-total').html(0);
            $('#pagination-start').html(0);
            $('#pagination-end').html(0);
            $('#menus-pagination-nav ul').empty();
        },
        renderPaginacion: function (data, total) {
            let limit = parseInt(data.limit, 10) || 10;
            let offset = parseInt(data.offset, 10) || 0;
            let totalPages = parseInt(data.totalPages, 10) || 0;
            let currentPage = parseInt(data.currentPage, 10) || 1;

            $('#pagination-total').html(total);
            $('#pagination-start').html(total > 0 ? offset + 1 : 0);
            $('#pagination-end').html(total > 0 ? Math.min(offset + limit, total) : 0);

            if (totalPages <= 1) {
                $('#menus-pagination-nav ul').empty();
                return;
            }

            let paginationHtml = '';

            paginationHtml += `
                <li class="page-item ${currentPage === 1 ? 'disabled' : ''}">
                    <a class="page-link" href="#" data-offset="${currentPage === 1 ? 0 : (currentPage - 2) * limit}">
                        <i class="fa-solid fa-chevron-left"></i>
                    </a>
                </li>
            `;

            for (let i = 1; i <= totalPages; i++) {
                paginationHtml += `
                    <li class="page-item ${i === currentPage ? 'active' : ''}">
                        <a class="page-link" href="#" data-offset="${(i - 1) * limit}">
                            ${i}
                        </a>
                    </li>
                `;
            }

            paginationHtml += `
                <li class="page-item ${currentPage === totalPages ? 'disabled' : ''}">
                    <a class="page-link" href="#" data-offset="${currentPage === totalPages ? offset : currentPage * limit}">
                        <i class="fa-solid fa-chevron-right"></i>
                    </a>
                </li>
            `;

            $('#menus-pagination-nav ul').html(paginationHtml);
        },
        mostrarMenus: function (offset = 0) {
            let self = this;
            self.limpiarPaginacion();

            let idSistema = parseInt($('#sistemas-search').val());
            let orden = $('#orden-search').val();

            if (idSistema <= 0) {
                showToast('error', 'Error: ', 'No se selecciono el sistema');
                return;
            }

            $('#tbody-menus').empty();

            let htmlTable = '';
            let dataSend = { accion: 'selectMenus' };
            dataSend.limit = parseInt($('#pagination-limit').val()) || 10;
            dataSend.offset = offset;
            dataSend.idSistema = idSistema;
            dataSend.activo = 'S';
            dataSend.orden = orden;
            dataSend.field = 'titulo';

            $.ajax({
                type: 'POST',
                url: this.URLservice,
                async: true,
                dataType: 'json',
                data: dataSend,
                beforeSend: function () {},
                success: function (json) {
                    if (json.status == 'success' && parseInt(json.totalCount) > 0) {
                        let data = json.data;

                        for (let i = 0; i < data.length; i++) {
                            let menu = data[i];
                            let tipoMenu =
                                parseInt(menu.orden) === 0
                                    ? 'Menú Principal'
                                    : parseInt(menu.orden) === 1
                                      ? menu.ruta !== null
                                          ? ' Opción'
                                          : 'Submenú'
                                      : 'Opción';

                            let acciones = '';

                            if (self.permisos.U === 'S') {
                                acciones += `<button class="btn btn-primary btn-sm btn-tbl-menu-edit" id="btnEdit_${menu.idMenu}">
                                                <i class="fa-solid fa-pen"></i>
                                            </button>`;
                            }

                            if (self.permisos.D === 'S') {
                                acciones += `<button class="btn btn-danger btn-sm btn-tbl-menu-delete" id="btnDelete_${menu.idMenu}">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>`;
                            }

                            htmlTable += `<tr id="tr_${menu.idMenu}">
                                            <td class="td-number">${parseInt(json.pagination.offset, 10) + i + 1}</td>
                                            <td>${menu.titulo}</td>
                                            <td>${menu.vista || ''}</td>
                                            <td>${menu.ruta || ''}</td>
                                            <td>${tipoMenu}</td>
                                            <td class="td-actions">${acciones}</td>
                                        </tr>`;
                        }
                    }
                    $('#tbody-menus').html(htmlTable);
                    self.renderPaginacion(json.pagination, json.totalCount);
                },
                error: function () {
                    console.log('Ocurrio un error al consultar los menus');
                }
            });
        },
        eliminarMenu: function (data, form) {
            let self = this;

            $.ajax({
                type: 'POST',
                url: self.URLservice,
                async: true,
                dataType: 'json',
                data: data,
                beforeSend: function () {
                    showLoader('Eliminando menú...');
                },
                success: function (json) {
                    if (json.status === 'success') {
                        let data = json.data;
                        if (!form) {
                            self.mostrarMenus();
                        } else {
                            self.limpiarCampos();
                        }

                        Swal.fire(json.msj);
                    } else {
                        Swal.fire(json.msj, '', 'error');
                    }
                },
                error: function () {
                    Swal.fire('Ocurrió un error al eliminar el menú', '', 'error');
                },
                complete: function () {
                    hideLoader();
                }
            });
        },
        validarEliminacion: function (idMenu = null) {
            let self = this;
            let form = false;
            if (idMenu === null) {
                form = true;
                idMenu =
                    $('#idMenu').val().trim() === '' ? parseInt($('#idMenu').val().trim()) : $('#idMenu').val().trim();
            }

            if (idMenu === null || idMenu === '') {
                showToast('info', 'Información:', 'No se tiene la referencia del menu a eliminar, vuelva a consultar');
                return;
            }

            let data = {
                accion: 'deleteMenu',
                idMenu: idMenu,
                activo: 'N'
            };

            confirmFunction('Esta seguro de eliminar el Menú', '', function () {
                self.eliminarMenu(data, form);
            });
        },
        init: function () {
            console.log('modulo menus');
            let self = this;

            // ----------------------------- FUNCIONES INICIALES ------------------------------
            $('#div-menus-search').addClass('d-none');
            $('#div-menu-padre').addClass('d-none');
            $('#div-menu-enable').addClass('d-none');
            $('#btn-menu-delete').addClass('d-none');

            self.selectSistemas();

            $('#orden').on('change', function () {
                self.mostrarPadre($(this).val());
            });

            $('#btn-menu-clean').on('click', function () {
                self.limpiarCampos();
            });

            $('#btn-menu-delete').on('click', function () {
                self.validarEliminacion();
            });

            $('#btn-menu-save').on('click', function () {
                self.validarCampos();
            });

            $('#btn-menu-change').on('click', function () {
                self.changeDiv(1);
            });

            // ------------------------- FUNCIONES Y BOTONES CONSULTA -------------------------
            $('#btn-menu-return').on('click', function () {
                self.changeDiv(0);
            });

            $('#btn-filter-menu-search').on('click', function () {
                self.mostrarMenus();
            });

            $('#btn-filter-menu-clean').on('click', function () {
                self.limpiarFiltro();
            });

            $('#pagination-limit').on('change', function () {
                self.mostrarMenus(0);
            });

            // -------------------------------- BOTONES TABLA ---------------------------------
            $('#tbody-menus').on('click', '.btn-tbl-menu-edit', function () {
                self.mostrarMenu($(this).attr('id').split('_')[1], true);
            });

            $('#tbody-menus').on('click', '.btn-tbl-menu-delete', function () {
                self.validarEliminacion($(this).attr('id').split('_')[1]);
            });
        }
    };
};
