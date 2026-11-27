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

| Account | Password       | Role  |
|---------|----------------|-------|
| admin   | `S3cureAdmin!` | admin |
| alice   | `password123`  | user  |

(The attacker is assumed not to know these — Attack 1 extracts them.)

## The three attacks

1. **SQL Injection → Webshell → Root** — `app/vuln-sqli/`
2. **Stored XSS → CSRF** — `app/vuln-xss-csrf/`
3. **Unrestricted Upload → RCE → Root** — `app/vuln-upload/`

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
