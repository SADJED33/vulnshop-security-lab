# VulnShop — Intentionally Vulnerable Web App (Cybersecurity Lab)

A from-scratch PHP/MySQL lab demonstrating **three independent attack chains**.
Built for a university cybersecurity project.

> ⚠️ **Deliberately insecure.** Run only inside this Docker lab on a host you
> control. Never expose it to any network you do not own.

## Run it

```bash
docker compose up -d --build     # build web image + start web & db
# wait ~20s for MySQL to initialise
```

Open **http://localhost:8088**.

| Account | Password      | Role  |
|---------|---------------|-------|
| admin   | `trustno1`    | admin |
| alice   | `password123` | user  |

(The attacker is assumed not to know these — the chain extracts and cracks the
admin credentials. The admin password is a deliberately weak, rockyou-listed
word so the offline crack step succeeds.)

## The attack chain

One continuous chain — each step unlocks the next, ending in root:

1. **SQL injection** (`app/vuln-sqli/`) → UNION-dump the admin's MD5 password hash.
2. **Offline crack** (hashcat / John + rockyou.txt) → recover the plaintext `trustno1`.
3. **Admin login → upload → RCE** (`app/login.php` → `app/vuln-upload/`) → the upload
   feature is admin-only; logging in as admin unlocks it; upload a PHP webshell.
4. **Local privilege escalation** (`docker/web/` SUID helper) → **root**.

Secondary (bonus) finding, not part of the main chain:
**Stored XSS → CSRF** in `app/vuln-xss-csrf/`.

Step-by-step exploitation: [`ATTACK_FLOW.md`](ATTACK_FLOW.md).
Vulnerabilities, impact, and fixed code: [`REPORT.md`](REPORT.md).

## Reset / tear down

```bash
docker compose down -v                 # stop + wipe DB and dropped shells
docker compose down -v --rmi local     # also remove the built image
```

## Layout

```
schema.sql              users/comments/books, seed data, FILE grant
docker-compose.yml      web (php:8.2-apache) + db (mysql:8.0), shared dump volume
docker/web/             Dockerfile, php.ini, SUID privesc helper, entrypoint
app/                    the application (landing, register, login, books, 3 vuln modules)
ATTACK_FLOW.md          narrated, screen-recording-ready walkthrough
REPORT.md               findings + remediation
```

> Note: the app listens on host port **8088** (8080 is commonly taken by XAMPP/
> WAMP on Windows). Change the mapping in `docker-compose.yml` if needed.
