INFINITY GYM - PHP MVC MINI PROJECT

INSTALLATION
1. Copy the infinity-gym folder to your local server folder (htdocs/www).
2. Create/import the MySQL database using:
   sql/IMPORT_THIS.sql
3. Edit config/database.php if your MySQL username/password are different.
4. Open the project in your browser.

ACCOUNT SYSTEM UPDATE
- Registration now asks for: first name, last name, email address, optional phone number, password, password confirmation, and terms acceptance.
- Login now uses email + password instead of username + password.
- Passwords are securely hashed with password_hash().
- Email is unique in the users table.

IMPORTANT
If you already imported an older version of the database, re-import sql/IMPORT_THIS.sql because the users table structure changed from username to email-based accounts.

IMPORTANT FIX:
This version includes an automatic database compatibility fix. If you already imported the old database that had username only, the site will add email, first_name, last_name, and phone automatically when you open register/login.


IMPORTANT FIX:
If registration still does not work, open phpMyAdmin, select database infinity_gym, then import sql/RESET_DATABASE.sql. This fully resets the demo database.
In this version, using the same email again updates the local demo account and logs in instead of blocking registration.
