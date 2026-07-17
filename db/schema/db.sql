
/* ------------------------------------------------------------------------
| Convención de nomenclatura de campos
|--------------------------------------------------------------------------
|
| Catálogos:
| - Llave primaria:
|     cveNombreCatalogo
|
| - Descripción visible:
|     desNombreCampo
|
| Ejemplo:
|     cveTipoAdscripcion
|     desTipoAdscripcion
|
|--------------------------------------------------------------------------
|
| Tablas operativas / referenciales:
| - Llave primaria:
|     idNombreTabla
|
| - Campo descriptivo principal:
|     nombreTabla
|
| Ejemplo:
|     idAdscripcion
|     nombreAdscripcion
|
|--------------------------------------------------------------------------
|
| Regla de modelado:
| - Campos con únicamente dos opciones:
|     utilizar CHAR(1) con valores S / N.
|
| - Campos con más de dos opciones:
|     modelar mediante catálogo o tabla relacionada.
|
| - Evitar ENUM para opciones configurables.
|
|------------------------------------------------------------------------ */

CREATE DATABASE IF NOT EXISTS db_eap CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_eap;

-- =========================
-- 1. TIPOS ADSCRIPCIONES
-- =========================
CREATE TABLE tipos_adscripciones (
    cveTipoAdscripcion INT AUTO_INCREMENT PRIMARY KEY,
    desTipoAdscripcion VARCHAR(100) NOT NULL,
    activo CHAR(1) NOT NULL DEFAULT 'S',
    fechaRegistro DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    fechaModificacion DATETIME NULL
) ENGINE=InnoDB;

-- =========================
-- 2. ADSCRIPCIONES
-- =========================
CREATE TABLE adscripciones (
    idAdscripcion INT AUTO_INCREMENT PRIMARY KEY,
    idAdscripcionPadre INT NULL,
    cveTipoAdscripcion INT NOT NULL,
    nombreAdscripcion VARCHAR(150) NOT NULL,
    nomenclatura VARCHAR(50) NULL,
    activo CHAR(1) NOT NULL DEFAULT 'S',
    fechaRegistro DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    fechaModificacion DATETIME NULL,

    UNIQUE KEY uk_adscripciones_nomenclatura (nomenclatura),

    INDEX idx_adscripciones_padre (idAdscripcionPadre),
    INDEX idx_adscripciones_tipo (cveTipoAdscripcion),
    INDEX idx_adscripciones_activo (activo),
    INDEX idx_adscripciones_registro (fechaRegistro),

    CONSTRAINT fk_adscripciones_padre FOREIGN KEY (idAdscripcionPadre) REFERENCES adscripciones(idAdscripcion),
    CONSTRAINT fk_adscripciones_tipo FOREIGN KEY (cveTipoAdscripcion) REFERENCES tipos_adscripciones(cveTipoAdscripcion)
) ENGINE=InnoDB;

-- =========================
-- 3. SISTEMAS
-- =========================
CREATE TABLE sistemas (
    idSistema INT AUTO_INCREMENT PRIMARY KEY,
    claveSistema VARCHAR(10) NOT NULL,
    nombreSistema VARCHAR(100) NOT NULL,
    descripcion TEXT NULL,
    activo CHAR(1) NOT NULL DEFAULT 'S',
    fechaRegistro DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    fechaModificacion DATETIME NULL,

    UNIQUE KEY uk_sistemas_clave (claveSistema),

    INDEX idx_sistemas_clave (claveSistema),
    INDEX idx_sistemas_activo (activo),
    INDEX idx_sistemas_registro (fechaRegistro)
) ENGINE=InnoDB;

-- =========================
-- 4. PERFILES POR SISTEMA
-- =========================
CREATE TABLE perfiles (
    idPerfil INT AUTO_INCREMENT PRIMARY KEY,
    idSistema INT NOT NULL,
    nombrePerfil VARCHAR(150) NOT NULL,
    descripcion TEXT NULL,
    activo CHAR(1) NOT NULL DEFAULT 'S',
    fechaRegistro DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    fechaModificacion DATETIME NULL,

    INDEX idx_perfiles_sistema (idSistema),
    INDEX idx_perfiles_nombre (nombrePerfil),
    INDEX idx_perfiles_activo (activo),

    CONSTRAINT fk_perfiles_sistema FOREIGN KEY (idSistema) REFERENCES sistemas(idSistema)
) ENGINE=InnoDB;

-- =========================
-- 5. PERSONAS - Datos personales minimos necesarios
-- =========================
CREATE TABLE personas ( 
    idPersona INT AUTO_INCREMENT PRIMARY KEY, 
    nombre VARCHAR(100) NOT NULL, 
    paterno VARCHAR(100) NOT NULL, 
    materno VARCHAR(100) NULL, 
    curp VARCHAR(18) NULL, 
    rfc VARCHAR(13) NULL, 
    sexo CHAR(1) NULL, -- M - masculino, F - femenino 
    fechaNacimiento DATE NULL,
    correo VARCHAR(150) NULL, 
    telefono VARCHAR(30) NULL, 
    origenSistemas CHAR(1) NULL, -- S = Registro inicial creado por Sistemas -- N/NULL = No corresponde a registro inicial de Sistemas  
    activo CHAR(1) NOT NULL DEFAULT 'S', 
    fechaRegistro DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP, 
    fechaModificacion DATETIME NULL, 
    
    UNIQUE KEY uk_personas_curp (curp), 
    UNIQUE KEY uk_personas_rfc (rfc), 
    
    INDEX idx_personas_curp (curp), 
    INDEX idx_personas_rfc (rfc), 
    INDEX idx_personas_activo (activo), 
    INDEX idx_personas_registro (fechaRegistro) 
) ENGINE=InnoDB;

