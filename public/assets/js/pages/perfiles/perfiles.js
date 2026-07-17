var Perfiles = function () {
    return {
        permisos: permisosView || { C: 'N', R: 'N', U: 'N', D: 'N' },
        URLservice: '../src/services/perfiles/PerfilesService.php',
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
                }
            });
        },
        limpiarCampos: function () {
            $('#idPerfil').val('');
            $('#sistemas').val(0);
            $('#perfil').val('');
            $('#descripcion').val('');
            $('#btn-perfil-save > span').empty().html('Guardar');
        },
        validarPerfil: function () {
            let self = this;
            let error = false;
            let msj = new Array();

            let sistema = parseInt($('#sistemas').val());
            let perfil = $('#perfil').val().trim();
            let descripcion = $('#descripcion').val().trim();

            if (sistema <= 0) {
                error = true;
                msj.push('No selecciono el Sistema al que pertenece');
            }

            if (perfil === '' && !validarTexto(perfil)) {
                error = true;
                msj.push('Campo Perfil vacío o con caracteres no permitidos');
            }

            if (descripcion !== '') {
                if (!validarTexto(descripcion)) {
                    error = true;
                    msj.push('Campo Descripción con caracteres no permitidos');
                }
            }

            if (error) {
                for (let i = 0; i < msj.length; i++) {
                    showToast('error', 'Error', msj[i], 9000);
                }
                return;
            }

            let idPerfil = $('#idPerfil').val().trim();

            let msjConf =
                idPerfil === ''
                    ? 'Está seguro de guardar el Perfil'
                    : 'Está seguro de actualizar la información del Perfil';

            let accion = idPerfil === '' ? 'insertPerfiles' : 'updatePerfiles';

            let data = {
                accion: accion,
                idPerfil: idPerfil,
                idSistema: sistema,
                nombrePerfil: perfil.toUpperCase(),
                descripcion: descripcion
            };

            confirmFunction(msjConf, '', () => self.guardarPerfil(data));
        },
        guardarPerfil: function (data) {
            let self = this;

            $.ajax({
                type: 'POST',
                url: self.URLservice,
                async: true,
                dataType: 'json',
                data: data,
                beforeSend: function () {
                    showLoader('Guardando información...');
                },
                success: function (json) {
                    if (json.status === 'success') {
                        let data = json.data;
                        self.mostrarPerfil(data[0].idPerfil);

                        Swal.fire(json.msj);
                    } else {
                        Swal.fire(json.msj, '', 'error');
                    }
                },
                error: function () {
                    Swal.fire('Ocurrió un error al guardar el perfil', '', 'error');
                },
                complete: function () {
                    hideLoader();
                }
            });
        },
        cambiarDiv: function (div) {
            if (div === 'search') {
                $('#div-perfiles-form').addClass('d-none');
                $('#div-perfiles-search').removeClass('d-none');
            } else if (div === 'form') {
                $('#div-perfiles-form').removeClass('d-none');
                $('#div-perfiles-search').addClass('d-none');
            }
        },
        mostrarPerfiles: function () {
            let self = this;

            $.ajax({
                type: 'POST',
                url: self.URLservice,
                async: true,
                dataType: 'json',
                data: {
                    accion: 'selectPerfiles',
                    activo: 'S'
                },
                beforeSend: function () {
                    showLoader('Consultando Adscripciones...');
                },
                success: function (json) {
                    let tableHtml = '';
                    if (json.status === 'success' && parseInt(json.totalCount) > 0) {
                        let data = json.data;
                        for (let i = 0; i < data.length; i++) {
                            tableHtml += '<tr>';
                            tableHtml += '<td class="text-center">' + (i + 1) + '</td>';
                            tableHtml += '<td class="text-center">' + data[i].nombrePerfil + '</td>';
                            tableHtml +=
                                '<td class="d-none d-md-table-cell text-center">' +
                                (data[i].descripcion || '') +
                                '</td>';
                            tableHtml +=
                                '<td class="d-none d-md-table-cell text-center">' +
                                $('#sistemas option[value="' + data[i].idSistema + '"]').text() +
                                '</td>';

                            let acciones = '';

                            if (self.permisos.U === 'S') {
                                acciones +=
                                    '<button class="btn btn-primary btn-sm btn-perfil-edit" id="btnEdit_' +
                                    data[i].idPerfil +
                                    '">' +
                                    '<i class="fa-solid fa-pen"></i>' +
                                    '</button>';
                            }

                            if (self.permisos.D === 'S') {
                                acciones +=
                                    '<button class="btn btn-danger btn-sm btn-perfil-delete" id="btnDelete_' +
                                    data[i].idPerfil +
                                    '">' +
                                    '<i class="fa-solid fa-trash"></i>' +
                                    '</button>';
                            }

                            tableHtml += '<td class="text-center">' + acciones + '</td>';
                            tableHtml += '</tr>';
                        }

                        $('#tbody-perfiles').empty().html(tableHtml);
                    } else {
                        let colspan = 5;
                        if (window.matchMedia('(max-width: 768px)').matches) {
                            colspan = 3;
                        }
                        tableHtml +=
                            '<tr><td colspan="' +
                            colspan +
                            '" class="d-none d-md-table-cell text-center"><strong>Sin registros</strong></tr>';
                        $('#tbody-perfiles').empty().html(tableHtml);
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
        mostrarPerfil: function (id, op = false) {
            let self = this;

            $.ajax({
                type: 'POST',
                url: self.URLservice,
                async: true,
                dataType: 'json',
                data: {
                    accion: 'selectPerfiles',
                    idPerfil: id,
                    activo: 'S'
                },
                beforeSend: function () {
                    if (op) {
                        showLoader('Consultando información...');
                    }
                },
                success: function (json) {
                    if (json.status === 'success') {
                        let data = json.data[0];

                        self.cambiarDiv('form');

                        $('#idPerfil').val(data.idPerfil);
                        $('#sistemas').val(data.idSistema);
                        $('#perfil').val(data.nombrePerfil);
                        $('#descripcion').val(data.descripcion || '');
                        $('#btn-perfil-save > span').empty().html('Editar');
                    } else {
                        Swal.fire(json.msj, '', 'error');
                    }
                },
                error: function () {
                    Swal.fire('Ocurrió un error al consultar la información del perfil', '', 'error');
                },
                complete: function () {
                    if (op) {
                        hideLoader();
                    }
                }
            });
        },
        deletePerfil: function (id) {
            let self = this;

            $.ajax({
                type: 'POST',
                url: self.URLservice,
                async: true,
                dataType: 'json',
                data: {
                    accion: 'deletePerfil',
                    idPerfil: id
                },
                beforeSend: function () {
                    showLoader('Eliminando información...');
                },
                success: function (json) {
                    if (json.status === 'success') {
                        self.mostrarPerfiles();

                        Swal.fire(json.msj);
                    } else {
                        Swal.fire(json.msj, '', 'error');
                    }
                },
                error: function () {
                    Swal.fire('Ocurrió un error al eliminar la información del Perfil', '', 'error');
                },
                complete: function () {
                    hideLoader();
                }
            });
        },
        init: function () {
            let self = this;
            // ----------------------------- FUNCIONES INICIALES ------------------------------
            self.selectSistemas();

            // ------------------------------ BOTONES FORMULARIO ------------------------------
            $('#btn-perfil-clean').on('click', function () {
                self.limpiarCampos();
            });

            $('#btn-perfil-save').on('click', function () {
                self.validarPerfil();
            });

            $('#btn-perfil-change').on('click', function () {
                self.cambiarDiv('search');
                self.mostrarPerfiles();
            });

            $('#btn-perfil-return').on('click', function () {
                self.cambiarDiv('form');
                self.limpiarCampos('form');
            });

            // -------------------------------- BOTONES TABLA ---------------------------------
            $('#tbody-perfiles').on('click', '.btn-perfil-edit', function () {
                self.mostrarPerfil($(this).attr('id').split('_')[1], true);
            });

            $('#tbody-perfiles').on('click', '.btn-perfil-delete', function () {
                let msj = 'Está seguro de eliminar el Perfil';
                confirmFunction(msj, '', () => self.deletePerfil($(this).attr('id').split('_')[1]));
            });
        }
    };
};
