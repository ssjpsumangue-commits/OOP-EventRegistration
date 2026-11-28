# Seminarly — Event Registration

Seminarly is a Laravel web application for discovering and registering for seminars, workshops, and conferences. It demonstrates an event-registration business workflow with role-based access, relational data, ticket inventory, attendance, reports, and application-specific object-oriented code.

### Problem statement

Event organizers need a consistent way to publish event details, monitor seat availability, manage registrations, and verify attendance. Seminarly brings those tasks into one application so attendees and organizers can work from the same event and registration records.

### Objective and scope

The objective is to build a database-driven event-registration system that supports event discovery, attendee registration, ticket/pass issuance, check-in, attendance certificates, and operational reports, with role-based access and enforced seat rules.

The project covers event, speaker, ticket-option, session, registration, and attendance management. Payment collection and camera-based QR scanning are outside the current scope.

## Project team

These are the team's development responsibilities, not user roles in the website.

| Team member | Project role | Main responsibilities |
| --- | --- | --- |
| Shera Jane P. Sumangue | Project Lead and UI/UX Developer | Coordinate the project, track requirements, shape the user experience, and build the Blade interface and styles. |
| Ram Nixon Alferez | Backend Developer | Implement Laravel routes, controllers, services, validation, authorization, and registration/check-in workflows. |
| Renz Angelo T. Lara | Database and QA Developer | Maintain Eloquent models, relationships, migrations, and seeders; verify business rules and help prepare project documentation. |

All members should contribute through Git, review integrated features, and be able to explain and defend their own work.

## Assignment requirements and project scope

The OOP Final Project Assignment requires a working, database-driven Laravel application for an approved topic. For Event Registration, the focus is ticketing and attendance. The project must demonstrate application-specific OOP code as well as framework features.

### Required system capabilities

- At least **five functional modules**, not counting authentication. The assignment suggests user management, master data, transactions, business rules, reports, and audit trail.
- At least **five meaningful application-specific classes** and **five related database tables**.
- At least **two user roles with different permissions**.
- CRUD operations for at least **three major entities**.
- At least one end-to-end business transaction that validates rules, changes state, and writes related records atomically.
- Search, filtering, pagination, validation, and clear error handling.
- At least **two operational reports** with date filters and printable views.
- A responsive user interface and automated tests for core business rules.
- A class diagram and ERD that match the implemented source code and database.

### Functional requirements

- Users can register and sign in; organizer actions require the appropriate staff or admin role.
- Visitors can browse, search, and filter published events and view their details.
- Staff can create and maintain events, speakers, ticket options, and schedules.
- Attendees can register, cancel an upcoming reservation, and register again when seats remain.
- The system issues a ticket pass, supports staff check-in, and issues an attendance certificate after check-in.
- Staff can view attendee information and run printable registration and attendance reports.

### Non-functional requirements

- Use Laravel MVC, relational MySQL/MariaDB data, migrations, and seeders.
- Enforce role access, form validation, and seat/ticket constraints; keep registration changes transactional.
- Provide a responsive interface, useful error feedback, and maintainable application-specific OOP code.
- Keep setup reproducible on a supported local PHP environment and keep secrets out of Git.

### How Seminarly maps to the requirements

| Requirement area | Seminarly implementation |
| --- | --- |
| User management and permissions | Attendee, staff, and admin accounts; admin-only user access management. |
| Master data | CRUD for events, speakers, ticket options, and event sessions. |
| Transactions | Registration creates a registration and ticket; cancellation invalidates the ticket and releases its seat. |
| Business rules | Registration deadlines, event capacity, ticket quantities, duplicate registration prevention, and ticket eligibility are checked in application services and database transactions. |
| Reports | Registration and attendance reports can be filtered by event and date and printed. |
| Audit trail | Important registration, check-in, speaker, event, and access changes are logged. |
| Search and interface | Public events can be searched and filtered by type and month; lists are paginated and the interface adapts to smaller screens. |
| Testing | Pest feature coverage is in `tests/Feature/SeminarlyBusinessRulesTest.php`. |

Authentication is part of the application, but it does not count toward the assignment's five-module minimum.

## Mandatory OOP evidence

The assignment requires meaningful, student-authored examples of all four principles. Laravel's built-in inheritance by itself does not satisfy the requirement.

