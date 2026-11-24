# Seminarly

Seminarly is an event registration site for seminars, workshops, and conferences. It is built with Laravel, Blade, and MySQL/MariaDB. Attendees can discover events, reserve a seat, view a pass, cancel an upcoming reservation, and keep their attendance certificate. Staff can manage events, ticket options, speakers, and schedules, manage account access, check in attendees, and print reports.

## Run locally

Requirements: PHP 8.3+, Composer, Node.js/npm, and MySQL or MariaDB.

1. Create a database named `seminarly` in MySQL/MariaDB.
2. Copy `.env.example` to `.env`, then set the database username and password.
3. Install dependencies and prepare the app:

```sh
composer install
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm install
npm run build
php artisan serve
```

Open `http://127.0.0.1:8000`.

### Sample accounts

The development seeder creates these accounts. Change the passwords before using the app beyond a local demonstration.

| Role | Email | Password |
| --- | --- | --- |
| Admin | `admin@seminarly.local` | `seminarly123` |
| Staff | `staff@seminarly.local` | `seminarly123` |
| Attendee | `attendee@seminarly.local` | `seminarly123` |

## Main workflows

- Browse, search, and filter published gatherings by type and month.
- Register for one ticket tier per event. Capacity, ticket inventory, registration deadline, and duplicate registration rules are enforced inside a database transaction.
- Cancel an upcoming reservation. The ticket becomes invalid and the seat returns to inventory.
- Check in a valid ticket code once. A certificate code is created with the attendance record.
- Staff manage events, speaker relationships, ticket tiers, sessions, attendee lists, and user roles/status.
- Registration and attendance reports support event and date filters and a print layout.
- Important event, registration, check-in, and account changes are written to the audit log.

Payments are not part of this project; prices are displayed for ticket options only. At the door, staff enter the unique ticket pass code. The pass includes a decorative ticket mark; a camera-readable QR scanner is not implemented.

## OOP mapping for the defense

| Principle | Application code | What to demonstrate |
| --- | --- | --- |
| Encapsulation | `app/Domain/TicketInventory.php`, `TicketInventory::reserve()` | Private inventory state and a controlled operation that refuses to issue a ticket past the quantity limit. `TicketType::reserveTicket()` calls this invariant from the transaction flow. |
| Inheritance | `app/Reports/ReportGenerator.php`, `RegistrationReportGenerator`, `AttendanceReportGenerator` | Two report classes inherit the abstract generator and implement their own `generateReport()` query. |
| Polymorphism | `app/Services/ReportService.php`, `ReportService::createReport()` | The same service accepts either report subclass through the `ReportGenerator` parent type. |
| Abstraction | `app/Contracts/QRCodeGeneratorInterface.php`, `app/Services/TicketMarkGenerator.php`, `app/Services/TicketIssuanceService.php` | Ticket issuance calls the generator interface; the provider binds a concrete implementation. |

## Request paths

- Public event listing/detail: `routes/web.php` → `EventController` → Eloquent models → Blade event views.
- Reservation: `RegistrationController` → `EventRegistrationService` → `TicketIssuanceService` → registration/ticket rows; the transaction validates availability and writes an audit entry.
- Door check-in: `AdminController` → `AttendanceService` → attendance/certificate rows.
- Reports: `AdminController` → `ReportService` → one of the two `ReportGenerator` implementations.

## Database design

Migrations implement the supplied ERD entities: users, events, speakers, event-speaker links, event schedules, ticket types, registrations, tickets, attendances, certificates, and audit logs. Registration is unique per attendee/event; each registration receives at most one ticket; each ticket can be checked in once and can have at most one certificate.

Critical business rules have automated Pest coverage in `tests/Feature/SeminarlyBusinessRulesTest.php`.

The supplied class diagram and ERD are included in `docs/`. Their generator name and a few implemented fields have been updated to match the application source.
