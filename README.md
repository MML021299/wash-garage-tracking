# Wash Garage Tracking System

A local setup guide for running the **Project** on your
computer.

## Requirements

Make sure the following are installed and running on your local machine:

-   PHP
-   MySQL
-   phpMyAdmin (for managing the MySQL database)
-   A web browser

## 1. Set Up the Project

1.  Clone or download this repository.
2.  Place the project in your preferred local development directory.
3.  Open a terminal or command prompt in the project root directory.

## 2. Restore the Database

The project includes a database backup named `wash_garage_tracking.sql`.

1.  Start your local MySQL server and open phpMyAdmin.
2.  Create a database named `wash_garage_tracking`.
3.  Select the newly created database.
4.  Open the **Import** tab in phpMyAdmin.
5.  Choose the `wash_garage_tracking.sql` file from the project backup.
6.  Click **Import** (or **Go**, depending on your phpMyAdmin version)
    and wait for the import to finish.

After importing, confirm that the database tables are visible in
phpMyAdmin.

## 3. Configure the Database Connection

Check the project's database configuration file and make sure its
connection settings match your local MySQL setup.

Update the following values as needed:

-   **Host:** `localhost`
-   **Database name:** `wash_garage_tracking`
-   **Username:** your local MySQL username
-   **Password:** your local MySQL password
-   **Port:** `3306`

Use the configuration file and variable names already defined by the
project. Do not create a second database connection configuration if the
project already has one.

## 4. Start the Local Development Server

From the project root directory, run:

``` bash
php -S localhost:8000
```

This starts PHP's built-in development server

Once the server has started, open the application in your browser:

``` text
http://localhost:8000
```

Keep the terminal window open while using the application. To stop the
server, press **Ctrl + C** in that terminal.

## Test Account

Use the following test account to sign in to the application:

- **Username:** `test`
- **Password:** `testing123`

## 5. Troubleshooting

-   **PHP command not found:** Make sure PHP is installed and added to
    your system's `PATH`. You can verify the installation with `php -v`.
-   **Database connection error:** Confirm that MySQL is running and
    that the database name, username, password, host, and port in the
    project configuration are correct.
-   **Missing database tables:** Re-import `cmo_tracking_system.sql`
    into the `cmo_tracking_system` database using phpMyAdmin.
-   **Application cannot be reached:** Check that the PHP development
    server is still running and that port `8000` is not being used by
    another process.

## Notes

-   The PHP built-in server is intended for local development and
    testing, not production hosting.
-   The database must be restored and the database connection configured
    before the application can work correctly.
