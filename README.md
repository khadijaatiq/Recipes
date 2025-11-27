# Recipes Application - Run Instructions

This guide will help you get the Recipes application up and running on your local machine using XAMPP.

## Prerequisites

- **XAMPP** installed (with Apache and MySQL).
- A database created in MySQL (e.g., `recipes`).

## Configuration

1.  **Database Credentials**:
    Open `config/config.php` and verify that the database credentials match your local MySQL setup.
    ```php
    define('DB_HOST', 'localhost');
    define('DB_USER', 'root');
    define('DB_PASS', 'your_password'); // Update this if you have a password
    define('DB_NAME', 'recipes');
    ```

2.  **Base URL**:
    Ensure the `BASE_URL` in `config/config.php` matches your folder name in `htdocs`.
    It is currently set to:
    ```php
    define('BASE_URL', '/Recipes-main/');
    ```
    If you rename the folder, update this value accordingly.

## Database Setup

If you haven't set up the database tables yet, you can use the provided SQL script:

1.  Open **phpMyAdmin** (http://localhost/phpmyadmin).
2.  Select your database (e.g., `recipes`).
3.  Go to the **Import** tab.
4.  Choose the file `database_setup.sql` from the project root.
5.  Click **Go** to create the tables and insert sample data.

## Running the Application

1.  Start **Apache** and **MySQL** in the XAMPP Control Panel.
2.  Open your web browser.
3.  Navigate to: [http://localhost/Recipes-main/](http://localhost/Recipes-main/)

## Troubleshooting

-   **Database Connection Error**: Double-check `config/config.php` credentials.
-   **404 Not Found**: Verify the folder name in `htdocs` matches the URL and `BASE_URL` config.
