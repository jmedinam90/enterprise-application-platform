var Adscripciones = function () {
    return {
        permisos: permisosView || { C: 'N', R: 'N', U: 'N', D: 'N' },
        URLservice: '../src/services/adscripciones/AdscripcionesService.php',
        selectTiposadscripciones: function () {
            $('#tipo-adscripcion').empty();
            let selectHtml = '<option value="0" selected>Seleccione Tipo Adscripción</option>';
            $.ajax({
                type: 'POST',
                url: '../src/services/tiposadscripciones/TiposadscripcionesService.php',
                async: true,
                dataType: 'json',
                data: { accion: 'selectTiposadscripciones', activo: 'S' },
                beforeSend: function () {},
                success: function (json) {
                    if (json.status == 'success' && parseInt(json.totalCount) > 0) {
                        let data = json.data;
                        for (let i = 0; i < parseInt(json.totalCount); i++) {
                            selectHtml +=
                                '<option value="' +
                                data[i].cveTipoAdscripcion +
                                '">' +
                                data[i].desTipoAdscripcion +
                                '</option>';
                        }
                    }
                    $('#tipo-adscripcion').html(selectHtml);
                }
            });
        },
        selectAdscripcionesPadre: function () {
            $('#adscripciones').empty();
            let selectHtml = '<option value="0" selected>Seleccione Adscripción Padre</option>';
            let tipo = parseInt($('#tipo-adscripcion').val());
            let padre = 0;

            if (tipo === 2) {
                padre = 1;
            }
            if (tipo === 3) {
                padre = 2;
            }
            if (tipo === 4) {
                padre = 3;
            }

            $.ajax({
                type: 'POST',
                url: this.URLservice,
                async: true,
                dataType: 'json',
                data: {
                    accion: 'selectAdscripciones',
                    cveTipoAdscripcion: padre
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
                },
                error: function () {
                    Swal.fire('Ocurrió un error al consultar la información de la adscripción', '', 'error');
                },
                complete: function () {}
            });
        },
        limpiarCampos: function (tipo, op = 0) {
            if (tipo == 'form') {
                if (op == 0) {
                    $('#tipo-adscripcion').val(0);
                    $('#tipo-adscripcion').trigger('change');
                    $('#tipo-adscripcion').prop('disabled', false);
                }
                $('#adscripciones').val(0);
                $('#adscripciones').prop('disabled', false);
                $('#adscripcion').val('');
                $('#nomenclatura').val('');
                $('#idAdscripcion').val('');
                $('#btn-ads-save > span').empty().html('Guardar');
            }
        },
        mostrarCampos: function (op) {
            if (op == 'tipoAds') {
                let tipo = parseInt($('#tipo-adscripcion').val());
                this.limpiarCampos('form', 1);
                if (tipo === 1) {
                    $('#div-select-adscripcion').addClass('d-none');
                    $('#div-lbl-info').removeClass('d-none');
                    $('#lblAdscripcion').empty().html('Institución');
                    $('#lblNomenclatura').empty().html('Nomenclatura');
                    $('#div-adscripcion').removeClass('d-none');
                    $('#div-nomenclatura').removeClass('d-none');
                } else if (tipo > 1) {
                    this.selectAdscripcionesPadre();
                    $('#div-select-adscripcion').removeClass('d-none');
                    $('#div-lbl-info').removeClass('d-none');
                    $('#lblAdscripcion').empty().html('Adscripción');
                    $('#lblNomenclatura').empty().html('Nomenclatura');
                    $('#div-adscripcion').removeClass('d-none');
                    $('#div-nomenclatura').removeClass('d-none');
                } else {
                    $('#div-select-adscripcion').addClass('d-none');
                    $('#div-lbl-info').addClass('d-none');
                    $('#div-adscripcion').addClass('d-none');
                    $('#div-nomenclatura').addClass('d-none');
                }
            }
        },
        validarAdscripcion: function () {
            let self = this;
            let error = false;
            let msj = new Array();

            let cveTipoAdscripcion = parseInt($('#tipo-adscripcion').val());
            let idAdscripcionPadre = parseInt($('#adscripciones').val());
            let nombreAdscripcion = $('#adscripcion').val().trim().toUpperCase();
            let nomenclatura = $('#nomenclatura').val().trim().toUpperCase();

            if (cveTipoAdscripcion === 0) {
                error = true;
                msj.push('No se seleccionó el Tipo de Adscripción');
            } else {
                if (cveTipoAdscripcion > 1) {
                    if (idAdscripcionPadre === 0) {
                        error = true;
                        msj.push('No selecciono la adscripción a la que pertenece');
                    }
                } else {
                    if (cveTipoAdscripcion === 1) {
                        idAdscripcionPadre = '';
                    }
                }

                if (nombreAdscripcion === '' || !validarTexto(nombreAdscripcion)) {
                    error = true;
                    if (cveTipoAdscripcion === 1) {
                        msj.push('Campo Institución vacío o con caracteres no permitidos');
                    } else {
                        msj.push('Campo Adscripción vacío o con caracteres no permitidos');
                    }
                }

                if (nomenclatura === '' || !validarTexto(nomenclatura, true)) {
                    error = true;
                    msj.push('Campo Nomenclatura vacía o con caracteres no permitidos');
                }
            }

            if (error) {
                for (let i = 0; i < msj.length; i++) {
                    showToast('error', 'Error', msj[i], 9000);
                }
                return;
            }

            let idAdscripcion = $('#idAdscripcion').val().trim();

            let msjConf =
                idAdscripcion === ''
                    ? 'Está seguro de guardar la Adscripción'
                    : 'Está seguro de actualizar la información de la Adscripción';

            let accion = idAdscripcion === '' ? 'guardarAdscripcion' : 'updateAdscripcion';

            let data = {
                accion: accion,
                idAdscripcion: idAdscripcion,
                cveTipoAdscripcion: cveTipoAdscripcion,
                idAdscripcionPadre: idAdscripcionPadre,
                nombreAdscripcion: nombreAdscripcion,
                nomenclatura: nomenclatura
            };

            confirmFunction(msjConf, '', () => self.guardarAdscripcion(data));
        },
        guardarAdscripcion: function (data) {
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
                        self.mostrarAdscripcion(data[0].idAdscripcion);

                        Swal.fire(json.msj);
                    } else {
                        Swal.fire(json.msj, '', 'error');
                    }
                },
                error: function () {
                    Swal.fire('Ocurrió un error al guardar la adscripción', '', 'error');
                },
                complete: function () {
                    hideLoader();
                }
            });
        },
        cambiarDiv: function (div) {
            if (div === 'search') {
                $('#div-adscripciones-form').addClass('d-none');
                $('#div-adscripciones-search').removeClass('d-none');
            } else if (div === 'form') {
                $('#div-adscripciones-form').removeClass('d-none');
                $('#div-adscripciones-search').addClass('d-none');
            }
        },
        mostrarAdscripciones: function () {
            let self = this;
            $.ajax({
                type: 'POST',
                url: this.URLservice,
                async: true,
                dataType: 'json',
                data: {
                    accion: 'selectAdscripciones',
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
                            tableHtml += '<td class="text-center">' + data[i].nombreAdscripcion + '</td>';
                            tableHtml +=
                                '<td class="d-none d-md-table-cell text-center">' +
                                $('#tipo-adscripcion option[value="' + data[i].cveTipoAdscripcion + '"]').text() +
                                '</td>';
                            tableHtml +=
                                '<td class="d-none d-md-table-cell text-center">' +
                                (data[i].nombrePadre || '') +
                                '</td>';

                            let botones = '';
                            if (self.permisos.U === 'S') {
                                botones += `<button class="btn btn-primary btn-sm btn-ads-edit" id="btnEdit_${data[i].idAdscripcion}">
                                                <i class="fa-solid fa-pen"></i>
                                            </button>`;
                            }

                            if (self.permisos.D === 'S') {
                                botones += `<button class="btn btn-danger btn-sm btn-ads-delete" id="btnDelete_${data[i].idAdscripcion}">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>`;
                            }

                            tableHtml += `<td class="text-center">${botones}</td>`;
                        }

                        $('#tbody-ads').empty().html(tableHtml);
                    } else {
                        let rowspan = 5;
                        if (window.matchMedia('(max-width: 768px)').matches) {
                            rowspan = 3;
                        }
                        tableHtml +=
                            '<tr><td colspan="' +
                            rowspan +
                            '" class="d-none d-md-table-cell text-center"><strong>Sin registros</strong></tr>';
                        $('#tbody-ads').empty().html(tableHtml);
                    }
                },
                error: function () {
                    Swal.fire('Ocurrió un error al consultar las adscripciones', '', 'error');
                },
                complete: function () {
                    hideLoader();
                }
            });
        },
        mostrarAdscripcion: function (id, op = false) {
            let self = this;

            $.ajax({
                type: 'POST',
                url: self.URLservice,
                async: true,
                dataType: 'json',
                data: {
                    accion: 'selectAdscripciones',
                    idAdscripcion: id,
                    activo: 'S'
                },
                beforeSend: function () {
                    if (op) {
                        showLoader('Guardando información...');
                    }
                },
                success: function (json) {
                    if (json.status === 'success') {
                        let data = json.data[0];

                        self.cambiarDiv('form');

                        $('#tipo-adscripcion').val(data.cveTipoAdscripcion);
                        $('#tipo-adscripcion').prop('disabled', true);
                        self.mostrarCampos('tipoAds');

                        $('#idAdscripcion').val(data.idAdscripcion);

                        setTimeout(() => {
                            $('#adscripciones').val(data.idAdscripcionPadre || 0);
                            $('#adscripciones').prop('disabled', true);
                        }, 500);

                        $('#adscripcion').val(data.nombreAdscripcion);
                        $('#nomenclatura').val(data.nomenclatura);
                        $('#btn-ads-save > span').empty().html('Editar');
                    } else {
                        Swal.fire(json.msj, '', 'error');
                    }
                },
                error: function () {
                    Swal.fire('Ocurrió un error al consultar la información de la adscripción', '', 'error');
                },
                complete: function () {
                    if (op) {
                        hideLoader();
                    }
                }
            });
        },
        deleteAdscripcion: function (id) {
            let self = this;

            $.ajax({
                type: 'POST',
                url: self.URLservice,
                async: true,
                dataType: 'json',
                data: {
                    accion: 'deleteAdscripcion',
                    idAdscripcion: id
                },
                beforeSend: function () {
                    showLoader('Eliminando información...');
                },
                success: function (json) {
                    if (json.status === 'success') {
                        self.mostrarAdscripciones();
                        Swal.fire(json.msj);
                    } else {
                        Swal.fire(json.msj, '', 'error');
                    }
                },
                error: function () {
                    Swal.fire('Ocurrió un error al eliminar la información de la adscripción', '', 'error');
                },
                complete: function () {
                    hideLoader();
                }
            });
        },
        init: function () {
            console.log('modulo adscripciones');
            let self = this;
            // ----------------------------- FUNCIONES INICIALES ------------------------------
            self.selectTiposadscripciones();
            $('#tipo-adscripcion').on('change', function () {
                self.mostrarCampos('tipoAds');
            });

            // ------------------------------ BOTONES FORMULARIO ------------------------------
            $('#btn-ads-clean').on('click', function () {
                self.limpiarCampos('form');
                self.mostrarCampos('tipoAds');
            });

            $('#btn-ads-save').on('click', function () {
                self.validarAdscripcion();
            });

            $('#btn-ads-change').on('click', function () {
                self.cambiarDiv('search');
                self.mostrarAdscripciones();
            });

            $('#btn-ads-return').on('click', function () {
                self.cambiarDiv('form');
                self.limpiarCampos('form');
            });

            // -------------------------------- BOTONES TABLA ---------------------------------
            $('#tbody-ads').on('click', '.btn-ads-edit', function () {
                self.mostrarAdscripcion($(this).attr('id').split('_')[1], true);
            });

            $('#tbody-ads').on('click', '.btn-ads-delete', function () {
                let msj = 'Está seguro de eliminar la Adscripción';
                confirmFunction(msj, '', () => self.deleteAdscripcion($(this).attr('id').split('_')[1]));
            });
        }
    };
};
