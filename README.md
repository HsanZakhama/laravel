# CarRent - Car Rental Management System

A dynamic car rental web application built with Laravel 8 (PHP 7.4 compatible) for the FIGL1 Mini-Project.

## Features

### User Features
- Browse available cars with filters and search
- Filter by brand, category, price range, and availability
- Sort by price, brand, or date added
- View car details with reviews
- Rent cars with date selection
- Add/remove cars from favorites
- Leave reviews with 5-star rating system
- View rental history in dashboard

### Admin Features
- Full CRUD operations for cars
- Manage car availability
- Upload car images

### Security
- Password hashing (bcrypt)
- CSRF protection
- XSS prevention (Blade escaping)
- SQL injection protection (Eloquent ORM)
- Authentication middleware
- Admin authorization middleware

## Requirements

- PHP 7.4+
- MySQL 5.7+
- Composer
- WAMP/XAMPP (for local development)

## Installation

1. **Configure Database**
   
   Create a MySQL database named `car_rental` and update `.env`:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=car_rental
   DB_USERNAME=root
   DB_PASSWORD=
   ```

2. **Install Dependencies**
   ```bash
   cd car-rental
   composer install
   ```

3. **Generate Application Key**
   ```bash
   php artisan key:generate
   ```

4. **Run Migrations**
   ```bash
   php artisan migrate
   ```

5. **Seed Database (Optional - adds sample data)**
   ```bash
   php artisan db:seed
   ```

6. **Create Storage Link (for images)**
   ```bash
   php artisan storage:link
   ```

7. **Start Development Server**
   ```bash
   php artisan serve
   ```

   Or use WAMP's Apache server pointing to the `public` folder.

## Default Accounts (after seeding)

| Role  | Email              | Password |
|-------|-------------------|----------|
| Admin | admin@carrent.com | password |
| User  | john@example.com  | password |
| User  | jane@example.com  | password |

## Database Schema

### Tables
- **users**: id, name, email, password, role, timestamps
- **cars**: id, brand, model, category, price_per_day, availability, image, description, year, timestamps
- **rentals**: id, user_id, car_id, start_date, end_date, total_price, status, timestamps
- **reviews**: id, user_id, car_id, rating, comment, timestamps
- **favorites**: id, user_id, car_id, timestamps

### Relationships
- User hasMany Rentals, Reviews, Favorites
- Car hasMany Rentals, Reviews, Favorites
- Rental belongsTo User, Car
- Review belongsTo User, Car
- Favorite belongsTo User, Car

## Project Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Admin/CarController.php
│   │   ├── AuthController.php
│   │   ├── CarController.php
│   │   ├── DashboardController.php
│   │   ├── FavoriteController.php
│   │   ├── RentalController.php
│   │   └── ReviewController.php
│   └── Middleware/
│       └── AdminMiddleware.php
├── Models/
│   ├── Car.php
│   ├── Favorite.php
│   ├── Rental.php
│   ├── Review.php
│   └── User.php
resources/views/
├── admin/cars/
├── auth/
├── cars/
├── dashboard/
├── layouts/
├── partials/
└── rentals/
```

## FIGL1 Requirements Checklist

- [x] Laravel MVC architecture
- [x] MySQL database with 5 tables
- [x] 6+ web pages (Home, Car Details, Login, Register, Dashboard, Admin)
- [x] Search and filters (brand, category, price range, availability)
- [x] Sorting (price, brand, date)
- [x] User authentication
- [x] User dashboard (rentals, favorites, reviews)
- [x] Admin CRUD for cars
- [x] Dynamic data display (new cars, most rented, available)
- [x] Reviews with 5-star rating
- [x] Favorites functionality
- [x] Security measures (validation, CSRF, XSS, SQL injection protection)
- [x] Responsive UI with Bootstrap 5
- [x] Clean, commented code

## License

This project is for academic purposes (FIGL1 Mini-Project).
