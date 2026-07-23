# Service Platform

A PHP/MySQL web platform for presenting web development services and collecting project requests. The public page includes a personal portfolio, service templates, and an order form. Submitted requests are stored in MySQL and can be reviewed from the admin area.

## Features

- Responsive portfolio and services page
- Corporate website and e-commerce service templates
- Project request form with customer, company, email, and project details
- JSON-based form submission endpoint
- Admin dashboard for viewing incoming orders
- Order approval and rejection actions

## Requirements

- PHP 7.4 or newer
- MySQL 5.7+ or MariaDB
- Apache (XAMPP is recommended for local development)
- PDO and the PDO MySQL extension enabled in PHP

## Installation

1. Copy or clone the project into the XAMPP web root:

   ```text
   C:\xampp\htdocs\service-platform
   ```

2. Start Apache and MySQL from the XAMPP Control Panel.

3. Create a MySQL database named `service-platform`.

4. Create the orders table:

   ```sql
   CREATE TABLE service_orders (
       id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
       customer_name VARCHAR(150) NOT NULL,
       customer_email VARCHAR(255) NOT NULL,
       company_name VARCHAR(150) NOT NULL,
       project_details TEXT NOT NULL,
       selected_template VARCHAR(100) NOT NULL,
       status VARCHAR(30) NOT NULL DEFAULT 'pending',
       created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
   ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
   ```

5. Check the database values in `config/database.php`. The default local configuration is:

   ```text
   Host: localhost
   Database: service-platform
   Username: root
   Password: empty
   ```

6. Open the application in a browser:

   ```text
   http://localhost/service-platform/
   ```

## Usage

### Public site

Choose a service template and submit the project request form. The form sends a POST request to `core/process_form.php`, which validates the required fields and inserts the request into `service_orders`.

### Admin area

Open:

```text
http://localhost/service-platform/admin/
```

The dashboard lists submitted orders and provides approval actions. Add authentication before deploying the admin area to a public server.

## Project Structure

```text
index.php                 Public portfolio and service-order page
admin/                    Admin dashboard and order actions
assets/css/               Stylesheets
assets/js/                Client-side JavaScript
assets/images/            Images and template assets
config/database.php       PDO database connection
core/process_form.php     Order form processing endpoint
core/pre_auth_payment.php Payment workflow placeholder
includes/header.php       Shared page header
includes/footer.php       Shared page footer
```

## Configuration Notes

- Update the database credentials before using a non-default MySQL account.
- The application currently assumes the `service_orders` table shown above exists.
- Protect `admin/` with authentication and authorization before production use.
- Configure HTTPS and production error handling before exposing the application publicly.
