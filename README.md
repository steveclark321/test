# KEANE BUILDER CONSULTING LLC

Premium corporate website for KEANE BUILDER CONSULTING LLC — Lake Worth, Florida.

**Address:** 3080 Buccaneer Road, Lake Worth, FL 33462  
**Email:** info@keanebuilderconsulting.com

## Local development

```bash
php -S 127.0.0.1:8080 router.php
```

## Shared hosting (cPanel)

Upload project files to `public_html`. Apache `.htaccess` provides clean URLs. Configure mail in `php-api/config.php` if needed.

## Forms

Enquiry and contact forms POST to `/api/enquiry` and `/api/contact`.
On PHP hosting this maps to `php-api/`. On Vercel, Node handlers in `/api` deliver to `info@keanebuilderconsulting.com`.
