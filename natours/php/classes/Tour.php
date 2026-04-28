<?php

class Tour {
    private $db;
    private $conn;

    public function __construct(Database $database) {
        $this->db = $database;
        $this->conn = $database->getConnection();
    }

    /**
     * Get all tours
     */
    public function getAllTours() {
        $result = $this->db->query("SELECT * FROM tours ORDER BY created_at DESC");
        $tours = [];

        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $tours[] = $row;
            }
        }

        return $tours;
    }

    /**
     * Get tour by slug with reviews and ratings
     */
    public function getTourBySlug($slug) {
        $stmt = $this->db->prepare(
            "SELECT t.*, COUNT(r.id) as num_reviews, AVG(r.rating) as avg_rating 
             FROM tours t 
             LEFT JOIN reviews r ON t.id = r.tour_id 
             WHERE t.slug = ? 
             GROUP BY t.id"
        );
        $stmt->bind_param("s", $slug);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            return null;
        }

        $tour = $result->fetch_assoc();

        // Get reviews
        $reviews = $this->getTourReviews($tour['id']);
        $tour['reviews'] = $reviews;

        return $tour;
    }

    /**
     * Get tour by ID
     */
    public function getTourById($tour_id) {
        $stmt = $this->db->prepare("SELECT * FROM tours WHERE id = ?");
        $stmt->bind_param("i", $tour_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            return null;
        }

        return $result->fetch_assoc();
    }

    /**
     * Get reviews for a tour
     */
    public function getTourReviews($tour_id) {
        $stmt = $this->db->prepare(
            "SELECT r.*, u.name, u.photo FROM reviews r 
             JOIN users u ON r.user_id = u.id 
             WHERE r.tour_id = ? 
             ORDER BY r.created_at DESC"
        );
        $stmt->bind_param("i", $tour_id);
        $stmt->execute();
        $reviews_result = $stmt->get_result();
        $reviews = [];

        while ($row = $reviews_result->fetch_assoc()) {
            $reviews[] = $row;
        }

        return $reviews;
    }

    public function tourIdExists($tour_id) {
        $stmt = $this->db->prepare("SELECT id FROM tours WHERE id = ?");
        $stmt->bind_param("i", $tour_id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->num_rows > 0;
    }

    public function createTour($data) {
        
        if (empty($data['id'])) {
            return ['success' => false, 'message' => 'Tour ID is required'];
        }

        if ($this->tourIdExists($data['id'])) {
            return ['success' => false, 'message' => 'Tour ID already exists'];
        }

        $slug = strtolower(str_replace(' ', '-', $data['name']));

        $stmt = $this->db->prepare(
            "INSERT INTO tours (id, name, slug, summary, description, duration, max_group_size, difficulty, price, start_location, created_by) 
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "issssiiidsi",
            $data['id'],
            $data['name'],
            $slug,
            $data['summary'],
            $data['description'],
            $data['duration'],
            $data['max_group_size'],
            $data['difficulty'],
            $data['price'],
            $data['start_location'],
            $data['created_by']
        );

        if ($stmt->execute()) {
            return ['success' => true, 'tour_id' => $data['id']];
        }
        return ['success' => false, 'message' => 'Failed to create tour'];
    }

    /**
     * Update a tour
     */
    public function updateTour($tour_id, $data) {
        $stmt = $this->db->prepare(
            "UPDATE tours SET name = ?, summary = ?, description = ?, duration = ?, max_group_size = ?, difficulty = ?, price = ?, start_location = ? WHERE id = ?"
        );

        $stmt->bind_param(
            "sssiiidsi",
            $data['name'],
            $data['summary'],
            $data['description'],
            $data['duration'],
            $data['max_group_size'],
            $data['difficulty'],
            $data['price'],
            $data['start_location'],
            $tour_id
        );

        return $stmt->execute();
    }

    /**
     * Delete a tour
     */
    public function deleteTour($tour_id) {
        $stmt = $this->db->prepare("DELETE FROM tours WHERE id = ?");
        $stmt->bind_param("i", $tour_id);
        return $stmt->execute();
    }
}
