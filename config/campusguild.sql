SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS badges;
DROP TABLE IF EXISTS feed_reactions;
DROP TABLE IF EXISTS feed_posts;
DROP TABLE IF EXISTS xp_actions;
DROP TABLE IF EXISTS boss;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS guilds;

SET FOREIGN_KEY_CHECKS = 1;

-- ------------------------------------------------------------
-- guilds
-- ------------------------------------------------------------
CREATE TABLE guilds (
    id          INT UNSIGNED    NOT NULL AUTO_INCREMENT,
    name        VARCHAR(100)    NOT NULL,
    faculty     VARCHAR(100)    NOT NULL,
    description TEXT,
    xp_total    INT UNSIGNED    NOT NULL DEFAULT 0,
    created_at  DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_guilds_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- users
-- ------------------------------------------------------------
CREATE TABLE users (
    id            INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    email         VARCHAR(255)  NOT NULL,
    password_hash VARCHAR(255)  NOT NULL,
    username      VARCHAR(80)   NOT NULL,
    role          ENUM('admin','user') NOT NULL DEFAULT 'user',
    class         ENUM('mago','chierico','guerriero','ladro','bardo','ranger') NOT NULL DEFAULT 'mago',
    guild_id      INT UNSIGNED,
    xp_total      INT UNSIGNED  NOT NULL DEFAULT 0,
    level         TINYINT       NOT NULL DEFAULT 1,
    created_at    DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_users_email    (email),
    UNIQUE KEY uq_users_username (username),
    CONSTRAINT fk_users_guild
        FOREIGN KEY (guild_id) REFERENCES guilds (id)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- boss
-- ------------------------------------------------------------
CREATE TABLE boss (
    id          INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    name        VARCHAR(150)  NOT NULL,
    hp_total    INT UNSIGNED  NOT NULL DEFAULT 10000,
    hp_current  INT UNSIGNED  NOT NULL DEFAULT 10000,
    active      TINYINT(1)    NOT NULL DEFAULT 0,
    start_date  DATE          NOT NULL,
    end_date    DATE          NOT NULL,
    created_at  DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    -- Un solo boss attivo alla volta (gestito lato PHP + UNIQUE parziale)
    KEY idx_boss_active (active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- xp_actions
-- ------------------------------------------------------------
CREATE TABLE xp_actions (
    id          INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    user_id     INT UNSIGNED  NOT NULL,
    type        ENUM('studio','esame','aiuto','evento','sfida') NOT NULL,
    xp_gained   INT UNSIGNED  NOT NULL DEFAULT 0,
    boss_damage INT UNSIGNED  NOT NULL DEFAULT 0,
    description VARCHAR(255),
    created_at  DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_xp_user   (user_id),
    KEY idx_xp_type   (type),
    KEY idx_xp_date   (created_at),
    CONSTRAINT fk_xp_user
        FOREIGN KEY (user_id) REFERENCES users (id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- feed_posts
-- ------------------------------------------------------------
CREATE TABLE feed_posts (
    id          INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    user_id     INT UNSIGNED  NOT NULL,
    guild_id    INT UNSIGNED  NOT NULL,
    content     TEXT          NOT NULL,
    visible     TINYINT(1)    NOT NULL DEFAULT 1,
    created_at  DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_feed_guild   (guild_id),
    KEY idx_feed_visible (visible),
    KEY idx_feed_date    (created_at),
    CONSTRAINT fk_feed_user
        FOREIGN KEY (user_id)  REFERENCES users  (id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_feed_guild
        FOREIGN KEY (guild_id) REFERENCES guilds (id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- feed_reactions
-- ------------------------------------------------------------
CREATE TABLE feed_reactions (
    id          INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    post_id     INT UNSIGNED  NOT NULL,
    user_id     INT UNSIGNED  NOT NULL,
    type        ENUM('fire','sword','shield','magic') NOT NULL,
    created_at  DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    -- Un utente può reagire una sola volta per tipo per post
    UNIQUE KEY uq_reaction (post_id, user_id, type),
    KEY idx_react_post (post_id),
    CONSTRAINT fk_react_post
        FOREIGN KEY (post_id)  REFERENCES feed_posts (id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_react_user
        FOREIGN KEY (user_id)  REFERENCES users (id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- SEED DATA
-- ============================================================

-- Gilde (una per facoltà)
INSERT INTO guilds (name, faculty, description) VALUES
('Ordine del Codice',     'Informatica',         'La gilda degli studenti di Informatica. Veloci come un algoritmo O(1).'),
('Fratellanza del Ponte', 'Ingegneria',           'Costruttori di mondi. Uniti come un arco in pietra.'),
('Cerchio delle Leggi',   'Giurisprudenza',       'Padroni del Codice Civile e dell''arte della retorica.'),
('Accademia delle Muse',  'Lettere e Filosofia',  'Guardiani della memoria e del pensiero critico.'),
('Gilda del Microscopio', 'Medicina',             'Esploratori del corpo umano. La resistenza è la loro virtù.'),
('Lega degli Economisti', 'Economia',             'Calcolatori del futuro. Il mercato non li spaventa.');

-- Admin di sistema (password: Admin1234!)
INSERT INTO users (email, password_hash, username, role, class, guild_id, xp_total, level)
VALUES (
    'admin@campusguild.it',
    '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', -- Admin1234!
    'GuildMaster',
    'admin',
    'guerriero',
    1,
    9999,
    5
);

-- Utenti demo (password per tutti: Password1!)
INSERT INTO users (email, password_hash, username, role, class, guild_id, xp_total, level) VALUES
('elena@studenti.unibo.it',  '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'ElenaM',    'user', 'mago',      1, 2840, 3),
('luca@studenti.unibo.it',   '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'LucaG',     'user', 'guerriero', 2,  980, 2),
('sara@studenti.unibo.it',   '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'SaraC',     'user', 'chierico',  6, 1600, 2),
('marco@studenti.unibo.it',  '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'MarcoB',    'user', 'bardo',     4,  420, 1),
('giulia@studenti.unibo.it', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'GiuliaR',   'user', 'ladro',     3, 3600, 4);

-- Aggiorna XP gilde in base ai membri seed
UPDATE guilds SET xp_total = 2840 WHERE id = 1;
UPDATE guilds SET xp_total =  980 WHERE id = 2;
UPDATE guilds SET xp_total = 3600 WHERE id = 3;
UPDATE guilds SET xp_total =  420 WHERE id = 4;
UPDATE guilds SET xp_total = 1600 WHERE id = 6;

-- Boss attivo
INSERT INTO boss (name, hp_total, hp_current, active, start_date, end_date) VALUES
('Sessione Invernale', 10000, 7200, 1, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 30 DAY));

-- Azioni XP demo
INSERT INTO xp_actions (user_id, type, xp_gained, boss_damage, description) VALUES
(2, 'esame',  400, 800, 'Algoritmi e Strutture Dati — voto 28'),
(2, 'studio',  90, 180, '3 ore di studio su Basi di Dati'),
(3, 'sfida',  100, 200, 'Quiz battle vinto contro Ingegneria'),
(4, 'aiuto',  160, 320, 'Sessione di studio aperta su Macroeconomia — 6 partecipanti'),
(5, 'evento',  50, 100, 'Partecipazione evento campus: hackathon'),
(6, 'esame',  500, 1000,'Diritto Privato — voto 30L');

-- Post feed demo
INSERT INTO feed_posts (user_id, guild_id, content) VALUES
(2, 1, 'Ho appena inflitto 800 danni alla Sessione Invernale superando Algoritmi con 28! La gilda avanza!'),
(3, 2, 'Sfida lanciata all''Ordine del Codice: quiz su Fisica tra 2 ore. Chi osa rispondere?'),
(4, 6, 'Sessione di Macroeconomia aperta ora in sala studio B. Abilità "Guarigione di Massa" attivata!'),
(6, 3, 'Diritto Privato domato con 30L. 1000 danni al boss. Il Cerchio delle Leggi non si ferma.');

-- Reazioni ai post
INSERT INTO feed_reactions (post_id, user_id, type) VALUES
(1, 3, 'fire'), (1, 4, 'magic'), (1, 5, 'sword'),
(2, 2, 'sword'),(2, 6, 'fire'),
(3, 2, 'shield'),(3, 5, 'magic'),
(4, 2, 'fire'), (4, 3, 'magic'), (4, 4, 'shield');

-- Badge demo
INSERT INTO badges (user_id, type, earned_at) VALUES
(2, 'primo_esame',   NOW()),
(2, 'livello3',      NOW()),
(3, 'primo_duello',  NOW()),
(4, 'cura_massiva',  NOW()),
(6, 'trenta_lode',   NOW()),
(6, 'livello4',      NOW());
