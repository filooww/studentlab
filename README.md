## 📋 Table of Contents

- [About the Project](#about-the-project)
- [Features](#features)
- [Tech Stack](#tech-stack)
- [Project Structure](#project-structure)
- [Installation & Setup](#installation--setup)
- [Database](#database)
- [Security](#security)
- [Author](#author)

---

## About the Project

**PHP Academy** is an educational web project built to demonstrate a full development cycle — from UI layout to server-side form handling and database integration.

The site acts as a PHP online course platform and allows users to:
- browse information about the course, curriculum, and benefits;
- submit an enrollment application via a form;
- store applications in a MySQL database;
- view submitted applications in a table on the site.

---

## Features

| Feature | Description |
|---|---|
| 🏠 Home Page | Course overview, stats, and call-to-action buttons |
| 📋 Curriculum | Three learning modules described |
| ✅ Benefits | Six key advantages of the course |
| 📝 Enrollment Form | Fields for name, email, track, and comment |
| 🗄️ MySQL Storage | Submissions saved to the `requests` table |
| 📊 Applications Table | Displays the latest 10 submissions |
| 🌗 Dark / Light Theme | Theme toggle with `prefers-color-scheme` support |
| 📱 Responsive Design | Works correctly on mobile, tablet, and desktop |

---

## Tech Stack

**Frontend**
- HTML5 — semantic markup
- CSS3 — custom properties, Flexbox, Grid, `clamp()`, media queries
- JavaScript — theme toggle, mobile menu

**Backend**
- PHP 8 — POST form handling and server-side validation

**Database**
- MySQL — application storage
- PDO — secure connection and prepared statements

**Deploy**
- Hosting with PHP + MySQL support
- Domain: `xo.je`

---

## Project Structure

```
php-academy/
├── index.php       # Main file — all logic and markup
├── style.css       # Styles
├── main.js         # Animations
└── README.md       # Project documentation
```

---

## Installation & Setup

### Local via XAMPP / OpenServer

1. **Clone the repository** into the server folder:
   ```bash
   git clone https://github.com/filooww/studentlab.git
   ```
   Place the folder inside `htdocs` (XAMPP) or `domains` (OpenServer).

2. **Start the server** — Apache and MySQL must be running.

3. **Create the database.** Open phpMyAdmin and run the SQL:
   ```sql
   CREATE DATABASE IF NOT EXISTS studenthub
     CHARACTER SET utf8mb4
     COLLATE utf8mb4_unicode_ci;

   USE studenthub;

   CREATE TABLE IF NOT EXISTS requests (
     id         INT AUTO_INCREMENT PRIMARY KEY,
     name       VARCHAR(100)  NOT NULL,
     email      VARCHAR(150)  NOT NULL,
     topic      VARCHAR(150)  NOT NULL,
     message    TEXT          NOT NULL,
     created_at TIMESTAMP     DEFAULT CURRENT_TIMESTAMP
   );
   ```

4. **Configure the connection** at the top of `index.php`:
   ```php
   $host = 'localhost';
   $db   = 'studenthub';
   $user = 'root';
   $pass = '';        // your MySQL password if set
   ```

5. Open in the browser:
   ```
   http://localhost/php-academy/
   ```

---

## Database

### Table `requests`

| Field | Type | Description |
|---|---|---|
| `id` | INT AUTO_INCREMENT | Unique identifier |
| `name` | VARCHAR(100) | Student name |
| `email` | VARCHAR(150) | Student email |
| `topic` | VARCHAR(150) | Selected learning track |
| `message` | TEXT | Application comment |
| `created_at` | TIMESTAMP | Date and time of submission |

---

## Security

- **Server-side validation** — empty field checks and email format validation via `filter_var()`
- **PDO Prepared Statements** — protection against SQL injection
- **htmlspecialchars()** — output escaping to prevent XSS
- **trim()** — whitespace removal from user input

---

## Author

**Ivan Pavlenko**  
Group: KMP-22-2/9  
Discipline: Web Programming  
Instructor: Oleg Hetman  
Year: 2026
