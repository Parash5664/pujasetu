<?php
// PujaSetu Booking Handler
// This script handles booking submissions, validates input, stores data in CSV, and sends email notifications

// Set content type for HTML response
header('Content-Type: text/html; charset=utf-8');

// Admin email for notifications
$admin_email = "admin@pujasetu.example"; // Change this to your admin email

// Enable error reporting for debugging (disable in production)
// error_reporting(E_ALL);
// ini_set('display_errors', 1);

// Function to sanitize input data
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Function to validate Nepal phone number
function validate_nepal_phone($phone) {
    // Nepal phone number format: 98XXXXXXXX or 97XXXXXXXX or 96XXXXXXXX
    return preg_match('/^(98|97|96)\d{8}$/', $phone);
}

// Function to send email notification
function send_booking_notification($to, $booking_data) {
    $subject = "New Puja Booking - " . $booking_data['service'];
    
    $message = "
    <html>
    <head>
        <title>New Puja Booking</title>
    </head>
    <body>
        <h2>New Puja Booking</h2>
        <p>A new booking has been submitted with the following details:</p>
        
        <table border='1' cellpadding='5' cellspacing='0'>
            <tr>
                <td><strong>Booking ID:</strong></td>
                <td>" . $booking_data['id'] . "</td>
            </tr>
            <tr>
                <td><strong>Service:</strong></td>
                <td>" . $booking_data['service'] . "</td>
            </tr>
            <tr>
                <td><strong>Date & Time:</strong></td>
                <td>" . $booking_data['date'] . " at " . $booking_data['time'] . "</td>
            </tr>
            <tr>
                <td><strong>Name:</strong></td>
                <td>" . $booking_data['name'] . "</td>
            </tr>
            <tr>
                <td><strong>Phone:</strong></td>
                <td>" . $booking_data['phone'] . "</td>
            </tr>
            <tr>
                <td><strong>Email:</strong></td>
                <td>" . $booking_data['email'] . "</td>
            </tr>
            <tr>
                <td><strong>Address:</strong></td>
                <td>" . $booking_data['address'] . "</td>
            </tr>
            <tr>
                <td><strong>City:</strong></td>
                <td>" . $booking_data['city'] . "</td>
            </tr>
            <tr>
                <td><strong>Purohit Preference:</strong></td>
                <td>" . $booking_data['purohit_preference'] . "</td>
            </tr>
            <tr>
                <td><strong>Additional Notes:</strong></td>
                <td>" . $booking_data['notes'] . "</td>
            </tr>
            <tr>
                <td><strong>Payment Option:</strong></td>
                <td>" . $booking_data['payment_option'] . "</td>
            </tr>
            <tr>
                <td><strong>Referrer:</strong></td>
                <td>" . $booking_data['referrer'] . "</td>
            </tr>
        </table>
        
        <p>Timestamp: " . $booking_data['timestamp'] . "</p>
    </body>
    </html>
    ";
    
    // Always set content-type when sending HTML email
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: PujaSetu Booking <no-reply@pujasetu.example>" . "\r\n";
    
    // Send email using PHP mail() function
    return mail($to, $subject, $message, $headers);
    
    /* 
    // To switch to SMTP using PHPMailer, replace the mail() function above with:
    
    // Include PHPMailer
    // require_once 'path/to/PHPMailer/PHPMailerAutoload.php';
    
    // $mail = new PHPMailer;
    // $mail->isSMTP();
    // $mail->Host = 'smtp.example.com';
    // $mail->SMTPAuth = true;
    // $mail->Username = 'your@email.com';
    // $mail->Password = 'yourpassword';
    // $mail->SMTPSecure = 'tls';
    // $mail->Port = 587;
    
    // $mail->setFrom('no-reply@pujasetu.example', 'PujaSetu Booking');
    // $mail->addAddress($to);
    // $mail->isHTML(true);
    // $mail->Subject = $subject;
    // $mail->Body    = $message;
    
    // return $mail->send();
    */
}

