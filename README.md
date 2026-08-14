# Secure Password Reset Token System

## Overview

This project implements a secure Password Reset workflow using PHP and MySQL.

Users can request a password reset link using their registered email address. A secure random token is generated, stored in the database with a one-hour expiration time, and used to reset the password securely.

---

## Features

- Forgot Password Form
- Secure Token Generation
- Token Expiration (1 Hour)
- Password Reset Form
- Password Strength Meter
- Password Match Validation
- BCrypt Password Hashing
- Delete Used Token
- MySQL Database Integration

---

## Technologies Used

- PHP
- MySQL
- HTML
- CSS
- JavaScript
- XAMPP

---

## Database

### users

- id
- username
- email
- password

### password_resets

- id
- email
- token
- expires_at
- created_at

---

## Security Features

- Cryptographically secure reset token
- Token expires after one hour
- Password stored using password_hash()
- Used token deleted after password reset
- Prevents expired token reuse

---

## Workflow

1. User enters email.
2. System checks if email exists.
3. Secure token is generated.
4. Token is stored with expiration time.
5. User opens reset link.
6. Token is validated.
7. User enters new password.
8. Password is hashed.
9. Password updated.
10. Reset token deleted.

---

## Screenshots

(Add screenshots here)

---

## Author

Vasu Nayak