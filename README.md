
Community Resource & Event Registration Platform

A full-stack LAMP (Linux, Apache, MariaDB, PHP) web application deployed on AWS EC2 that allows community members to browse local events, workshops, and volunteer opportunities, register for sessions, and enables administrators to manage listings and track attendance.

## Features
- **Public Event Directory (`index.php`):** Browse upcoming events with keyword search and category filtering (`Event`, `Workshop`, `Volunteer`).
- **User Authentication (`register_user.php`, `login.php`):** Account creation and login backed by PHP sessions and one-way bcrypt password hashing (`password_hash` / `password_verify`).
- **One-Click Event Registration:** Authenticated users can register for events with duplicate-registration prevention and live capacity tracking.
- **Role-Based Admin Dashboard (`admin.php`):** Restricted to `admin` accounts for publishing new community events and viewing registered attendee rosters.

## Tech Stack & Architecture
- **Cloud Infrastructure:** AWS EC2 (Amazon Linux 2023)
- **Web Server & Runtime:** Apache (`httpd`) + PHP (`mysqli` extension)
- **Database:** MariaDB (`community_platform`) with three normalized tables: `users`, `events`, and `registrations`
- **Security Controls:**
  - Bcrypt password hashing for all stored user and administrator credentials
  - Prepared SQL statements (`mysqli::prepare`) to prevent SQL injection
  - Output escaping (`htmlspecialchars`) to mitigate Cross-Site Scripting (XSS)
  - Isolated database credentials in `config.php` excluded from version control via `.gitignore`
