# RMAC Website & Management System

A PHP and MySQL-based website with an integrated administration panel for managing website content, services, portfolio projects, team members, messages, and general settings.

## Features

### Public Website

- Responsive website interface.
- Services and portfolio presentation.
- Team members section.
- Contact and message functionality.

### Admin Dashboard

- Secure administrator login.
- Dashboard overview and statistics.
- Services management.
- Portfolio management.
- Team members management.
- Contact messages management.
- Website settings management.

## Technologies Used

- **Backend:** PHP
- **Database:** MySQL
- **Frontend:** HTML, CSS, JavaScript
- **Local Development Environment:** XAMPP
- **Database Management:** phpMyAdmin

## Project Structure

```text
rmac/
├── index.php
├── config.php
├── database.sql
├── assets/
│   ├── css/
│   │   ├── style.css
│   │   └── admin.css
│   └── js/
│       └── main.js
├── includes/
│   ├── header.php
│   └── footer.php
├── admin/
│   ├── index.php
│   ├── login.php
│   ├── logout.php
│   ├── dashboard.php
│   ├── services.php
│   ├── portfolio.php
│   ├── team.php
│   ├── messages.php
│   ├── stats.php
│   ├── settings.php
│   └── includes/
│       ├── admin_header.php
│       └── admin_footer.php
└── uploads/
```

## Requirements

- XAMPP
- PHP with PDO MySQL support
- MySQL or MariaDB

## Installation and Setup

### 1. Clone the Repository

Open Command Prompt or PowerShell:

```bash
git clone https://github.com/ALI-MOUSA1/rmac_site.git
```

### 2. Move the Project into XAMPP

Place the project inside:

```text
C:\xampp\htdocs\php\rmac
```

### 3. Start the Local Server

1. Open the XAMPP Control Panel.
2. Click **Start** next to Apache.
3. Click **Start** next to MySQL.
4. Make sure both services are running.

No additional PHP server command is required when using XAMPP.

### 4. Create the Database

1. Open phpMyAdmin:

   [http://localhost/phpmyadmin/](http://localhost/phpmyadmin/)

2. Create a database named:

   `rmac_site`

3. Open the newly created database.

4. Select the **Import** tab.

5. Choose the `database.sql` file from the project folder.

6. Click **Import** or **Go** to execute the SQL file.

### 5. Configure the Database Connection

Open `config.php` and configure your database settings according to your local MySQL installation.

Example XAMPP configuration:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'rmac_site');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_PORT', '3307');
```

**Note:** Port `3307` is used in the development environment described here. If your MySQL installation uses another port, update this value accordingly.

Do not publish real database passwords or production credentials in a public repository.

## Running the Website

After starting Apache and MySQL, open:

**Public Website**

[http://localhost/php/rmac/](http://localhost/php/rmac/)

**Admin Login Panel**

[http://localhost/php/rmac/admin/](http://localhost/php/rmac/admin/)

## Admin Panel Login

Use the following local development credentials:

| Field    | Value      |
| -------- | ---------- |
| Username | `admin`    |
| Password | `admin123` |

After successful login, you will be redirected to the administration dashboard.

**Security recommendation:** Change the temporary password immediately. Never use these example credentials on a production server.

## Git Commands

To check changes:

```bash
git status
```

To add the updated README:

```bash
git add README.md
```

To commit the changes:

```bash
git commit -m "docs: improve project README"
```

To push the changes to the remote repository:

```bash
git push origin master
```

## Project Repository

GitHub: [https://github.com/ALI-MOUSA1/rmac_site](https://github.com/ALI-MOUSA1/rmac_site)

---

**RMAC Website & Management System**
Developed using PHP, MySQL, HTML, CSS, and JavaScript.
