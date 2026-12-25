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

The database password is stored separately in the ignored local configuration file `config/db.local.php`.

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
- Add a new client.
- Edit client information.
- Delete clients.
- Validate client names and telephone numbers.
- Prevent deletion when a client has reservations.

### 4.3 Vehicles Management

- Display all vehicles.
- Add a vehicle.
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

## 6. Security and Validation

The following security practices have been implemented:

- PDO prepared statements for database operations.
- HTML output escaping using `htmlspecialchars()`.
- Input validation using `filter_var()`.
- Telephone and vehicle registration number validation.
- Protection against excessive reservation payments.
- Generic database connection error messages.
- Database password excluded from Git using `.gitignore`.

Further security tests, including SQL injection and XSS tests, are still to be completed.

## 7. Running the Project Locally

### Requirements

- PHP
- MySQL
- Apache
- XAMPP or another local PHP environment

### Steps

1. Place the project inside the XAMPP `htdocs` directory.
2. Import the project database into MySQL.
3. Configure the database credentials in `config/db.local.php`.
4. Ensure the database name is `kari`.
5. Start Apache.
6. Open the application in your browser:

```text
http://localhost/kari2-php/
```

**Database configuration:** The local configuration file must return an array containing the database password under the key `password`.

## 8. Testing Performed

The following functionality has been tested manually:

- Client creation, editing, listing, and deletion.
- Vehicle creation, editing, listing, and deletion.
- Reservation creation, editing, listing, and deletion.
- Payment creation and listing.
- Rejection of payments exceeding the remaining balance.
- Payment deletion.
- Maintenance creation, editing, listing, and deletion.
- Database connection using PDO.

## 9. Remaining Tasks

- Implement client search.
- Complete SQL injection and XSS security tests.
- Complete remaining security requirements.
- Implement payment editing if required.
- Export the database as `base.sql`.
- Complete documentation with screenshots and project difficulties.
- Perform a final application test.

## 10. GitHub Repository

GitHub: https://github.com/walidmarzak007/kraya-2-php.git

---

**Project status:** Main CRUD modules implemented. Remaining security, testing, database export, and documentation tasks are in progress.