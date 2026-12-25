# Kraya — Vehicle Rental Management System

**Project:** Kraya  
**Developer:** Walid Marzak  
**Training:** YouCode — Full-Stack Web Development  
**Technologies:** PHP, MySQL, HTML, PDO, Git

## 1. Project Overview

Kraya is a vehicle rental management application developed using PHP and MySQL.

The application allows a rental agency to manage its clients, vehicles, reservations, payments, and vehicle maintenance.

The project uses procedural PHP and PDO to communicate with the MySQL database.

## 2. Technologies Used

- **PHP:** Server-side programming.
- **MySQL:** Database management.
- **PDO:** Database connection and prepared statements.
- **HTML:** Application forms and tables.
- **Git and GitHub:** Version control and project hosting.
- **XAMPP:** Local Apache server environment.

## 3. Project Structure

```text
kari2-php/
│
├── index.php
├── README.md
├── base.sql
│
├── config/
│   └── db.php
│
├── clients/
│   ├── index.php
│   ├── create.php
│   ├── edit.php
│   └── delete.php
│
├── vehicules/
│   ├── index.php
│   ├── create.php
│   ├── edit.php
│   └── delete.php
│
├── reservations/
│   ├── index.php
│   ├── create.php
│   ├── edit.php
│   └── delete.php
│
├── payments/
│   ├── index.php
│   ├── create.php
│   └── delete.php
│
└── entretiens/
    ├── index.php
    ├── create.php
    ├── edit.php
    └── delete.php
```

The database password is stored separately in the local configuration file `config/db.local.php`, which is excluded from Git using `.gitignore`.

## 4. Implemented Features

### 4.1 Database Connection

- Created a reusable PDO database connection.
- Enabled PDO exception mode.
- Created reusable functions:
  - `db()` — connects to the database.
  - `redirect()` — redirects users to another page.
  - `e()` — escapes HTML output using `htmlspecialchars()`.

### 4.2 Clients Management

- Display all clients.
- Add new clients.
- Edit client information.
- Delete clients.
- Search clients by name, first name, or telephone number.
- Validate client names and telephone numbers.
- Prevent deletion when a client has reservations.

### 4.3 Vehicles Management

- Display all vehicles.
- Add vehicles.
- Edit vehicle information.
- Delete vehicles.
- Validate registration numbers, prices, years, and other fields.
- Prevent deletion when a vehicle has reservations or maintenance records.

### 4.4 Reservations Management

- Display reservations with client and vehicle information.
- Create reservations using client and vehicle dropdown lists.
- Edit reservations.
- Delete reservations.
- Validate dates, prices, deposits, and reservation statuses.

### 4.5 Payments Management

- Display payments with reservation and client information.
- Add payments to reservations.
- Display payment amounts in Moroccan dirhams (DH).
- Support three payment methods:
  - Cash (`especes`)
  - Card (`carte`)
  - Bank transfer (`virement`)
- Calculate the remaining reservation balance.
- Prevent payments that exceed the remaining amount.
- Delete payments.

**Note:** Payment editing has not yet been implemented.

### 4.6 Vehicle Maintenance Management

- Display maintenance records with vehicle information.
- Add maintenance records.
- Edit maintenance records.
- Delete maintenance records.
- Store planned and completion dates.
- Store maintenance costs in centimes and display them in DH.

## 5. Database

The application uses the MySQL database named `kari`.

It contains five main tables:

| Table | Purpose |
|---|---|
| clients | Stores customer information |
| vehicules | Stores vehicle information |
| reservations | Stores rental reservations |
| paiements | Stores reservation payments |
| entretiens | Stores vehicle maintenance records |

The database export is available in `base.sql`.

## 6. Security and Validation

The following security practices have been implemented:

- PDO prepared statements for database operations.
- HTML output escaping using `htmlspecialchars()`.
- Input validation using `filter_var()`.
- Telephone and vehicle registration number validation.
- Protection against payments exceeding the remaining reservation amount.
- Generic database connection error handling.
- Database password excluded from Git using `.gitignore`.

### Security Tests Performed

- **SQL Injection:** Tested a malicious search input. It was treated as ordinary search text instead of executing SQL.
- **XSS:** Tested JavaScript entered as a client name. It was displayed as ordinary text instead of being executed.
- **Database Connection:** Tested an incorrect database name and confirmed that the connection failed. Restoring the correct database name restored the connection.

## 7. Running the Project Locally

### Requirements

- PHP
- MySQL
- Apache
- XAMPP or another local PHP environment

### Steps

1. Clone or download the project repository.
2. Place the project inside the XAMPP `htdocs` directory.
3. Import `base.sql` into MySQL.
4. Configure the database credentials in `config/db.local.php`.
5. Ensure the database name is `kari`.
6. Start Apache.
7. Open the application in your browser:

```text
http://localhost/kari2-php/
```

**Database configuration:** The local configuration file must return an array containing the database password under the key `password`.

## 8. Testing Performed

The following functionality has been tested manually:

- Client creation, editing, listing, searching, and deletion.
- Vehicle creation, editing, listing, and deletion.
- Reservation creation, editing, listing, and deletion.
- Payment creation and listing.
- Rejection of payments exceeding the remaining amount.
- Payment deletion.
- Maintenance creation, editing, listing, and deletion.
- Database connection using PDO.
- SQL injection protection.
- XSS protection.
- Database connection error handling.

## 9. Remaining Tasks

- Implement payment editing if required by the assignment.
- Add application screenshots to the documentation.
- Document project difficulties and technical choices.
- Perform a final complete application test.
- Prepare the project demonstration.

## 10. GitHub Repository

GitHub: https://github.com/walidmarzak007/kraya-2-php.git

---

**Project status:** Main management modules implemented, client search completed, security tests performed, and database exported. Final documentation and verification remain.