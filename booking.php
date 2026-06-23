<?php
/**
 * UiTM RaubPoint - Facility Booking Form (Single File)
 * Handles form display and secure form processing
 */

// Start session for security
session_start();

// Set security headers
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');

// Initialize variables
$errors = [];
$success = false;
$submitted_data = [];

// ===== PROCESS FORM SUBMISSION =====
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Sanitize and validate input fields
    $fullname = isset($_POST['fullname']) ? trim($_POST['fullname']) : '';
    $student_id = isset($_POST['student_id']) ? trim($_POST['student_id']) : '';
    $booking_date = isset($_POST['booking_date']) ? trim($_POST['booking_date']) : '';
    $time_slot = isset($_POST['time_slot']) ? trim($_POST['time_slot']) : '';
    $venue = isset($_POST['venue']) ? trim($_POST['venue']) : '';
    $reason = isset($_POST['reason']) ? trim($_POST['reason']) : '';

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
        
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors['supporting_doc'] = 'File upload failed. Please try again.';
        } else {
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
            
            $max_file_size = 5 * 1024 * 1024;
            if ($file['size'] > $max_file_size) {
                $errors['supporting_doc'] = 'File size must not exceed 5MB.';
            }
            
            if (empty($errors['supporting_doc'])) {
                $file_name = uniqid('booking_') . '_' . bin2hex(random_bytes(4)) . '.' . $file_extension;
                $upload_dir = 'uploads/bookings/';
                
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0755, true);
                }
                
                $file_path = $upload_dir . $file_name;
            }
        }
    }

    // ===== PROCESS IF NO ERRORS =====

    if (empty($errors)) {
        if (!move_uploaded_file($_FILES['supporting_doc']['tmp_name'], $file_path)) {
            $errors['file_move'] = 'Error: Failed to save the uploaded file.';
        } else {
            $submitted_data = [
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
            
            // TODO: Insert into database using your dbconn.php
            // include 'dbconn.php';
            // $query = "INSERT INTO bookings (fullname, student_id, booking_date, time_slot, venue, reason, supporting_doc, submission_time, ip_address, status) 
            //           VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'Pending')";
            // ... execute query ...

            $success = true;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UiTM RaubPoint - Facility Booking Form</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Roboto', sans-serif;
            background-color: #f3f4f6;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .container {
            width: 100%;
            max-width: 600px;
        }

        .form-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .form-header h1 {
            color: #1f2937;
            font-size: 28px;
            margin-bottom: 8px;
            font-weight: 600;
        }

        .form-header p {
            color: #6b7280;
            font-size: 14px;
        }

        .form-card {
            background: white;
            border-radius: 12px;
            padding: 40px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .success-message {
            background-color: #d1fae5;
            border: 1px solid #6ee7b7;
            color: #065f46;
            padding: 16px;
            border-radius: 8px;
            margin-bottom: 24px;
            display: none;
        }

        .success-message.show {
            display: block;
        }

        .success-message h3 {
            margin-bottom: 8px;
            font-size: 15px;
        }

        .success-message p {
            font-size: 13px;
            line-height: 1.5;
        }

        .form-group {
            margin-bottom: 24px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #1f2937;
            font-size: 14px;
            font-weight: 500;
        }

        .form-group label .required {
            color: #dc2626;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-family: inherit;
            font-size: 14px;
            color: #1f2937;
            transition: all 0.2s ease;
        }

        .form-group input::placeholder,
        .form-group textarea::placeholder {
            color: #9ca3af;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .form-group input[type="file"] {
            padding: 10px 0;
            border: 1px dashed #d1d5db;
            cursor: pointer;
        }

        .form-group input[type="file"]::file-selector-button {
            padding: 8px 16px;
            background-color: #e5e7eb;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 500;
            color: #1f2937;
            transition: background-color 0.2s ease;
            margin-right: 12px;
        }

        .form-group input[type="file"]::file-selector-button:hover {
            background-color: #d1d5db;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        @media (max-width: 600px) {
            .form-row {
                grid-template-columns: 1fr;
            }

            .form-card {
                padding: 24px;
            }

            .form-header h1 {
                font-size: 24px;
            }
        }

        .form-group textarea {
            resize: vertical;
            min-height: 120px;
            font-family: inherit;
        }

        .form-submit {
            width: 100%;
            padding: 14px;
            background-color: #3b82f6;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            margin-top: 12px;
        }

        .form-submit:hover {
            background-color: #2563eb;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
        }

        .form-submit:active {
            transform: scale(0.98);
        }

        .form-submit:disabled {
            background-color: #9ca3af;
            cursor: not-allowed;
            box-shadow: none;
        }

        .form-help-text {
            font-size: 12px;
            color: #6b7280;
            margin-top: 6px;
        }

        .form-divider {
            height: 1px;
            background-color: #e5e7eb;
            margin: 32px 0;
        }

        .error-message {
            color: #dc2626;
            font-size: 13px;
            margin-top: 6px;
            display: none;
        }

        .form-group input.error,
        .form-group select.error,
        .form-group textarea.error {
            border-color: #dc2626;
            box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.1);
        }

        .form-group input.error ~ .error-message,
        .form-group select.error ~ .error-message,
        .form-group textarea.error ~ .error-message {
            display: block;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="form-header">
            <h1>Facility Booking Request</h1>
            <p>UiTM RaubPoint System - Complete the form below to reserve a facility</p>
        </div>

        <?php if ($success): ?>
        <div class="form-card">
            <div class="success-message show">
                <h3>✓ Booking Submitted Successfully!</h3>
                <p>Your facility booking request has been received and is pending review. You will be notified once it is approved or rejected.</p>
                <p style="margin-top: 12px;"><strong>Booking Reference:</strong> <?php echo htmlspecialchars($submitted_data['student_id']); ?>-<?php echo date('YmdHis'); ?></p>
            </div>
            <button onclick="location.reload()" style="width: 100%; padding: 12px; background-color: #3b82f6; color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; margin-top: 20px;">
                Submit Another Booking
            </button>
        </div>
        <?php else: ?>
        <form class="form-card" method="POST" enctype="multipart/form-data">
            
            <!-- Full Name -->
            <div class="form-group">
                <label for="fullname">
                    Full Name
                    <span class="required">*</span>
                </label>
                <input 
                    type="text" 
                    id="fullname" 
                    name="fullname" 
                    placeholder="e.g., Ahmad Albab"
                    value="<?php echo isset($fullname) ? htmlspecialchars($fullname) : ''; ?>"
                    required
                    minlength="3"
                    maxlength="100"
                    <?php echo isset($errors['fullname']) ? 'class="error"' : ''; ?>
                >
                <?php if (isset($errors['fullname'])): ?>
                <div class="error-message"><?php echo $errors['fullname']; ?></div>
                <?php endif; ?>
            </div>

            <!-- Student ID -->
            <div class="form-group">
                <label for="student_id">
                    Student ID
                    <span class="required">*</span>
                </label>
                <input 
                    type="text" 
                    id="student_id" 
                    name="student_id" 
                    placeholder="e.g., 2023123456"
                    value="<?php echo isset($student_id) ? htmlspecialchars($student_id) : ''; ?>"
                    required
                    pattern="[0-9]{10}"
                    title="Student ID must be 10 digits"
                    <?php echo isset($errors['student_id']) ? 'class="error"' : ''; ?>
                >
                <?php if (isset($errors['student_id'])): ?>
                <div class="error-message"><?php echo $errors['student_id']; ?></div>
                <?php endif; ?>
            </div>

            <div class="form-divider"></div>

            <!-- Date and Time Side-by-Side -->
            <div class="form-row">
                <!-- Date of Booking -->
                <div class="form-group">
                    <label for="booking_date">
                        Booking Date
                        <span class="required">*</span>
                    </label>
                    <input 
                        type="date" 
                        id="booking_date" 
                        name="booking_date"
                        value="<?php echo isset($booking_date) ? htmlspecialchars($booking_date) : ''; ?>"
                        required
                        <?php echo isset($errors['booking_date']) ? 'class="error"' : ''; ?>
                    >
                    <?php if (isset($errors['booking_date'])): ?>
                    <div class="error-message"><?php echo $errors['booking_date']; ?></div>
                    <?php endif; ?>
                </div>

                <!-- Time Slot -->
                <div class="form-group">
                    <label for="time_slot">
                        Time Slot
                        <span class="required">*</span>
                    </label>
                    <select id="time_slot" name="time_slot" required <?php echo isset($errors['time_slot']) ? 'class="error"' : ''; ?>>
                        <option value="" disabled <?php echo empty($time_slot) ? 'selected' : ''; ?>>-- Select a Time Slot --</option>
                        <option value="08:00-10:00" <?php echo $time_slot === '08:00-10:00' ? 'selected' : ''; ?>>08:00 AM - 10:00 AM</option>
                        <option value="10:00-12:00" <?php echo $time_slot === '10:00-12:00' ? 'selected' : ''; ?>>10:00 AM - 12:00 PM</option>
                        <option value="12:00-14:00" <?php echo $time_slot === '12:00-14:00' ? 'selected' : ''; ?>>12:00 PM - 02:00 PM</option>
                        <option value="14:00-16:00" <?php echo $time_slot === '14:00-16:00' ? 'selected' : ''; ?>>02:00 PM - 04:00 PM</option>
                        <option value="16:00-18:00" <?php echo $time_slot === '16:00-18:00' ? 'selected' : ''; ?>>04:00 PM - 06:00 PM</option>
                        <option value="18:00-20:00" <?php echo $time_slot === '18:00-20:00' ? 'selected' : ''; ?>>06:00 PM - 08:00 PM</option>
                    </select>
                    <?php if (isset($errors['time_slot'])): ?>
                    <div class="error-message"><?php echo $errors['time_slot']; ?></div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Venue / Facility -->
            <div class="form-group">
                <label for="venue">
                    Select Venue
                    <span class="required">*</span>
                </label>
                <select id="venue" name="venue" required <?php echo isset($errors['venue']) ? 'class="error"' : ''; ?>>
                    <option value="" disabled <?php echo empty($venue) ? 'selected' : ''; ?>>-- Select a Venue --</option>
                    <option value="main_hall" <?php echo $venue === 'main_hall' ? 'selected' : ''; ?>>Main Hall</option>
                    <option value="seminar_room_a" <?php echo $venue === 'seminar_room_a' ? 'selected' : ''; ?>>Seminar Room A</option>
                    <option value="seminar_room_b" <?php echo $venue === 'seminar_room_b' ? 'selected' : ''; ?>>Seminar Room B</option>
                    <option value="futsal_court" <?php echo $venue === 'futsal_court' ? 'selected' : ''; ?>>Futsal Court</option>
                    <option value="computer_lab" <?php echo $venue === 'computer_lab' ? 'selected' : ''; ?>>Computer Lab</option>
                    <option value="meeting_room" <?php echo $venue === 'meeting_room' ? 'selected' : ''; ?>>Meeting Room</option>
                    <option value="auditorium" <?php echo $venue === 'auditorium' ? 'selected' : ''; ?>>Auditorium</option>
                </select>
                <?php if (isset($errors['venue'])): ?>
                <div class="error-message"><?php echo $errors['venue']; ?></div>
                <?php endif; ?>
            </div>

            <div class="form-divider"></div>

            <!-- Supporting Document -->
            <div class="form-group">
                <label for="supporting_doc">
                    Approval / Club Letter
                    <span class="required">*</span>
                </label>
                <input 
                    type="file" 
                    id="supporting_doc" 
                    name="supporting_doc"
                    accept=".pdf,.doc,.docx"
                    required
                    <?php echo isset($errors['supporting_doc']) ? 'class="error"' : ''; ?>
                >
                <div class="form-help-text">
                    Accepted formats: PDF, DOC, DOCX (Max 5MB)
                </div>
                <?php if (isset($errors['supporting_doc'])): ?>
                <div class="error-message"><?php echo $errors['supporting_doc']; ?></div>
                <?php endif; ?>
            </div>

            <!-- Reason to Book -->
            <div class="form-group">
                <label for="reason">
                    Reason for Booking
                    <span class="required">*</span>
                </label>
                <textarea 
                    id="reason" 
                    name="reason"
                    placeholder="Please provide a brief explanation of your activity..."
                    required
                    minlength="10"
                    maxlength="500"
                    <?php echo isset($errors['reason']) ? 'class="error"' : ''; ?>
                ><?php echo isset($reason) ? htmlspecialchars($reason) : ''; ?></textarea>
                <div class="form-help-text">
                    Please describe the purpose of your booking (10-500 characters)
                </div>
                <?php if (isset($errors['reason'])): ?>
                <div class="error-message"><?php echo $errors['reason']; ?></div>
                <?php endif; ?>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="form-submit">
                Submit Booking Request
            </button>
        </form>
        <?php endif; ?>
    </div>
</body>
</html>
