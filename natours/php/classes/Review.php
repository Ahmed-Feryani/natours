<?php

class Review {
    private $db;
    private $conn;

    public function __construct(Database $database) {
        $this->db = $database;
        $this->conn = $database->getConnection();
    }

    /**
     * Create or update a review
     */
    public function createReview($user_id, $tour_id, $review_text, $rating) {
        // Validate input
        if (empty($review_text) || $rating < 1 || $rating > 5) {
            return ['success' => false, 'message' => 'Invalid review data'];
        }

        // Check if user has booked this tour
        $stmt = $this->db->prepare(
            "SELECT id FROM bookings 
             WHERE user_id = ? AND tour_id = ? AND status = 'confirmed'"
        );
        $stmt->bind_param("ii", $user_id, $tour_id);
        $stmt->execute();

        if ($stmt->get_result()->num_rows === 0) {
            return ['success' => false, 'message' => 'You can only review tours you have booked'];
        }

        $stmt = $this->db->prepare(
            "INSERT INTO reviews (review, rating, user_id, tour_id) 
             VALUES (?, ?, ?, ?) 
             ON DUPLICATE KEY UPDATE review = ?, rating = ?"
        );

        $stmt->bind_param("siiiis", $review_text, $rating, $user_id, $tour_id, $review_text, $rating);

        if ($stmt->execute()) {
            return ['success' => true, 'message' => 'Review submitted successfully'];
        }

        return ['success' => false, 'message' => 'Error submitting review'];
    }

    /**
     * Get reviews for a tour
     */
    public function getTourReviews($tour_id) {
        $stmt = $this->db->prepare(
            "SELECT r.*, u.name, u.photo 
             FROM reviews r 
             JOIN users u ON r.user_id = u.id 
             WHERE r.tour_id = ? 
             ORDER BY r.created_at DESC"
        );
        $stmt->bind_param("i", $tour_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $reviews = [];

        while ($row = $result->fetch_assoc()) {
            $reviews[] = $row;
        }

        return $reviews;
    }

    /**
     * Get review by ID
     */
    public function getReviewById($review_id) {
        $stmt = $this->db->prepare("SELECT * FROM reviews WHERE id = ?");
        $stmt->bind_param("i", $review_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            return null;
        }

        return $result->fetch_assoc();
    }

    /**
     * Delete a review
     */
    public function deleteReview($review_id) {
        $stmt = $this->db->prepare("DELETE FROM reviews WHERE id = ?");
        $stmt->bind_param("i", $review_id);

        return $stmt->execute();
    }

    /**
     * Check if review belongs to user
     */
    public function isReviewOwner($review_id, $user_id) {
        $review = $this->getReviewById($review_id);

        if (!$review) {
            return false;
        }

        return $review['user_id'] == $user_id;
    }
}