-- =========================
-- 6. USUARIOS
-- =========================
CREATE TABLE usuarios (
    idUsuario INT AUTO_INCREMENT PRIMARY KEY,
    idPersona INT NOT NULL,
    usuario VARCHAR(100) NOT NULL,
    passwd VARCHAR(255) NOT NULL,
    intentosFallidos INT NOT NULL DEFAULT 0,
    bloqueado CHAR(1) NOT NULL DEFAULT 'N',
    bloqueadoHasta DATETIME NULL,
    ultimoLogin DATETIME NULL,
    habilitado CHAR(1) NOT NULL DEFAULT 'N',
    activo CHAR(1) NOT NULL DEFAULT 'S',
    fechaRegistro DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    fechaModificacion DATETIME NULL,

    UNIQUE KEY uk_usuarios_usuario (usuario),

    INDEX idx_usuarios_persona (idPersona),
    INDEX idx_usuarios_habilitado (habilitado),
    INDEX idx_usuarios_activo (activo),
    INDEX idx_usuarios_registro (fechaRegistro),

    CONSTRAINT fk_usuarios_personas FOREIGN KEY (idPersona) REFERENCES personas(idPersona)
) ENGINE=InnoDB;

-- =========================
-- 7. DATOS EMPLEADO
-- =========================
CREATE TABLE datos_empleados (
    idEmpleado INT AUTO_INCREMENT PRIMARY KEY,
    idPersona INT NOT NULL,
    idAdscripcion INT NOT NULL,
    cveServidorp VARCHAR(12) NULL,
    activo CHAR(1) NOT NULL DEFAULT 'S',
    fechaRegistro DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    fechaModificacion DATETIME NULL,

    UNIQUE KEY uk_datos_empleado_persona (idPersona),

    INDEX idx_de_adscripcion (idAdscripcion),
    INDEX idx_de_cve_servidor (cveServidorp),
    INDEX idx_de_activo (activo),
    INDEX idx_de_registro (fechaRegistro),

    CONSTRAINT fk_de_persona FOREIGN KEY (idPersona) REFERENCES personas(idPersona),
    CONSTRAINT fk_de_adscripcion FOREIGN KEY (idAdscripcion) REFERENCES adscripciones(idAdscripcion)
) ENGINE=InnoDB;


-- =========================
-- 8. USUARIOS_PERFILES
-- =========================
CREATE TABLE usuarios_perfiles (
    idUsuarioPerfil INT AUTO_INCREMENT PRIMARY KEY,
    idUsuario INT NOT NULL,
    idPerfil INT NOT NULL,
    activo CHAR(1) NOT NULL DEFAULT 'S',
    fechaRegistro DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    fechaModificacion DATETIME NULL,

    UNIQUE KEY uk_usuario_perfil (idUsuario, idPerfil),

    INDEX idx_up_usuario (idUsuario),
    INDEX idx_up_perfil (idPerfil),
    INDEX idx_up_activo (activo),
    INDEX idx_up_registro (fechaRegistro),

    CONSTRAINT fk_up_usuario FOREIGN KEY (idUsuario) REFERENCES usuarios(idUsuario),
    CONSTRAINT fk_up_perfil FOREIGN KEY (idPerfil) REFERENCES perfiles(idPerfil)
) ENGINE=InnoDB;


-- =========================
-- 9. ACCIONES
-- =========================
CREATE TABLE acciones (
    cveAccion INT AUTO_INCREMENT PRIMARY KEY,
    desAccion VARCHAR(150) NOT NULL,
    activo CHAR(1) NOT NULL DEFAULT 'S',
    fechaRegistro DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    fechaModificacion DATETIME NULL,

    INDEX idx_acciones_activo (activo),
    INDEX idx_acciones_registro (fechaRegistro)
) ENGINE=InnoDB;

-- =========================
-- 10. BITACORA SISTEMA
-- =========================
CREATE TABLE bitacora_movimientos (
    idBitacoraMovimiento INT AUTO_INCREMENT PRIMARY KEY,
    cveAccion INT NOT NULL,
    txtAccion VARCHAR(255) NOT NULL,
    estatus VARCHAR(20) NOT NULL,
    idUsuario INT NULL,
    ipOrigen VARCHAR(45) NULL,
    tipo VARCHAR(20) NOT NULL, -- TEXTO / JSON
    observaciones TEXT NULL, -- Texto o JSON con el detalle del movimiento
    activo CHAR(1) NOT NULL DEFAULT 'S',
    fechaRegistro DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_bm_accion (cveAccion),
    INDEX idx_bm_usuario (idUsuario),
    INDEX idx_bm_estatus (estatus),
    INDEX idx_bm_fecha (fechaRegistro),
    INDEX idx_bm_activo (activo),
    
    CONSTRAINT fk_bm_accion FOREIGN KEY (cveAccion) REFERENCES acciones(cveAccion),
    CONSTRAINT fk_bm_usuario FOREIGN KEY (idUsuario) REFERENCES usuarios(idUsuario)
) ENGINE=InnoDB;

