# GlobeTrek Adventures

GlobeTrek Adventures is an academic travel website for exploring destinations in Sri Lanka and sending booking requests. This edition includes the public pages, PHP workflows and a MariaDB/MySQL demo schema.

## Explore the application

- Public pages introduce tour packages, resorts, transport and guides.
- Customer registration and login use PHP sessions. Contact queries and booking requests have PHP handlers backed by the database.
- Staff screens provide service, booking and enquiry management. The administrator dashboard includes user and service administration.
- Bookings are stored as records for demonstration. The application has no integrated payment provider.

The public HTML and JavaScript pages contain some static catalogue and interface data. The separate PHP service and booking views read service records from the database. Coverage of the public pages and the PHP workflow is recorded in the testing notes.

## Run locally

1. Install PHP 8.x with PDO MySQL and MariaDB or MySQL. XAMPP provides these dependencies on Windows.
2. Import [the project schema](database/globetrek_db.sql) into a disposable local database. It creates `globetrek_db` and loads sample travel services. This copy excludes pre-created accounts.
3. Set the PHP process environment using [.env.example](.env.example) for the variable names. For Apache, set the variables in your local server configuration. The application reads them with `getenv`.
4. From this project root, run `php -S 127.0.0.1:8080` for a local demo, or serve it using XAMPP Apache. Open `http://127.0.0.1:8080/index.html`.
5. Open the sign-in page to create a demo customer. Set up separate local staff and admin accounts in the database if you need to evaluate those roles.

The demo is intended for localhost. Before any deployment, review write authorization, booking price validation, upload handling, and protection for the configuration and SQL directories.

## Technical reference

- [Request flow and database tables](docs/architecture.md)
- [Verification and test scope](docs/testing.md)
- [Database schema and sample services](database/globetrek_db.sql)

![GlobeTrek Adventures homepage running locally](docs/screenshots/home.jpg)
