# 📰 JobYaari Blog Management System

A beginner-friendly, fully functional Blog Management System built with
Core PHP, MySQL, HTML, CSS, JavaScript, jQuery, and AJAX.

---

## 🌟 Features

### Admin Panel
- Secure login with session-based authentication (bcrypt password hashing)
- Dashboard with total blog and category counts
- Add new blog with rich text editor (CKEditor 5)
- Edit existing blog posts
- Delete blog posts (also removes image from server)
- Upload blog images with validation (type + size)
- Select blog category from dropdown

### Frontend (User Side)
- Blog listing page with all posts from database
- Each card shows image, title, short description, date, and category
- Read More button opens full blog detail page
- Full content rendered with CKEditor HTML output
- Search bar with live AJAX search (no page reload)
- Category filter with AJAX (no page reload)
- Date filter with AJAX (no page reload)
- Related posts on detail page
- Social share buttons (Facebook, Twitter, WhatsApp)
- Fully responsive for mobile and desktop

### Technical
- Core PHP only (no Laravel, no framework)
- MySQL with MySQLi prepared statements (SQL injection safe)
- jQuery AJAX for all filtering and searching
- Image upload validation (type, size, extension)
- PHP execution blocked in uploads folder (.htaccess)
- Clean MVC-like folder structure

---

## 🔐 Admin Login Credentials

| Field    | Value      |
|----------|------------|
| URL      | `http://localhost/jobyaari-blog/admin/login.php` |
| Username | `admin`    |
| Password | `Admin@123` |

> ⚠️ Change the password after first login on a live server.
> To generate a new bcrypt hash in PHP:
> ```php
> echo password_hash('YourNewPassword', PASSWORD_BCRYPT);
> ```
> Then update the `admins` table in your database.

---

## 🗂️ Folder Structure