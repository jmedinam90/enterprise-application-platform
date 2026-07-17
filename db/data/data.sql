-- ACCIONES
---- Autenticacion
INSERT INTO acciones (desAccion) VALUES ('INICIO DE SESIÓN');  				-- cve 1
INSERT INTO acciones (desAccion) VALUES ('CIERRE DE SESIÓN');  				-- cve 2

---- Adscripciones
INSERT INTO acciones (desAccion) VALUES ('ALTA DE ADSCRIPCIÓN');  		  	-- cve 3
INSERT INTO acciones (desAccion) VALUES ('MODIFICACIÓN DE ADSCRIPCIÓN');  	-- cve 4

---- Perfiles
INSERT INTO acciones (desAccion) VALUES ('ALTA DE PERFIL');  				-- cve 5
INSERT INTO acciones (desAccion) VALUES ('MODIFICACIÓN DE PERFIL'); 		-- cve 6
INSERT INTO acciones (desAccion) VALUES ('ELIMINACIÓN DE PERFIL');  		-- cve 7

---- Usuarios
INSERT INTO acciones (desAccion) VALUES ('ALTA DE USUARIO');  		  		-- cve 8
INSERT INTO acciones (desAccion) VALUES ('MODIFICACIÓN DE USUARIO');  		-- cve 9
INSERT INTO acciones (desAccion) VALUES ('ELIMINACIÓN USUARIO');  	  		-- cve 10

---- Menus
INSERT INTO acciones (desAccion) VALUES ('ALTA DE MENÚ');					-- cve 11
INSERT INTO acciones (desAccion) VALUES ('MODIFICACIÓN DE MENÚ');   		-- cve 12
INSERT INTO acciones (desAccion) VALUES ('ELIMINACIÓN DE MENÚ');  			-- cve 13

---- Menus Perfiles
INSERT INTO acciones (desAccion) VALUES ('ALTA DE MENÚ A PERFIL');			-- cve 14
INSERT INTO acciones (desAccion) VALUES ('MODIFICACIÓN DE MENÚ A PERFIL');  -- cve 15

---- Menus Usuarios
INSERT INTO acciones (desAccion) VALUES ('ALTA DE MENÚ A USUARIO');			-- cve 16
INSERT INTO acciones (desAccion) VALUES ('MODIFICACIÓN DE MENÚ A USUARIO'); -- cve 17


-- TIPOS ADSCRIPCIONES
INSERT INTO tipos_adscripciones (desTipoAdscripcion) VALUES ('INSTITUCION');    -- cve 1
INSERT INTO tipos_adscripciones (desTipoAdscripcion) VALUES ('DIRECCION');      -- cve 2
INSERT INTO tipos_adscripciones (desTipoAdscripcion) VALUES ('SUBDIRECCION');   -- cve 3
INSERT INTO tipos_adscripciones (desTipoAdscripcion) VALUES ('DEPARTAMENTO');   -- cve 4

-- ADSCRIPCIONES
INSERT INTO adscripciones (cveTipoAdscripcion, nombreAdscripcion, nomenclatura, activo) 
				   VALUES (1, 'NOMBRE DE EMPRESA', 'N123', 'S');
INSERT INTO adscripciones (idAdscripcionPadre, cveTipoAdscripcion, nombreAdscripcion, nomenclatura) 
				   VALUES (1, 2, 'DIRECCIÓN', 'D1234');
INSERT INTO adscripciones (idAdscripcionPadre, cveTipoAdscripcion, nombreAdscripcion, nomenclatura) 
				   VALUES (2, 3, 'SUBDIRECCIÓN', 'S12345');
INSERT INTO adscripciones (idAdscripcionPadre, cveTipoAdscripcion, nombreAdscripcion, nomenclatura) 
				   VALUES (3, 4, 'DEPARTAMENTO', 'D123456');

-- SISTEMAS
INSERT INTO sistemas (claveSistema, nombreSistema, descripcion, activo) 
			VALUES ('EAP', 'PLATAFORMA DE ADMINISTRACIÓN EMPRESARIAL', 'Sistema para la administración de personal, usuarios y accesos de la organización.', 'S');
