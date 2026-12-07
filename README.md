TechStore — Secure E-Commerce Web Application

1. Project Title and Overview
TechStore is an educational e-commerce web application for browsing and ordering electronics accessories. It was developed for the Secure Web Development assignment using PHP, MySQL, HTML, CSS and JavaScript. The project focuses on secure authentication, database access, session management, input validation and protection against common web application vulnerabilities.

Live application: https://secure-web.infinityfreeapp.com

The application supports guest browsing and authenticated customer purchasing. It is a demonstration store; no real payments are processed.
2. Features and Security Objectives
Feature	Description
Registration and login	Create a customer account and authenticate using an email and password.
Product catalogue	Browse six electronics accessories with prices, images and stock information.
Shopping cart	Add products, update quantities and remove items.
Checkout	Place orders using server-side prices and stock validation.
Order history	View previous orders and individual order details.
Logout	End the authenticated session through a protected POST request.


Security objectives include preventing SQL injection through parameterised queries, protecting passwords with hashing, restricting access to customer orders, validating untrusted input, preventing cross-site request forgery (CSRF), and reducing information disclosure.

Guests can browse products and use the cart; authenticated customers can additionally place and view their own orders. An administrator role is not implemented.
3. Project Structure
The following is the intended cleaned application structure (legacy task-management files are excluded from deployment):
TechStore/
├── api/
│   ├── login.php
│   └── register.php
├── assets/
│   ├── css/style.css
│   ├── js/script.js
│   └── [product image assets]
├── config/
│   ├── db.php
│   └── security.php
├── index.php
├── products.php
├── cart.php
├── add_to_cart.php
├── update_cart.php
├── remove_from_cart.php
├── checkout.php
├── place_order.php
├── orders.php
├── order_details.php
├── login.php
├── register.php
├── logout.php
└── README.md
File or folder	Purpose
api/	Server-side registration and authentication endpoints.
assets/	Stylesheets, client-side JavaScript and product images.
config/db.php	PDO database connection configuration.
config/security.php	Shared CSRF token generation and validation helpers.
index.php, products.php	Homepage and product catalogue.
cart.php, *_cart.php	Cart display and add, update and remove operations.
checkout.php, place_order.php	Checkout interface and transactional order processing.
orders.php, order_details.php	Customer order history and ownership-restricted order details.
login.php, register.php, logout.php	Authentication interfaces and session termination.


The production deployment also uses .htaccess and .user.ini configuration files. Their effective settings depend on hosting support and require runtime verification.
Database structure
Table	Purpose
users	Customer details, unique email addresses and password hashes.
products	Product names, descriptions, prices, images and stock.
orders	Customer orders, totals, status and creation timestamps.
order_items	Products, quantities and unit prices associated with orders.


Primary keys, foreign keys and InnoDB tables support relational integrity. A customer can have multiple orders, and an order can contain multiple order items.
4. Setup and Installation Instructions
Prerequisites
- XAMPP with Apache, PHP 8.x, MySQL/MariaDB and phpMyAdmin. Use a currently supported, patched version.
- PHP PDO and PDO MySQL extensions.
- A modern web browser and a code editor such as Visual Studio Code.
- Git (optional, for cloning the repository).
No Node.js, npm or Composer installation is required for the described application.
Local installation on Windows
1. Download or clone the GitHub repository. Extract or copy the application files into C:\xampp\htdocs\student-task-manager. Ensure index.php is directly inside that folder.
2. Start Apache and MySQL in the XAMPP Control Panel.
3. Open phpMyAdmin and create a database named student_task_manager using utf8mb4 encoding.
4. Select the database, open Import, choose the sanitised TechStore_Deployment.sql schema and product seed file, and click Import. This file must be supplied alongside the repository or obtained from the project author if not yet committed. It should contain four tables and six products, without customer or order records.
5. Open config/db.php and configure the local database connection. For a default local-only XAMPP installation, the settings are typically:
   $host = "localhost";
   $dbname = "student_task_manager";
   $username = "root";
   $password = "";
   Adjust these values to match your local environment. A blank root password is only an example for an isolated local development installation, never a production recommendation. Retain the PDO connection and generic error handling code.
6. Open TechStore locally.
7. Register a dummy customer account and test the shopping workflow.
If production configuration is included in the repository, use an HTTPS-enabled local environment or a separate local configuration for HTTP testing. A Secure session cookie will not normally be sent over plain HTTP. Never weaken the hosted configuration to accommodate local testing.
Online deployment
The PHP application is hosted on InfinityFree with a separate MySQL database. The sanitised SQL export was imported successfully, and the application files were deployed into htdocs. The live customer purchasing workflow was tested through the order details page.

