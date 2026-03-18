# 📊 Grades System (Laravel)

A personal web system built with **Laravel** that allows you to manage your subjects and track grades for different academic activities such as homework, exams, and projects.

---

## 🚀 Features

* ✅ CRUD for subjects
* ✅ View activities grouped by type
* ✅ Add new evaluable activities
* ✅ Edit grades and activity details
* ✅ Delete activities
* ✅ Automatic average calculation per subject

---

## 🛠️ Technologies Used

* PHP (Laravel)
* MySQL
* Blade (Laravel templating)
* TailwindCSS / Bootstrap (UI)

---

## 📦 Installation

Follow these steps to run the project locally:

### 1. Clone the repository

```bash
git clone https://github.com/your-username/grades.git
cd grades
```

### 2. Install dependencies

```bash
composer install
```

### 3. Configure environment

Copy the `.env` file:

```bash
cp .env.example .env
```

Then configure your database credentials inside `.env`:

```
DB_DATABASE=grades
DB_USERNAME=root
DB_PASSWORD=
```

---

### 4. Generate app key

```bash
php artisan key:generate
```

---

### 5. Run migrations

```bash
php artisan migrate
```

---

### 6. Start the server

```bash
php artisan serve
```

Open in browser:

```
http://127.0.0.1:8000
```

---

## 🧠 System Description

### 📚 Subjects

* Create, edit, and delete subjects
* Each subject has its own list of activities

### 📝 Activities

Each subject contains multiple evaluable activities such as:

* Homework
* Activities
* Quick tests
* Midterms
* Finals
* Projects

Each activity includes:

* Type of activity
* Grade
* Maximum grade
* Date
* Optional notes

---

## 🔄 CRUD Functionality

### Subjects

* Create new subject
* View subject list
* Update subject
* Delete subject

### Activities

* Add new activity to a subject
* Edit activity details and grades
* Delete activity
* View grouped by type

---

## 📊 Grading System

* Each activity calculates its percentage
* Subjects display an **average grade**
* Helps track academic performance easily

---

## 📁 Project Structure

```
app/
 ├── Models/
 │    ├── Subject.php
 │    └── Activity.php
database/
 ├── migrations/
resources/
 ├── views/
 │    ├── subjects/
 │    └── activities/
routes/
 └── web.php
```

---

## 🎯 Objective

This project was developed to:

* Practice **Laravel CRUD operations**
* Understand **relationships (One-to-Many)**
* Manage academic data efficiently
* Build a clean and functional UI

---

## 🧑‍💻 Author

* Luis Bernardo Lopez

---

## 📌 Notes

* Make sure your database is running before migrating
* You can customize styles or add features like charts or authentication

---

## ⭐ Future Improvements

* User authentication
* Charts for grade visualization
* Export grades (PDF/Excel)
* Mobile-friendly UI

---

## 📄 License

This project is for educational purposes.
