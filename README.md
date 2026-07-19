# Student Management System

A simple CRUD (Create, Read, Update, Delete) web application built with **Core PHP** and **MySQL**, created as a learning project to practice fundamental server-side web development concepts without using a framework.

## Features

- **Add Students** — Create new student records via a form (name, email, age, course)
- **View Students** — List all student records in a table
- **Edit Students** — Update existing student records
- **Delete Students** — Remove student records
- **Server-Side Validation** — Validates required fields, a valid email format, and a valid numeric age before data is saved

## Technologies Used

- PHP (Core PHP, no framework)
- MySQL
- PDO (PHP Data Objects) for database access, using prepared statements
- HTML
- `.env` file for storing database configuration outside of source code

## Project Structure

```
├── index.php              # Home page with navigation links
├── add.php                # Form and logic for adding a new student
├── edit.php                # Form and logic for editing an existing student
├── delete.php              # Deletes a student record by ID
├── view.php                # Displays all students in a table
├── test.php                # Simple script to test the database connection
├── .env                    # Local database credentials (not committed to version control)
├── .env.example            # Template showing the required .env variables
└── includes/
    ├── db.php              # Loads .env and sets up the PDO database connection
    ├── student_form.php    # Shared HTML form used by add.php and edit.php
    ├── validation.php      # Shared server-side validation logic
    ├── header.php          # Shared page header (included on each page)
    └── footer.php          # Shared page footer (included on each page)
```

`add.php` and `edit.php` both reuse `includes/student_form.php` for the input form and `includes/validation.php` for validating submitted data, keeping the form and validation logic in one place.

Database credentials are kept out of the PHP source by storing them in a `.env` file at the project root, which `includes/db.php` reads using `parse_ini_file()`. A `.env.example` file is included as a template for the required variables — the actual `.env` file should not be committed to version control.

## Database Setup

The application expects a MySQL database named `student_db` with a single `students` table.

```sql
CREATE DATABASE student_db;

USE student_db;

CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    age INT NOT NULL,
    course VARCHAR(100) NOT NULL
);
```

## Local Setup

1. Clone or download this repository into your local PHP server directory (e.g. `htdocs` for XAMPP, or `www` for WAMP).
2. Create the `student_db` database and `students` table using the SQL above.
3. Copy `.env.example` to `.env` in the project root:

   ```
   cp .env.example .env
   ```

4. Open `.env` and fill in your own local database credentials:

   ```
   DB_HOST=localhost
   DB_NAME=student_db
   DB_USER=your_database_username
   DB_PASSWORD=your_database_password
   ```

   **Note:** Use your own local MySQL credentials here. The `.env` file should not be committed to version control (add it to `.gitignore`).

5. Start your local server (e.g. Apache via XAMPP/WAMP) and MySQL service.
6. Visit `test.php` in your browser to confirm the database connection is working.
7. Visit `index.php` to start using the application.

## What This Project Demonstrates

This project was built to practice:

- Performing CRUD operations in Core PHP without a framework
- Connecting to MySQL using PDO and prepared statements (to help prevent SQL injection)
- Keeping database credentials out of source code using a `.env` file
- Structuring a small PHP project using shared includes (header, footer, form, validation)
- Basic server-side form validation
- Escaping output with `htmlspecialchars()` to help prevent XSS

## Note

This is a learning project built for practicing Core PHP and MySQL fundamentals.

## License

This project is licensed under the MIT License. See the [LICENSE](LICENSE) file for details.
