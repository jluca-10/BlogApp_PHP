# BlueBlog — PHP MVC Blog App

## 📁 Folder Structure

```
blog_app/
├── index.php                  ← Front Controller (all requests go here)
├── database.sql               ← Run this FIRST to set up your database
├── assets/
│   └── css/
│       └── style.css          ← Blue theme stylesheet
├── controllers/
│   ├── UserController.php     ← Login, signup, logout, username check
│   ├── PostController.php     ← Blog posts + comments (user module)
│   └── AdminController.php    ← Admin panel (admin module)
├── models/
│   ├── Database.php           ← Database connection wrapper (mysqli)
│   ├── UserModel.php          ← User CRUD + auth
│   ├── PostModel.php          ← Post CRUD
│   ├── CommentModel.php       ← Comment CRUD
│   ├── CategoryModel.php      ← Category CRUD
│   └── config/
│       └── config.php         ← DB credentials (edit this!)
└── views/
    ├── layout/
    │   ├── header.php         ← Global header (sticky, blue)
    │   └── footer.php         ← Global footer
    ├── user/
    │   ├── home.php           ← Home page with hero + latest posts
    │   ├── blog.php           ← Blog listing with sidebar
    │   ├── post.php           ← Single post + comments
    │   ├── login.php          ← Login & Sign Up (tabbed, AJAX username check)
    │   ├── post_form.php      ← Create / Edit post form
    │   └── my_posts.php       ← User's own posts management
    └── admin/
        └── dashboard.php      ← Admin panel (posts, users, comments, categories)
```

---

## ⚡ Quick Setup (3 steps)

### Step 1 — Import the database
Open phpMyAdmin (or MySQL CLI) and run:
```sql
SOURCE /path/to/blog_app/database.sql;
```
Or paste the contents of `database.sql` into phpMyAdmin's SQL tab.

### Step 2 — Edit DB credentials
Open `models/config/config.php` and update:
```php
return array(
    'host'     => 'localhost',
    'db_name'  => 'blog_app',
    'username' => 'root',      // ← your MySQL username
    'password' => ''           // ← your MySQL password
);
```

### Step 3 — Run
Place the `blog_app/` folder inside your web server root:
- **XAMPP**: `C:/xampp/htdocs/blog_app/`
- **WAMP**: `C:/wamp64/www/blog_app/`
- **LAMP**: `/var/www/html/blog_app/`

Open your browser: `http://localhost/blog_app/`

---

## 🔐 Default Admin Account
| Field    | Value       |
|----------|-------------|
| Username | `admin`     |
| Password | `admin123`  |

> ⚠️ Change the admin password after your first login (via phpMyAdmin for now).

---

## ✨ Features

### User Module
- Register & Login with AJAX username availability check (debounced)
- Write, edit, delete your own posts
- Choose category + draft/published status
- Comment on any published post
- Beautiful blue-themed responsive UI

### Admin Module
- Dashboard with stats (total posts, users, comments)
- Manage ALL posts (view, edit, delete)
- Manage all users (view, delete — admin is protected)
- Manage all comments (delete)
- Manage categories (add, delete)
- Tabbed interface (no page reloads)

---

## 🏗️ MVC Pattern Used
- **index.php** is the single front controller — all URLs route through `?page=`
- **Controllers** handle request logic and load views
- **Models** handle all database interaction using the `Database` wrapper class
- **Views** are plain PHP templates — header/footer always included
- Sessions used for authentication; roles: `user` / `admin`

---

## 🛠️ Tech Stack
- PHP (no frameworks)
- MySQL via `mysqli` (prepared statements throughout)
- Vanilla CSS (blue gradient theme)
- Vanilla JavaScript (AJAX, tab switching)
- No Composer, no npm — just copy and run!
