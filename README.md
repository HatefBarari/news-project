# News Project (PHP)

A simple news management system built with **PHP** running on **AMPPS**. This project includes user authentication with email verification, an admin panel with role-based access, and CRUD functionality for banners, categories, posts, comments, menus, users, and web settings.

---

## 📝 Description

This project is a **full-stack news management platform** built with **HTML, CSS (Frontend)** and **PHP (Backend)**. Users can register, verify their email, and log in to view news content. Administrators have access to a powerful admin panel to manage banners, categories, posts, comments, menus, users, and website settings. Each post displays the number of views and comments, and in the admin panel, editors can check post status, mark posts as **selected by the editor**, or set them as **breaking news**. It is designed for learning purposes and can be extended for real-world applications.

---

## 🚀 Features

* Frontend: HTML, CSS
* Backend: PHP
* User registration with email verification.
* Login using email only.
* Role-based access (only admins can access the admin panel).
* Each post shows **view count** and **number of comments**.
* Admin panel with management for:

  * Banners
  * Categories
  * Comments (with status change)
  * Dashboard
  * Menus
  * Posts (with status, editor’s choice, breaking news)
  * Users (roles, permissions)
  * Web Settings
* Frontend routes for showing posts, categories, comments, and search.

---

## ⚙️ Installation

### 1. Install AMPPS

Download and install [AMPPS](https://ampps.com/).

### 2. Clone the Project

```bash
git clone https://github.com/your-username/news-project.git
```

Move the project folder into the `www` directory of AMPPS.

### 3. Setup Database

1. Start **AMPPS** and open **phpMyAdmin**.
2. Create a new database (e.g., `news_project`).
3. Import the provided `.sql` file into the database.

### 4. Configure Database Connection

Edit your database configuration file and update with:

```php
DB_HOST=localhost
DB_NAME=news_project
DB_USER=root
DB_PASS=your_password
```

### 5. Run the Project

* Open your browser and go to: [http://localhost/news-project](http://localhost/news-project)

---

## 🔑 Authentication Flow

* Register using an email address.
* Check your email for an activation link.
* After activation, log in at `/login`.
* If the user has an **admin role**, they can access the admin dashboard at `/admin`.

---

## 📌 Routes

### 🔐 Authentication

```
/register → Register
/register/store (POST)
/activation/{verify_token}
/login → Login
/check-login (POST)
/logout → Logout
/forgot → Forgot password
/forgot/request (POST)
/reset-password-form/{forgot_token}
/reset-password/{forgot_token} (POST)
```

### 📰 App

```
/ → Home
/home → Home
/show-post/{id} → Show single post (with views & comments)
/show-category/{id} → Show posts by category
/comment-store/{id} (POST) → Store comment
/search (POST) → Search
/result-search → Search results
```

### 🛠 Admin

#### Banner

```
/admin/banner → index
/admin/banner/create → create
/admin/banner/store (POST) → store
/admin/banner/edit/{id} → edit
/admin/banner/update/{id} (POST) → update
/admin/banner/delete/{id} → delete
```

#### Category

```
/admin/category → index
/admin/category/show → show
/admin/category/create → create
/admin/category/store (POST) → store
/admin/category/edit/{id} → edit
/admin/category/update/{id} (POST) → update
/admin/category/delete/{id} → delete
```

#### Comments

```
/admin/comment → index
/admin/comment/change-status/{id} → changeStatus
```

#### Dashboard

```
/admin → index
```

#### Menu

```
/admin/menu → index
/admin/menu/create → create
/admin/menu/store (POST) → store
/admin/menu/edit/{id} → edit
/admin/menu/update/{id} (POST) → update
/admin/menu/delete/{id} → delete
```

#### Post

```
/admin/post → index
/admin/post/show → show
/admin/post/create → create
/admin/post/store (POST) → store
/admin/post/edit/{id} → edit
/admin/post/update/{id} (POST) → update
/admin/post/delete/{id} → delete
/admin/post/selected/{id} → mark as editor’s choice
/admin/post/breaking-news/{id} → mark as breaking news
```

#### User

```
/admin/user → index
/admin/user/edit/{id} → edit
/admin/user/update/{id} (POST) → update
/admin/user/delete/{id} → delete
/admin/user/permission/{id} → permission
```

#### Web Settings

```
/admin/web-setting → index
/admin/web-setting/edit → edit
/admin/web-setting/update (POST) → update
```

---

## 📜 License

This project is for educational purposes.

<img width="1893" height="863" alt="image" src="https://github.com/user-attachments/assets/bca81cd6-6051-4e9e-abe5-2cf1835ad09b" />

<img width="1892" height="903" alt="image" src="https://github.com/user-attachments/assets/3148f1f5-c3a1-464e-a5f0-2d6d7c480a01" />

<img width="1895" height="797" alt="image" src="https://github.com/user-attachments/assets/546b93d1-4e84-493d-9b62-12545bd1e716" />

<img width="1895" height="807" alt="image" src="https://github.com/user-attachments/assets/f8dfa2a3-8838-4bad-953c-6fe8e2c818d3" />


