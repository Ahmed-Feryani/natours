<?php
require 'config.php';

$action = $_GET['action'] ?? '';

if ($action === 'create' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    require_login();
    
    $user_id = get_user_id();
    $tour_id = (int)($_POST['tour_id'] ?? 0);
    $review_text = trim($_POST['review'] ?? '');
    $rating = (int)($_POST['rating'] ?? 0);
    
    $result = $review->createReview($user_id, $tour_id, $review_text, $rating);
    json_response($result['success'], $result['message']);
}

else if ($action === 'get_tour_reviews') {
    $tour_id = (int)($_GET['tour_id'] ?? 0);
    $reviews = $review->getTourReviews($tour_id);
    json_response(true, 'Reviews retrieved', $reviews);
}

else if ($action === 'delete' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    require_login();
    
    $review_id = (int)($_POST['review_id'] ?? 0);
    $user_id = get_user_id();
    
    // Verify ownership or admin
    if (!$review->isReviewOwner($review_id, $user_id) && get_user_role() !== 'admin') {
        json_response(false, 'Unauthorized');
    }
    
    if ($review->deleteReview($review_id)) {
        json_response(true, 'Review deleted');
    } else {
        json_response(false, 'Error deleting review');
    }
}

else {
    json_response(false, 'Invalid action');
}
