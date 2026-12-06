# Visual Tech

Static website and PHP contact-form backend for Visual Tech.

## GitHub Pages

The GitHub Actions workflow deploys `index.html` and `assets/` as a static site.
GitHub Pages does not run PHP, so the contact form backend is included in this
repository for PHP-capable hosting but is not available on the Pages deployment.

## PHP backend configuration

The backend requires PHP, MySQL, and the included PHPMailer library. Configure
these environment variables on the PHP host:

- `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USERNAME`, `DB_PASSWORD`
- `SMTP_USERNAME`, `SMTP_APP_PASSWORD`, `ENQUIRY_RECIPIENT`

For local development, the database defaults to `localhost:3306` with database
`visual_tech` and user `root`. Do not commit credentials or `.env` files.
