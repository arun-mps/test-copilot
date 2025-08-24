# CodeIgniter Blog Management System

## Overview
This project is a Blog Management System built using the CodeIgniter framework. It implements CRUD operations for posts, users, and comments, and includes user authentication.

## Requirements
- PHP 7.3 or higher
- Composer
- MySQL
- Docker (optional)

## Installation

### Using Composer
1. Clone the repository:
   ```
   git clone <repository-url>
   cd codeigniter-blog
   ```

2. Install dependencies:
   ```
   composer install
   ```

3. Set up the environment:
   - Copy `.env.example` to `.env` and update the database credentials.

4. Run migrations and seed the database:
   ```
   php spark migrate
   php spark db:seed UserSeeder
   php spark db:seed PostSeeder
   php spark db:seed CommentSeeder
   ```

### Using Docker
1. Build and run the Docker containers:
   ```
   docker-compose up --build
   ```

2. Access the application at `http://localhost`.

## Features
- User authentication (login and registration)
- CRUD operations for blog posts and comments
- Input validation and error handling
- Unit tests using PHPUnit

## Testing
Run the tests using:
```
./vendor/bin/phpunit
```

## License
This project is licensed under the MIT License.