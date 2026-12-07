LAELO DESIGNS — WINDOWS XAMPP INSTALLATION
==========================================

REQUIREMENTS
- Windows 10 or 11
- XAMPP with Apache, PHP 8.1+ and MySQL/MariaDB
- A modern browser

1. INSTALL XAMPP
Download XAMPP from https://www.apachefriends.org/
Run the installer. Install to C:\xampp (recommended).
Open the XAMPP Control Panel and start Apache and MySQL.
If Apache cannot start, another program may be using ports 80/443 (often IIS).
Resolve the port conflict in XAMPP before continuing.

2. COPY WEBSITE FILES
Extract laelo_designs.zip.
Copy the entire laelo_designs folder into:
C:\xampp\htdocs\laelo_designs

Check that this file exists:
C:\xampp\htdocs\laelo_designs\index.php

3. CHECK DATABASE SETTINGS
Open:
C:\xampp\htdocs\laelo_designs\config\config.php

Default XAMPP MySQL settings:
DB_HOST = localhost
DB_NAME = laelo_designs
DB_USER = root
DB_PASS = ''
If you have set a MySQL root password, enter it as DB_PASS.

4. INSTALL DATABASE AND ADMIN ACCOUNT
In your browser open:
http://localhost/laelo_designs/install.php

Enter your administrator name, email and a strong password (10+ characters).
Click Install website. The installer creates the database and all tables.
When successful, click Go to admin login.

If the installer reports a connection error, check that MySQL is running and
that config/config.php contains the correct MySQL username/password.

5. OPEN YOUR WEBSITE
Public website:
http://localhost/laelo_designs/

Admin login:
http://localhost/laelo_designs/admin/login.php

Sign in with the email and password created in step 4.

6. PERSONALISE WHATSAPP AND EMAIL
In the admin panel open Settings.
Enter your WhatsApp number in international format, digits only.
Example Zambia format: 260971234567 (replace with your own number).
Enter your contact email and save.

7. ADD CONTENT
- Categories: create categories before writing articles if needed.
- Blog posts: add a title, excerpt, article text, optional cover image and set
  status to Published. Draft posts are not visible publicly.
- Portfolio uploads: add an image or video and a project title.
- Comments: approve or reject visitor comments in the Comments section.
- Subscribers: view the email addresses collected through the newsletter form.

8. UPLOAD LIMITS
This project accepts portfolio images and videos up to 25 MB.
If PHP rejects a larger file, edit C:\xampp\php\php.ini:
upload_max_filesize = 25M
post_max_size = 30M
Then restart Apache.
For video files, use MP4 (H.264 video + AAC audio) for widest browser support.

9. IMPORTANT SECURITY STEPS
- After successful installation, delete install.php and database.sql from the
  web folder. Keep a private backup of database.sql elsewhere if desired.
- Change any default/weak MySQL credentials.
- Use a unique, strong administrator password.
- Keep XAMPP and PHP updated.
- Do not expose XAMPP directly to the public internet. XAMPP is intended for
  local development. For a live website, use reputable PHP/MySQL hosting and
  enable HTTPS.
- Back up the database and uploads folder regularly.
- Newsletter subscription currently stores opt-in addresses; it does not send
  bulk email. Connect a compliant email service to send newsletters.
- Contact form is WhatsApp/email-link based; it does not store enquiries.

10. TROUBLESHOOTING
Blank page / PHP error:
  Check C:\xampp\apache\logs\error.log and confirm PHP 8.1+.
Database connection error:
  Start MySQL in XAMPP and verify config/config.php.
Uploads fail:
  Confirm the uploads folder exists and is writable by Apache. Check php.ini
  upload_max_filesize and post_max_size, then restart Apache.
404:
  Confirm folder name and URL match htdocs\laelo_designs.

PROJECT NOTES
- Built with PHP, MySQL, HTML, CSS and JavaScript.
- Uses PDO prepared statements, password_hash/password_verify, CSRF tokens,
  output escaping and MIME-checked uploads.
- Blog article body is plain text with preserved line breaks (not a rich-text
  HTML editor). Avoid pasting raw HTML into the article editor.
