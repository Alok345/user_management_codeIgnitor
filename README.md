# 👤 User Management System (CodeIgniter 4)

[![CodeIgniter Version](https://img.shields.io/badge/CodeIgniter-v4.x-E13827?style=for-the-badge&logo=codeigniter&logoColor=white)](https://codeigniter.com)
[![PHP Version](https://img.shields.io/badge/PHP-8.1%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/)
[![License](https://img.shields.io/badge/License-MIT-green.svg?style=for-the-badge)](LICENSE)
[![Contributor](https://img.shields.io/badge/Developer-Alok345-007ACC?style=for-the-badge&logo=github&logoColor=white)](https://github.com/Alok345)

A premium, modern, and highly secure **User Management System** built on top of the ultra-fast **CodeIgniter 4** full-stack PHP framework. Engineered for performance, simplicity, and flexibility, this project serves as an enterprise-grade boilerplate or fully functional platform for handling authentication, user roles, and profile management.

---

## 🚀 Key Features

*   **🔒 Secure Authentication** — Implementation of secure login, registration, password hashing, and session management.
*   **🛠️ Role-Based Access Control (RBAC)** — Flexible user roles and permissions to manage backend/frontend routing seamlessly.
*   **⚡ High Performance** — Optimized on top of CodeIgniter 4's lightweight and lightning-fast core architecture.
*   **🛡️ Enhanced Security** — Structured with security-first guidelines (CSRF protection, XSS prevention, and strict directory routing).
*   **🗄️ Database Migrations** — Managed database state transitions using CodeIgniter’s command-line tool `spark`.
*   **📐 Clean Architecture** — Strict MVC (Model-View-Controller) design pattern ensuring scalability and maintainability.

---

## 🛠️ Tech Stack

<p align="left">
  <img src="https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP" />
  <img src="https://img.shields.io/badge/CodeIgniter-E13827?style=for-the-badge&logo=codeigniter&logoColor=white" alt="CodeIgniter 4" />
  <img src="https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL" />
  <img src="https://img.shields.io/badge/Composer-885630?style=for-the-badge&logo=composer&logoColor=white" alt="Composer" />
  <img src="https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white" alt="HTML5" />
  <img src="https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white" alt="CSS3" />
</p>

---

## 📂 Directory Structure

An intuitive and decoupled layout separating framework system resources from the application logic.

```bash
user_management_codeIgnitor/
├── app/                  # Application Core (Controllers, Models, Views, Config, etc.)
├── public/               # Public Web Root (contains public index.php, assets, CSS, JS)
├── system/               # CodeIgniter 4 Framework Core files (Do not modify)
├── tests/                # PHPUnit Test Suite
├── writable/             # Cache, Session, Log, and Upload directories (Must be writable)
├── vendor/               # Composer dependencies (Third-party libraries)
├── .gitignore            # Git exclusion file
├── LICENSE               # License terms and conditions
├── README.md             # Project documentation
├── composer.json         # PHP Package Manager configuration
├── composer.lock         # Locked versions of dependencies
├── phpunit.xml.dist      # Testing configuration suite
├── preload.php           # PHP preloading config for performance boosting
└── spark                 # CodeIgniter command-line tool executable
```

---

## ⚠️ Important Security Notice: Web Server Setup

In CodeIgniter 4, **`index.php` is located inside the `/public` folder**, and *not* in the root directory. This separates framework configuration files and logic from public access, preventing unauthorized directory listings and arbitrary file executions.

> [!CAUTION]
> Always configure your web server (Apache, Nginx, or IIS) to point its **Document Root** to the `public/` folder, and **not** the project root.
>
> *   **Correct Practice:** Point server to `/path/to/user_management_codeIgnitor/public`
> *   **Incorrect Practice:** Point server to `/path/to/user_management_codeIgnitor/` and access via browser as `localhost/user_management_codeIgnitor/public`

---

## ⚙️ Server Requirements

Ensure your server environment complies with the following specifications before running the project:

*   **PHP:** Version `8.1` or higher is required.
*   **Required PHP Extensions:**
    *   [intl](http://php.net/manual/en/intl.requirements.php) (Internationalization extension)
    *   [mbstring](http://php.net/manual/en/mbstring.installation.php) (Multi-byte string)
    *   `json` (enabled by default)
    *   [mysqlnd](http://php.net/manual/en/mysqlnd.install.php) (MySQL Native Driver)
    *   [libcurl](http://php.net/manual/en/curl.requirements.php) (If utilizing API calls or HTTP requests)

---

## 🚀 Installation & Setup Instructions

Follow these step-by-step instructions to get your local development environment up and running.

### 1. Clone the Repository
```bash
git clone https://github.com/Alok345/user_management_codeIgnitor.git
cd user_management_codeIgnitor
```

### 2. Install Dependencies via Composer
```bash
composer install
```

### 3. Environment Configuration
Copy the default env configuration template to create your custom environment file:
```bash
cp env .env
```
Open the newly created `.env` file and configure your base settings:
*   Set your environment to development: `CI_ENVIRONMENT = development`
*   Set your application base URL: `app.baseURL = 'http://localhost:8080/'`
*   Configure database credentials:
    ```env
    database.default.hostname = localhost
    database.default.database = user_management_db
    database.default.username = your_db_username
    database.default.password = your_db_password
    database.default.DBDriver = MySQLi
    database.default.DBPrefix = 
    database.default.port     = 3306
    ```

### 4. Database Migrations
Run CodeIgniter's CLI command to execute migration files and automatically build database tables:
```bash
php spark migrate
```
*(Optional)* If database seeds are provided, seed the initial application data (e.g., admin role, default user):
```bash
php spark db:seed UserSeeder
```

---

## 💻 Running the Application

You can use CodeIgniter's lightweight, built-in development server to run the project with zero external dependencies:

```bash
php spark serve
```

Once started, the application will be accessible inside your browser at:
👉 **[http://localhost:8080](http://localhost:8080)**

---

## 🧪 Running Unit Tests

This project includes pre-configured testing suites. You can run automated tests using the following command:

```bash
vendor/bin/phpunit
```

---

## 🤝 Contributing

Contributions are what make the open-source community such an amazing place to learn, inspire, and create. Any contributions you make are **greatly appreciated**.

1. Fork the Project.
2. Create your Feature Branch (`git checkout -b feature/AmazingFeature`).
3. Commit your Changes (`git commit -m 'Add some AmazingFeature'`).
4. Push to the Branch (`git push origin feature/AmazingFeature`).
5. Open a Pull Request.

Please review the [Contributing Guidelines](https://github.com/codeigniter4/CodeIgniter4/blob/develop/CONTRIBUTING.md) of the core framework for details on structural and styling guidelines.

---

## 📄 License

This project is licensed under the **MIT License**. See the [LICENSE](LICENSE) file for more details.

---

## 📞 Support & Community

*   **Bugs & Issues:** If you encounter bugs, please open an issue in the [GitHub Issues tracker](https://github.com/Alok345/user_management_codeIgnitor/issues).
*   **Discussion & Help:** Visit the official [CodeIgniter Forum](https://forum.codeigniter.com/) for community support and design patterns advice.

Developed with ❤️ by [Alok345](https://github.com/Alok345).