Here's the updated `README.md` file based on the project information you've shared, reflecting the structure and purpose of your portfolio project:

````markdown
<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

# Kioshi Portfolio

**Kioshi Portfolio** is a full-stack personal portfolio system built using **Laravel**, featuring an admin panel for managing content such as projects, services, skills, messages, and more. It is designed to showcase my skills and projects, offering a modern, premium, and interactive user interface.

### Built With

- **[Laravel](https://laravel.com/)**: The backend framework that powers the entire portfolio, with Eloquent ORM for database interactions and Blade templating for views.
- **PHP 8.2**: The core backend language.
- **MySQL**: The database that powers the project and stores all dynamic content.
- **Bootstrap 4**: For responsive and clean UI layout.
- **AOS or GSAP**: Used for smooth animations across the platform.

---

## Features

### **Admin Panel**

- **Dashboard**: View project statistics, unread messages, and other key metrics.
- **Profile Management**: Admin can manage profile details.
- **Project Management**: Admin can manage projects (add, update, delete).
- **Skill Management**: Admin can manage skills (add, update, delete).
- **Service Management**: Admin can manage services (add, update, delete).
- **Messages**: Admin can manage messages from users, including replies and status updates.
- **Hero Section Management**: Admin can manage the homepage's hero section (image, text, button).
- **Site Settings**: Admin can change the site settings like name, colors, and footer text.

### **Frontend**

- **Home Page**: Showcasing the projects, skills, and services offered.
- **About Page**: Personal introduction and skills breakdown.
- **Projects Page**: Displaying projects in an organized manner.
- **Contact Page**: A form for users to reach out, with message submission and email notification.

---

## Database Structure

The following database tables are utilized in this project:

- **users**: Stores user information like username, password, and role (admin).
- **skills**: Stores skills data with skill name, level, and category.
- **projects**: Stores project data with title, description, links, and status.
- **services**: Stores service data with description, status, and icon.
- **messages**: Stores contact form messages from users.
- **hero_sections**: Stores hero section data for the homepage (title, subtitle, etc.).
- **site_settings**: Stores global settings such as site name, colors, and footer text.

---

## Installation

To set up the project locally:

1. **Clone the repository**:
    ```bash
    git clone https://github.com/Ki-oshi/Kioshi-Portfolio.git
    ```
````

2. **Install dependencies**:

    ```bash
    cd Kioshi-Portfolio
    composer install
    ```

3. **Set up the environment**:
   Copy `.env.example` to `.env` and configure your database settings.

    ```bash
    cp .env.example .env
    php artisan key:generate
    ```

4. **Run migrations and seeders**:

    ```bash
    php artisan migrate --seed
    ```

5. **Run the application**:

    ```bash
    php artisan serve
    ```

Visit `http://127.0.0.1:8000` to access the portfolio.

---

## Usage

- **Admin Login**: Use the default credentials for logging into the admin panel:
    - **Username**: `admin`
    - **Password**: `admin123`

The admin panel allows the management of various sections such as projects, skills, and services. Admins can view and reply to messages, update settings, and control all aspects of the portfolio content.

---

## License

This project is licensed under the [MIT License](https://opensource.org/licenses/MIT).

---

## Contributing

Feel free to fork the repository, create issues, and submit pull requests. If you have any suggestions or improvements, don't hesitate to open an issue!

---

## Acknowledgments

- Laravel for its powerful and elegant framework.
- Bootstrap for responsive design.
- All contributors who help improve the project.

---

### Screenshots:

Insert images of the project (admin dashboard, project views, etc.) to showcase the look and feel of the portfolio.

```

This updated README reflects the features, installation instructions, and other details related to your Kioshi portfolio project. Let me know if you'd like to adjust anything further or add more details!
```
