# 🎬 Movie Ticket Booking System

A web-based Movie Ticket Booking System built with PHP and MySQL, running on XAMPP. Users can browse movies, select seats, and book tickets online.

---

## 🚀 Features

- Browse currently showing movies
- Select seats and showtimes
- Book and confirm tickets
- Admin panel to manage movies, shows, and bookings
- User registration and login system

---

## 🛠️ Tech Stack

| Layer      | Technology        |
|------------|-------------------|
| Frontend   | HTML, CSS, JavaScript |
| Backend    | PHP                |
| Database   | MySQL              |
| Server     | Apache (XAMPP)     |

---

## ⚙️ Installation & Setup

### Prerequisites
- [XAMPP](https://www.apachefriends.org/) installed on your machine
- Git installed

### Steps

1. **Clone the repository**
   ```bash
   git clone https://github.com/saikiaanuska29dev/Movie-Ticket-Booking-System.git
   ```

2. **Move to XAMPP's htdocs folder**
   ```
   C:\xampp\htdocs\mov
   ```

3. **Import the database**
   - Open [phpMyAdmin](http://localhost/phpmyadmin)
   - Create a new database (e.g., `movie_booking`)
   - Import the `.sql` file from the project folder

4. **Configure database connection**
   - Open the database config file (e.g., `config.php` or `db.php`)
   - Update with your credentials:
     ```php
     $host = "localhost";
     $user = "root";
     $password = "";
     $database = "movie_booking";
     ```

5. **Run the project**
   - Start **Apache** and **MySQL** in XAMPP Control Panel
   - Visit: [http://localhost/mov](http://localhost/mov)

---

## 📁 Project Structure

```
mov/
├── index.php          # Home page
├── config.php         # Database configuration
├── admin/             # Admin panel
├── assets/            # CSS, JS, Images
├── includes/          # Reusable PHP components
└── database.sql       # Database schema
```

---

## 👤 Author

**Anuska Saikia**
- GitHub: [@saikiaanuska29dev](https://github.com/saikiaanuska29dev)

---

## 📄 License

This project is open source and available under the [MIT License](LICENSE).
