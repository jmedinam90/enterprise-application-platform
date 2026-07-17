var Usuarios = function () {
    return {
        permisos: permisosView || { C: 'N', R: 'N', U: 'N', D: 'N' },
        URLservice: '../src/services/usuarios/UsuariosService.php',
        arrayPerfiles: Array(),
        paginacionUsuarios: {
            paginaActual: 1,
            registrosPagina: 10,
            totalRegistros: 0,
            totalPaginas: 0,
            offset: 0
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
        selectSistemas: function () {
            $('#sistemas').empty();
            $('#sistemas-consulta').empty();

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
                    $('#sistemas-consulta').html(selectHtml);
                },
                error: function () {
                    console.log('Ocurrio un error al consultar los sistemas');
                }
            });
        },
        selectPerfil: function (idSistema) {
            let self = this;
            let htmlSelect = '<option value="0" selected>Seleccione Perfil</option>';
            $('#perfiles').empty();
            if (idSistema <= 0 || idSistema === '') {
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
        generarUsuarioSugerido: function () {
            if ($('#usuario').val().trim() !== '') {
                return;
            }

            $('#usuario').removeClass('is-valid').removeClass('is-invalid');

            const nombre = $('#nombre').val().trim();
            const paterno = $('#paterno').val().trim();
            const materno = $('#materno').val().trim();

            if (nombre.length < 3 || paterno.length < 3 || materno.length < 3) {
                return;
            }

            $.ajax({
                type: 'POST',
                url: this.URLservice,
                dataType: 'json',
                data: {
                    accion: 'generarUsuario',
                    nombre: nombre,
                    paterno: paterno,
                    materno: materno
                },
                beforeSend: function () {
                    showLoader();
                },
                success: function (json) {
                    if (json.status === 'success') {
                        $('#usuario').val(json.usuario);
                        for (let i = 0; i < json.candidatos.length; i++) {
                            showToast('info', 'Usuario sugerido: ', json.candidatos[i], 12000, true);
                        }
                    }
                },
                error: function () {
                    console.log('No se pudo generar el usuario sugerido');
                },
                complete: function () {
                    hideLoader();
                }
            });
        },
        generarPasswordsUai: function () {
            const nombre = this.normalizarTexto($('#nombres').val()).substring(0, 3);
            const paterno = this.normalizarTexto($('#paterno').val()).substring(0, 3);

            const simbolos = ['@', '#', '.', '$', '%'];
            const letras = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz';
            const numeros = '23456789';

            const random = (set) => set[Math.floor(Math.random() * set.length)];
            const armar = (base) => {
                let password = base;
                while (password.length < 10) {
                    const tipo = Math.floor(Math.random() * 3);

                    if (tipo === 0) password += random(letras);
                    if (tipo === 1) password += random(numeros);
                    if (tipo === 2) password += random(simbolos);
                }

                return password.substring(0, 10);
            };

            const base1 = `UAI${random(simbolos)}${nombre}${random(numeros)}`;
            const base2 = `${nombre}${random(simbolos)}UAI${random(numeros)}`;
            const base3 = `EDO${random(simbolos)}${paterno}${random(numeros)}`;

            return [armar(base1), armar(base2), armar(base3)];
        },
        normalizarTexto: function (texto) {
            return (texto || '')
                .trim()
                .toLowerCase()
                .normalize('NFD')
                .replace(/[\u0300-\u036f]/g, '')
                .replace(/ñ/g, 'n')
                .replace(/[^a-z]/g, '');
        },
        validarUsuariosistema: function () {
            let usuario = $('#usuario').val().trim();

            if (usuario.length < 5) return;
            if ($('#idUsuario').val() !== '' && $('#idUsuario').val() > 0) return;

            $.ajax({
                type: 'POST',
                url: this.URLservice,
                dataType: 'json',
                data: {
                    accion: 'validarUsuario',
                    usuario: usuario
                },
                beforeSend: function () {},
                success: function (json) {
                    if (json.existe) {
                        $('#usuario').addClass('is-invalid').removeClass('is-valid');
                        showToast('error', 'Usuario Invalido', 'Ingrese usuario permitido');
                    } else {
                        $('#usuario').addClass('is-valid').removeClass('is-invalid');
                    }
                },
                error: function () {
                    Swal.fire('Error al validar usuario', '', 'error');
                },
                complete: function () {}
            });
        },
        agregarPerfil: function (consulta = false, data = null) {
            let self = this;
            let trHtml = '';
            if (!consulta) {
                let msj = new Array();
                let error = false;

                let idSistema = parseInt($('#sistemas').val());
                let idPerfil = parseInt($('#perfiles').val());

                if (idSistema <= 0) {
                    error = true;
                    msj.push('Seleccionar Sistema');
                }

                var indexOfPerfil = self.arrayPerfiles.findIndex((i) => parseInt(i.idPerfil) === parseInt(idPerfil));
                if (indexOfPerfil >= 0) {
                    error = true;
                    msj.push('No se puede repetir el Perfil del sistema seleccionado');
                }

                if (idPerfil <= 0) {
                    error = true;
                    msj.push('Seleccionar Perfil');
                }

                if (error) {
                    for (let i = 0; i < msj.length; i++) {
                        showToast('error', 'Error', msj[i], 4000);
                    }
                    return;
                }

                let perfil = new Object();
                perfil.idSistema = idSistema;
                perfil.idPerfil = idPerfil;
                self.arrayPerfiles.push(perfil);

                var nombreSistema = $('#sistemas option:selected').text();
                var nombrePerfil = $('#perfiles option:selected').text();

                trHtml += '<tr id="tr_' + idPerfil + '"><td class="td-sistema">' + nombreSistema + '</td>';
                trHtml += '<td class="td-perfil">' + nombrePerfil + '</td>';
                trHtml += `<td class="td-delete">
                                <button class="btn btn-danger btn-sm btn-perfiles-delete" id="btnPerfil_${idPerfil}">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                           </td></tr>`;

                $('#tbody-perfiles-user').append(trHtml);
                $('#sistemas').val(0).trigger('change');
            } else {
                if (data !== null && data.length > 0) {
                    for (let i = 0; i < data.length; i++) {
                        const perfil = data[i];

                        let perfilBd = new Object();
                        perfilBd.idSistema = perfil.idSistema;
                        perfilBd.idPerfil = perfil.idPerfil;
                        self.arrayPerfiles.push(perfilBd);

                        trHtml += '<tr id="tr_' + perfil.idPerfil + '">';
                        trHtml +=
                            '<td class="td-sistema">' + perfil.claveSistema + ' - ' + perfil.nombreSistema + '</td>';
                        trHtml += '<td class="td-perfil">' + perfil.nombrePerfil + '</td>';
                        trHtml += `<td class="td-delete">
                                        <button class="btn btn-danger btn-sm btn-perfiles-delete" id="btnPerfil_${perfil.idPerfil}">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>`;
                    }

                    $('#tbody-perfiles-user').html(trHtml);
                }
            }
        },
        eliminarPerfil: function (idPerfil) {
            let self = this;

            var indexOfPerfil = self.arrayPerfiles.findIndex((i) => parseInt(i.idPerfil) === parseInt(idPerfil));
            if (indexOfPerfil >= 0) {
                self.arrayPerfiles.splice(indexOfPerfil, 1);
                $('#tr_' + idPerfil).remove();
            }
        },
        limpiarCampos: function () {
            $('#idUsuario').val('');

            $('#nombre').val('');
            $('#paterno').val('');
            $('#materno').val('');

            $("input[name='sexo']").prop('checked', false);
            $('#curp').val('');
            $('#rfc').val('');
            $('#fechaNacimiento').val('');

            $('#correo').val('');
            $('#telefono').val('');

            $('#cveServidorp').val('');
            $('#adscripciones').val(0);

            $('#div-enable-user').addClass('d-none');
            $('#switchEnable').prop('checked', false);
            $('#usuario').val('');
            $('#passwd').val('');
            $('#switchSuggest').prop('checked', false);
            $('#change-passwd').prop('checked', false);
            this.cambiarCampos();

            $('#sistemas').val(0).trigger('change');
            $('#tbody-perfiles-user').empty();
            this.arrayPerfiles = [];

            $('#btn-user-save > span').empty().html('Guardar');
        },
        validarCampos: function () {
            let self = this;

            let msj = new Array();
            let error = false;

            let idUsuario = $('#idUsuario').val().trim();
            let nombre = $('#nombre').val().trim().toUpperCase();
            let paterno = $('#paterno').val().trim().toUpperCase();
            let materno = $('#materno').val().trim().toUpperCase();
            let sexo = $("input[name='sexo']:checked").val();
            let curp = $('#curp').val().trim().toUpperCase();
            let rfc = $('#rfc').val().trim().toUpperCase();
            let fechaNacimiento = $('#fechaNacimiento').val().trim();
            let correo = $('#correo').val().trim();
            let telefono = $('#telefono').val().trim();
            let cveServidorp = $('#cveServidorp').val().trim();
            let idAdscripcion = parseInt($('#adscripciones').val());
            let habilitado = $('#switchEnable').is(':checked') ? 'S' : 'N';
            let bloqueado = $('#switchBlocked').is(':checked') ? 'S' : 'N';
            let usuario = $('#usuario').val().trim();
            let passwd = $('#passwd').val().trim();
            let perfiles = self.arrayPerfiles;

            let accion = 'insertUsuario';
            if (idUsuario !== '') {
                accion = 'updateUsuario';
                if (parseInt(idUsuario) <= 0) {
                    showToast('warning', 'Aviso Importante', 'Revisar referencia del usuario', 4000);
                    return;
                }
            }

            if (nombre == '' || !validarTexto(nombre)) {
                error = true;
                msj.push('Campo Nombre(s) requerido');
            }
            if (paterno == '' || !validarTexto(paterno)) {
                error = true;
                msj.push('Campo Apellido Paterno requerido');
            }
            if (materno == '' || !validarTexto(materno)) {
                error = true;
                msj.push('Campo Apellido Materno requerido');
            }

            if (sexo != 'M' && sexo != 'H') {
                error = true;
                msj.push('Campo Sexo requerido, Seleccione una opción');
            }
            if (curp !== '') {
                curp = curp.toUpperCase();
                if (!validarCURP(curp)) {
                    error = true;
                    msj.push('CURP no válida');
                }
            }
            if (rfc !== '') {
                rfc = rfc.toUpperCase();
                if (!validarRFC(rfc)) {
                    error = true;
                    msj.push('RFC no válido');
                }
            }
            if (fechaNacimiento !== '') {
                if (!validarFecha(fechaNacimiento)) {
                    error = true;
                    msj.push('Fecha de Nacimiento no válida');
                } else if (calcularEdad(fechaNacimiento) < 18) {
                    error = true;
                    msj.push('Verificar Fecha de Nacimiento, son menos de 18 años');
                }
            }

            if (correo !== '') {
                if (!validarEmail(correo)) {
                    error = true;
                    msj.push('Correo no válido');
                }
            }
            if (telefono !== '') {
                if (!validarTelefono(telefono)) {
                    error = true;
                    msj.push('Teléfono no válido');
                }
            }

            if (cveServidorp !== '') {
                if (!validarNumeros(cveServidorp)) {
                    error = true;
                    msj.push('La Clave del Servidor Público no válida');
                }
            }
            if (idAdscripcion <= 0) {
                error = true;
                msj.push('Campo Adscripción requerido, Seleccion una opción');
            }

            if (usuario === '' || !validarTexto(usuario, true)) {
                error = true;
                msj.push('Campo Usuario requerido o con caracteres no permitidos');
            }
            if (passwd === '' && idUsuario == '') {
                error = true;
                msj.push('Campo Contraseña requerido');
            } else {
                if (!$('#switchSuggest').is(':checked') && !validarPassword(passwd) && idUsuario == '') {
                    error = true;
                    msj.push('La contraseña no cumple con los requisitos mínimos');
                }
            }

            if (perfiles.length <= 0) {
                error = true;
                msj.push('No se han elegido perfiles para el usuario');
            }

            if (error) {
                for (let i = 0; i < msj.length; i++) {
                    showToast('error', 'Error', msj[i], 9000);
                }
                return;
            }

            let data = {
                accion: accion,
                idUsuario: idUsuario,
                nombre: nombre,
                paterno: paterno,
                materno: materno,
                sexo: sexo,
                curp: curp,
                rfc: rfc,
                fechaNacimiento: fechaNacimiento,
                correo: correo,
                telefono: telefono,
                cveServidorp: cveServidorp,
                idAdscripcion: idAdscripcion,
                habilitado: habilitado,
                bloqueado: bloqueado,
                usuario: usuario,
                passwd: passwd,
                perfiles: JSON.stringify(perfiles)
            };

            let msjConf =
                accion === 'insertUsuario'
                    ? 'Esta seguro de guardar al Usuario'
                    : 'Esta seguro de actualizar la información del Usuario';

            confirmFunction(msjConf, '', () => self.guardarUsuario(data));
        },
        guardarUsuario: function (data) {
            let self = this;

            $.ajax({
                type: 'POST',
                url: self.URLservice,
                async: true,
                dataType: 'json',
                data: data,
                beforeSend: function () {
                    showLoader('Guardando información del usuario...');
                },
                success: function (json) {
                    if (json.status === 'success') {
                        let data = json.data;
                        self.mostrarUsuario(data.idUsuario);

                        Swal.fire(json.msj);
                    } else {
                        Swal.fire(json.msj, '', 'error');
                    }
                },
                error: function () {
                    Swal.fire('Ocurrió un error al guardar el usuario', '', 'error');
                },
                complete: function () {
                    hideLoader();
                }
            });
        },
        changeDiv: function (op) {
            if (op === 1) {
                $('#div-user-add').addClass('d-none');
                $('#div-users-search').removeClass('d-none');
            } else {
                $('#div-user-add').removeClass('d-none');
                $('#div-users-search').addClass('d-none');
            }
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
                $('#users-pagination-nav ul').empty();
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

            $('#users-pagination-nav ul').html(paginationHtml);
        },
        limpiarPaginacion: function () {
            $('#pagination-total').html(0);
            $('#pagination-start').html(0);
            $('#pagination-end').html(0);
            $('#users-pagination-nav ul').empty();
        },
        mostrarUsuarios: function (offset = 0, tipo = null) {
            let self = this;
            self.limpiarPaginacion();

            let dataSend = { accion: 'mostrarUsuarios' };
            dataSend.limit = parseInt($('#pagination-limit').val()) || 10;
            dataSend.offset = offset;

            if (tipo !== null) {
                let tipoBusqueda = parseInt($('#tipo-busqueda').val());

                dataSend.tipoBusqueda = tipoBusqueda;
                if (tipoBusqueda === 1 || tipoBusqueda === 3) {
                    dataSend.txt = $('#busqueda').val().trim();
                }

                if (tipoBusqueda === 2) {
                    dataSend.id = parseInt($('#adscripciones-consulta').val());
                }

                if (tipoBusqueda === 4) {
                    dataSend.id = parseInt($('#sistemas-consulta').val());
                }
            }

            $.ajax({
                type: 'POST',
                url: self.URLservice,
                async: true,
                dataType: 'json',
                data: dataSend,
                beforeSend: function () {
                    showLoader('Consultando usuarios');
                },
                success: function (json) {
                    if (json.status === 'success' && parseInt(json.totalCount) > 0) {
                        let data = json.data;
                        let tableHtml = '';

                        for (let i = 0; i < data.length; i++) {
                            let usuario = data[i];

                            tableHtml += '<tr id="tr_' + usuario.idUsuario + '">';
                            tableHtml +=
                                '<td class="td-number">' + (parseInt(json.pagination.offset, 10) + i + 1) + '</td>';
                            tableHtml += '<td class="d-none d-md-table-cell td-user">' + usuario.usuario + '</td>';
                            tableHtml += '<td class="td-name">' + usuario.nombreCompleto + '</td>';
                            tableHtml +=
                                '<td class="d-none d-md-table-cell td-ads">' + usuario.nombreAdscripcion + '</td>';

                            let acciones = '';

                            if (self.permisos.U === 'S') {
                                acciones +=
                                    '<button class="btn btn-primary btn-sm btn-user-edit" id="btnEdit_' +
                                    usuario.idUsuario +
                                    '">' +
                                    '<i class="fa-solid fa-pen"></i>' +
                                    '</button>';
                            }

                            if (self.permisos.D === 'S') {
                                acciones +=
                                    '<button class="btn btn-danger btn-sm btn-user-delete" id="btnDelete_' +
                                    usuario.idUsuario +
                                    '">' +
                                    '<i class="fa-solid fa-trash"></i>' +
                                    '</button>';
                            }

                            tableHtml += '<td class="td-actions">' + acciones + '</td>';
                            tableHtml += '</tr>';
                        }
                        $('#tbody-users').empty().html(tableHtml);
                        self.renderPaginacion(json.pagination, json.totalCount);
                    } else {
                        $('#tbody-users').html(
                            '<tr><td class="text-center" colspan="5">Sin registros a mostrar</td></tr>'
                        );
                        if (tipo !== null) {
                            Swal.fire(json.msj, '', 'error');
                        }
                    }
                },
                error: function () {
                    self.limpiarPaginacion();
                    $('#tbody-users').html('<tr><td class="text-center" colspan="5">Sin registros a mostrar</td></tr>');
                    Swal.fire('Ocurrio un error al consultar los usuarios, volver a intentarlo');
                },
                complete: function () {
                    hideLoader();
                }
            });
        },
        cambiarConsulta: function () {
            let tipo_busqueda = parseInt($('#tipo-busqueda').val());

            $('#div-search').removeClass('d-none');
            $('#div-search-ads').addClass('d-none');
            $('#div-search-sistemas').addClass('d-none');

            $('#busqueda').val('');
            $('#adscripciones-consulta').val(0);
            $('#sistemas-consulta').val(0);

            if (tipo_busqueda === 2) {
                $('#div-search').addClass('d-none');
                $('#div-search-ads').removeClass('d-none');
                $('#div-search-sistemas').addClass('d-none');
            }

            if (tipo_busqueda === 4) {
                $('#div-search').addClass('d-none');
                $('#div-search-ads').addClass('d-none');
                $('#div-search-sistemas').removeClass('d-none');
            }
        },
        cambiarCampos: function (op = null) {
            $('#div-sugerir-passwd').addClass('d-none');

            if ($('#idUsuario').val() !== '' && parseInt($('#idUsuario').val()) > 0) {
                $('#div-sugerir-passwd').addClass('d-none');
                $('#div-change-passwd').removeClass('d-none');
            } else {
                $('#div-sugerir-passwd').removeClass('d-none');
                $('#div-change-passwd').addClass('d-none');
            }

            $('#div-btn-passwd').addClass('d-none');

            if (op === 'check') {
                $('#div-change-passwd').removeClass('d-none');
            } else if (op === 'edit') {
                $('#div-sugerir-passwd').removeClass('d-none');
                $('#div-change-passwd').removeClass('d-none');
                $('#div-btn-passwd').removeClass('d-none');
                $('#div-passwd').removeClass('d-none');
            }
        },
        mostrarUsuario: function (idUsuario) {
            let self = this;
            self.limpiarCampos();

            $.ajax({
                type: 'POST',
                url: self.URLservice,
                async: true,
                dataType: 'json',
                data: {
                    accion: 'mostrarUsuario',
                    idUsuario: idUsuario
                },
                beforeSend: function () {
                    showLoader('Consultando usuarios');
                },
                success: function (json) {
                    if (json.status === 'success' && parseInt(json.totalCount) > 0) {
                        let data = json.data[0];
                        $('#idUsuario').val(data.idUsuario);

                        $('#nombre').val(data.nombre);
                        $('#paterno').val(data.paterno);
                        $('#materno').val(data.materno);

                        $('input[name=sexo][value="' + data.sexo + '"]').prop('checked', true);
                        $('#curp').val(data.curp || '');
                        $('#rfc').val(data.rfc || '');
                        $('#fechaNacimiento').val(data.fechaNacimiento || '');

                        $('#correo').val(data.correo || '');
                        $('#telefono').val(data.telefono || '');

                        $('#cveServidorp').val(data.cveServidorp || '');
                        $('#adscripciones').val(data.idAdscripcion);

                        $('#div-enable-user').removeClass('d-none');
                        $('#switchEnable').prop('checked', data.habilitado == 'S');
                        $('#div-blocked-user').removeClass('d-none');
                        $('#switchBlocked').prop('checked', data.bloqueado == 'S');
                        $('#usuario').val(data.usuario);

                        self.agregarPerfil(true, data.perfiles);

                        $('#btn-user-save > span').empty().html('Editar');
                        self.cambiarCampos('check');
                        self.changeDiv(0);
                    } else {
                        Swal.fire(json.msj, '', 'error');
                    }
                },
                error: function () {
                    Swal.fire(
                        'Ocurrio un error al consultar la información del usuario, volver a intentarlo',
                        '',
                        'error'
                    );
                },
                complete: function () {
                    hideLoader();
                }
            });
        },
        validarCamposPasswd: function () {
            let error = false;
            let msj = new Array();

            let idUsuario = $('#idUsuario').val().trim();
            let passwd = $('#passwd').val().trim();

            if (idUsuario === '' || parseInt(idUsuario) <= 0) {
                error = true;
                msj.push('La referencia del usuario erronea al consultar, volver a cargar');
            }

            if (passwd === '') {
                error = true;
                msj.push('Campo Contraseña requerido');
            } else {
                if (!$('#switchSuggest').is(':checked') && !validarPassword(passwd) && idUsuario !== '') {
                    error = true;
                    msj.push('La contraseña no cumple con los requisitos mínimos');
                }
            }

            if (error) {
                for (let i = 0; i < msj.length; i++) {
                    showToast('error', 'Error', msj[i], 9000);
                }
                return;
            }

            let data = {
                accion: 'cambiarPasswd',
                idUsuario: idUsuario,
                passwd: passwd
            };

            confirmFunction('Esta seguro de cambiar la Contraseña del Usuario', '', () => {
                self.cambiarPasswd(data);
            });
        },
        cambiarPasswd: function (data) {
            $.ajax({
                type: 'POST',
                url: this.URLservice,
                async: true,
                dataType: 'json',
                data: data,
                beforeSend: function () {
                    showLoader('Cambiando Contraseña...');
                },
                success: function (json) {
                    if (json.status === 'success') {
                        Swal.fire(json.msj, '', 'success');
                    } else {
                        Swal.fire(json.msj, '', 'error');
                    }
                },
                error: function () {
                    Swal.fire(
                        'Ocurrio un error al actualizar la contraseña del usuario, volver a intentarlo',
                        '',
                        'error'
                    );
                },
                complete: function () {
                    hideLoader();
                }
            });
        },
        validarPasswd: function () {
            let error = false;
            let idUsuario = $('#idUsuario').val().trim();
            let passwd = $('#passwd').val().trim();

            if (idUsuario === '' || parseInt(idUsuario) <= 0) {
                error = true;
                msj.push('La referencia del usuario erronea al consultar, volver a cargar');
            }

            if (passwd === '') {
                error = true;
                msj.push('Campo Contraseña requerido');
            }

            if (error) {
                for (let i = 0; i < msj.length; i++) {
                    showToast('error', 'Error', msj[i], 9000);
                }
                return;
            }

            let data = {
                accion: 'validarPasswd',
                idUsuario: idUsuario,
                passwd: passwd
            };

            $.ajax({
                type: 'POST',
                url: this.URLservice,
                async: true,
                dataType: 'json',
                data: data,
                beforeSend: function () {
                    showLoader('Validando Contraseña...');
                },
                success: function (json) {
                    if (json.status === 'success') {
                        Swal.fire(json.msj, '', 'success');
                    } else {
                        Swal.fire(json.msj, '', 'error');
                    }
                },
                error: function () {
                    Swal.fire(
                        'Ocurrio un error al consultar la información del usuario, volver a intentarlo',
                        '',
                        'error'
                    );
                },
                complete: function () {
                    hideLoader();
                }
            });
        },
        init: function () {
            console.log('modulo usuarios');
            let self = this;

            // ----------------------------- FUNCIONES INICIALES ------------------------------
            self.selectAdscripciones();
            self.selectSistemas();
            self.selectPerfil('');

            initDateTimePicker('#fechaNacimiento', 'fecha');

            $('#nombres, #paterno, #materno').on('blur', function () {
                self.generarUsuarioSugerido();
            });

            $('#switchSuggest').on('change', function () {
                if (this.checked) {
                    const password = self.generarPasswordsUai();

                    $('#passwd').val(password[0]);
                    showToast('info', 'Contraseña sugerida:', password[1], 12000, true);
                    showToast('info', 'Contraseña sugerida:', password[2], 12000, true);
                } else {
                    $('#passwd').val('').focus();
                }
            });

            $('#change-passwd').on('change', function () {
                if (this.checked) {
                    self.cambiarCampos('edit');
                } else {
                    self.cambiarCampos();
                }
            });

            $('#usuario').on('blur', function () {
                self.validarUsuariosistema();
            });

            $('#sistemas').on('change', function () {
                self.selectPerfil($(this).val());
            });

            $('#perfiles').on('change', function () {
                const descripcion = $(this).find(':selected').data('descripcion') || '';

                if (descripcion === '') {
                    $('#descripcionPerfil').addClass('d-none').find('span').text('');
                    return;
                }

                $('#descripcionPerfil').removeClass('d-none').find('span').text(descripcion);
            });

            // --------------------------- BOTONES TABLA FORMULARIO ---------------------------
            $('#tbody-perfiles-user').on('click', '.btn-perfiles-delete', function () {
                confirmFunction('Esta seguro de eliminar el Perfil del Usuario', '', () =>
                    self.eliminarPerfil($(this).attr('id').split('_')[1])
                );
            });

            // ------------------------------ BOTONES FORMULARIO ------------------------------
            $('#btn-add-perfil').on('click', function () {
                self.agregarPerfil();
                $('#perfiles').trigger('change');
            });

            $('#div-users-search').addClass('d-none');

            if ($('#idUsuario').val() === '') {
                $('#div-enable-user').addClass('d-none');
                $('#div-blocked-user').addClass('d-none');
                $('#div-change-passwd').addClass('d-none');
                $('#div-btn-passwd').addClass('d-none');
            }

            // Cambio y validacion password
            $('#btn-passwd-save').on('click', function () {
                self.validarCamposPasswd();
            });
            $('#btn-passwd-validate').on('click', function () {
                self.validarPasswd();
            });

            // Acciones principales del formulario
            $('#btn-user-clean').on('click', function () {
                self.limpiarCampos();
            });
            $('#btn-user-save').on('click', function () {
                self.validarCampos();
            });
            $('#btn-user-change').on('click', function () {
                self.changeDiv(1);
                self.mostrarUsuarios();
            });

            // ------------------------- FUNCIONES Y BOTONES CONSULTA -------------------------
            $('#btn-user-return').on('click', function () {
                self.changeDiv(0);
                self.limpiarCampos();
            });

            $('#tipo-busqueda').on('change', function () {
                self.cambiarConsulta();
            });

            $('#btn-filter-user-search').on('click', function () {
                let tipoBusqueda = parseInt($('#tipo-busqueda').val());
                if (tipoBusqueda === 0) {
                    showToast('info', 'Información: ', 'No se puede hacer búsqueda filtros');
                    return;
                }

                if (tipoBusqueda === 1 || tipoBusqueda === 3) {
                    if ($('#busqueda').val().trim() === '') {
                        showToast('info', 'Información: ', 'No se puede hacer búsqueda sin ingresar texto');
                        return;
                    }
                }

                if (tipoBusqueda === 2) {
                    if (parseInt($('#adscripciones-consulta').val()) <= 0) {
                        showToast(
                            'info',
                            'Información: ',
                            'No se puede hacer búsqueda sin elegir una opción de adscripción'
                        );
                        return;
                    }
                }

                if (tipoBusqueda === 4) {
                    if (parseInt($('#sistemas-consulta').val()) <= 0) {
                        showToast(
                            'info',
                            'Información: ',
                            'No se puede hacer búsqueda sin elegir una opción de sistema'
                        );
                        return;
                    }
                }

                self.mostrarUsuarios(0, 'busqueda');
            });

            $('#pagination-limit').on('change', function () {
                let tipoBusqueda = parseInt($('#tipo-busqueda').val());

                if (
                    (tipoBusqueda === 1 && $('#busqueda').val().trim() !== '') ||
                    (tipoBusqueda === 2 && parseInt($('#adscripciones-consulta').val()) > 0) ||
                    (tipoBusqueda === 3 && $('#busqueda').val().trim() !== '') ||
                    (tipoBusqueda === 4 && parseInt($('#sistemas-consulta').val()) > 0)
                ) {
                    self.mostrarUsuarios(0, 'busqueda');
                } else {
                    self.mostrarUsuarios(0);
                }
            });

            $('#users-pagination-nav').on('click', '.page-link', function (e) {
                e.preventDefault();

                if ($(this).closest('.page-item').hasClass('disabled')) {
                    return;
                }

                let offset = parseInt($(this).data('offset') || 0);

                self.selectUsuarios(offset);
            });

            // -------------------------------- BOTONES TABLA ---------------------------------
            $('#tbody-users').on('click', '.btn-user-edit', function () {
                self.mostrarUsuario($(this).attr('id').split('_')[1]);
            });

            $('#tbody-users').on('click', '.btn-user-delete', function () {
                self.eliminarUsuario($(this).attr('id').split('_')[1]);
            });
        }
    };
};