-- =========================
-- 11. MENUS
-- =========================
CREATE TABLE menus (
    idMenu INT AUTO_INCREMENT PRIMARY KEY,
    idSistema INT NOT NULL,
    idMenuPadre INT NULL,
    titulo VARCHAR(150) NOT NULL,
    vista VARCHAR(100) NULL,
    ruta VARCHAR(100) NULL,
    icono VARCHAR(50) NULL,
    orden INT NOT NULL DEFAULT 0,
    esContenedor CHAR(1) NOT NULL DEFAULT 'N',
    activo CHAR(1) NOT NULL DEFAULT 'S',
    fechaRegistro DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    fechaModificacion DATETIME NULL,

    INDEX idx_menus_sistema (idSistema),
    INDEX idx_menus_padre (idMenuPadre),
    INDEX idx_menus_vista (vista),
    INDEX idx_menus_activo (activo),
    INDEX idx_menus_orden (orden),

    CONSTRAINT fk_menus_sistema FOREIGN KEY (idSistema) REFERENCES sistemas(idSistema),
    CONSTRAINT fk_menus_padre FOREIGN KEY (idMenuPadre) REFERENCES menus(idMenu)
) ENGINE=InnoDB;

-- =========================
-- 12. PERMISOS
-- =========================
CREATE TABLE permisos (
    cvePermiso INT AUTO_INCREMENT PRIMARY KEY,
    insertar CHAR(1) NOT NULL DEFAULT 'N',
    consultar CHAR(1) NOT NULL DEFAULT 'N',
    actualizar CHAR(1) NOT NULL DEFAULT 'N',
    eliminar CHAR(1) NOT NULL DEFAULT 'N',
    activo CHAR(1) NOT NULL DEFAULT 'S',
    fechaRegistro DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    fechaModificacion DATETIME NULL,

    INDEX idx_permisos_activo (activo)
) ENGINE=InnoDB;

-- =========================
-- 13. MENUS_PERMISOS
-- =========================
CREATE TABLE menus_perfiles (
    idMenuPerfil INT AUTO_INCREMENT PRIMARY KEY,

    idPerfil INT NOT NULL,
    idMenu INT NOT NULL,
    cvePermiso INT NOT NULL,
    activo CHAR(1) NOT NULL DEFAULT 'S',
    fechaRegistro DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    fechaModificacion DATETIME NULL,

    INDEX idx_mp_perfil (idPerfil),
    INDEX idx_mp_menu (idMenu),
    INDEX idx_mp_permiso (cvePermiso),
    INDEX idx_mp_activo (activo),

    CONSTRAINT fk_mp_perfil FOREIGN KEY (idPerfil) REFERENCES perfiles(idPerfil),
    CONSTRAINT fk_mp_menu FOREIGN KEY (idMenu) REFERENCES menus(idMenu),
    CONSTRAINT fk_mp_permiso FOREIGN KEY (cvePermiso) REFERENCES permisos(cvePermiso)
) ENGINE=InnoDB;



-- =========================
-- 14. MENUS_USUARIOS
-- =========================
CREATE TABLE menus_usuarios (
    idMenuUsuario INT AUTO_INCREMENT PRIMARY KEY,
    idUsuario INT NOT NULL,
    idPerfil INT NOT NULL,
    idMenu INT NOT NULL,
    cvePermiso INT NOT NULL,
    permitido CHAR(1) NOT NULL DEFAULT 'S',
    activo CHAR(1) NOT NULL DEFAULT 'S',
    fechaRegistro DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    fechaModificacion DATETIME NULL,

    UNIQUE KEY uq_menu_usuario_perfil (idUsuario, idPerfil, idMenu),

    INDEX idx_mu_usuario (idUsuario),
    INDEX idx_mu_perfil (idPerfil),
    INDEX idx_mu_menu (idMenu),
    INDEX idx_mu_permiso (cvePermiso),
    INDEX idx_mu_permitido (permitido),
    INDEX idx_mu_activo (activo),

    CONSTRAINT fk_mu_usuario FOREIGN KEY (idUsuario) REFERENCES usuarios(idUsuario),
    CONSTRAINT fk_mu_perfil FOREIGN KEY (idPerfil) REFERENCES perfiles(idPerfil),
    CONSTRAINT fk_mu_menu FOREIGN KEY (idMenu) REFERENCES menus(idMenu),
    CONSTRAINT fk_mu_permiso FOREIGN KEY (cvePermiso) REFERENCES permisos(cvePermiso)
) ENGINE=InnoDB;










