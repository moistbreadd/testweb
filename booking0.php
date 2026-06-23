<?php
/**
 * UiTM RaubPoint - Facility Booking Form Processor
 * Securely handles form submissions and file uploads
 */

// Start session for security
session_start();

// Set security headers
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: booking_form.html');
    exit;
}

// ===== SECURITY & VALIDATION =====

// Sanitize and validate input fields
$fullname = isset($_POST['fullname']) ? trim($_POST['fullname']) : '';
$student_id = isset($_POST['student_id']) ? trim($_POST['student_id']) : '';
$booking_date = isset($_POST['booking_date']) ? trim($_POST['booking_date']) : '';
$time_slot = isset($_POST['time_slot']) ? trim($_POST['time_slot']) : '';
$venue = isset($_POST['venue']) ? trim($_POST['venue']) : '';
$reason = isset($_POST['reason']) ? trim($_POST['reason']) : '';

// Array to store validation errors
$errors = [];

// ===== INPUT VALIDATION =====

// Validate Full Name
if (empty($fullname)) {
    $errors['fullname'] = 'Full Name is required.';
} elseif (strlen($fullname) < 3 || strlen($fullname) > 100) {
    $errors['fullname'] = 'Full Name must be between 3 and 100 characters.';
} elseif (!preg_match('/^[a-zA-Z\s\'-]+$/', $fullname)) {
    $errors['fullname'] = 'Full Name contains invalid characters.';
}

// Validate Student ID
if (empty($student_id)) {
    $errors['student_id'] = 'Student ID is required.';
} elseif (!preg_match('/^[0-9]{10}$/', $student_id)) {
    $errors['student_id'] = 'Student ID must be exactly 10 digits.';
}

// Validate Booking Date
if (empty($booking_date)) {
    $errors['booking_date'] = 'Booking Date is required.';
} else {
    $booking_date_obj = DateTime::createFromFormat('Y-m-d', $booking_date);
    if (!$booking_date_obj) {
        $errors['booking_date'] = 'Invalid booking date format.';
    } else {
        // Check if date is in the future
        $today = new DateTime('today');
        if ($booking_date_obj < $today) {
            $errors['booking_date'] = 'Booking date must be in the future.';
        }
    }
}

// Validate Time Slot
$valid_time_slots = ['08:00-10:00', '10:00-12:00', '12:00-14:00', '14:00-16:00', '16:00-18:00', '18:00-20:00'];
if (empty($time_slot)) {
    $errors['time_slot'] = 'Time Slot is required.';
} elseif (!in_array($time_slot, $valid_time_slots)) {
    $errors['time_slot'] = 'Invalid time slot selected.';
}

// Validate Venue
$valid_venues = ['main_hall', 'seminar_room_a', 'seminar_room_b', 'futsal_court', 'computer_lab', 'meeting_room', 'auditorium'];
if (empty($venue)) {
    $errors['venue'] = 'Venue selection is required.';
} elseif (!in_array($venue, $valid_venues)) {
    $errors['venue'] = 'Invalid venue selected.';
}

// Validate Reason for Booking
if (empty($reason)) {
    $errors['reason'] = 'Reason for booking is required.';
} elseif (strlen($reason) < 10 || strlen($reason) > 500) {
    $errors['reason'] = 'Reason must be between 10 and 500 characters.';
}

// ===== FILE UPLOAD VALIDATION =====

$file_path = '';
$file_name = '';

if (!isset($_FILES['supporting_doc']) || $_FILES['supporting_doc']['error'] == UPLOAD_ERR_NO_FILE) {
    $errors['supporting_doc'] = 'Supporting document is required.';
} else {
    $file = $_FILES['supporting_doc'];
    
    // Check for upload errors
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors['supporting_doc'] = 'File upload failed. Please try again.';
    } else {
        // Validate file type
        $allowed_extensions = ['pdf', 'doc', 'docx'];
        $file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        
        if (!in_array($file_extension, $allowed_extensions)) {
            $errors['supporting_doc'] = 'Only PDF, DOC, and DOCX files are allowed.';
        }
        
        // Validate file MIME type
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime_type = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        
        $allowed_mime_types = ['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
        if (!in_array($mime_type, $allowed_mime_types)) {
            $errors['supporting_doc'] = 'Invalid file type. Only PDF and Word documents are accepted.';
        }
        
        // Validate file size (max 5MB)
        $max_file_size = 5 * 1024 * 1024; // 5MB
        if ($file['size'] > $max_file_size) {
            $errors['supporting_doc'] = 'File size must not exceed 5MB.';
        }
        
        // If file validation passes, prepare for storage
        if (empty($errors['supporting_doc'])) {
            // Create secure filename
            $file_name = uniqid('booking_') . '_' . bin2hex(random_bytes(4)) . '.' . $file_extension;
            $upload_dir = 'uploads/bookings/';
            
            // Ensure upload directory exists and is secure
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }
            
            $file_path = $upload_dir . $file_name;
        }
    }
}

