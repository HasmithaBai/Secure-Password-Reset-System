# 🔐 Secure Password Reset Token System

## 📌 Overview

This project implements a secure **Password Reset Token System** using **PHP** and **MySQL**.

Users can request a password reset link using their registered email address. A cryptographically secure reset token is generated, stored in the database with a one-hour expiration time, and used to securely update the user's password.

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

- Cryptographically secure reset token generation
- Reset token expires after one hour
- Passwords stored securely using `password_hash()` (BCrypt)
- Used reset tokens are automatically deleted
- Prevents expired or reused reset tokens
- Password strength indicator
- Client-side password confirmation validation

---

## 🔄 Workflow

1. User enters their registered email address.
2. System checks whether the email exists.
3. A secure reset token is generated.
4. The token is stored in the database with a one-hour expiration.
5. A password reset link is generated.
6. User opens the reset link.
7. System validates the token.
8. User enters a new password.
9. Password strength and confirmation are validated.
10. Password is securely hashed using BCrypt.
11. User password is updated in the database.
12. The used reset token is deleted.

---

## 📷 Screenshots

### 1. Forgot Password Page

*(Add Screenshot Here)*

### 2. Password Reset Link Generated

*(Add Screenshot Here)*

### 3. Reset Password Form

*(Add Screenshot Here)*

### 4. Password Strength Meter

*(Add Screenshot Here)*

### 5. Password Updated Successfully

*(Add Screenshot Here)*

### 6. Users Table

*(Add Screenshot Here)*

### 7. Password Reset Table Structure

*(Add Screenshot Here)*

---

## 🚀 How to Run

1. Install XAMPP.
2. Start **Apache** and **MySQL**.
3. Copy the project into the `htdocs` folder.
4. Create the database `password_reset_db`.
5. Import the required tables (`users` and `password_resets`).
6. Update the database credentials in `db.php`.
7. Open the project in your browser:

```
http://localhost/PasswordResetProject/forgot_password.html
```

---

## 📁 Project Structure

```
PasswordResetProject/
│── db.php
│── forgot_password.html
│── forgot_password.php
│── reset_password.php
│── update_password.php
│── README.md
```

---

## 👨‍💻 Author

**Hasmitha Bai**

GitHub: https://github.com/HasmithaBai

---

## 📄 License

This project is created for learning and educational purposes.