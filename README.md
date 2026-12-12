# ✈️ Civil Aviation Assistant Application Portal

A web-based job application portal for the **Civil Aviation Assistant** post. Applicants register, log in and complete a multi-step application form. Administrators can then search, review and export the submitted applications.

---

## 📖 What is this system?

Paper-based applications for the Civil Aviation Assistant position are slow to collect, check and store. This portal moves the whole process online:

- **Applicants** create an account, fill in a step-by-step form and upload their supporting PDF documents.
- **Administrators** see all submitted applications in one dashboard, search them, view the full details and download the data as an Excel file.

### Key Features

| Feature | Description |
|---|---|
| User registration | Name, email, NIC and password. Password rules are enforced and stored as bcrypt hashes |
| Secure login | Session-based login using `password_verify()` |
| Multi-step application form | General info → Languages → O/L → A/L → Other qualifications → References → Previous employment → Disclaimer |
| PDF document upload | NIC, O/L, A/L (first and final sitting), and Option 1 / Option 2 qualification documents |
| Admin dashboard | List of all submitted applications, searchable by name, NIC, email or submitted date |
| View application | Full detail view of a single application, with uploaded documents |
| Excel export | Download all applications as a spreadsheet |
| Prepared statements | All database queries use parameterised statements to prevent SQL injection |

---

## 🛠️ Tech Stack

- **Backend:** PHP (procedural, MySQLi)
- **Database:** MySQL / MariaDB
- **Frontend:** HTML, CSS, JavaScript, Bootstrap 5
- **Local server:** XAMPP / WAMP / Laragon (Apache + MySQL)

---

## 📁 Project Structure

```
civil-aviation-assistant-application-portal/
├── Code/
│   ├── index.php            # Application form (multi-step wizard)
│   ├── register.php         # User registration
│   ├── login.php            # User login
│   ├── p1.php – p8.php      # Form sections (steps)
│   ├── submit.php           # Handles form submission and file uploads
│   ├── success.php          # Submission confirmation
│   ├── admin.php            # Admin dashboard (list and search)
│   ├── view_application.php # Single application detail view
│   ├── export.php           # Excel export
│   ├── connection.php       # Database connection settings
│   ├── images/              # Logo
│   ├── pages/               # Reference PDFs (employment application, ICAO follow-up, O/L subject list)
│   └── uploads/             # Uploaded applicant documents (auto-filled)
├── Database/
│   └── applicant.sql        # Database schema and seed data
├── media/
│   ├── login.jpg            # Screenshot – Login
│   ├── register.jpg         # Screenshot – Register
│   ├── admin testing.wmv    # Demo video – Admin testing
│   ├── database testing.wmv # Demo video – Database testing
│   └── Testing PDF/         # Sample PDFs for testing uploads
├── LICENSE
└── README.md
```

---

## 🚀 How to Run

### Prerequisites

- [XAMPP](https://www.apachefriends.org/) (or WAMP / Laragon) with **PHP 7.4+** and **MySQL / MariaDB**
- A web browser
- Internet connection (Bootstrap is loaded from a CDN)

### Step 1 – Get the project

```bash
git clone https://github.com/dhananjayanethma/civil-aviation-assistant-application-portal.git
```

Or download the ZIP and extract it.

### Step 2 – Move the code into your web server folder

Copy the **`Code`** folder into XAMPP's `htdocs` directory and rename it if you like:

```
C:\xampp\htdocs\civil-aviation\
```

or

Copy the **`Code`** folder into WAMPP's `www` directory and rename it if you like:

```
C:\wampp\www\civil-aviation\
```

### Step 3 – Start Apache and MySQL

Open the **XAMPP Control Panel** and click **Start** next to **Apache** and **MySQL**.

### Step 4 – Import the database

1. Open **http://localhost/phpmyadmin**
2. Click **Import**
3. Choose the file `Database/applicant.sql`
4. Click **Go**

This creates the `applicant` database with all required tables (`users`, `applications`, `grades`, `alsubject`, `olsubject`).

### Step 5 – Check the database connection

Open `Code/connection.php` and make sure the settings match your setup:

```php
$con = mysqli_connect("localhost", "root", "", "applicant", 3306);
```

Change the username, password or port if yours are different.

### Step 6 – Make sure the uploads folder is writable

The `Code/uploads/` folder must exist and be writable by the web server. On Linux/macOS:

```bash
chmod -R 775 Code/uploads
```

### Step 7 – Open the application

| Page | URL |
|---|---|
| Register | http://localhost/civil-aviation/register.php |
| Login | http://localhost/civil-aviation/login.php |
| Application form | http://localhost/civil-aviation/index.php |
| Admin dashboard | http://localhost/civil-aviation/admin.php |

> Adjust `civil-aviation` to whatever you named the folder in `htdocs`.

### Usage Flow

1. **Register** a new account (password: min. 8 characters, at least one letter and one special character `! @ # $ % &`).
2. **Log in**.
3. **Fill in the application form** step by step and upload the required PDFs.
4. **Submit** and wait for the success page.
5. Open **`admin.php`** to see, search, view and export the submitted applications.

---

## 🎥 Demo Videos

| Video | File |
|---|---|
| Admin dashboard testing | [media/admin testing.wmv](media/admin%20testing.wmv) |
| Database testing | [media/database testing.wmv](media/database%20testing.wmv) |

> GitHub does not play `.wmv` files in the browser. Download them and open with VLC or Windows Media Player.

---

## 📸 Screenshots

### Register
![Register Page](media/register.jpg)

### Login
![Login Page](media/login.jpg)

---

## 🧪 Testing

### Sample PDFs for upload testing

Ready-made PDF files for testing the upload fields are in [`media/Testing PDF/`](media/Testing%20PDF/):

| File | Use it for |
|---|---|
| `NIC.pdf` | NIC copy upload |
| `OL.pdf` | G.C.E. O/L results |
| `AL_First.pdf` | G.C.E. A/L – first sitting |
| `AL_Final.pdf` | G.C.E. A/L – final sitting |
| `Option1_Msc.pdf` | Other qualifications – Option 1 |
| `Option2_Bsc.pdf` | Other qualifications – Option 2 |

### What was tested

- ✅ User registration (validation, duplicate email/NIC, password rules)
- ✅ Login (correct and incorrect credentials)
- ✅ Multi-step form navigation and field validation
- ✅ PDF file uploads
- ✅ Data saved correctly in the database (see *database testing* video)
- ✅ Admin search, view and Excel export (see *admin testing* video)

---

## 🗄️ Database Overview

| Table | Purpose |
|---|---|
| `users` | Registered applicant accounts (name, email, NIC, hashed password) |
| `applications` | Submitted application data and uploaded file paths |
| `grades` | O/L and A/L grades per application |
| `olsubject` | List of O/L subjects |
| `alsubject` | List of A/L subjects |

---

## ⚠️ Known Limitations / Notes

- `admin.php` has **no login protection** yet. Anyone with the URL can open it. Add admin authentication before deploying to a real server.
- `connection.php` uses the default XAMPP credentials (`root` with no password). Change these for any non-local setup.
- Uploads are named by NIC number, so a second submission with the same NIC may overwrite earlier files.
- Bootstrap is loaded from a CDN, so the pages need internet access to look right.

---

## 🔮 Future Improvements

- Admin login and role-based access
- Email confirmation and password reset (the `reset_token` fields already exist in the `users` table)
- Server-side file type and size validation for uploads
- Application status tracking (Pending / Shortlisted / Rejected)

---