INSERT INTO sistemas (claveSistema, nombreSistema, descripcion, activo) 

-- PERFILES
INSERT INTO perfiles (idSistema, nombrePerfil, descripcion) 
			VALUES (1, 'ROOT', 'Perfil de administración superior con acceso total a las funcionalidades, configuraciones, herramientas y componentes de seguridad de la plataforma.'); -- id 1
INSERT INTO perfiles (idSistema, nombrePerfil, descripcion) 
			VALUES (1, 'SISTEMAS', 'Perfil responsable del seguimiento operativo de la plataforma, identificando errores y situaciones no previstas durante su utilización, así como apoyar en las actividades de revisión y mejora continua del sistemas.'); -- id 2
INSERT INTO perfiles (idSistema, nombrePerfil, descripcion) 
			VALUES (1, 'ADMINISTRADOR DEL SISTEMA', 'Perfil responsable de la administración operativa de los módulos de configuración de la plataforma, garantizando su funcionamiento y la gestión de accesos.'); -- id 3
INSERT INTO perfiles (idSistema, nombrePerfil, descripcion) 
			VALUES (1, 'CONTROL DE USUARIOS', 'Perfil responsable de la administración de cuentas de usuario y del control de accesos dentro de la plataforma.'); -- id 4

-- USUARIOS
INSERT INTO personas (nombre, paterno, materno, sexo, origenSistemas) VALUES ("EAP", "ROOT", "SISTEMA", "H", "S");
INSERT INTO datos_empleados (idPersona, idAdscripcion, cveServidorp) VALUES (1, 1, "000000001");
INSERT INTO usuarios (idPersona, usuario, passwd, habilitado) VALUES (1, "eap.root", "$10$A7QVPV3p0W2nrmI5EzUgV.s2Pi5lXROEdvyOVX/NyiV1E9YEw6P0q", "S"); -- Contraseña #Prueba1
INSERT INTO usuarios_perfiles (idUsuario, idPerfil) VALUES (1, 1);

-- MENUS
INSERT INTO menus (idSistema, idMenuPadre, titulo, vista, ruta, icono, orden, esContenedor) VALUES (1, NULL, 'Configuraciones', NULL, NULL, 'fa-solid fa-gear', 0, 'S');
INSERT INTO menus (idSistema, idMenuPadre, titulo, vista, ruta, icono, orden, esContenedor) VALUES (1, 1, 'Adscripciones', 'Adscripciones', 'adscripciones/AdscripcionesView.php', 'fa-solid fa-city', 1, 'N');
INSERT INTO menus (idSistema, idMenuPadre, titulo, vista, ruta, icono, orden, esContenedor) VALUES (1, 1, 'Menus', 'Menus', 'menus/MenusView.php', 'fa-solid fa-sitemap', 1, 'N');
INSERT INTO menus (idSistema, idMenuPadre, titulo, vista, ruta, icono, orden, esContenedor) VALUES (1, 1, 'Perfiles', 'Perfiles', 'perfiles/PerfilesView.php', 'fa-solid fa-tags', 1, 'N');
INSERT INTO menus (idSistema, idMenuPadre, titulo, vista, ruta, icono, orden, esContenedor) VALUES (1, NULL, 'Gestión', NULL, NULL, 'fa-solid fa-sliders', 0, 'S');
INSERT INTO menus (idSistema, idMenuPadre, titulo, vista, ruta, icono, orden, esContenedor) VALUES (1, 5, 'Permisos', NULL, NULL, 'fa-solid fa-key', 1, 'S');
INSERT INTO menus (idSistema, idMenuPadre, titulo, vista, ruta, icono, orden, esContenedor) VALUES (1, 5, 'Usuarios', 'Usuarios', 'usuarios/UsuariosView.php', 'fa-solid fa-users', 1, 'N');
INSERT INTO menus (idSistema, idMenuPadre, titulo, vista, ruta, icono, orden, esContenedor) VALUES (1, 6, 'Por Perfil', 'Permisos_perfiles', 'permisos/PermisosperfilesView.php', 'fa-solid fa-tags', 2, 'N');
INSERT INTO menus (idSistema, idMenuPadre, titulo, vista, ruta, icono, orden, esContenedor) VALUES (1, 6, 'Por Usuario', 'Permisos_usuario', 'permisos/PermisosusuarioView.php', 'fa-solid fa-user-lock', 2, 'N');

