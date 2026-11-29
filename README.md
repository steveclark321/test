# KEANE BUILDER CONSULTING LLC

Premium corporate website for KEANE BUILDER CONSULTING LLC — building and construction consulting based in Lake Worth, Florida.

## Pages

- `/` Home
- `/about` About Us
- `/services` Services
- `/our-approach` Our Approach
- `/project-enquiries` Project Enquiries
- `/contact` Contact Us
- `/privacy-policy` Privacy Policy
- `/terms` Terms of Use

## Shared hosting (cPanel)

Upload the repository contents to `public_html`. Apache + PHP required for clean URLs and form endpoints.

Configure optional settings in `php-api/config.php` (mail / webhook). Forms deliver to `info@keanebuilderconsulting.com`.

Local preview:

```bash
php -S 127.0.0.1:8080 router.php
```

## Vercel / GitHub

Static HTML is built into `public/` via:

```bash
npm run build
```

Serverless form handlers live in `/api`. Optional environment variables:

- `CONTACT_EMAIL` (default: info@keanebuilderconsulting.com)
- `RESEND_API_KEY` / `FROM_EMAIL` for Resend delivery
- Without Resend, delivery uses FormSubmit (confirm the activation email once)

## Brand

Navy `#142435` · Charcoal `#202A32` · Warm white `#F7F7F4` · Copper `#B47A4C`  
Fonts: Manrope (headings), DM Sans (body)
