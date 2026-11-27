FROM php:8.2-apache

# --- PHP extensions the app needs ---
RUN docker-php-ext-install mysqli pdo_mysql \
 && docker-php-ext-enable mysqli

# MySQL writes SELECT ... INTO OUTFILE files mode 0640 owned by the mysql
# user/group (GID 999 in the db container). For Apache (www-data) to read
# the dropped webshell, add www-data to GID 999 so the group-read bit
# applies. (The shared-GID misconfiguration is itself a least-privilege
# lesson in the report.)
RUN groupadd -g 999 sqlshare 2>/dev/null || true \
 && usermod -aG 999 www-data

# --- lax php.ini for the lab ---
COPY php.ini /usr/local/etc/php/conf.d/zz-lab.ini

# --- build + install the SUID-root privilege-escalation helper ---
# gcc is needed only to compile the helper; we leave tar present (the
# whole point is that the helper calls `tar` via PATH).
RUN apt-get update \
 && apt-get install -y --no-install-recommends gcc libc6-dev \
 && rm -rf /var/lib/apt/lists/*
COPY backup-helper.c /tmp/backup-helper.c
RUN gcc -O2 -o /usr/local/bin/backup-helper /tmp/backup-helper.c \
 && chown root:root /usr/local/bin/backup-helper \
 && chmod 4755 /usr/local/bin/backup-helper \
 && rm -f /tmp/backup-helper.c \
 && mkdir -p /var/backups

# A couple of "sensitive" root-owned files so post-root demos have a target.
RUN echo 'FLAG{root_access_achieved_in_lab}' > /root/flag.txt \
 && chmod 600 /root/flag.txt

# --- entrypoint fixes volume perms then starts Apache ---
COPY entrypoint.sh /usr/local/bin/lab-entrypoint.sh
RUN chmod +x /usr/local/bin/lab-entrypoint.sh

EXPOSE 80
ENTRYPOINT ["/usr/local/bin/lab-entrypoint.sh"]
