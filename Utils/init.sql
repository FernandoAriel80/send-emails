CREATE TABLE users (
    id CHAR(36) PRIMARY KEY,
    -- UUID del usuario
    name VARCHAR(150) NOT NULL,
    -- nombre completo
    email VARCHAR(150) UNIQUE NOT NULL,
    -- email único (login)
    password VARCHAR(255) NOT NULL,
    -- hash de contraseña (NOT NULL: sin Google por ahora)
    role VARCHAR(30) NOT NULL DEFAULT 'customer',
    -- 'customer', 'admin', etc.
    email_verified_at TIMESTAMP NULL,
    -- cuándo se verificó el email
    email_verification_token VARCHAR(255) NULL,
    -- token de verificación
    email_verification_token_expires_at TIMESTAMP NULL,
    -- expiración del token
    password_reset_token VARCHAR(255) NULL,
    -- token de reset de contraseña
    password_reset_expires_at TIMESTAMP NULL,
    -- expiración del reset
    session_version INT NOT NULL DEFAULT 0,
    -- invalida sesiones al incrementar
    remember_token VARCHAR(255) NULL,
    -- token "recordarme"
    active TINYINT(1) NOT NULL DEFAULT 1,
    -- cuenta habilitada
    google_id VARCHAR(255) UNIQUE NULL,
    -- (reservado para futuro login Google)
    auth_provider ENUM('local', 'google') NOT NULL DEFAULT 'local',
    -- proveedor de auth
    last_login_at TIMESTAMP NULL DEFAULT NULL,
    -- último login exitoso
    marketing_opt_in TINYINT(1) NOT NULL DEFAULT 0,
    -- NUEVO: consentimiento newsletter
    deleted_at TIMESTAMP NULL,
    -- soft delete
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE = InnoDB;

CREATE TABLE rate_limits (
    bucket_key VARCHAR(191) NOT NULL,
    hit_at INT UNSIGNED NOT NULL,
    PRIMARY KEY (bucket_key, hit_at)
) ENGINE = InnoDB;

CREATE TABLE email_schedules (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    subject VARCHAR(255) NOT NULL,
    template VARCHAR(100) NULL,
    -- 'Nombre de la plantilla PHP, ej. "informe_diario"'
    body TEXT NULL,
    send_time TIME NOT NULL,
    days_of_week VARCHAR(20) NOT NULL DEFAULT '1,2,3,4,5,6,7',
    is_active TINYINT(1) NOT NULL DEFAULT 0,
    last_run_date DATE DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;

CREATE TABLE email_schedule_recipients (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    schedule_id INT UNSIGNED NOT NULL,
    email VARCHAR(255) NOT NULL,
    name VARCHAR(100) DEFAULT NULL,
    -- 'Nombre opcional para personalizar'
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_recipients_schedule FOREIGN KEY (schedule_id) REFERENCES email_schedules(id) ON DELETE CASCADE
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;

CREATE TABLE jobs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    task_type VARCHAR(50) NOT NULL,
    -- 'Tipo de tarea: send_email, generate_report...'
    payload JSON NOT NULL,
    -- 'Parámetros de la tarea; para send_email solo schedule_id'
    attempts TINYINT NOT NULL DEFAULT 0,
    -- 'Intentos realizados'
    max_attempts TINYINT NOT NULL DEFAULT 3,
    scheduled_at DATETIME DEFAULT NULL,
    -- 'NULL=ejecutar inmediatamente'
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;

CREATE TABLE job_history (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    job_id BIGINT UNSIGNED NOT NULL,
    -- 'ID original en jobs'
    task_type VARCHAR(50) NOT NULL,
    payload JSON NOT NULL,
    status VARCHAR(50) NOT NULL,
    -- '2=éxito 3=fallo definitivo',
    attempts TINYINT NOT NULL DEFAULT 0,
    error_message VARCHAR(500) DEFAULT NULL,
    created_at TIMESTAMP NOT NULL,
    -- 'Cuándo se creó el job original'
    processed_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP -- 'Cuándo terminó'
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;