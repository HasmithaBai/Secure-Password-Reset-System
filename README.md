# 🔐 Secure Password Reset Token System

## 📌 Overview

This project implements a secure **Password Reset Token System** using **PHP** and **MySQL**.

Users can request a password reset link using their registered email address. A cryptographically secure reset token is generated, stored in the database with a one-hour expiration time, and used to securely reset the user's password.

---

## ✨ Features

- Forgot Password Form
- Secure Token Generation using `random_bytes()`
- One-Hour Token Expiration
- Password Reset Form
- Password Strength Meter
- Real-Time Password Match Validation
- BCrypt Password Hashing using `password_hash()`
- Automatic Deletion of Used Reset Tokens
- MySQL Database Integration

---

## 🛠 Technologies Used

- PHP
- MySQL
- HTML5
- CSS3
- JavaScript
- XAMPP

---

## 🗄 Database

### users

| Column | Description |
|---------|-------------|
| id | User ID |
| username | Username |
| email | Registered Email |
| password | Hashed Password |

### password_resets

| Column | Description |
|---------|-------------|
| id | Reset Request ID |
| email | User Email |
| token | Secure Reset Token |
| expires_at | Token Expiration Time |
| created_at | Record Creation Time |

---

## 🔒 Security Features

- Cryptographically secure password reset token generation
- One-hour token expiration
- Secure password hashing using BCrypt (`password_hash()`)
- Automatic deletion of used reset tokens
- Protection against expired or reused tokens
- Password strength meter
- Client-side password confirmation validation

---

## 🔄 Workflow

1. User enters the registered email address.
2. System verifies whether the email exists.
3. A secure reset token is generated.
4. The token is stored in the database with a one-hour expiration time.
5. A password reset link is generated.
6. User opens the password reset link.
7. System validates the reset token.
8. User enters a new password.
9. Password strength and confirmation are validated.
10. Password is securely hashed using BCrypt.
11. User password is updated in the database.
12. The used reset token is automatically deleted.

---

# 📷 Screenshots

## 1. Database Connected Successfully

Shows that the PHP application is successfully connected to the MySQL database.

![Database Connected](screenshots/01_database_connected.png)

---

## 2. Forgot Password Page

User enters the registered email address to request a password reset link.

![Forgot Password](screenshots/02_forgot_password_page.png)

---

## 3. Password Reset Link Generated

A secure password reset link containing a unique token is generated.

![Password Reset Link](screenshots/03_password_reset_link.png)

---

## 4. Reset Password Form

User enters a new password after the reset token has been successfully validated.

![Reset Password Form](screenshots/04_reset_password_form.png)

---

## 5. Password Strength Meter

The application checks password strength in real time and displays a strength indicator.

![Password Strength Meter](screenshots/05_password_strength_meter.png)

---

## 6. Password Updated Successfully

Confirmation page displayed after the password has been successfully updated.

![Password Updated Successfully](screenshots/06_password_updated_successfully.png)

---

## 🚀 How to Run

1. Install **XAMPP**.
2. Start **Apache** and **MySQL**.
3. Copy the project folder into the **htdocs** directory.
4. Create the database **password_reset_db**.
5. Create the required tables:
   - `users`
   - `password_resets`
6. Update the database credentials in `db.php`.
7. Open the project in your browser:

```
http://localhost/PasswordResetProject/forgot_password.html
```

---

## 📁 Project Structure

```
PasswordResetProject/
│── screenshots/
│   ├── 01_database_connected.png
│   ├── 02_forgot_password_page.png
│   ├── 03_password_reset_link.png
│   ├── 04_reset_password_form.png
│   ├── 05_password_strength_meter.png
│   ├── 06_password_updated_successfully.png
│   ├── 07_users_table.png
│   └── 08_password_resets_table.png
│
│── db.php
│── forgot_password.html
│── forgot_password.php
│── reset_password.php
│── update_password.php
│── test_connection.php
│── README.md
```

---

## 👨‍💻 Author

**Hasmitha Bai**

GitHub: https://github.com/HasmithaBai

---

## 📄 License

This project was developed for educational and learning purposes.