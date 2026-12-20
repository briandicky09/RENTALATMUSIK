# Contributing to RENTALATMUSIK

Thank you for your interest in improving **RENTALATMUSIK**!

## Local Setup

1. Clone the repository and configure your MySQL database (`rental_alat_musik`).
2. Update database credentials in `config/database.php` if needed.
3. Run the built-in PHP server:
   ```bash
   php -S localhost:8000
   ```

## Checks Before Submitting a PR

Run syntax checks across all PHP files:

```bash
find . -type f -name '*.php' -not -path './.git/*' -print0 | xargs -0 -n1 php -l
```

## Pull Request Guidelines

- Keep changes focused on a single feature or bug fix.
- Do not commit real credentials, database dumps with private data, or local environment files.
- Use PDO prepared statements for all database queries and `e()` when rendering dynamic HTML output.
