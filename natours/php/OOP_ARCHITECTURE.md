# NaTours - PHP OOP Architecture

This document explains the Object-Oriented Programming (OOP) structure of the NaTours application.

## Project Structure

```
php/
├── classes/
│   ├── Database.php      # Database connection management
│   ├── User.php          # User profile operations
│   ├── Auth.php          # Authentication & authorization
│   ├── Tour.php          # Tour management
│   ├── Booking.php       # Booking operations
│   └── Review.php        # Review management
├── config.php            # Configuration & initialization
├── auth.php              # Auth endpoints
├── user.php              # User endpoints
├── tours.php             # Tour endpoints
├── bookings.php          # Booking endpoints
└── reviews.php           # Review endpoints
```

## Core Classes

### 1. Database Class

Handles all database connections and query execution.

**Methods:**
- `__construct()` - Initializes database connection
- `getConnection()` - Returns mysqli connection object
- `prepare($query)` - Prepares a statement
- `query($query)` - Executes a query directly
- `getLastInsertId()` - Gets the last inserted ID
- `close()` - Closes the database connection

**Usage:**
```php
$db = new Database();
$conn = $db->getConnection();
$stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
```

### 2. Auth Class

Handles user authentication and session management.

**Methods:**
- `signup($name, $email, $password, $confirmPassword)` - Register new user
- `login($email, $password)` - Login user
- `logout()` - Logout user
- `isLoggedIn()` - Check if user is logged in
- `getCurrentUserId()` - Get current user ID
- `getCurrentUserRole()` - Get current user role
- `getCurrentUserInfo()` - Get current user information
- `requireLogin()` - Redirect if not logged in
- `requireAdmin()` - Redirect if not admin

**Usage:**
```php
$auth = new Auth($db, $user);
$result = $auth->login($email, $password);
if ($result['success']) {
    // Handle successful login
}
```

### 3. User Class

Manages user profile operations.

**Methods:**
- `getProfileById($user_id)` - Get user profile
- `getUserByEmail($email)` - Get user by email
- `emailExists($email, $exclude_id)` - Check if email exists
- `updateProfile($user_id, $data)` - Update user profile
- `updatePassword($user_id, $new_password)` - Change password
- `getPasswordById($user_id)` - Get user's hashed password
- `updatePhoto($user_id, $photo_path)` - Update user photo

**Usage:**
```php
$user = new User($db);
$profile = $user->getProfileById($user_id);
$user->updateProfile($user_id, [
    'name' => 'John Doe',
    'email' => 'john@example.com',
    'phone' => '123456789',
    'bio' => 'Tour enthusiast'
]);
```

### 4. Tour Class

Manages tour operations and information.

**Methods:**
- `getAllTours()` - Get all tours
- `getTourBySlug($slug)` - Get tour by URL slug
- `getTourById($tour_id)` - Get tour by ID
- `getTourReviews($tour_id)` - Get tour reviews
- `createTour($data)` - Create new tour (admin)
- `updateTour($tour_id, $data)` - Update tour (admin)
- `deleteTour($tour_id)` - Delete tour (admin)

**Usage:**
```php
$tour = new Tour($db);
$tours = $tour->getAllTours();
$tourDetail = $tour->getTourBySlug('mountain-adventure');
$result = $tour->createTour([
    'name' => 'Safari Adventure',
    'slug' => 'safari-adventure',
    'summary' => 'Experience African wildlife',
    'description' => 'Full description...',
    'duration' => 7,
    'max_group_size' => 20,
    'difficulty' => 'moderate',
    'price' => 2500.00,
    'start_location' => 'Nairobi, Kenya',
    'created_by' => $user_id
]);
```

### 5. Booking Class

Manages tour bookings.

**Methods:**
- `getUserBookings($user_id)` - Get user's bookings
- `getAllBookings()` - Get all bookings (admin)
- `getBookingById($booking_id)` - Get booking details
- `createBooking($data)` - Create new booking
- `cancelBooking($booking_id)` - Cancel a booking
- `isBookingOwner($booking_id, $user_id)` - Check booking ownership

**Usage:**
```php
$booking = new Booking($db);
$userBookings = $booking->getUserBookings($user_id);
$result = $booking->createBooking([
    'user_id' => $user_id,
    'tour_id' => $tour_id,
    'tour_date' => '2026-05-15',
    'num_participants' => 2
]);
```

