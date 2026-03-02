# 📊 Survey Management System – Laravel Application

A web-based Survey Management System built with Laravel.  
This application allows users to create accounts and respond to surveys, while administrators can create surveys, add questions, and track participation statistics through a management dashboard.

---

## 📖 Overview

This project provides a complete survey workflow:

- Users can register, log in, and respond to available surveys.
- Administrators can create surveys, add questions, and monitor how many users have completed each survey.

The application follows Laravel’s MVC architecture and best development practices.

---

## ✨ Features

### 👤 User Features

- User registration and authentication
- View available surveys
- Answer survey questions
- Submit responses securely
- Prevent multiple submissions (if implemented)

### 🛠️ Admin / Management Features

- Create surveys
- Add and manage survey questions
- View list of surveys
- See how many users have completed each survey
- View collected responses

---

## 🏗️ Tech Stack

| Technology | Description |
|------------|------------|
| PHP 8+ | Backend language |
| Laravel | Web framework |
| MySQL | Relational database |
| Blade | Templating engine |
| Bootstrap / CSS | UI styling |
| JavaScript | Frontend interactivity |

---

## 📂 Project Structure

```
app/
 ├── Models/
 ├── Http/Controllers/
resources/
 ├── views/
routes/
 ├── web.php
database/
 ├── migrations/
```

The project follows Laravel’s MVC design pattern.

---

## ⚙️ Installation & Setup

### 1️⃣ Clone the repository

```bash
git clone https://github.com/kevbanza/Survey-System.git
cd survey-management-system
```

### 2️⃣ Install dependencies

```bash
composer install
```

### 3️⃣ Configure environment

```bash
cp .env.example .env
```

Update the `.env` file with your database credentials.

### 4️⃣ Generate application key

```bash
php artisan key:generate
```

### 5️⃣ Run migrations

```bash
php artisan migrate
```

### 6️⃣ Start development server

```bash
php artisan serve
```

Application will run at:

```
http://127.0.0.1:8000
```

---

## 🔐 Roles & Permissions

| Role | Permissions |
|------|------------|
| User | Register, log in, respond to surveys |
| Admin | Create surveys, add questions, view results and participation statistics |

---

## 📊 Core Functionalities

- Survey creation
- Dynamic question management
- Response collection
- Participation tracking (number of completed submissions)
- Basic dashboard analytics

---

## 📌 Future Improvements

- Data visualization (charts and graphs)
- Export results to CSV/Excel
- Survey scheduling (start/end dates)
- Role-based access control enhancements
- API integration

---

## 📄 License

This project was developed for academic and portfolio purposes.

---

## 👨‍💻 Author

Developed as a Laravel full-stack survey management project.
