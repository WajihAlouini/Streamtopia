# 🎬 Streamtopia - Premium Multimedia Management Platform

**Streamtopia** is a premium multimedia platform for Movies, Audio Books, and IPTV, featuring a modern UI and powerful admin dashboard.

> 🎓 **2nd Year Integrated Project (2022) - ESPRIT**

---

## ✨ Key Features

### 🖥️ Admin Dashboard (Backend)

The administration panel has been meticulously crafted for a premium experience:

- **📊 Dynamic Analytics:** Real-time statistics including total users, movies, books, and IPTV channels.
- **📈 Visual Reports:** Interactive charts (AmCharts, ApexCharts) for rating distributions and category breakdowns.
- **🎨 Modern UI/UX:** A sleek, dark-themed responsive design with glassmorphism effects, custom inputs, and refined navigation.
- **🛠️ Content Management:**
  - **Movies:** Manage full movie libraries, cast/actors, and genres.
  - **Audio Books:** Catalog audio books, writers, and categories with integrated rating stats.
  - **IPTV:** Organized management for IPTV categories and channels.
- **👥 User Management:** Comprehensive tools to manage user accounts and subscriptions.

### 🌐 Public Frontend

- **🎥 Multimedia Discovery:** Browse and search through a vast library of entertainment.
- **📱 Responsive Design:** optimized for desktop, tablet, and mobile viewing.
- **⭐ User Interaction:** Rating systems, recently viewed items tracking, and more.

---

## 🛠️ Technology Stack

- **Backend:** PHP (Native), MySQL
- **Frontend & UI:** HTML5, CSS3, JavaScript (jQuery), Bootstrap 4+
- **Charting:** AmCharts, ApexCharts, D3.js
- **Server:** Apache (XAMPP recommended)

---

## 🚀 Installation & Setup

### 1. Prerequisites

- **XAMPP** (or similar LAMP/WAMP stack) with PHP and MySQL enabled.

### 2. Database Configuration

1. Start **Apache** and **MySQL** in XAMPP.
2. Open **phpMyAdmin** (`http://localhost/phpmyadmin`).
3. Create a new database named `topia`.
4. Import the schema file located at: `database/setup_database.sql` (or `Admin/database/setup_database.sql`).

### 3. Project Configuration

- Clone or unzip the project into your `htdocs` folder (e.g., `C:\xampp\htdocs\Streamtopia`).
- The system is pre-configured for standard XAMPP settings (`localhost`, root user, no password).
- _Optional:_ Update `Admin/auth/db.php` if you have custom database credentials.

---

## 🔗 How to Access

### **Default XAMPP URLs**

- **🏠 Public Site:** [http://localhost/Streamtopia/Frontend/index.php](http://localhost/Streamtopia/Frontend/index.php)
- **⚙️ Admin Dashboard:** [http://localhost/Streamtopia/Admin/index.php](http://localhost/Streamtopia/Admin/index.php)

_(Note: Admin login credential details are available in the database setup script or provided separately.)_

---

## 🔑 Default Credentials (Development)

- **Admin Username:** `pablo` (or email: `bensalemamine60@gmail.com`)
- **Password:** `lotfi`

---

## 🤝 Contributing

Contributions are welcome! Please fork the repository and submit a pull request for any enhancements or bug fixes.

---

_Built with ❤️ for the ultimate streaming experience._