| Principle | Seminarly code | Defense demonstration |
| --- | --- | --- |
| Encapsulation | `app/Domain/TicketInventory.php`; used through `App\Models\TicketType::reserveTicket()` | Show private inventory state and how the controlled reserve operation prevents issuing beyond available quantity. |
| Inheritance | `app/Reports/ReportGenerator.php`, `RegistrationReportGenerator.php`, and `AttendanceReportGenerator.php` | Explain the abstract parent and how each child implements `generateReport()`. |
| Polymorphism | `app/Services/ReportService.php`, `ReportService::createReport()` | Run both report subclasses through the same service contract. |
| Abstraction | `app/Contracts/QRCodeGeneratorInterface.php`, `app/Services/TicketMarkGenerator.php`, and `app/Services/TicketIssuanceService.php` | Trace ticket issuance through the interface to its bound implementation. |

For the defense, trace a real request through the route, controller, service, model, and database. Each team member should be able to explain the code they contributed.

## Design deliverables and final submission checklist

The assignment also expects the group to prepare and submit:

- A project introduction, problem statement, objectives, scope, and functional/non-functional requirements.
- The class diagram and ERD, updated to match the final application, plus a short OOP mapping with exact file, class, and method references.
- Screenshots of modules, a test plan, test cases, and test results.
- Installation instructions, a user guide, the GitHub repository URL, and an individual contribution log.
- Complete Laravel source, migrations, seeders, tests, this README, and a sanitized `.env.example`. Never submit real `.env` credentials, secrets, or production database dumps.
- A live demonstration and individual oral defense. Each member should understand the architecture, business rules, OOP code, and their own contribution.

The supplied diagrams are in `docs/Seminarly_Class_Diagram.drawio` and `docs/Seminarly_ERD.drawio`. Keep them synchronized with source changes.

## Features

- Browse, search, and filter upcoming published events by event type and month.
- View event details, speakers, schedule, venue, remaining seats, and ticket options.
- Register for one ticket type per event; capacity, ticket inventory, registration deadlines, and duplicate registration rules are enforced transactionally.
- Cancel a future registration and register again if the event still has space. Re-registration reactivates the registration and issues a new pass code.
- View and print an event pass. After staff check-in, view a certificate of attendance and use the browser's print dialog to save it as PDF.
- Staff manage events, speakers, ticket options, schedules, attendees, check-in, and reports. Admins can also manage account roles and active status.

**Payment processing is not implemented.** Ticket prices are displayed in Philippine pesos, but the site does not collect payments. Check-in uses a manually entered pass code; the ticket mark is decorative and is not a camera-readable QR scanner.

## Technology and requirements

- PHP **8.3 or newer**
- Laravel **13**
- Composer
- MySQL or MariaDB
- Node.js and npm (for Vite/Tailwind asset builds)
- Git and GitHub for version control and individual contribution evidence
- Laragon, XAMPP, Laravel Herd, or another local PHP/MySQL environment

The application uses Laravel MVC, Blade views, Eloquent models, Tailwind CSS, Vite, and Pest.

## Run locally

1. Create a MySQL/MariaDB database named `seminarly`.
2. Copy `.env.example` to `.env`, then configure the database connection and credentials.
3. Install PHP dependencies, generate the app key, and create/seed the database:

```sh
composer install
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
```

4. Install and build frontend assets:

```sh
npm install
npm run build
```

5. Start Laravel:

```sh
php artisan serve
```

Open `http://127.0.0.1:8000`. With Laragon, you can also use the configured local virtual host.

### Database commands

- `php artisan migrate` creates or updates the database structure from migration files.
- `php artisan db:seed` adds the sample accounts, speakers, and upcoming event data, including the six additional sample events.
- Creating or editing an event in the website writes to the database directly; it does not require another migration.

### Sample local accounts

The development seeder creates these accounts. These credentials are for local demonstration only; change them before any deployment.

| Application role | Email | Password |
| --- | --- | --- |
| Admin | `admin@seminarly.local` | `seminarly123` |
| Staff | `staff@seminarly.local` | `seminarly123` |
| Attendee | `attendee@seminarly.local` | `seminarly123` |

## Request paths

- Public event listing/detail: `routes/web.php` → `EventController` → Eloquent models → Blade event views.
- Reservation/re-registration: `RegistrationController` → `EventRegistrationService` → `TicketIssuanceService` → registration/ticket rows; availability is checked in a transaction.
- Door check-in: `AdminController` → `AttendanceService` → attendance/certificate rows.
- Reports: `AdminController` → `ReportService` → a registration or attendance report generator.

## Database design

Migrations implement the ERD entities: users, events, speakers, event-speaker links, event schedules, ticket types, registrations, tickets, attendances, certificates, and audit logs. A participant can have one registration per event; each registration has at most one ticket; a ticket can be checked in once and can have at most one certificate.

For the full academic rubric, grading criteria, and defense timing, follow the OOP Final Project Assignment issued by the course instructor.
