<?php

class Booking {
    private $db;
    private $conn;

    public function __construct(Database $database) {
        $this->db = $database;
        $this->conn = $database->getConnection();
    }

    /**
     * Get user's bookings
     */
    public function getUserBookings($user_id) {
        $stmt = $this->db->prepare(
            "SELECT b.*, t.name as tour_name, t.slug 
             FROM bookings b 
             JOIN tours t ON b.tour_id = t.id 
             WHERE b.user_id = ? 
             ORDER BY b.created_at DESC"
        );
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $bookings = [];

        while ($row = $result->fetch_assoc()) {
            $bookings[] = $row;
        }

        return $bookings;
    }

    /**
     * Get all bookings (admin)
     */
    public function getAllBookings() {
        $result = $this->db->query(
            "SELECT b.*, u.name as user_name, u.email, t.name as tour_name 
             FROM bookings b 
             JOIN users u ON b.user_id = u.id 
             JOIN tours t ON b.tour_id = t.id 
             ORDER BY b.created_at DESC"
        );
        $bookings = [];

        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $bookings[] = $row;
            }
        }

        return $bookings;
    }

    /**
     * Get booking by ID
     */
    public function getBookingById($booking_id) {
        $stmt = $this->db->prepare("SELECT * FROM bookings WHERE id = ?");
        $stmt->bind_param("i", $booking_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            return null;
        }

        return $result->fetch_assoc();
    }

    /**
     * Create a booking
     */
    public function createBooking($data) {
        // Get tour price
        $tour = new Tour($this->db);
        $tourData = $tour->getTourById($data['tour_id']);

        if (!$tourData) {
            return ['success' => false, 'message' => 'Tour not found'];
        }

        $price = $tourData['price'] * $data['num_participants'];

        $stmt = $this->db->prepare(
            "INSERT INTO bookings (user_id, tour_id, tour_date, num_participants, price, status) 
             VALUES (?, ?, ?, ?, ?, 'confirmed')"
        );

        $stmt->bind_param(
            "iisid",
            $data['user_id'],
            $data['tour_id'],
            $data['tour_date'],
            $data['num_participants'],
            $price
        );

        if ($stmt->execute()) {
            return [
                'success' => true,
                'booking_id' => $this->db->getLastInsertId(),
                'total_price' => $price
            ];
        }

        return ['success' => false, 'message' => 'Error creating booking'];
    }

    /**
     * Cancel a booking
     */
    public function cancelBooking($booking_id) {
        $status = 'cancelled';
        $stmt = $this->db->prepare("UPDATE bookings SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $status, $booking_id);

        return $stmt->execute();
    }

    /**
     * Check if booking belongs to user
     */
    public function isBookingOwner($booking_id, $user_id) {
        $booking = $this->getBookingById($booking_id);

        if (!$booking) {
            return false;
        }

        return $booking['user_id'] == $user_id;
    }
}
