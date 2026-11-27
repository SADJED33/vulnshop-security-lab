/* =====================================================================
 * backup-helper  —  the deliberate LOCAL PRIVILEGE ESCALATION vector.
 *
 * Installed SUID-root (mode 4755, owner root) in the web container.
 * It is meant to look like a convenience "nightly backup" helper the
 * sysadmin left behind so the low-priv web user can trigger backups.
 *
 * The flaw: it calls tar by a RELATIVE name via system(), so the shell
 * resolves `tar` through $PATH. Because it setuid(0)'s first, the shell
 * (and therefore whatever `tar` is first in $PATH) runs as root. A
 * low-priv attacker who controls $PATH gets root code execution.
 *
 * This is the single, real, exploitable privesc both Attack 1 (SQLi
 * webshell) and Attack 3 (upload webshell) chain into.
 * ===================================================================== */
#include <stdlib.h>
#include <unistd.h>

int main(void) {
    /* Drop to the real root identity so the child shell keeps euid 0
       (prevents /bin/sh from dropping privileges). */
    setuid(0);
    setgid(0);

    /* VULNERABLE: relative program name, inherited PATH. */
    system("tar -czf /var/backups/webroot.tar.gz -C /var/www html 2>/dev/null");
    return 0;
}
