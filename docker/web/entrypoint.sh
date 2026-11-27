#!/bin/sh
# Web container entrypoint.
#  - make sure the shared INTO OUTFILE dump dir exists and is world-usable
#    so MySQL (other container, different uid) can drop files Apache reads.
#  - then hand off to the normal Apache foreground startup.
set -e

DUMP=/var/www/html/vuln-sqli/dump
mkdir -p "$DUMP"
chmod 0777 "$DUMP" || true

# uploads dir must be writable by the web server (the upload "feature").
mkdir -p /var/www/html/vuln-upload/uploads
chmod 0777 /var/www/html/vuln-upload/uploads || true

exec apache2-foreground
