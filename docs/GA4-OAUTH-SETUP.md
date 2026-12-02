# Disha Computer Classes GA4 OAuth setup (draft)
Purpose: read-only GA4 reporting for property 514983206. The existing public measurement tag remains independent.

## Hosting prerequisites
PHP 8.1+, OpenSSL, HTTPS, Composer and outbound HTTPS to Google.
Run Composer install in a trusted build environment; commit the generated composer.lock before merging. Deploy vendor dependencies with the application.
This change is a draft: no PHP CLI or Composer is available in the current workspace; dependency resolution, PHP lint and runtime checks remain required.

## Google Cloud
Use a dedicated Disha Computer Classes project. Enable Google Analytics Data API.
Configure OAuth branding for Disha Computer Classes, using the verified business domain and owner support email.
For initial testing use an External testing audience limited to the owner account dishacomputerclassespvtltd@gmail.com.
Scope: https://www.googleapis.com/auth/analytics.readonly only.
Create a Web application OAuth client with this exact authorized redirect URI:
https://dishacomputerclasses.com/admin/google-analytics.php
No browser JavaScript origin is required for this server-side flow.
Testing-mode refresh tokens may expire after seven days; review Google's production publishing and verification requirements before relying on unattended access.
Creating the credential and granting offline account access require the owner's approval.

## Hosting-only environment
JE_GOOGLE_CLIENT_ID: the Google Web application client ID.
JE_GOOGLE_CLIENT_SECRET: client secret, injected through hosting configuration.
JE_GOOGLE_TOKEN_FILE: absolute file path in an existing private directory OUTSIDE DOCUMENT_ROOT; directory should be owner-only (0700).
JE_GOOGLE_TOKEN_KEY: base64-encoded 32 random bytes, generated and stored on the host, never in Git.
Do not paste secrets into chat, repository files or browser JavaScript.
Preserve the encryption key securely; losing it requires reconnecting.
The token file is AES-256-GCM encrypted and written with 0600 permissions.

## Deployment and validation
1. Resolve and lock dependencies; PHP-lint admin/google-analytics.php.
2. Validate HTTPS and the existing admin login/session on staging.
3. Verify unauthenticated access cannot start OAuth or read reports.
4. Verify POST CSRF rejection, mismatched/expired/replayed OAuth state, denied consent, encryption-key errors and Google API errors.
5. Test successful authorization with a dedicated owner-controlled Google test account and property access.
6. Ensure callback codes are not retained in web/proxy access logs; the callback renders no external assets and immediately redirects after success.
7. Validate report metrics against the GA4 UI. Only then merge and deploy.
8. The admin page's report action refreshes an expired access token and stores refreshed tokens. No scheduled job is created.
9. To revoke access, use Google Account > Connections, then remove the private token file through hosting administration.

## Limits
This is an admin API connection, not public Google sign-in. It does not change GA4 configuration or grant Analytics edit permissions.
The existing admin authentication is reused. Review that admin account's credentials and hosting configuration before production deployment.
