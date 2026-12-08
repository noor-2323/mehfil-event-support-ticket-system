# Mehfil Event Support Ticket System

A Laravel 10 web application for collecting customer event inquiries and allowing authorized staff to manage, track, and respond to customer support tickets.

## Technologies Used

- Laravel 10
- PHP 8.3
- MySQL
- Blade Templates
- HTML5 and CSS3
- Tailwind CSS
- Vite
- Laravel Breeze Authentication
- JavaScript

## Features

### 1. Customer Inquiry Form

- Public customer inquiry form.
- Customer name, email, event type, and message fields.
- Server-side validation and CSRF protection.
- Supported event types:
  - Wedding
  - Engagement
  - Birthday
  - Corporate Event
  - Other
- Submission confirmation page.
- Rate limiting: one submission per IP address per minute.
- New tickets automatically receive the `Open` status.

### 2. Staff Authentication

- Staff login using email and password.
- Validation of login credentials.
- Error messages for invalid credentials.
- Public staff registration disabled.
- Secure session handling.
- Staff logout functionality.
- Protected staff routes accessible only to authenticated users.

### 3. Staff Dashboard

- Protected dashboard accessible only to authenticated staff.
- Displays the latest 10 customer tickets.
- Ticket information displayed in a table:
  - Ticket ID
  - Customer Name
  - Event Type
  - Status
  - Date
- Ticket IDs link to their respective detail pages.
- Dashboard displays the total number of Open tickets.
- Dashboard displays the total number of Closed tickets.
- Color-coded status badges:
  - Open: Green
  - In Progress: Blue
  - Closed: Grey
- Unauthenticated visitors are redirected to the login page.

### 4. Ticket Details and Staff Replies

- Protected ticket details page accessible only to authenticated staff.
- Displays the original customer inquiry and customer information.
- Displays conversation history with staff replies.
- Replies are displayed in chronological order (oldest first).
- Staff can submit replies to individual tickets.
- Server-side validation ensures replies are required and limited to 2,000 characters.
- Replies are associated with the correct ticket.
- Reply timestamps are displayed.
- Associated replies are automatically deleted when their ticket is deleted.

### 5. Ticket Status Management

- Authorized staff can update ticket status from the ticket details page.
- Status options:
  - Open
  - In Progress
  - Closed
- Status changes are submitted through a protected PATCH route.
- Server-side validation allows only the three supported statuses.
- Updated statuses are saved in the database.
- Success message is displayed after a status update.

### 6. SLA Tracking

- Open tickets are monitored against a 24-hour response threshold.
- Open tickets older than 24 hours are identified as overdue.
- Overdue Open tickets are visually highlighted with a red left border on the staff dashboard.
- In Progress and Closed tickets are not marked as overdue.
- SLA status is calculated using the ticket creation timestamp and current time.

## Database

The `tickets` table stores:

- `customer_name`
- `email`
- `event_type`
- `message`
- `status` (defaults to `Open`)
- Timestamps

The `users` table stores staff authentication information.

The `replies` table stores staff responses to customer tickets:

- `ticket_id` (foreign key referencing `tickets.id`)
- `body` (staff reply content)
- Timestamps

The `ticket_id` foreign key uses cascade on delete, so associated replies are automatically deleted when a ticket is deleted.

## Local Installation and Setup

### Requirements

- PHP 8.3 or compatible
- Composer
- MySQL
- Node.js and npm
- Git

### 1. Clone the Repository

```bash
git clone https://github.com/noor-2323/mehfil-event-support-ticket-system.git
cd mehfil-event-support-ticket-system
```

### 2. Install PHP Dependencies

```bash
composer install
```

### 3. Install Frontend Dependencies

```bash
npm install
npm run build
```

### 4. Configure Environment

Create the environment file:

```bash
copy .env.example .env
```

Configure your MySQL database settings in `.env`.

Create a database named:

```text
mehfil_ticket_system
```

Set the session driver:

```env
SESSION_DRIVER=file
```

### 5. Generate Application Key

```bash
php artisan key:generate
```

### 6. Run Database Migrations and Seed Staff Account

```bash
php artisan migrate --seed
```

This creates the required database tables and the initial staff account.

### 7. Start the Application

```bash
php artisan serve
```

Open the application:

**Customer inquiry form:**

http://127.0.0.1:8000/inquiry

**Staff login:**

http://127.0.0.1:8000/login

**Staff dashboard:**

http://127.0.0.1:8000/dashboard

## Staff Account Configuration

The initial staff account is created by `StaffUserSeeder` using environment variables.

Configure the following values in your `.env` file before running database migrations and seeding:

```env
STAFF_USER_NAME="Mehfil Staff"
STAFF_USER_EMAIL=staff@mehfil.com
STAFF_USER_PASSWORD=your-strong-password
```

## Testing

Run the Laravel automated test suite:

```bash
php artisan test
```

Latest verification:

- 25 tests passed.
- 61 assertions.
- 0 failures.

## Project Progress

**Task 8 of 8 — Status Management and Simple SLA Tracking: Completed**

The project includes customer ticket submission, staff authentication, ticket management, staff replies, status updates, dashboard tracking, and 24-hour SLA highlighting.

## Repository

GitHub: https://github.com/noor-2323/mehfil-event-support-ticket-system

## Author

Noor ul Ain