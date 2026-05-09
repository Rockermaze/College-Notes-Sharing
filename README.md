# Ronnie's College Notes Gallery

A notes management system to upload, download, and manage course notes. Built with **core PHP** + **MySQLi** (works well on **XAMPP**).

## Screenshots

Ronnie's College Notes Gallery

![home](https://user-images.githubusercontent.com/16975766/28489136-9c9930a0-6ed8-11e7-85a0-af4d73f63cd7.png)



Ronnie's College Notes Gallery Admin Panel

![admin](https://user-images.githubusercontent.com/16975766/28489144-e2c938ae-6ed8-11e7-90f2-f104f34eeabb.png)


## Demo (original project)
[College Notes Gallery](https://www.youtube.com/watch?v=oJ7rNVoCPG0&t)

## Requirements

- PHP 7.4+ recommended (works best on modern XAMPP)
- MySQL / MariaDB
- Apache (XAMPP includes this)

## Installation (XAMPP on Windows)

- Put this folder inside XAMPP’s web root:
  - `C:\xampp\htdocs\College-Notes-Gallery-master`
- Start **Apache** and **MySQL** from the XAMPP control panel
- Create and import the database:
  - Open `http://localhost/phpmyadmin/`
  - Create a database named **`notes`**
  - Import `db/notes.sql`
- Configure database/app settings:
  - Edit `includes/config.php`
  - If your MySQL user/password differ, update `DB_USER` / `DB_PASS` / `DB_NAME`
- Open the app:
  - `http://localhost/College-Notes-Gallery-master/`

## Personalization (Ronnie)

- App name is controlled by `APP_NAME` in `includes/config.php` (default: **Ronnie's College Notes Gallery**)

## Default login details

These come from the included SQL dump (`db/notes.sql`).

1. Admin:

username: root

password: adminroot

2. User:

username: user

password: userpass

## Main features

- Multiple user access:  Allows multiple type of users(teacher/student/admin) to login 
- Functional Admin panel:  Allows admins to manage the whole system
- CRUD functionalities:  Allows all users to create,read,update and delete their notes in a managed format 
- Profile update option:  Allows users to update their profile/account details  
- Secure registration and login option for users
- Allows students and teachers to download/upload their course notes easily
- Allows users to recover their password using forgot password option (local/dev uses an on-screen reset link unless you wire up email)

## Password recovery (local/dev)

Email sending is not bundled/configured by default.
On local/dev setups the recovery page will generate a token and show the reset link on-screen.

## Roadmap
- Add pagination for notes
- Add login with facebook and google+ option
- Add search notes option

## Issues

Please log any issues found in the repository 

## License

MIT
