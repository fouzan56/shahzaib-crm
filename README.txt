AUTOCARE CRM — VEHICLE SERVICE MANAGEMENT DEMO

FILES
- index.php       Login page with five demo staff accounts
- dashboard.php   Responsive CRM dashboard
- logout.php      Ends the staff session
- api.php         Small PHP JSON endpoint for adding records
- style.css       All styles
- script.js       Front-end navigation and interactions
- records.json    Local demo data store (must be writable by PHP)

DEMO LOGINS
Administrator:  admin / admin123
Service Manager: manager / manager123
Service Advisor: advisor / advisor123
Technician:      tech / tech123
Cashier:         cashier / cashier123

RUN LOCALLY
1. Install XAMPP, WAMP, or another PHP 8+ server.
2. Copy the complete vehicle_service_crm folder into htdocs (for XAMPP).
3. Start Apache.
4. Open http://localhost/vehicle_service_crm/

IMPORTANT
- This is a classroom/demo CRM, not production-ready software.
- Demo passwords are intentionally simple and are stored in the PHP source.
  For a real system, use a database, password_hash/password_verify, CSRF protection,
  role-based authorization on every endpoint, input validation, and audit logging.
- The Add buttons save records to records.json through api.php. The demo dashboard
  tables use sample data for presentation; saved records are available in records.json.
- Ensure records.json is writable by the web server.
