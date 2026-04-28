<?php
require 'config.php';

$action = $_GET['action'] ?? '';

if ($action === 'get_my_bookings') {
    require_login();
    
    $user_id = get_user_id();
    $bookings = $booking->getUserBookings($user_id);
    json_response(true, 'Bookings retrieved', $bookings);
}

else if ($action === 'get_all' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    require_admin();
    
    $bookings = $booking->getAllBookings();
    json_response(true, 'Bookings retrieved', $bookings);
}

else if ($action === 'create' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    require_login();
    
    $data = [
        'user_id' => get_user_id(),
        'tour_id' => (int)($_POST['tour_id'] ?? 0),
        'tour_date' => $_POST['tour_date'] ?? '',
        'num_participants' => (int)($_POST['num_participants'] ?? 0)
    ];
    
    $result = $booking->createBooking($data);
    
    if ($result['success']) {
        json_response(true, 'Booking created successfully', [
            'booking_id' => $result['booking_id'],
            'total_price' => $result['total_price']
        ]);
    } else {
        json_response(false, $result['message'] ?? 'Error creating booking');
    }
}

else if ($action === 'cancel' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    require_login();
    
    $booking_id = (int)($_POST['booking_id'] ?? 0);
    $user_id = get_user_id();
    
    // Verify ownership
    if (!$booking->isBookingOwner($booking_id, $user_id) && get_user_role() !== 'admin') {
        json_response(false, 'Unauthorized');
    }
    
    if ($booking->cancelBooking($booking_id)) {
        json_response(true, 'Booking cancelled');
    } else {
        json_response(false, 'Error cancelling booking');
    }
}

else {
    json_response(false, 'Invalid action');
}
?>