-- PERMISOS
INSERT INTO permisos (insertar, consultar, actualizar, eliminar, activo) VALUES ('S','S','S','S','S'); 
INSERT INTO permisos (insertar, consultar, actualizar, eliminar, activo) VALUES ('S','S','S','S','S'); 
INSERT INTO permisos (insertar, consultar, actualizar, eliminar, activo) VALUES ('S','S','S','S','S'); 
INSERT INTO permisos (insertar, consultar, actualizar, eliminar, activo) VALUES ('S','S','S','S','S'); 
INSERT INTO permisos (insertar, consultar, actualizar, eliminar, activo) VALUES ('S','S','S','S','S'); 
INSERT INTO permisos (insertar, consultar, actualizar, eliminar, activo) VALUES ('S','S','S','S','S'); 
INSERT INTO permisos (insertar, consultar, actualizar, eliminar, activo) VALUES ('S','S','S','S','S'); 
INSERT INTO permisos (insertar, consultar, actualizar, eliminar, activo) VALUES ('S','S','S','S','S'); 
INSERT INTO permisos (insertar, consultar, actualizar, eliminar, activo) VALUES ('S','S','S','S','S'); 
INSERT INTO permisos (insertar, consultar, actualizar, eliminar, activo) VALUES ('S','S','S','S','S'); 
INSERT INTO permisos (insertar, consultar, actualizar, eliminar, activo) VALUES ('S','S','S','S','S');
INSERT INTO permisos (insertar, consultar, actualizar, eliminar, activo) VALUES ('S','S','S','S','S');
INSERT INTO permisos (insertar, consultar, actualizar, eliminar, activo) VALUES ('S','S','S','S','S');
INSERT INTO permisos (insertar, consultar, actualizar, eliminar, activo) VALUES ('S','S','S','S','S');
INSERT INTO permisos (insertar, consultar, actualizar, eliminar, activo) VALUES ('S','S','S','S','S');
INSERT INTO permisos (insertar, consultar, actualizar, eliminar, activo) VALUES ('S','S','S','S','S');
INSERT INTO permisos (insertar, consultar, actualizar, eliminar, activo) VALUES ('S','S','S','S','S');
INSERT INTO permisos (insertar, consultar, actualizar, eliminar, activo) VALUES ('S','S','S','S','S');
INSERT INTO permisos (insertar, consultar, actualizar, eliminar, activo) VALUES ('S','S','S','S','S');
INSERT INTO permisos (insertar, consultar, actualizar, eliminar, activo) VALUES ('S','S','S','S','S');
INSERT INTO permisos (insertar, consultar, actualizar, eliminar, activo) VALUES ('S','S','S','S','S');
INSERT INTO permisos (insertar, consultar, actualizar, eliminar, activo) VALUES ('S','S','S','S','S');
INSERT INTO permisos (insertar, consultar, actualizar, eliminar, activo) VALUES ('S','S','S','S','S');
INSERT INTO permisos (insertar, consultar, actualizar, eliminar, activo) VALUES ('S','S','S','S','S');
INSERT INTO permisos (insertar, consultar, actualizar, eliminar, activo) VALUES ('S','S','S','S','S'); 
INSERT INTO permisos (insertar, consultar, actualizar, eliminar, activo) VALUES ('S','S','S','S','S');
INSERT INTO permisos (insertar, consultar, actualizar, eliminar, activo) VALUES ('S','S','S','S','S');
INSERT INTO permisos (insertar, consultar, actualizar, eliminar, activo) VALUES ('S','S','S','S','S');
INSERT INTO permisos (insertar, consultar, actualizar, eliminar, activo) VALUES ('S','S','S','S','S');

