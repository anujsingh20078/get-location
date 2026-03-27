<?php
// CORS Headers (Strictly allow from any origin)
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

// Preflight Request Handle Karein
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

header("Content-Type: application/json");

// POST data read karein
$latitude = isset($_POST['lat']) ? trim($_POST['lat']) : null;
$longitude = isset($_POST['lon']) ? trim($_POST['lon']) : null;
$accuracy = isset($_POST['acc']) ? trim($_POST['acc']) : 'Unknown';

if ($latitude && $longitude) {
    // Exact Marker Link
    $mapLink = "https://www.google.com/maps?q=" . $latitude . "," . $longitude;
    
    // Data ko wapas frontend par bhej rahe hain Console print ke liye
    $responseData = [
        'status' => 'success',
        'message' => 'Location received successfully!',
        'details' => [
            'latitude' => $latitude,
            'longitude' => $longitude,
            'accuracy' => $accuracy . ' meters',
            'google_maps_link' => $mapLink
        ]
    ];

    echo json_encode($responseData);
} else {
    // Agar lat/lon nahi mila
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'No data received.']);
}
?>