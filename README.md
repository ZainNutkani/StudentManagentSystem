student_management_system/
│
├── config/
│   ├── db.php                # Database connection file
│   └── config.php            # Global settings (like session start, constants)
|   |__ setup.php             # Creates database tables
│
├── assets/
│   ├── css/
│   │   └── style.css         # Main stylesheet
│   ├── js/
│   │   └── script.js         # Optional JS for UI interactivity
│   ├── images/
│   │   └── students/         # Uploaded student images
│   └── uploads/              # Any other uploaded files (if needed)
│
├── includes/
│   ├── header.php            # Common header (navigation, session check, etc.)
│   ├── footer.php            # Common footer
│   └── sidebar.php           # Optional sidebar navigation
│
├── utils/
│   |
│   ├── crud/
│   │   ├── list.php          # List all students (with search & pagination)
│   │   ├── add.php           # Add new student form (Create)
│   │   ├── edit.php          # Edit student details (Update)
│   │   ├── view.php          # Detailed student info page
│   │   └── delete.php        # Delete student (Delete)
│   ├── reports/
│   │   └── fees_calculation.php  # Example calculation page (like total fees)
│   └── login/
│       ├── login.php         # Login page
│       └── register.php      # Sign-up page 
│
├── actions/
│   ├── student_add.php       # Handles add form submission
│   ├── student_edit.php      # Handles edit form submission
│   ├── student_delete.php    # Handles deletion
│   ├── student_search.php    # Handles search queries
│   └── login_action.php      # Handles login/logout/signup actions
│
├── index.php                 # Entry point, redirects to dashboard or login
|__ dashboard.php
├── logout.php                # Logout script
└── README.md                 # Project description/documentation


🏠 1. index.php

Purpose: Entry point
Functionality:

If user is logged in → redirect to dashboard

If not logged in → redirect to login page

🔐 2. pages/login/
login.php

Simple login form (email/username + password)

On submit → goes to actions/login_action.php

If login success → start session & redirect to dashboard

If fail → show error message

register.php (optional)

Registration form (name, email, password, etc.)

On submit → goes to actions/login_action.php (register logic)

Save user to database

📊 3. pages/dashboard.php

Purpose: Overview of system
Display:

Total number of students

Total fees collected / pending (calculation example)

Possibly a small table showing recent student entries

Buttons or cards linking to:

Add Student

View Students

Reports

Bonus Idea:
Add small statistics like:

Average marks of all students

Number of students by class/year

👩‍🎓 4. pages/students/list.php

Purpose: Show all students with search and actions

Contents:

Search bar (by name, roll no, class)

Table listing:

Student ID / Roll No

Name

Class / Year

Image (thumbnail)

Total Fees or Marks

Action buttons: View | Edit | Delete

Features:

Pagination if list is long

Clicking "View" → opens view.php

Clicking "Edit" → opens edit.php

Clicking "Delete" → triggers student_delete.php

➕ 5. pages/students/add.php

Purpose: Add new student

Form Fields:

Name

Roll Number

Class / Year

Gender

Contact Info

Upload Photo (image)

Fees or Marks (for calculation demo)

Submit → actions/student_add.php

✏️ 6. pages/students/edit.php

Purpose: Edit student details

Pre-fill form with existing data (from DB)

Same fields as add.php

On submit → actions/student_edit.php

👁️ 7. pages/students/view.php

Purpose: Detailed profile page

Displays:

Student image (large)

Full details (name, roll no, class, contact info)

Fee or marks summary (with small calculations)

Option buttons:

Edit

Delete

Back to list

❌ 8. pages/students/delete.php

(Optional — can be handled by action file directly)
Confirms before deleting student record.

💰 9. pages/reports/fees_calculation.php

Purpose: Calculation feature (required by your assignment)

Examples:

Total fees collected

Remaining fees per student

Average marks calculation

Class-wise or section-wise totals

Includes:

SQL aggregate functions (SUM, AVG, etc.)

Option to download or print report (optional)

🧩 10. includes/

Purpose: Reusable components

header.php

Navbar

Session check (redirect if not logged in)

Links to dashboard, student pages, logout

footer.php

Footer content or scripts

sidebar.php (optional)

Navigation menu (Dashboard, Students, Reports, Logout)

⚙️ 11. config/
db.php

MySQL connection setup using mysqli or PDO

config.php

Start session

Define constants (e.g., BASE_URL)

Error reporting, timezone settings, etc.

🧠 12. actions/

Purpose: Handle form submissions

File	Function
student_add.php	Insert new student record
student_edit.php	Update existing record
student_delete.php	Delete a record
student_search.php	Handle search input from list
login_action.php	Handle login/logout/register logic
🧰 13. assets/

Holds all static files (no PHP inside).

Folder	Description
css/	Stylesheets (mainly style.css)
js/	JS files (for interactivity like validation)
images/students/	Uploaded student profile images
uploads/	Optional, for additional docs (transcripts, etc.)