// Function to append booking to CSV file
function save_booking_to_csv($booking_data) {
    $csv_file = '../bookings/bookings.csv';
    $csv_headers = array('id', 'timestamp', 'service', 'date', 'time', 'name', 'phone', 'email', 'address', 'city', 'purohit_preference', 'notes', 'payment_option', 'referrer');
    
    // Check if CSV file exists, if not create it with headers
    if (!file_exists($csv_file)) {
        $fp = fopen($csv_file, 'w');
        fputcsv($fp, $csv_headers);
        fclose($fp);
    }
    
    // Prepare data for CSV (in the same order as headers)
    $csv_data = array(
        $booking_data['id'],
        $booking_data['timestamp'],
        $booking_data['service'],
        $booking_data['date'],
        $booking_data['time'],
        $booking_data['name'],
        $booking_data['phone'],
        $booking_data['email'],
        $booking_data['address'],
        $booking_data['city'],
        $booking_data['purohit_preference'],
        $booking_data['notes'],
        $booking_data['payment_option'],
        $booking_data['referrer']
    );
    
    // Append data to CSV
    $fp = fopen($csv_file, 'a');
    fputcsv($fp, $csv_data);
    fclose($fp);
    
    return true;
}

// Function to generate unique booking ID
function generate_booking_id() {
    return 'PUJA' . date('Ymd') . strtoupper(substr(md5(uniqid(rand(), true)), 0, 6));
}

// Function to implement basic rate limiting
function check_rate_limit() {
    session_start();
    
    // Check if this IP has made a booking recently
    $ip = $_SERVER['REMOTE_ADDR'];
    $time_limit = 300; // 5 minutes
    
    if (isset($_SESSION['last_booking_time'])) {
        $time_diff = time() - $_SESSION['last_booking_time'];
        if ($time_diff < $time_limit) {
            return false; // Rate limit exceeded
        }
    }
    
    $_SESSION['last_booking_time'] = time();
    return true;
}

