# Blog Management System

A fully responsive, dynamic Blog Management System built with Core PHP, MySQL, and AJAX. This project features a clean, premium frontend interface for users to read and filter blogs, alongside a secure admin panel for content management.

## 🚀 Features

### User Facing (Frontend)
- **Dynamic Content:** All blogs are fetched directly from the MySQL database.
- **AJAX Filtering & Search:** Filter blogs by Category, Date, or search by keyword—all without refreshing the page!
- **Responsive Design:** Premium, glassmorphism-inspired UI that looks great on mobile, tablets, and desktops.
- **Single Blog View:** Dedicated pages for reading full blog content with beautiful formatting.

### Admin Facing (Backend)
- **Secure Authentication:** Password-hashed login system.
- **Full CRUD Operations:** Add, Edit, and Delete blogs easily.
- **Image Uploads:** Seamlessly attach images to blog posts.
- **Category Management:** Assign blogs to different categories (e.g., Admit Card, Result, Syllabus).

## 🛠️ Technology Stack
- **Backend:** Core PHP
- **Database:** MySQL
- **Frontend:** HTML5, CSS3 (Custom variables, responsive grid)
- **Scripting:** JavaScript, jQuery, AJAX

## 💻 Local Setup Instructions

1. **Prerequisites:** Install [XAMPP](https://www.apachefriends.org/index.html) or any LAMP/LEMP stack.
2. **Clone the repository:**
   ```bash
<<<<<<< HEAD
   git clone https://github.com/OJASWANI-tech/blog-management-system.git
=======
   git clone https://github.com/Piyush00715/blog-management-system.git
>>>>>>> 56c3232 (Add detailed README.md)
   ```
3. **Move files to your server directory:** 
   Place the project folder inside `C:\xampp\htdocs\` (if using XAMPP).
4. **Database Setup:**
   - Open phpMyAdmin (`http://localhost/phpmyadmin/`).
   - Create a new database (or simply import the provided SQL file).
   - Import the `setup.sql` file provided in this repository. This will automatically create the tables and default admin account.
5. **Configuration:**
   - **Important:** The `config.php` file is ignored by Git for security purposes. You must create one manually in the root folder.
   - Create a file named `config.php` and add the following:
     ```php
     <?php
     $host = "localhost";
     $username = "root"; // your database username
     $password = ""; // your database password
     $dbname = "blog_management"; // your database name

     $conn = new mysqli($host, $username, $password, $dbname);
     if ($conn->connect_error) {
         die("Connection failed: " . $conn->connect_error);
     }
     ?>
     ```
6. **Run the application:** Go to `http://localhost/blog-management-system/` in your browser.

<<<<<<< HEAD
live website link-https://bloghub.great-site.net/
=======
## 🔑 Default Admin Credentials
If you used the `setup.sql` file, you can access the admin panel at `/admin/login.php` using:
- **Username:** `admin`
- **Password:** `password123`
>>>>>>> 56c3232 (Add detailed README.md)

---
*Built for learning and demonstrating real-world Full-Stack PHP development.*