Use the hosting provider's actual database hostname, database name, username and password in the private deployment configuration. Do not commit production credentials, credential-containing ZIP archives, private database dumps or session tokens to GitHub. GitHub Pages alone cannot execute PHP or MySQL.
5. Usage Guidelines
1. Open the homepage and select Products or Shop Now.
2. Browse the catalogue and select Add to Cart for a desired product.
3. Open Cart to review items, update quantities or remove products.
4. Register a new account using dummy details, then log in.
5. Proceed to Checkout, review the order and place it.
6. Open My Orders and select an order to view its details.
7. Select Logout when finished.
Orders are demonstration records with an initial Pending status. Stock is reduced when an order is successfully placed. Do not enter real payment information or sensitive personal information.
6. Security Improvements
Control	Implementation and purpose
SQL injection prevention	PDO prepared statements separate SQL instructions from user-supplied values in reviewed database queries.
Password protection	Password hashing and password_verify() support authentication without storing plaintext passwords.
Input validation	Email validation and integer validation for reviewed product and order identifiers help reject malformed input.
CSRF protection	Session-bound tokens are checked on protected state-changing requests, including cart operations, order placement and logout. Authentication requests use CSRF headers.
Session management	Session ID regeneration after successful login helps mitigate session fixation. Logout is POST-only and token-protected.
Access control	Authentication checks restrict customer features, and order queries check ownership against the authenticated user ID.
Output encoding	htmlspecialchars() is used for reviewed dynamic HTML output to reduce cross-site scripting risk.
Transactional checkout	Database transactions, row locking and conditional stock updates protect order and inventory consistency. Prices are retrieved server-side.
Information disclosure reduction	Generic database connection errors and removal of unused diagnostic and legacy files reduce exposure.


Production configuration was prepared to disable directory listing and PHP error display, enable HttpOnly, Secure and SameSite session cookies, and set anti-clickjacking and MIME-sniffing protection headers. These settings are intended controls, not independently verified live results. Content Security Policy and server/runtime version findings remain areas for further review.
7. Testing Process
Testing tools and methodology
- OWASP ZAP 2.17.1: Baseline passive scanning, traditional spidering and restricted active scanning against the authorised local XAMPP application.
- Manual source-code review: Inspection of selected authentication, database, CSRF and access-control logic. No automated SAST tool run is claimed.
- Chrome Developer Tools: Inspection of HTTP responses, JavaScript errors and application requests.
- phpMyAdmin: Verification of database records, order items and stock changes.
- Manual functional testing: Local and hosted customer workflows.
Baseline security assessment
The combined ZAP assessment reported 15 distinct alert types: two high, five medium, six low and two informational. The restricted active scan issued 315 requests. The two high alerts were version-based Apache and PHP findings, not confirmed exploitation. Manual triage excluded two alert types as independent vulnerabilities (application error disclosure and big redirect detection), leaving 11 potential weakness types and two informational types.

Other findings included missing CSRF tokens, missing security headers, session cookie attributes, directory browsing and server version disclosure. The baseline results represent the pre-hardening local environment, not the current hosted application's security rating.
Manual security and functional results
Test	Observed result
SQL injection probes on login, product ID and order ID	No injection demonstrated in the selected inputs; malformed or invalid requests rejected or redirected.
Cart CSRF tests	Valid tokens accepted; missing and invalid tokens rejected with HTTP 403.
Order placement CSRF tests	Valid order created; missing and invalid tokens rejected without observed order or stock changes.
Logout tests (local)	GET rejected with HTTP 405; missing/invalid tokens rejected with HTTP 403; valid POST redirected and subsequent unauthenticated order access redirected.
Hosted database import	Successfully completed with 26 SQL queries executed.
Hosted purchasing workflow	Registration/login, product browsing, cart, checkout and order details reported working after deployment fixes.
Hosted order calculation	Order #1 displayed three USB-C cables at €9.99 each, total €29.97, status Pending.


Deployment troubleshooting addressed database connection configuration and a JavaScript syntax/loading issue. A cache-busting script URL was used during retesting.
Testing limitations
The active scan was restricted and does not establish complete vulnerability coverage. A full post-hardening ZAP scan and automated SAST scan were not completed. Comprehensive cross-account order access testing, live security header and cookie verification, and live logout/access-control verification remain outstanding. No numerical vulnerability reduction or guarantee of security is claimed. The application should be treated as an educational prototype rather than a production-ready commercial store.
8. Contributions and References
TechStore was developed as an individual academic project. The implementation uses native PHP, PDO, MySQL/MariaDB, HTML, CSS and JavaScript. XAMPP provides the local development environment, phpMyAdmin supports database administration, OWASP ZAP supports security testing, and InfinityFree provides hosting. No third-party frontend framework is required by the described implementation.
References
1. OWASP, SQL Injection Prevention Cheat Sheet.
2. OWASP, Cross-Site Request Forgery Prevention Cheat Sheet.
3. OWASP, Session Management Cheat Sheet.
4. OWASP, Input Validation Cheat Sheet.
5. PHP Documentation, PDO Prepared Statements and Password Hashing.
6. OWASP ZAP Documentation.
7. Apache Friends — XAMPP.
8. phpMyAdmin Documentation.
9. InfinityFree.
Academic use: Secure Web Development assignment. This application is intended for demonstration and learning.
