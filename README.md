# EASE Ltd – Room Booking Management System

## About the Project

This project was developed as part of my Database Systems coursework at Keele University.

EASE Ltd is a fictional company that operates multiple facilities where customers can book rooms for meetings, conferences and private events.

The aim of this project was to design and implement a relational database using Oracle SQL and develop a PHP-based website that allows users to retrieve and browse information stored in the database.

## Technologies Used

- **Oracle SQL** – Database creation, table relationships and sample data.
- **PHP** – Server-side scripting and database queries.
- **HTML** – Website structure and content.
- **CSS** – Website styling and layout.
- **Oracle Call Interface (OCI)** – Connecting PHP to the Oracle database.

## Database Design

The database was designed using conceptual and logical Entity Relationship Diagrams (ERDs).

It contains 14 relational tables:

1. BRANCH
2. ROOM
3. STANDARD_ROOM
4. EXECUTIVE_ROOM
5. CUSTOMER
6. BUSINESS_CUSTOMER
7. STANDARD_BOOKING
8. EXECUTIVE_BOOKING
9. EMPLOYEE
10. BUFFET
11. PRODUCT
12. SUPPLIER
13. STOCKS
14. SUPPLIES

Primary keys and foreign keys are used to establish relationships between the tables and maintain data consistency.

## Website Features

The website provides a central place to browse information stored in the database.

It includes the following sections:

- **Home** – Main navigation page.
- **Branches** – View branch details and room numbers at each location.
- **Rooms** – Browse room details, sizes,