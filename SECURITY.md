# Security policy

## Report a vulnerability

Report privately to the maintainers using GitHub's **Report a vulnerability** option when available. Otherwise email info@glofora.com with the subject “View Once security report”. Start with the affected version, impact and a minimal example using synthetic data. Request a secure channel before sharing sensitive details. Never include live links, user content, credentials or database copies in issues or reports.

Only the latest main branch is maintained. There is no independent security certification or guaranteed response time.

## Trust and retention

- Server operators, application code and anyone controlling the server can access plaintext. Passwords are processed on the server. A timed chat keeps an encrypted derived key in the unlocked session. Replies use application-managed encryption.
- Treat each URL like a secret. The server assigns a random ID per chat and browser session. This limits message deletion to the author or creator. Names and quoted text are user-provided and do not verify a person’s identity. Losing the session or clearing the creator cache can revoke moderation rights. Anyone who receives an unprotected link may access the room. A forwarding service, email provider or link scanner may learn metadata.
- The app does not cache decrypted initial message bodies or attachments. Session, activity and delivery metadata can remain after content expires. Deletion cannot retract downloads, screenshots, backups, browser history or external logs. Run the scheduler for cleanup on low-traffic hosts. Request-triggered cleanup also remains active.
- File checks reduce risk but cannot guarantee safe content or prove that audio came from a microphone. Treat downloads as untrusted.
- Use separate secrets per installation. Rotate exposed credentials, invalidate affected sessions and review access logs. Plan key changes before rotating APP_KEY because existing ciphertext may become unreadable.

## Maintainer checklist

Review dependency alerts, run both test suites, check the staged file list and scan history for secrets before publishing. Enable private vulnerability reporting, secret scanning, push protection and Dependabot alerts where available. Never import a deployment directory, production history or live database.
