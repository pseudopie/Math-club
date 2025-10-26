# Math Mentor Hub

Math Mentor Hub is a lightweight learning management system created for an IB Computer Science HL Internal Assessment.  The application allows a mathematics tutor to assign tasks to student groups, review submissions and generate simple progress reports.  Students can register, update their profile and submit work for review.

## Features

- Student self-registration with hashed passwords and group selection
- Secure login flows for students and the tutor, with role-based session checks
- Password reset workflow powered by PHPMailer tokens
- Tutor tools for creating tasks, toggling activation and reviewing submissions asynchronously
- Student dashboard with AJAX "Mark Complete" interaction and automatic overdue detection
- Per-student donut chart reports rendered with Google Charts
- Avatar uploads with validation and persistent storage on disk

## Getting started

1. Import the `init_db.sql` script into an empty MySQL database.  Update the database credentials in `config/db.php` afterwards.
2. Install PHP dependencies using Composer (PHPMailer):

   ```bash
   composer install
   ```

3. Update the SMTP settings in `config/mail_config.php` so password reset emails can be delivered.  For local development you can use a tool such as MailHog.
4. Ensure the `public/assets/uploads` directory is writable by the web server process.
5. Serve the `public` directory with PHP 8.1+:

   ```bash
   cd public
   php -S localhost:8000
   ```

6. Access the site at [http://localhost:8000](http://localhost:8000).  Use the seeded tutor credentials (email: `tutor@example.com`, password: `tutorpass`) to log in as the tutor.

## Development notes

- All database interactions use PDO prepared statements.
- Session-based access control prevents users from accessing the wrong dashboard.
- SweetAlert2 is used for richer confirmation dialogues, and jQuery handles the AJAX calls.
- Google Charts draws the performance donut chart with the `pieHole` option for better readability.

## License

This project is provided as a reference implementation for an educational project.  You may adapt it for your own coursework, but please follow your institution's academic honesty guidelines.
