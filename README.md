# Smart Restaurant Management System

A web-based restaurant management system built with **Laravel 12**, designed to manage restaurant operations, including menus, meal orders, table reservations, customer reviews, and administrative activities.

The application also provides a RESTful API to support communication between the frontend and backend.

## Features

### Customer Features
- User registration and login.
- Browse available restaurant menus.
- View meal details.
- Submit meal orders.
- Make restaurant reservations.
- View personal order history.
- View personal reservation history.
- Submit ratings and reviews.
- Add comments.
- Contact the restaurant.
- Subscribe to restaurant updates.

### Menu Management
- Retrieve available menus.
- View individual meal details.
- Create, update, and delete menu items.
- Manage meal information through API endpoints.

### Order Management
- Receive customer orders.
- Retrieve user-specific order history.
- Update order statuses through the admin API.

### Reservation Management
- Submit table reservation requests.
- Retrieve customer reservation history.
- View and manage reservations through admin endpoints.

### Admin Features
- Manage meals and menu items.
- Manage customer reservations.
- Update order statuses.
- Access administrative API endpoints protected by authentication and authorization middleware.

### Additional Features
- RESTful API architecture.
- Token-based authentication using Laravel Sanctum.
- Restaurant news management.
- Team management.
- Customer contact messages.
- Subscriber management.
- Customer reviews and comments.

## Technologies Used

| Technology | Purpose |
|---|---|
| PHP 8.2+ | Backend development |
| Laravel 12 | Web application framework |
| Laravel Sanctum | API authentication |
| MySQL | Database management |
| Blade | Server-side templating |
| JavaScript | Frontend interactions |
| Alpine.js | Interactive components |
| Tailwind CSS | UI styling |
| Vite | Frontend asset bundling |
| REST API | Frontend-backend communication |

## API Endpoints

### Authentication

| Method | Endpoint | Description |
|---|---|---|
| POST | `/api/register` | Register a new user |
| POST | `/api/login` | Authenticate a user |
| POST | `/api/logout` | Log out an authenticated user |

### Menu

| Method | Endpoint | Description |
|---|---|---|
| GET | `/api/menu` | Retrieve restaurant menus |
| GET | `/api/menu/{id}` | Retrieve a specific menu item |
| GET | `/api/menus` | Retrieve menu items |
| POST | `/api/menus` | Create a menu item |
| PUT | `/api/menus/{id}` | Update a menu item |
| DELETE | `/api/menus/{id}` | Delete a menu item |

### Orders

| Method | Endpoint | Description |
|---|---|---|
| POST | `/api/orders` | Submit a new order |
| GET | `/api/user/orders` | Retrieve authenticated user's orders |
| POST | `/api/admin/orders/{id}/status` | Update order status |

### Reservations

| Method | Endpoint | Description |
|---|---|---|
| POST | `/api/reservations` | Create a reservation |
| GET | `/api/user/reservations` | Retrieve user's reservations |
| GET | `/api/admin/reservations` | Retrieve reservations for administration |

### Reviews and Other Services

| Method | Endpoint | Description |
|---|---|---|
| POST | `/api/ratings` | Submit a meal rating |
| GET | `/api/menus/{menu_id}/reviews` | Retrieve meal reviews |
| POST | `/api/contact` | Submit a contact message |
| GET | `/api/contacts` | Retrieve contact messages |
| GET | `/api/news` | Retrieve restaurant news |
| GET | `/api/teams` | Retrieve team information |
| GET | `/api/comments` | Retrieve comments |
| POST | `/api/comments` | Submit a comment |

## Requirements

- PHP 8.2 or higher
- Composer
- Node.js and npm
- MySQL or another Laravel-supported database

## Installation

### 1. Clone the Repository

```bash
git clone https://github.com/shimaa67/smart_resturant.git
```

### 2. Navigate to the Laravel Project

```bash
cd smart_resturant/smart_resturant
```

### 3. Install PHP Dependencies

```bash
composer install
```

### 4. Configure Environment Variables

```bash
cp .env.example .env
```

### 5. Generate the Application Key

```bash
php artisan key:generate
```

### 6. Configure the Database

Update your database credentials in the `.env` file:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=smart_restaurant
DB_USERNAME=root
DB_PASSWORD=
```

### 7. Run Database Migrations

```bash
php artisan migrate
```

### 8. Install Frontend Dependencies

```bash
npm install
```

### 9. Build Frontend Assets

```bash
npm run build
```

### 10. Start the Development Server

```bash
php artisan serve
```

The application will be available at:

```text
http://127.0.0.1:8000
```

## Testing

Run the automated test suite using:

```bash
php artisan test
```

## License

This project is open-source and available under the MIT License.
