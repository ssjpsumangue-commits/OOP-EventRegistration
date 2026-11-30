# Seminarly

Seminarly is a Laravel web application for discovering seminars, workshops, and conferences, registering attendees, issuing ticket passes, recording attendance, and viewing operational reports.

*Department of Computing and Information Science*

## Project team

| Team member | Project role | Main responsibilities |
| --- | --- | --- |
| Ram Nixon Alferez | Project Lead and Backend Developer | Coordinate the project, Implement Laravel routes, controllers, services, validation, authorization, and registration/check-in workflows. |
| Shera Jane P. Sumangue | UI/UX Developer | Track requirements, shape the user experience, and build the Blade interface and styles. |
| Renz Angelo T. Lara | Database and QA Developer | Maintain Eloquent models, relationships, migrations, and seeders; verify business rules and help prepare project documentation. |

## Problem statement

Event organizers need a reliable way to publish event details, track seat availability, manage registrations, and verify attendance. Seminarly brings those workflows together using shared event, registration, ticket, and attendance records.

## Objectives

- Let visitors browse, search, and filter published events.
- Let attendees register for events, manage eligible reservations, and view ticket passes.
- Let staff manage events and related information, check in attendees, and view reports.
- Apply role access, validation, capacity rules, and ticket inventory checks.
- Keep the application and database setup reproducible for local development.

## Scope

Seminarly includes event discovery, event and session management, speaker and ticket management, attendee registration, ticket issuance, check-in, attendance certificates, reports, and audit logging.

Online payment processing is not implemented. The database has optional staff payment-tracking fields on registrations, but the application does not connect to a payment gateway. Ticket marks are decorative images; check-in uses a manually entered pass code.

## Main modules

Authentication is separate from the modules below.

1. *Event discovery* — browse, search, filter, and view published events.
2. *Event and session management* — create, update, and remove events and sessions.
3. *Speaker and ticket management* — manage speakers and event ticket options.
4. *Registration and ticketing* — register or cancel eligible reservations and issue or reissue passes.
5. *Attendance and certificates* — check in attendees and issue certificates.
6. *Reports* — view and print registration and attendance reports with event and date filters.
7. *User access and audit* — manage account access and record important actions.

## User roles

- *Attendee:* browses events, registers, manages eligible reservations, and views tickets and certificates.
- *Staff:* manages events and related information, checks in attendees, and views reports.
- *Admin:* performs staff tasks and manages account roles and active status.

## Requirements and business rules

- Only active attendee accounts can register.
- Registration requires an open event and available ticket quantity.
- Duplicate active registrations are rejected.
- Registration and ticket changes are handled within a database transaction.
- A checked-in ticket cannot be checked in again.
- A certificate is issued after a successful check-in.
- Events, ticket quantities, dates, and related input are validated.

## OOP examples

- *Encapsulation:* app/Domain/TicketInventory.php keeps ticket inventory state private and controls availability through available() and reserve(). app/Models/TicketType.php exposes methods to check and reserve ticket quantity.
- *Abstraction:* app/Contracts/QRCodeGeneratorInterface.php defines the ticket-mark generation contract. app/Services/TicketIssuanceService.php uses that interface; app/Providers/AppServiceProvider.php binds it to TicketMarkGenerator.
- *Inheritance:* RegistrationReportGenerator and AttendanceReportGenerator extend app/Reports/ReportGenerator.php.
- *Polymorphism:* app/Services/ReportService.php, through createReport(), accepts a ReportGenerator and calls generateReport(). AdminController::reports() supplies the appropriate report generator.

## Technology

- PHP 8.3 or newer
- Laravel 13
- MySQL or MariaDB
- Composer
- Node.js and npm
- Blade, Tailwind CSS, and Vite
- Pest for automated tests

## Installation

1. Install PHP, Composer, MySQL/MariaDB, Node.js, and npm.
2. Create a local database named seminarly.
3. From the project root, copy .env.example to .env and configure the local database connection.
4. Install dependencies and prepare the database:

   
   composer install
   php artisan key:generate
   php artisan migrate --seed
   php artisan storage:link
   

5. Install and build the frontend assets:

   
   npm install
   npm run build
   

6. Start the application:

   
   php artisan serve
   

7. Open http://127.0.0.1:8000 in a browser.

## Local sample accounts

The database seeder documents these local demo accounts:

| Role | Email | Password |
|---|---|---|
| Admin | admin@seminarly.local | seminarly123 |
| Staff | staff@seminarly.local | seminarly123 |
| Attendee | attendee@seminarly.local | seminarly123 |

These credentials are for local development only. Do not use them in a deployed environment.

## Tests

Run the automated test suite with:

php artisan test

The feature tests in tests/Feature/SeminarlyBusinessRulesTest.php cover ticket capacity and duplicate-registration rules, plus one-time check-in and certificate creation.

## Design documents

Draw.io design files are in docs/:

- Seminarly_Class_Diagram.drawio
- Seminarly_ERD.drawio
- uml.drawio

Keep the diagrams aligned with the current application classes and database migrations. The ERD should include the optional registration payment fields added by later migrations: payment_method, payment_amount, paid_by, and paid_at.

## Important security notes

- Submit .env.example, not .env.
- Never commit real credentials, keys, or other secrets.
- Do not submit production database dumps. Use migrations and seeders to provide sample data.
- Review .env.example before sharing it to ensure it contains no live credentials.

## Useful request paths

- Public event pages: routes/web.php → EventController → Eloquent models → resources/views/events
- Registration and ticketing: RegistrationController → EventRegistrationService → TicketIssuanceService
- Check-in and certificates: AdminController → AttendanceService
- Reports: AdminController → ReportService → registration or attendance report generator
- URL: http://127.0.0.1:8000 
- Github Repo: https://github.com/ssjpsumangue-commits/OOP-EventRegistration.git