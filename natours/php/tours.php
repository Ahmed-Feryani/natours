<?php
require 'config.php';

$action = $_GET['action'] ?? '';

if ($action === 'get_all') {
    $tours = $tour->getAllTours();
    json_response(true, 'Tours retrieved', $tours);
}

else if ($action === 'get_one') {
    $slug = $_GET['slug'] ?? '';
    
    $tourData = $tour->getTourBySlug($slug);
    
    if (!$tourData) {
        json_response(false, 'Tour not found');
    }
    
    json_response(true, 'Tour retrieved', $tourData);
}

else if ($action === 'create' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    require_admin();
    
    $data = [
        'id' => (int)($_POST['id'] ?? 0),
        'name' => trim($_POST['name'] ?? ''),
        'summary' => trim($_POST['summary'] ?? ''),
        'description' => trim($_POST['description'] ?? ''),
        'duration' => (int)($_POST['duration'] ?? 0),
        'max_group_size' => (int)($_POST['max_group_size'] ?? 0),
        'difficulty' => $_POST['difficulty'] ?? 'easy',
        'price' => (float)($_POST['price'] ?? 0),
        'start_location' => trim($_POST['start_location'] ?? ''),
        'created_by' => get_user_id()
    ];
    
    $result = $tour->createTour($data);
    
    if ($result['success']) {
        json_response(true, 'Tour created successfully', ['tour_id' => $result['tour_id']]);
    } else {
        json_response(false, $result['message'] ?? 'Error creating tour');
    }
}

else if ($action === 'update' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    require_admin();
    
    $tour_id = (int)($_POST['id'] ?? 0);
    $data = [
        'name' => trim($_POST['name'] ?? ''),
        'summary' => trim($_POST['summary'] ?? ''),
        'description' => trim($_POST['description'] ?? ''),
        'duration' => (int)($_POST['duration'] ?? 0),
        'max_group_size' => (int)($_POST['max_group_size'] ?? 0),
        'difficulty' => $_POST['difficulty'] ?? 'easy',
        'price' => (float)($_POST['price'] ?? 0),
        'start_location' => trim($_POST['start_location'] ?? '')
    ];
    
    if ($tour->updateTour($tour_id, $data)) {
        json_response(true, 'Tour updated successfully');
    } else {
        json_response(false, 'Error updating tour');
    }
}

else if ($action === 'delete' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    require_admin();
    
    $tour_id = (int)($_POST['id'] ?? 0);
    
    if ($tour->deleteTour($tour_id)) {
        json_response(true, 'Tour deleted successfully');
    } else {
        json_response(false, 'Error deleting tour');
    }
}

else if ($action === 'check_id' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $check_id = (int)($_POST['check_id'] ?? 0);
    
    if ($check_id <= 0) {
        json_response(false, 'Invalid tour ID');
    }
    
    $exists = $tour->tourIdExists($check_id);
    json_response(true, 'ID check complete', ['exists' => $exists]);
}

else {
    json_response(false, 'Invalid action');
}
?>
