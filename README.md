# 📰 Simply News App

> **A modern, framework-free PHP news portal** built with clean architecture, custom routing, and real-world functionality. Perfect for learning modern PHP development patterns or deploying as a lightweight news management system.

[![PHP Version](https://img.shields.io/badge/PHP-8.6+-blue)](https://www.php.net/)
[![License](https://img.shields.io/badge/License-MIT-green)](LICENSE)
[![GitHub](https://img.shields.io/badge/GitHub-LukaszKwiatkowski94-lightgrey)](https://github.com/LukaszKwiatkowski94/Simply-news-app)

---

## 🎯 About

**Simply News App** is a full-featured news management system built entirely in PHP without relying on any framework. This project demonstrates professional PHP development practices including MVC architecture, custom routing, exception handling, and database abstraction.

Whether you're a student learning PHP, a developer exploring framework-free architecture, or someone needing a lightweight news portal—this application is designed to be **simple, readable, and extensible**.

---

## ✨ Features

- 📰 **Multi-Category News** - Organize articles by topics and categories
- 👤 **User Authentication** - Secure login/signup with session management
- 🔐 **Role-Based Access Control** - Separate permissions for admins and regular users
- ✏️ **Content Management** - Create, edit, and publish news articles
- 💬 **Comment System** - Readers can engage with articles via comments
- 🎨 **Responsive UI** - Modern, mobile-friendly design with vanilla CSS & JavaScript
- 🛣️ **Custom Router** - Lightweight HTTP routing engine without framework overhead
- 🗄️ **Database Abstraction** - Clean model layer with PDO for database operations
- 🚀 **Dev Container Ready** - PHP, Apache, and MySQL in one development container
- 🔧 **Configuration Management** - Environment-based settings via `.env` file

---

## 📦 What's Included

```
Simply News App/
├── 📁 src/                    # Core application logic
│   ├── Controllers/           # Request handlers
│   ├── Models/                # Database layer
│   ├── Classes/               # Utility classes
│   ├── Exception/             # Custom exceptions
│   ├── Router.php             # Custom routing engine
│   ├── Request.php            # HTTP request wrapper
│   ├── Response.php           # HTTP response wrapper
│   └── View.php               # Template renderer
├── 📁 config/                 # Application configuration
│   ├── routes.php             # Route definitions
│   ├── configuration.php      # App settings
│   ├── database.php           # DB configuration
│   └── env.php                # Environment variables
├── 📁 database/               # Database initialization
│   ├── init.php               # Database setup script
│   └── schema.sql             # Schema reference
├── 📁 templates/              # View files (MVC templates)
│   └── pages/                 # Page-specific templates
├── 📁 public/                 # Frontend assets
│   ├── css/                   # Stylesheets
│   ├── js/                    # Client-side scripts
│   ├── img/                   # Images
│   └── icon/                  # Icons & favicons
├── 📁 .devcontainer/          # VS Code Dev Container and service configuration
│   ├── Dockerfile             # PHP, Apache, and MySQL image
│   ├── devcontainer.json      # VS Code Dev Container settings
│   ├── entrypoint.sh          # Container startup
│   └── supervisord.conf       # MySQL and Apache process management
├── 📄 index.php               # Application entry point
└── 📄 .env                    # Environment variables
```

---

## 🚀 Quick Start

### Prerequisites

- PHP 8.6 or higher
- MySQL 8.0 or higher
- Docker Engine/Desktop and the VS Code Dev Containers extension
- Git

### Installation & Setup

#### Option 1: Using VS Code Dev Container (Recommended)

1. **Clone the repository:**

   ```bash
   git clone https://github.com/LukaszKwiatkowski94/Simply-news-app.git
   cd Simply-news-app
   ```

2. **Configure `.env`:**

   ```bash
   cp example.env .env
   ```

   Change the development credentials in `.env` if needed:

   ```env
   DB_HOST=localhost
   DB_NAME=simplyNewsDB
   DB_USER=simplynews
   DB_PASS=simplynews_dev_only
   APP_ENV=development
   ADMIN_DEFAULT_PASSWORD=ChangeMe123!
   ```

3. **Open the project in VS Code and choose `Dev Containers: Reopen in Container`.**

   The container starts MySQL and Apache, creates the application database account, then initializes the schema. MySQL data is kept in the named `simply-news-mysql-data` volume.

4. **Access the application:**
   - **Web App:** http://localhost:8080
   - **Default login:** `admin` / `ChangeMe123!`
   - **⚠️ Change the default password immediately.**

#### Option 2: Local Development (without Docker - with MySQL)

If you have MySQL installed locally:

1. **Clone the repository:**

   ```bash
   git clone https://github.com/LukaszKwiatkowski94/Simply-news-app.git
   cd Simply-news-app
   ```

2. **Configure environment variables:**

   ```bash
   cp example.env .env
   ```

   Edit `.env`:

   ```env
   DB_HOST=localhost
   DB_PORT=3306
   DB_NAME=simplyNewsDB
   DB_USER=root
   DB_PASS=password
   APP_ENV=development
   ADMIN_DEFAULT_PASSWORD=ChangeMe123!
   ```

3. **Initialize database:**

   ```bash
   php database/init.php
   ```

   This script will:

   - Create the database
   - Create all tables
   - Seed the default admin user with password from `ADMIN_DEFAULT_PASSWORD`

4. **Start the development server:**

   ```bash
   php -S localhost:8000 index.php
   ```

5. **Access the application:**
   - Open http://localhost:8000
   - Default login: `admin` / `ChangeMe123!`
   - **⚠️ Change password immediately!**

---

## 🔑 First Login & Security

### Default Admin Account

When you first start the application, a default admin user is automatically created:

- **Username:** `admin`
- **Password:** `ChangeMe123!` (from `ADMIN_DEFAULT_PASSWORD` env variable)

### ⚠️ Important Security Notes

1. **Change Default Password Immediately**

   - The default password is `ChangeMe123!` from `ADMIN_DEFAULT_PASSWORD` env variable
   - **TODO:** Application should force password change on first login
   - Change it via user profile or database:
     ```bash
     php -r "echo password_hash('NewPassword', PASSWORD_DEFAULT);"
   # Then update in the database via the MySQL CLI
     ```

2. **Creating Additional Admin Users**

   - Create regular users via signup page
   - Grant admin privileges via database:
     ```sql
     UPDATE SN_users SET is_admin = 1 WHERE username = 'username';
     ```
   - Or modify `database/init.php` before first run

3. **Production Deployment**

   - Set `APP_ENV=production` to block init.php execution
   - Initialize database manually before deployment
   - Change `ADMIN_DEFAULT_PASSWORD` to a strong, unique password
   - Never commit `.env` to version control
   - Use environment-specific configurations

---

## 🐳 Dev Container

The VS Code Dev Container runs PHP 8.6/Apache and MySQL 8.0 in one container. Docker remains the container runtime; the old multi-service Compose workflow is retired.

1. Copy `example.env` to `.env` and set your development passwords.
2. In VS Code, run `Dev Containers: Reopen in Container`.
3. Open http://localhost:8080. MySQL is initialized automatically and stored in the `simply-news-mysql-data` volume.

See [DEVCONTAINER.md](DEVCONTAINER.md) for database backup and migration guidance.

## 🔧 Configuration

All sensitive configuration is managed through environment variables in the `.env` file:

```env
# Database Configuration
DB_HOST=localhost
DB_PORT=3306
DB_NAME=simplyNewsDB
DB_USER=simplynews
DB_PASS=your_password

# Application Settings
APP_ENV=development
ADMIN_DEFAULT_PASSWORD=ChangeMe123!
```

> ⚠️ **Security Note**: Never commit your `.env` file to version control. It's listed in `.gitignore` for your protection.

---

## 💡 Technology Stack

| Technology             | Purpose                | Why It's Great                                      |
| ---------------------- | ---------------------- | --------------------------------------------------- |
| **PHP 8.6+**           | Backend logic          | Type hints, match expressions, nullsafe operators   |
| **MySQL/MariaDB**      | Data persistence       | Reliable, scalable database                         |
| **PDO**                | Database abstraction   | Secure, parameterized queries prevent SQL injection |
| **Vanilla JavaScript** | Frontend interactivity | No heavy dependencies, lightweight                  |
| **CSS3**               | Styling                | Modern, responsive design                           |
| **Dev Containers**     | Development environment | Reproducible PHP, Apache, and MySQL setup           |

---

## 📁 Architecture

This project follows the **Model-View-Controller (MVC)** pattern:

- **Models** (`src/Models/`) - Database interactions and business logic
- **Views** (`templates/`) - User interface templates
- **Controllers** (`src/Controllers/`) - Request handling and logic orchestration
- **Router** (`src/Router.php`) - Custom HTTP routing without external dependencies

---

## 🤝 Contributing

Contributions are welcome! Feel free to:

- Report bugs via GitHub Issues
- Submit feature requests

---

## 📝 License

This project is licensed under the MIT License - see the LICENSE file for details.

---

## 🔗 Links & Resources

- **Live Demo:** [Coming Soon]
- **GitHub Repository:** [https://github.com/LukaszKwiatkowski94/Simply-news-app](https://github.com/LukaszKwiatkowski94/Simply-news-app)
- **Author:** [Łukasz Kwiatkowski](https://github.com/LukaszKwiatkowski94)

---

**Happy coding!** 🎉 If you found this project useful, please give it a ⭐ on GitHub!
