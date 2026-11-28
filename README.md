# Secure Login Lab (Security Demo)

Web Engineering Semester Mini Project.
It shows common web attacks next to their defenses.

**Run it only on your own computer (localhost). The "vulnerable" pages are unsafe on purpose.**

## Setup (XAMPP)

1. Start **Apache** and **MySQL** in the XAMPP Control Panel.
2. Copy the folder `secure-login-lab` into `C:\xampp\htdocs\`.
3. Open `http://localhost/phpmyadmin`, go to the **SQL** tab, paste the contents of `setup.sql`, click **Go**.
   (Run it again any time to reset the database.)
4. Open `http://localhost/secure-login-lab/`.

If you changed your MySQL password, edit it in `config.php`.

Test accounts: `admin / admin123` and `student / student123`.

## Files

| File | What it does |
|---|---|
| `setup.sql` | Creates the database, 3 tables and the test users |
| `config.php` | Connects to MySQL (included by every page) |
| `index.php` | Menu |
| `login_vulnerable.php` | Login open to SQL injection |
| `login_secure.php` | Prepared statements, password_verify, CSRF token, lockout |
| `dashboard.php` | Page for logged-in users, with two change-password forms |
| `change_password_vulnerable.php` | No CSRF token (unsafe) |
| `change_password_secure.php` | Checks the CSRF token |
| `csrf_attack.html` | Fake "evil" page for the CSRF demo |
| `xss_vulnerable.php` / `xss_secure.php` | Comments page without / with `htmlspecialchars()` |
| `logout.php` | Ends the session |

## Demo script

### 1. SQL injection
1. Open **Vulnerable login**. Username `admin' #`, any password. You are logged in without the password.
2. Try username `x` and password `' OR '1'='1`. Also works. Look at the query printed under the form.
3. Try the same on **Secure login**. It says "Wrong username or password."

### 2. XSS
1. Open **Vulnerable comments**. Post `<script>alert('XSS')</script>`. A popup appears.
2. Open **Secure comments**. The same comment is shown as plain text.
3. Click "Clear all comments" when done.

### 3. CSRF
1. Log in on **Secure login** (admin / admin123) so you reach the dashboard.
2. In a new tab, open `csrf_attack.html` (use `http://localhost/secure-login-lab/csrf_attack.html`).
3. Click the first button (no token): the password is changed to `hacked123`. The dashboard shows a message.
4. Go back to the login page and log in again with the new password to prove it.
5. Click the second button (fake token): "Blocked! Invalid CSRF token."
6. Run `setup.sql` again to reset the passwords.

Note: a real attacker would host the page on another website. We use the same localhost so the
browser sends your login cookie. Modern browsers have extra protection (SameSite cookies), but a CSRF token
is still the standard defense.

### 4. Brute-force lockout
1. On **Secure login** enter `student` with a wrong password 3 times.
2. The 3rd time the account is locked for 60 seconds. Even the correct password is refused.
3. After a minute, the correct password works again.

## Things this project does NOT do (limits)
- No registration page, no HTTPS, no "forgot password".
- The lockout is per account only.
- It is a learning demo, not production code.
