-- =====================================================================
--  schema.sql  —  Vulnerable Web App (university cybersecurity lab)
--  Loaded automatically by the MySQL container on first boot
--  (mounted into /docker-entrypoint-initdb.d), so it runs as the MySQL
--  root/superuser.  That is what lets us hand the application account
--  the global FILE privilege needed for the INTO OUTFILE demo.
-- =====================================================================

CREATE DATABASE IF NOT EXISTS appdb;
USE appdb;

-- ---------------------------------------------------------------------
-- users: id, username, password hash, email, role
-- Passwords are stored as MD5 hashes (deliberately weak so the hashes
-- extracted via UNION-based SQLi are trivially crackable in the writeup).
-- ---------------------------------------------------------------------
CREATE TABLE users (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(64)  NOT NULL UNIQUE,
    password CHAR(32)     NOT NULL,          -- MD5 hex digest
    email    VARCHAR(128) NOT NULL,
    role     ENUM('user','admin') NOT NULL DEFAULT 'user'
);

-- ---------------------------------------------------------------------
-- comments: id, user_id, body   (stored-XSS sink for Attack 2)
-- ---------------------------------------------------------------------
CREATE TABLE comments (
    id      INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    body    TEXT NOT NULL,
    created TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- ---------------------------------------------------------------------
-- products: UNION-injection / INTO OUTFILE target for Attack 1
-- (the public "product search" endpoint selects 3 columns from here)
-- ---------------------------------------------------------------------
CREATE TABLE products (
    id    INT AUTO_INCREMENT PRIMARY KEY,
    name  VARCHAR(128) NOT NULL,
    price VARCHAR(32)  NOT NULL
);

-- ---------------------------------------------------------------------
-- Seed accounts
--   admin / S3cureAdmin!     (role admin)   -> the CSRF victim
--   alice / password123      (role user)    -> low-priv app user
-- The attacker does NOT know these; they bypass/extract them. The creds
-- are listed here only so an instructor can log in normally to verify.
-- ---------------------------------------------------------------------
INSERT INTO users (username, password, email, role) VALUES
    ('admin', MD5('S3cureAdmin!'), 'admin@lab.local',  'admin'),
    ('alice', MD5('password123'),  'alice@lab.local',  'user');

INSERT INTO products (name, price) VALUES
    ('USB Rubber Ducky', '49.99'),
    ('WiFi Pineapple',   '199.99'),
    ('Proxmark3 RDV4',   '320.00'),
    ('Flipper Zero',     '169.00');

INSERT INTO comments (user_id, body) VALUES
    (2, 'Great shop, fast shipping!'),
    (2, 'Does the Pineapple ship to the EU?');

-- ---------------------------------------------------------------------
-- Application DB account privileges.
-- The mysql image already created 'appuser' (MYSQL_USER) with rights on
-- appdb.  We additionally grant the GLOBAL FILE privilege, which — with
-- secure_file_priv pointed at the shared dump volume — enables the
-- UNION ... INTO OUTFILE webshell drop in Attack 1.
-- (Overly-broad privilege = the vulnerability being demonstrated.)
-- ---------------------------------------------------------------------
GRANT FILE ON *.* TO 'appuser'@'%';
FLUSH PRIVILEGES;
