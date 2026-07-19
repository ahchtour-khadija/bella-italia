# 🍝 Bella Italia - Restaurant Management System

Bella Italia is a full-stack restaurant management system built with Laravel. It includes a modern public website for customers and a secure admin dashboard for managing restaurant operations.

---

## ✨ Features

### 🌐 Public Website
- Responsive Home page
- About page
- Menu with categories
- Gallery
- Contact form
- Online reservation system
- Light/Dark mode

### 🔐 Admin Dashboard
- Secure authentication
- Dashboard overview
- Category Management (CRUD)
- Dish Management (CRUD)
- Reservation Management
- User Management
- Role & Permission Management
- Image Uploads

---

## 🛠️ Technologies Used

- Laravel 12
- PHP 8+
- MySQL
- Bootstrap 5
- Bootstrap Icons
- HTML5
- CSS3
- JavaScript
- Spatie Laravel Permission

---

## 📂 Project Structure

```
app/
public/
resources/
routes/
storage/
database/
```

---

## 🚀 Installation

### 1. Clone the repository

```bash
git clone https://github.com/ahchtour-khadija/bella-italia.git 

### 2. Enter the project

```bash
cd bella-italia
```

### 3. Install PHP dependencies

```bash
composer install
```

### 4. Create the environment file

```bash
cp .env.example .env
```

If you're on Windows:

```bash
copy .env.example .env
```

### 5. Generate the application key

```bash
php artisan key:generate
```

### 6. Configure the database

Edit the `.env` file and set:

```env
DB_DATABASE=your_database
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### 7. Run migrations

```bash
php artisan migrate
```

### 8. Create the storage link

```bash
php artisan storage:link
```

### 9. Start the server

```bash
php artisan serve
```

The application will be available at:

```
http://127.0.0.1:8000
```

---

## 📸 Screenshots

Add screenshots of:

- Home Page
- Menu
- Reservation Page
- Admin Dashboard
- Category Management
- Dish Management

---

## 📌 Future Improvements

- Email notifications
- Online payments
- Customer accounts
- Order management
- Dashboard analytics

---

## 👩‍💻 Author

**Khadija Ahchtour**

Full-Stack Web Developer

GitHub: https://github.com/ahchtour-khadija

---

## 📄 License

This project is for educational purposes.