// ===== PROCESS IF NO ERRORS =====

if (empty($errors)) {
    // Move uploaded file
    if (!move_uploaded_file($_FILES['supporting_doc']['tmp_name'], $file_path)) {
        die('Error: Failed to save the uploaded file.');
    }
    
    // ===== PREPARE DATA FOR DATABASE/PROCESSING =====
    
    $booking_data = [
        'fullname' => htmlspecialchars($fullname, ENT_QUOTES, 'UTF-8'),
        'student_id' => htmlspecialchars($student_id, ENT_QUOTES, 'UTF-8'),
        'booking_date' => $booking_date,
        'time_slot' => $time_slot,
        'venue' => $venue,
        'reason' => htmlspecialchars($reason, ENT_QUOTES, 'UTF-8'),
        'supporting_doc' => $file_name,
        'submission_time' => date('Y-m-d H:i:s'),
        'ip_address' => $_SERVER['REMOTE_ADDR']
    ];
    
    // ===== EXAMPLE: INSERT INTO DATABASE =====
    // Uncomment the following section after configuring your database connection
    /*
    try {
        // Assuming you have a database connection in dbconn.php
        include 'dbconn.php'; // Your database connection file
        
        $query = "INSERT INTO bookings (fullname, student_id, booking_date, time_slot, venue, reason, supporting_doc, submission_time, ip_address, status) 
                  VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'Pending')";
        
        $stmt = $conn->prepare($query);
        $stmt->bind_param(
            'sssssssss',
            $booking_data['fullname'],
            $booking_data['student_id'],
            $booking_data['booking_date'],
            $booking_data['time_slot'],
            $booking_data['venue'],
            $booking_data['reason'],
            $booking_data['supporting_doc'],
            $booking_data['submission_time'],
            $booking_data['ip_address']
        );
        
        if ($stmt->execute()) {
            $booking_id = $stmt->insert_id;
            $_SESSION['booking_success'] = true;
            $_SESSION['booking_id'] = $booking_id;
            header('Location: booking_confirmation.php?id=' . $booking_id);
            exit;
        } else {
            throw new Exception('Database insertion failed.');
        }
    } catch (Exception $e) {
        $errors['database'] = 'Error processing your booking: ' . $e->getMessage();
    }
    */
    
    // ===== EXAMPLE: SEND EMAIL NOTIFICATION =====
    /*
    $admin_email = 'admin@uitm.edu.my';
    $user_email = 'student_email@uitm.edu.my'; // Get from student database
    
    $subject = "Booking Request Confirmation - Ref: BK-{$booking_data['student_id']}-" . date('YmdHis');
    $message = "Dear {$booking_data['fullname']},\n\n";
    $message .= "Your facility booking request has been received.\n";
    $message .= "Booking Reference: {$booking_id}\n";
    $message .= "Facility: {$booking_data['venue']}\n";
    $message .= "Date: {$booking_data['booking_date']}\n";
    $message .= "Time: {$booking_data['time_slot']}\n\n";
    $message .= "Status: Pending Review\n";
    
    mail($admin_email, $subject, $message);
    mail($user_email, $subject, $message);
    */
    
    // ===== SUCCESS RESPONSE =====
    header('Content-Type: application/json');
    echo json_encode([
        'success' => true,
        'message' => 'Booking request submitted successfully!',
        'data' => $booking_data
    ]);
    exit;

} else {
    // ===== ERROR RESPONSE =====
    header('Content-Type: application/json');
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Validation failed. Please check your input.',
        'errors' => $errors
    ]);
    exit;
}
?>
