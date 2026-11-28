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
    -- Widened to VARCHAR(255) so two hash formats can coexist:
    --   * the SEED accounts keep unsalted MD5 (32 hex chars) so Attack 1's
    --     UNION-dump-then-crack PoC still works exactly as documented;
    --   * accounts created via the new register.php store a bcrypt hash
    --     (~60 chars) from password_hash() — the SAFE registration path.
    -- login.php verifies either format.
    password VARCHAR(255) NOT NULL,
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
-- books: the shop's catalogue AND the UNION-injection / INTO OUTFILE
-- target for Attack 1. The public search endpoint selects 3 columns
-- (id, title, price) from here — still exactly 3 columns, so every
-- documented UNION payload (which supplies its own 3 columns) is
-- unaffected by the products->books retheme.
-- ---------------------------------------------------------------------
CREATE TABLE books (
    id    INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(128) NOT NULL,
    price VARCHAR(32)  NOT NULL,
    cover VARCHAR(128) NOT NULL DEFAULT ''
);

-- ---------------------------------------------------------------------
-- Seed accounts
--   admin / trustno1         (role admin)   -> target of the main chain
--   alice / password123      (role user)    -> low-priv app user
-- The attacker does NOT know these; the chain extracts the admin hash via
-- SQLi, then cracks it offline. The admin password is a deliberately weak,
-- rockyou-listed word so the crack step succeeds in seconds.
--   md5('trustno1') = 5fcfd41e547a12215b173ff47fdd3739   (stored unsalted)
-- ---------------------------------------------------------------------
INSERT INTO users (username, password, email, role) VALUES
    ('admin', '5fcfd41e547a12215b173ff47fdd3739', 'admin@chapterandverse.com',  'admin'),
    ('alice', MD5('password123'),                 'alice@chapterandverse.com',  'user');

-- Six real titles, mapped to the cover images already on disk under
-- app/assets/covers/ (cover1..cover6) and shown on the homepage marquee.
INSERT INTO books (title, price, cover) VALUES
    ('Clean Code',                            '39.99', '/assets/covers/cover1.jpg'),
    ('The Pragmatic Programmer',              '44.99', '/assets/covers/cover2.jpg'),
    ('Design Patterns',                       '54.99', '/assets/covers/cover3.jpg'),
    ('The Web Application Hacker''s Handbook', '49.99', '/assets/covers/cover4.jpg'),
    ('Introduction to Algorithms',            '89.99', '/assets/covers/cover5.jpg'),
    ('The Art of Exploitation',               '39.99', '/assets/covers/cover6.jpg');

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