-- MENUS PERFILES
INSERT INTO menus_perfiles (idPerfil, idMenu, cvePermiso, activo) VALUES (1, 1, 1, 'S');
INSERT INTO menus_perfiles (idPerfil, idMenu, cvePermiso, activo) VALUES (1, 2, 2, 'S');
INSERT INTO menus_perfiles (idPerfil, idMenu, cvePermiso, activo) VALUES (1, 3, 3, 'S');
INSERT INTO menus_perfiles (idPerfil, idMenu, cvePermiso, activo) VALUES (1, 4, 4, 'S');
INSERT INTO menus_perfiles (idPerfil, idMenu, cvePermiso, activo) VALUES (1, 5, 5, 'S');
INSERT INTO menus_perfiles (idPerfil, idMenu, cvePermiso, activo) VALUES (1, 6, 6, 'S');
INSERT INTO menus_perfiles (idPerfil, idMenu, cvePermiso, activo) VALUES (1, 8, 7, 'S');
INSERT INTO menus_perfiles (idPerfil, idMenu, cvePermiso, activo) VALUES (1, 9, 8, 'S');
INSERT INTO menus_perfiles (idPerfil, idMenu, cvePermiso, activo) VALUES (1, 7, 9, 'S');
INSERT INTO menus_perfiles (idPerfil, idMenu, cvePermiso, activo) VALUES (2, 1, 10, 'S');
INSERT INTO menus_perfiles (idPerfil, idMenu, cvePermiso, activo) VALUES (2, 2, 11, 'S');
INSERT INTO menus_perfiles (idPerfil, idMenu, cvePermiso, activo) VALUES (2, 3, 12, 'S');
INSERT INTO menus_perfiles (idPerfil, idMenu, cvePermiso, activo) VALUES (2, 4, 13, 'S');
INSERT INTO menus_perfiles (idPerfil, idMenu, cvePermiso, activo) VALUES (2, 5, 14, 'S');
INSERT INTO menus_perfiles (idPerfil, idMenu, cvePermiso, activo) VALUES (2, 6, 15, 'S');
INSERT INTO menus_perfiles (idPerfil, idMenu, cvePermiso, activo) VALUES (2, 8, 16, 'S');
INSERT INTO menus_perfiles (idPerfil, idMenu, cvePermiso, activo) VALUES (2, 9, 17, 'S');
INSERT INTO menus_perfiles (idPerfil, idMenu, cvePermiso, activo) VALUES (2, 7, 18, 'S');
INSERT INTO menus_perfiles (idPerfil, idMenu, cvePermiso, activo) VALUES (3, 1, 19, 'S');
INSERT INTO menus_perfiles (idPerfil, idMenu, cvePermiso, activo) VALUES (3, 2, 20, 'S');
INSERT INTO menus_perfiles (idPerfil, idMenu, cvePermiso, activo) VALUES (3, 5, 21, 'S');
INSERT INTO menus_perfiles (idPerfil, idMenu, cvePermiso, activo) VALUES (3, 6, 22, 'S');
INSERT INTO menus_perfiles (idPerfil, idMenu, cvePermiso, activo) VALUES (3, 8, 23, 'S');
INSERT INTO menus_perfiles (idPerfil, idMenu, cvePermiso, activo) VALUES (3, 9, 24, 'S');
INSERT INTO menus_perfiles (idPerfil, idMenu, cvePermiso, activo) VALUES (3, 7, 25, 'S');
INSERT INTO menus_perfiles (idPerfil, idMenu, cvePermiso, activo) VALUES (4, 5, 26, 'S');
INSERT INTO menus_perfiles (idPerfil, idMenu, cvePermiso, activo) VALUES (4, 6, 27, 'S');
INSERT INTO menus_perfiles (idPerfil, idMenu, cvePermiso, activo) VALUES (4, 9, 28, 'S');
INSERT INTO menus_perfiles (idPerfil, idMenu, cvePermiso, activo) VALUES (4, 7, 29, 'S');

