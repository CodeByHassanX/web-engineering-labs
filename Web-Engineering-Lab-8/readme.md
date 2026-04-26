# Web Engineering Lab 8: PHP and MySQL Integration

## Overview
This lab focuses on server-side web development using PHP with MySQL database integration. It covers database connectivity, form handling, complete CRUD (Create, Read, Update, Delete) operations, and secure file uploading with validation.

## Components

### Database Connection
- **File**: `db.php`
- **Description**: Establishes a connection to a MySQL database named `form` on localhost using `mysqli_connect()`. Includes error handling to terminate execution if the connection fails.
- **Key Concepts**: `mysqli_connect()`, database error handling, `die()`

---

### Form — User Registration & CRUD Operations
The `form/` directory contains a complete user management system:

#### `index.php` — Registration Form
- A user registration form collecting Name, Gender, Email, Address, Login ID, Password, and Policy agreement checkbox.
- Submits data via POST method to `insert.php`.
- **Key Concepts**: HTML forms, radio buttons, checkboxes, `method="POST"`, `action` attribute

#### `insert.php` — Create Operation
- Receives form data from `index.php`, sanitizes checkbox input using `isset()`, and inserts a new record into the `form` table.
- **Key Concepts**: `$_POST`, `isset()`, SQL `INSERT`, `mysqli_query()`

#### `display_data.php` — Read Operation
- Fetches and displays all registered users from the database in a readable format.
- Provides **Edit** and **Delete** links for each record.
- **Key Concepts**: SQL `SELECT`, `mysqli_fetch_assoc()`, `while` loops, dynamic link generation

#### `update.php` — Update Operation
- Retrieves a specific user's data based on the `id` passed via GET.
- Displays a pre-filled form to edit Name and Email, then updates the record in the database upon submission.
- **Key Concepts**: `$_GET`, `$_POST`, SQL `UPDATE`, hidden input fields, pre-populated forms

#### `delete.php` — Delete Operation
- Accepts an `id` via GET parameter and deletes the corresponding record from the database.
- **Key Concepts**: `$_GET`, SQL `DELETE`, record removal

---

### Picture Upload System
The `picture upload/` directory handles image uploads with server-side validation:

#### `upload.php` — Upload Form
- A simple HTML form for uploading an image file along with a category name.
- Uses `enctype="multipart/form-data"` to handle file uploads.
- **Key Concepts**: File upload forms, `enctype`, `input type="file"`

#### `pic.php` — Upload Processing
- Validates uploaded files for allowed MIME types (`image/jpeg`, `image/png`, `image/gif`) and size limit (under 2MB).
- Creates an `uploads/` directory if it doesn't exist.
- Moves the uploaded file to the server and stores the file path in a MySQL table (`files`).
- Displays the uploaded image upon success.
- **Key Concepts**: `$_FILES`, file type validation, file size validation, `move_uploaded_file()`, `mkdir()`, SQL `INSERT` for file metadata

## Technologies Used
- PHP
- MySQL (via MySQLi extension)
- HTML5
- CSS (minimal inline styling)

## How to Run
1. Install and start a local server stack (e.g., XAMPP, WAMP, MAMP).
2. Create a MySQL database named `form`.
3. Create the required tables:
   - `form` table with columns: `id`, `name`, `gender`, `email`, `address`, `login_id`, `password`, `agreed`
   - `files` table with columns: `id`, `name`, `image`
4. Place the `Web-Engineering-Lab-8/` folder in your server's document root (`htdocs` for XAMPP).
5. Access the form at `http://localhost/Web-Engineering-Lab-8/form/index.php`.
6. Access the upload system at `http://localhost/Web-Engineering-Lab-8/picture%20upload/upload.php`.

## Files Structure
```
Web-Engineering-Lab-8/
├── db.php
├── form/
│   ├── index.php
│   ├── insert.php
│   ├── display_data.php
│   ├── update.php
│   └── delete.php
├── picture upload/
│   ├── upload.php
│   └── pic.php
└── uploads/
    └── (uploaded images stored here)
```

## Security Notes
- This lab uses basic MySQL queries for educational purposes. For production use, implement **prepared statements** to prevent SQL injection.
- Passwords are stored in plain text for demonstration only. In real applications, always hash passwords using `password_hash()`.
- File upload validation checks type and size but does not rename files to prevent overwriting. Consider generating unique filenames in production.