// Function to display error page
function display_error($message) {
    echo "
    <!DOCTYPE html>
    <html lang='en'>
    <head>
        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <title>Booking Error - PujaSetu</title>
        <link href='https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap' rel='stylesheet'>
        <style>
            body { font-family: 'Roboto', sans-serif; line-height: 1.6; color: #333; max-width: 800px; margin: 0 auto; padding: 20px; }
            .error-message { background-color: #f8d7da; color: #721c24; padding: 15px; border: 1px solid #f5c6cb; border-radius: 4px; margin-bottom: 20px; }
            .btn { display: inline-block; padding: 10px 20px; background-color: #800000; color: white; text-decoration: none; border-radius: 4px; }
        </style>
    </head>
    <body>
        <h1>Booking Error</h1>
        <div class='error-message'>
            <p>$message</p>
        </div>
        <a href='../booking.html' class='btn'>Try Again</a>
    </body>
    </html>
    ";
    exit;
}

// Function to display success page
function display_success($booking_id, $booking_data) {
    echo "
    <!DOCTYPE html>
    <html lang='en'>
    <head>
        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <title>Booking Confirmation - PujaSetu</title>
        <link href='https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap' rel='stylesheet'>
        <style>
            body { font-family: 'Roboto', sans-serif; line-height: 1.6; color: #333; max-width: 800px; margin: 0 auto; padding: 20px; }
            .success-message { background-color: #d4edda; color: #155724; padding: 15px; border: 1px solid #c3e6cb; border-radius: 4px; margin-bottom: 20px; }
            .booking-details { background-color: #f8f9fa; padding: 20px; border-radius: 4px; margin-bottom: 20px; }
            .btn { display: inline-block; padding: 10px 20px; background-color: #FF9933; color: white; text-decoration: none; border-radius: 4px; }
            .print-button { background-color: #6c757d; }
            @media print {
                .no-print { display: none; }
            }
        </style>
    </head>
    <body>
        <div class='no-print'>
            <h1>Booking Confirmation</h1>
            <div class='success-message'>
                <p><strong>Thank you for your booking!</strong> Your booking has been successfully submitted.</p>
            </div>
        </div>
        
        <div class='booking-details'>
            <h2>Booking Details</h2>
            <p><strong>Booking ID:</strong> $booking_id</p>
            <p><strong>Service:</strong> " . $booking_data['service'] . "</p>
            <p><strong>Date & Time:</strong> " . $booking_data['date'] . " at " . $booking_data['time'] . "</p>
            <p><strong>Name:</strong> " . $booking_data['name'] . "</p>
            <p><strong>Phone:</strong> " . $booking_data['phone'] . "</p>
            <p><strong>Email:</strong> " . $booking_data['email'] . "</p>
            <p><strong>Address:</strong> " . $booking_data['address'] . "</p>
            <p><strong>City:</strong> " . $booking_data['city'] . "</p>
        </div>
        
        <div class='success-message'>
            <p><strong>Next Steps:</strong></p>
            <p>A representative will contact you within 24 hours to confirm the details and安排 a purohit for your puja.</p>
        </div>
        
        <div class='no-print'>
            <button class='btn print-button' onclick='window.print()'>Print Receipt</button>
            <a href='../index.html' class='btn'>Return to Home</a>
        </div>
    </body>
    </html>
    ";
    exit;
}

// Main processing logic
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check for honeypot field (spam protection)
    if (!empty($_POST['website'])) {
        // If honeypot field is filled, it's likely a spam bot
        display_error("Spam submission detected. Please try again.");
    }
    
    // Implement rate limiting
    /*
    if (!check_rate_limit()) {
        display_error("Too many booking attempts. Please wait a few minutes before trying again.");
    }
    */
    
    // Collect and sanitize form data
    $service = sanitize_input($_POST['service'] ?? '');
    $date = sanitize_input($_POST['preferred_date'] ?? '');
    $time = sanitize_input($_POST['preferred_time'] ?? '');
    $name = sanitize_input($_POST['name'] ?? '');
    $phone = sanitize_input($_POST['phone'] ?? '');
    $email = sanitize_input($_POST['email'] ?? '');
    $address = sanitize_input($_POST['address'] ?? '');
    $city = sanitize_input($_POST['city'] ?? '');
    $other_city = sanitize_input($_POST['other_city'] ?? '');
    $purohit_preference = sanitize_input($_POST['purohit_preference'] ?? '');
    $additional_notes = sanitize_input($_POST['additional_notes'] ?? '');
    $payment_option = sanitize_input($_POST['payment_option'] ?? '');
    $referrer = sanitize_input($_POST['referrer'] ?? '');
    $service_id = sanitize_input($_POST['service_id'] ?? '');
    
    // Validate required fields
    $errors = array();
    
    if (empty($service)) {
        $errors[] = "Service is required";
    }
    
    if (empty($date)) {
        $errors[] = "Preferred date is required";
    }
    
    if (empty($time)) {
        $errors[] = "Preferred time is required";
    }
    
    if (empty($name)) {
        $errors[] = "Name is required";
    }
    
    if (empty($phone)) {
        $errors[] = "Phone number is required";
    } elseif (!validate_nepal_phone($phone)) {
        $errors[] = "Please enter a valid Nepal phone number (e.g., 98XXXXXXXX)";
    }
    
    if (empty($address)) {
        $errors[] = "Address is required";
    }
    
    if (empty($city)) {
        $errors[] = "City/District is required";
    } elseif ($city === 'Other' && empty($other_city)) {
        $errors[] = "Please specify your city/district";
    }
    
    // If there are validation errors, display them
    if (!empty($errors)) {
        $error_message = "Please correct the following errors:<br>";
        foreach ($errors as $error) {
            $error_message .= "- " . $error . "<br>";
        }
        display_error($error_message);
    }
    
    // Process city selection
    if ($city === 'Other') {
        $city = $other_city;
    }
    
    // Generate booking ID and timestamp
    $booking_id = generate_booking_id();
    $timestamp = date('Y-m-d H:i:s');
    
    // Prepare booking data
    $booking_data = array(
        'id' => $booking_id,
        'timestamp' => $timestamp,
        'service' => $service,
        'date' => $date,
        'time' => $time,
        'name' => $name,
        'phone' => $phone,
        'email' => $email,
        'address' => $address,
        'city' => $city,
        'purohit_preference' => $purohit_preference,
        'notes' => $additional_notes,
        'payment_option' => $payment_option,
        'referrer' => $referrer
    );
    
    // Save booking to CSV
    if (!save_booking_to_csv($booking_data)) {
        display_error("There was an error saving your booking. Please try again.");
    }
    
    // Send email notification
    if (!send_booking_notification($admin_email, $booking_data)) {
        // Log email error but don't stop the process
        error_log("Failed to send booking notification email for booking ID: " . $booking_id);
    }
    
    // Display success page
    display_success($booking_id, $booking_data);
} else {
    // If not a POST request, redirect to booking form
    header("Location: ../booking.html");
    exit;
}
?>