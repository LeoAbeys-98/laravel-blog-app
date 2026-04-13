# BlogApp - Blog Post Sharing Application

A Laravel-based blog post sharing application with user authentication and modular architecture.

## Features

- Public browsing and viewing of blog posts
- User registration and login
- Authenticated users can create, edit, and delete their own posts
- Access control ensures only post owners can modify their content
- MySQL database integration
- Modular architecture with separated controllers and views

## Requirements

- PHP 8.1 or higher
- Composer
- MySQL
- Node.js and npm (for frontend assets, optional)

## Installation

1. Clone the repository:
   ```bash
   git clone <repository-url>
   cd BlogApp_New
   ```

2. Install dependencies:
   ```bash
   composer install
   ```

3. Configure environment:
   - Copy `.env.example` to `.env`
   - Set database credentials in `.env`:
     ```
     DB_CONNECTION=mysql
     DB_HOST=127.0.0.1
     DB_PORT=3306
     DB_DATABASE=blogapp
     DB_USERNAME=your_username
     DB_PASSWORD=your_password
     ```
   - Generate app key:
     ```bash
     php artisan key:generate
     ```

4. Create the database:
   - Create a MySQL database named `blogapp`

5. Run migrations:
   ```bash
   php artisan migrate
   ```

6. (Optional) Install frontend dependencies:
   ```bash
   npm install
   npm run build
   ```

7. Start the server:
   ```bash
   php artisan serve
   ```

8. Access the application at `http://localhost:8000`

## Usage

- **Viewing Posts**: Visit the home page to browse all published posts.
- **Registration**: Click "Register" to create a new account.
- **Login**: Use your credentials to log in.
- **Creating Posts**: After logging in, click "Create Post" to add new content.
- **Managing Posts**: On your post's detail page, you can edit or delete it.

## Architecture

- **Models**: User, Post
- **Controllers**: PostController (handles post CRUD), AuthController (handles authentication)
- **Views**: Blade templates for UI
- **Routes**: Web routes with auth middleware for protected actions

## Testing

See `QA_Report.md` for detailed testing information.

## License

This project is for educational purposes.

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
