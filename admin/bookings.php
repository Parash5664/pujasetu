<?php
// PujaSetu Admin Bookings API
// This script reads bookings from the CSV file and returns them as JSON

// Set content type for JSON response
header('Content-Type: application/json; charset=utf-8');

// Enable CORS for local development
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Function to read CSV file and return data as array
function read_bookings_csv() {
    $csv_file = '../bookings/bookings.csv';
    $bookings = array();
    
    // Check if CSV file exists
    if (!file_exists($csv_file)) {
        return $bookings;
    }
    
    // Open CSV file
    if (($handle = fopen($csv_file, "r")) !== FALSE) {
        // Read header row
        $headers = fgetcsv($handle, 1000, ",");
        
        // Read data rows
        while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
            // Combine headers with data to create associative array
            $booking = array();
            for ($i = 0; $i < count($headers); $i++) {
                $booking[$headers[$i]] = $data[$i] ?? '';
            }
            $bookings[] = $booking;
        }
        
        fclose($handle);
    }
    
    // Sort bookings by timestamp (newest first)
    usort($bookings, function($a, $b) {
        return strtotime($b['timestamp']) - strtotime($a['timestamp']);
    });
    
    return $bookings;
}

try {
    // Read bookings from CSV
    $bookings = read_bookings_csv();
    
    // Return bookings as JSON
    echo json_encode($bookings);
} catch (Exception $e) {
    // Return error as JSON
    http_response_code(500);
    echo json_encode(array('error' => 'Failed to read bookings: ' . $e->getMessage()));
}
?>