### 6. Review Class

Manages tour reviews and ratings.

**Methods:**
- `createReview($user_id, $tour_id, $review_text, $rating)` - Submit review
- `getTourReviews($tour_id)` - Get all reviews for a tour
- `getReviewById($review_id)` - Get review details
- `deleteReview($review_id)` - Delete review
- `isReviewOwner($review_id, $user_id)` - Check review ownership

**Usage:**
```php
$review = new Review($db);
$result = $review->createReview($user_id, $tour_id, 'Great tour!', 5);
$reviews = $review->getTourReviews($tour_id);
```

## Initialization (config.php)

The config.php file initializes all classes and provides backward compatibility:

```php
// Auto-loads classes from the classes/ directory
spl_autoload_register(function ($class) {
    $file = __DIR__ . '/classes/' . $class . '.php';
    if (file_exists($file)) {
        require $file;
    }
});

// Initialize Database
$db = new Database();
$conn = $db->getConnection();

// Initialize Classes
$user = new User($db);
$auth = new Auth($db, $user);
```

## API Endpoints

### Authentication
- `auth.php?action=signup` - Register user (POST)
- `auth.php?action=login` - Login user (POST)
- `auth.php?action=logout` - Logout user (GET)
- `auth.php?action=check` - Check auth status (GET)

### User Profile
- `user.php?action=get_profile` - Get profile (GET)
- `user.php?action=update_profile` - Update profile (POST)
- `user.php?action=change_password` - Change password (POST)
- `user.php?action=upload_photo` - Upload photo (POST)

### Tours
- `tours.php?action=get_all` - Get all tours (GET)
- `tours.php?action=get_one&slug=tour-slug` - Get tour details (GET)
- `tours.php?action=create` - Create tour (POST, admin)
- `tours.php?action=update` - Update tour (POST, admin)
- `tours.php?action=delete` - Delete tour (POST, admin)

### Bookings
- `bookings.php?action=get_my_bookings` - Get user bookings (GET)
- `bookings.php?action=get_all` - Get all bookings (GET, admin)
- `bookings.php?action=create` - Create booking (POST)
- `bookings.php?action=cancel` - Cancel booking (POST)

### Reviews
- `reviews.php?action=create` - Create review (POST)
- `reviews.php?action=get_tour_reviews&tour_id=X` - Get reviews (GET)
- `reviews.php?action=delete` - Delete review (POST)

## Benefits of OOP

1. **Modularity** - Each class has a single responsibility
2. **Reusability** - Classes can be used across different parts of the application
3. **Maintainability** - Easier to locate and fix bugs
4. **Scalability** - Easy to extend with new features
5. **Security** - Encapsulation of sensitive operations
6. **Testing** - Classes can be tested independently

## Example: Creating a Custom Service

```php
// Create a custom service that extends functionality
class TourRecommendation {
    private $db;
    private $tour;
    private $booking;
    
    public function __construct(Database $database, Tour $tour, Booking $booking) {
        $this->db = $database;
        $this->tour = $tour;
        $this->booking = $booking;
    }
    
    public function getRecommendations($user_id, $limit = 5) {
        // Get user's booked tours
        $bookings = $this->booking->getUserBookings($user_id);
        
        // Find similar tours based on difficulty or location
        $allTours = $this->tour->getAllTours();
        
        // Return recommended tours
        return array_slice($allTours, 0, $limit);
    }
}

// Usage
$recommendation = new TourRecommendation($db, new Tour($db), new Booking($db));
$suggested = $recommendation->getRecommendations($user_id);
```

## Error Handling

All operations return consistent responses:

```php
// Success response
['success' => true, 'message' => 'Operation successful', 'data' => [...]]

// Error response
['success' => false, 'message' => 'Error message']
```

## Security Features

- Password hashing using PASSWORD_BCRYPT
- Prepared statements to prevent SQL injection
- Session-based authentication
- Role-based access control (admin/user)
- Input validation and sanitization
- File upload validation (size, type)

## Migration Notes

The application maintains backward compatibility with legacy helper functions:
- `is_logged_in()`
- `get_user_id()`
- `get_user_role()`
- `require_login()`
- `require_admin()`
- `json_response()`

These functions are defined in config.php and can be used alongside the OOP classes.
