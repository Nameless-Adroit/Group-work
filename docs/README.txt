Online Market Inventory System
IS 181 Web Programming - Group Assignment 2

SYSTEM REQUIREMENTS
- PHP 7.4 or higher
- MySQL Database (XAMPP or WAMPP recommended)

PROJECT FILE STRUCTURE
│
├── add_product.php          # Form and logic to add new inventory products
├── delete_product.php       # Handles deletion of specific products
├── edit_product.php         # Form and logic to update existing product details
├── index.php                # System homepage / Dashboard overview
├── products.php             # Main inventory list viewing and cookie tracking
├── record_sale.php          # Form to process sales and automatically deduct stock
├── sales_history.php        # Logs all recorded business transactions
├── report.php               # Low stock alerts and top-performing products report
├── view_product.php         # Detailed individual product viewing page
│
├── assets/
│   └── css/
│       └── style.css        # Centralized stylesheet for consistent UI styling
│
├── includes/
│   ├── db.php               # MySQLi database connection file
│   ├── footer.php           # Common page footer layout
│   ├── header.php           # Page header, loading style.css and sessions
│   └── nav.php              # Global navigation bar included across all pages
│
└── docs/
    ├── database.sql         # Database schema creation and seed sample data
    ├── ER-diagram.png       # Entity-Relationship diagram for database layout
    ├── README.txt           # System configuration & group member documentation
    └── report.docx          # Group documentation report

INSTALLATION INSTRUCTIONS
1. Extract the project folder into your web server's root directory (e.g., xampp/htdocs/ or wamp64/www/).
2. Start Apache and MySQL from the XAMPP/WAMPP control panel.
3. Open phpMyAdmin (http://localhost/phpmyadmin).
4. Create a new database for the system.
5. Import the docs/database.sql file into the newly created database.
6. Update includes/db.php if your database credentials differ from the default (root, no password).
7. Access the application via http://localhost/your_folder_name/ when using XAMPP or http://localhost/ in WAMPP then set up the virtual host.

GROUP MEMBERS & CONTRIBUTIONS
- LENIS SOSTENESS MAGAI (2025-04-05001) - Module 1 (Database)
- ECKHAD JACKSON MISIGARO (2025-04-06653) - Module 1 (Database)
- ESTER JEMSI KABUKA (2025-04-03137) - Module 2 (CRUD)
- MERCY SOSTENES MWANGATA (2025-04-01890) - Module 2 (CRUD)
- DORASIA SIMONI LUVANDA (2025-04-04830) - Module 3 (Sales)
- JUSTINE BONIFACE MWALA (2025-04-08053) - Module 3 (Sales)
- FREDRICK ALFRED MGANGA (2025-04-06403) - Module 4 (UI)
- JERRY MKINDI MMBAGA (2025-04-06914) - Module 5 (Validation)
