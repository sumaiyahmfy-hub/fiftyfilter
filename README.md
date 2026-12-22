# FiftyFilter (admin side)

1. Run your SQL script in Oracle as user PHOTOGRAPHY (tables must exist).
2. Install PHP 8+ and Oracle Instant Client, then enable `extension=oci8_19` (or your version) in php.ini.
3. Put your password and connection string in `config/db.php`.
4. In the VS Code terminal, inside this folder:
   - `php setup_admin.php` (once)
   - `php -S localhost:8000`
5. Open http://localhost:8000 and log in: admin@fiftyfilter.com / admin123

`user/` and `photographer/` are empty, ready for those sides.
