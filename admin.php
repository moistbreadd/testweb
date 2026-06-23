<?php
/**
 * UiTM RaubPoint - Admin Booking Management Page
 * Comprehensive admin dashboard for managing facility booking requests
 */

session_start();

// TODO: Verify admin access
// if (!isset($_SESSION['admin_id']) || $_SESSION['role'] !== 'admin') {
//     header('Location: login.php');
//     exit;
// }

// ===== HANDLE APPROVE/REJECT ACTIONS =====
$action_status = '';
$action_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $booking_id = isset($_POST['booking_id']) ? intval($_POST['booking_id']) : 0;
    $action = isset($_POST['action']) ? trim($_POST['action']) : '';
    $admin_remarks = isset($_POST['admin_remarks']) ? trim($_POST['admin_remarks']) : '';

    if ($booking_id && in_array($action, ['approve', 'reject'])) {
        // TODO: Replace with actual database connection
        // include 'dbconn.php';
        
        // For rejection, remarks are required
        if ($action === 'reject' && empty($admin_remarks)) {
            $action_status = 'error';
            $action_message = 'Admin remarks are required for rejection.';
        } else {
            // TODO: Implement database update
            // $status = ($action === 'approve') ? 'Approved' : 'Rejected';
            // $query = "UPDATE bookings SET status = ?, admin_remarks = ?, updated_at = NOW() WHERE id = ?";
            // $stmt = $dbconn_main->prepare($query);
            // $stmt->bind_param('ssi', $status, $admin_remarks, $booking_id);
            
            // if ($stmt->execute()) {
            //     $action_status = 'success';
            //     $action_message = "Booking has been " . ($action === 'approve' ? 'approved' : 'rejected') . " successfully.";
            // } else {
            //     $action_status = 'error';
            //     $action_message = 'Failed to update booking status.';
            // }

            // For demo purposes, just return success
            $action_status = 'success';
            $action_message = "Booking has been " . ($action === 'approve' ? 'approved' : 'rejected') . " successfully.";
        }

        header('Content-Type: application/json');
        echo json_encode([
            'status' => $action_status,
            'message' => $action_message
        ]);
        exit;
    }
}

// ===== FETCH BOOKING DATA =====
// TODO: Replace dummy data with actual database query
// $query = "SELECT * FROM bookings ORDER BY created_at DESC";
// $result = mysqli_query($dbconn_main, $query);
// $bookings = mysqli_fetch_all($result, MYSQLI_ASSOC);

$bookings = [
    [
        "id" => 1,
        "booking_id" => "REQ-10024",
        "fullname" => "Ahmad Albab",
        "student_id" => "2023456789",
        "venue" => "Main Hall",
        "date" => "2026-07-15",
        "time" => "08:00 AM - 10:00 AM",
        "document" => "club_approval_2026.pdf",
        "status" => "Pending",
        "reason" => "Student club meeting and workshop session",
        "submitted_at" => "2026-06-20 14:30:00"
    ],
    [
        "id" => 2,
        "booking_id" => "REQ-10025",
        "fullname" => "Siti Nurul Hana",
        "student_id" => "2023456790",
        "venue" => "Seminar Room A",
        "date" => "2026-08-02",
        "time" => "10:00 AM - 12:00 PM",
        "document" => "dept_letter_aug2026.pdf",
        "status" => "Approved",
        "reason" => "Departmental seminar on emerging technologies",
        "submitted_at" => "2026-06-19 09:15:00"
    ],
    [
        "id" => 3,
        "booking_id" => "REQ-10023",
        "fullname" => "Muhammad Hakim",
        "student_id" => "2023456791",
        "venue" => "Futsal Court",
        "date" => "2026-06-25",
        "time" => "14:00 PM - 16:00 PM",
        "document" => "sports_approval_june.pdf",
        "status" => "Rejected",
        "reason" => "Sports tournament qualifying round",
        "submitted_at" => "2026-06-18 16:45:00"
    ],
    [
        "id" => 4,
        "booking_id" => "REQ-10022",
        "fullname" => "Fatimah Azura",
        "student_id" => "2023456792",
        "venue" => "Computer Lab",
        "date" => "2026-05-20",
        "time" => "12:00 PM - 02:00 PM",
        "document" => "bootcamp_letter_may.pdf",
        "status" => "Pending",
        "reason" => "Programming bootcamp workshop",
        "submitted_at" => "2026-06-17 11:20:00"
    ],
    [
        "id" => 5,
        "booking_id" => "REQ-10026",
        "fullname" => "Rahman Ismail",
        "student_id" => "2023456793",
        "venue" => "Seminar Room B",
        "date" => "2026-07-01",
        "time" => "16:00 PM - 18:00 PM",
        "document" => "industry_partnership_letter.pdf",
        "status" => "Approved",
        "reason" => "Academic discussion panel with industry experts",
        "submitted_at" => "2026-06-16 13:00:00"
    ],
    [
        "id" => 6,
        "booking_id" => "REQ-10027",
        "fullname" => "Amirah Zahra",
        "student_id" => "2023456794",
        "venue" => "Meeting Room",
        "date" => "2026-06-25",
        "time" => "10:00 AM - 12:00 PM",
        "document" => "committee_approval_letter.pdf",
        "status" => "Pending",
        "reason" => "Committee meeting for student affairs",
        "submitted_at" => "2026-06-15 10:30:00"
    ],
    [
        "id" => 7,
        "booking_id" => "REQ-10028",
        "fullname" => "Zainab Musa",
        "student_id" => "2023456795",
        "venue" => "Auditorium",
        "date" => "2026-08-15",
        "time" => "18:00 PM - 20:00 PM",
        "document" => "cultural_event_proposal.pdf",
        "status" => "Rejected",
        "reason" => "Annual university cultural night and performances",
        "submitted_at" => "2026-06-14 15:45:00"
    ],
    [
        "id" => 8,
        "booking_id" => "REQ-10029",
        "fullname" => "Ali Mahmud",
        "student_id" => "2023456796",
        "venue" => "Main Hall",
        "date" => "2026-07-20",
        "time" => "14:00 PM - 16:00 PM",
        "document" => "leadership_training_letter.pdf",
        "status" => "Pending",
        "reason" => "Leadership development training program",
        "submitted_at" => "2026-06-13 08:00:00"
    ]
];

$bookings_json = json_encode($bookings);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UiTM RaubPoint - Admin Booking Management</title>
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
            padding: 30px 20px;
        }

        .admin-container {
            width: 100%;
            max-width: 1400px;
            margin: 0 auto;
        }

        .admin-header {
            margin-bottom: 32px;
        }

        .admin-header h1 {
            color: #1f2937;
            font-size: 32px;
            margin-bottom: 8px;
            font-weight: 700;
        }

        .admin-header p {
            color: #6b7280;
            font-size: 15px;
        }

        .search-section {
            background: white;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 24px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .search-bar {
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .search-input-group {
            flex: 1;
            position: relative;
        }

        .search-input-group input {
            width: 100%;
            padding: 12px 16px 12px 40px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 14px;
            color: #1f2937;
            transition: all 0.2s ease;
        }

        .search-input-group input:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .search-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
            font-size: 16px;
        }

        .filter-badge {
            display: inline-block;
            background-color: #f3f4f6;
            color: #6b7280;
            padding: 8px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 500;
        }

        .filter-badge.active {
            background-color: #dbeafe;
            color: #1e40af;
        }

        .table-section {
            background: white;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .table-header {
            background-color: #f9fafb;
            padding: 20px;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .table-header h2 {
            font-size: 16px;
            font-weight: 600;
            color: #1f2937;
        }

        .table-stats {
            display: flex;
            gap: 20px;
            font-size: 13px;
            color: #6b7280;
        }

        .table-stats span {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .stat-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            display: inline-block;
        }

        .stat-pending .stat-dot {
            background-color: #f59e0b;
        }

        .stat-approved .stat-dot {
            background-color: #10b981;
        }

        .stat-rejected .stat-dot {
            background-color: #ef4444;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background-color: #f9fafb;
        }

        th {
            padding: 16px 20px;
            text-align: left;
            font-size: 12px;
            font-weight: 600;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 2px solid #e5e7eb;
        }

        tbody tr {
            border-bottom: 1px solid #e5e7eb;
            transition: background-color 0.2s ease;
        }

        tbody tr:hover {
            background-color: #f9fafb;
        }

        td {
            padding: 16px 20px;
            font-size: 14px;
            color: #1f2937;
        }

        .booking-id {
            font-weight: 600;
            color: #3b82f6;
            font-family: 'Monaco', 'Courier New', monospace;
        }

        .applicant-info {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .applicant-name {
            font-weight: 500;
            color: #1f2937;
        }

        .applicant-id {
            font-size: 13px;
            color: #9ca3af;
        }

        .date-time {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .date-time .date {
            font-weight: 500;
            color: #1f2937;
        }

        .date-time .time {
            font-size: 13px;
            color: #6b7280;
        }

        .document-link {
            color: #3b82f6;
            text-decoration: none;
            cursor: pointer;
            font-weight: 500;
            transition: color 0.2s ease;
        }

        .document-link:hover {
            color: #2563eb;
            text-decoration: underline;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-pending {
            background-color: #fef3c7;
            color: #92400e;
        }

        .status-approved {
            background-color: #d1fae5;
            color: #065f46;
        }

        .status-rejected {
            background-color: #fee2e2;
            color: #7f1d1d;
        }

        .actions-cell {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .action-btn {
            padding: 8px 14px;
            border: none;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .btn-approve {
            background-color: #d1fae5;
            color: #065f46;
            border: 1px solid #6ee7b7;
        }

        .btn-approve:hover {
            background-color: #a7f3d0;
            box-shadow: 0 2px 8px rgba(16, 185, 129, 0.3);
        }

        .btn-reject {
            background-color: #fee2e2;
            color: #7f1d1d;
            border: 1px solid #fca5a5;
        }

        .btn-reject:hover {
            background-color: #fecaca;
            box-shadow: 0 2px 8px rgba(239, 68, 68, 0.3);
        }

        .btn-disabled {
            background-color: #f3f4f6;
            color: #9ca3af;
            cursor: not-allowed;
            border: 1px solid #e5e7eb;
        }

        .btn-disabled:hover {
            box-shadow: none;
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .modal.show {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            background: white;
            border-radius: 12px;
            box-shadow: 0 20px 25px rgba(0, 0, 0, 0.2);
            width: 90%;
            max-width: 450px;
            padding: 32px;
            animation: slideUp 0.3s ease;
        }

        @keyframes slideUp {
            from {
                transform: translateY(20px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .modal-header {
            margin-bottom: 24px;
        }

        .modal-header h2 {
            font-size: 20px;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 8px;
        }

        .modal-header p {
            font-size: 14px;
            color: #6b7280;
        }

        .modal-body {
            margin-bottom: 24px;
        }

        .modal-info {
            background-color: #f3f4f6;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 13px;
            color: #4b5563;
        }

        .modal-form-group {
            margin-bottom: 20px;
        }

        .modal-form-group label {
            display: block;
            margin-bottom: 8px;
            color: #1f2937;
            font-size: 14px;
            font-weight: 500;
        }

        .modal-form-group textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-family: inherit;
            font-size: 14px;
            color: #1f2937;
            resize: vertical;
            min-height: 100px;
        }

        .modal-form-group textarea:focus {
            outline: none;
            border-color: #ef4444;
            box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1);
        }

        .modal-footer {
            display: flex;
            gap: 12px;
            justify-content: flex-end;
        }

        .modal-btn {
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .modal-btn-cancel {
            background-color: #f3f4f6;
            color: #374151;
            border: 1px solid #d1d5db;
        }

        .modal-btn-cancel:hover {
            background-color: #e5e7eb;
        }

        .modal-btn-confirm {
            background-color: #ef4444;
            color: white;
            border: 1px solid #ef4444;
        }

        .modal-btn-confirm:hover {
            background-color: #dc2626;
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
        }

        .empty-state {
            padding: 60px 20px;
            text-align: center;
            color: #9ca3af;
        }

        .empty-state-icon {
            font-size: 48px;
            margin-bottom: 16px;
            opacity: 0.5;
        }

        .empty-state h3 {
            color: #6b7280;
            font-size: 16px;
            margin-bottom: 8px;
        }

        .alert {
            padding: 16px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: none;
        }

        .alert.show {
            display: block;
        }

        .alert-success {
            background-color: #d1fae5;
            color: #065f46;
            border: 1px solid #6ee7b7;
        }

        .alert-error {
            background-color: #fee2e2;
            color: #7f1d1d;
            border: 1px solid #fca5a5;
        }

        @media (max-width: 1024px) {
            .admin-container {
                padding: 0;
            }

            th, td {
                padding: 12px 16px;
                font-size: 13px;
            }

            .table-header {
                padding: 16px;
                flex-direction: column;
                align-items: flex-start;
                gap: 12px;
            }

            .action-btn {
                padding: 6px 10px;
                font-size: 11px;
            }
        }

        @media (max-width: 768px) {
            body {
                padding: 16px;
            }

            .admin-header h1 {
                font-size: 24px;
            }

            .search-bar {
                flex-direction: column;
            }

            .modal-content {
                width: 95%;
                padding: 24px;
            }
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <!-- Header -->
        <div class="admin-header">
            <h1>Booking Management Dashboard</h1>
            <p>Review and manage all facility booking requests</p>
        </div>

        <!-- Search Section -->
        <div class="search-section">
            <div class="search-bar">
                <div class="search-input-group">
                    <span class="search-icon">🔍</span>
                    <input 
                        type="text" 
                        id="searchInput" 
                        placeholder="Search by Booking ID, Name, or Student ID..."
                        onkeyup="filterBookings()"
                    >
                </div>
            </div>
        </div>

        <!-- Alert Message -->
        <div id="alertMessage" class="alert"></div>

        <!-- Table Section -->
        <div class="table-section">
            <div class="table-header">
                <h2>All Bookings</h2>
                <div class="table-stats">
                    <span class="stat-pending">
                        <span class="stat-dot"></span>
                        <strong id="stat-pending">0</strong> Pending
                    </span>
                    <span class="stat-approved">
                        <span class="stat-dot"></span>
                        <strong id="stat-approved">0</strong> Approved
                    </span>
                    <span class="stat-rejected">
                        <span class="stat-dot"></span>
                        <strong id="stat-rejected">0</strong> Rejected
                    </span>
                </div>
            </div>

            <div class="table-wrapper">
                <table id="bookingsTable">
                    <thead>
                        <tr>
                            <th>Booking ID</th>
                            <th>Applicant Info</th>
                            <th>Facility</th>
                            <th>Date & Time</th>
                            <th>Document</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="tableBody">
                        <!-- Populated by JavaScript -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Rejection Modal -->
    <div id="rejectionModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Reject Booking Request</h2>
                <p>Please provide a reason for rejection</p>
            </div>
            <div class="modal-body">
                <div class="modal-info" id="rejectionInfo">
                    Booking ID: REQ-10024
                </div>
                <div class="modal-form-group">
                    <label for="rejectionReason">Reason for Rejection <span style="color: #dc2626;">*</span></label>
                    <textarea 
                        id="rejectionReason" 
                        placeholder="Please explain why this booking is being rejected..."
                    ></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button class="modal-btn modal-btn-cancel" onclick="closeModal()">Cancel</button>
                <button class="modal-btn modal-btn-confirm" onclick="confirmReject()">Confirm Rejection</button>
            </div>
        </div>
    </div>

    <script>
        // Booking data from PHP (can be replaced with database query using json_encode)
        const bookingsData = <?php echo $bookings_json; ?>;
        
        let filteredData = [...bookingsData];
        let currentRejectBookingId = null;

        // Initialize table on page load
        document.addEventListener('DOMContentLoaded', function() {
            renderTable();
            updateStats();
        });

        /**
         * Render the bookings table
         */
        function renderTable() {
            const tableBody = document.getElementById('tableBody');
            tableBody.innerHTML = '';

            if (filteredData.length === 0) {
                tableBody.innerHTML = `
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 40px;">
                            <div class="empty-state">
                                <div class="empty-state-icon">📭</div>
                                <h3>No bookings found</h3>
                                <p>Try adjusting your search criteria</p>
                            </div>
                        </td>
                    </tr>
                `;
                return;
            }

            filteredData.forEach((booking) => {
                const statusClass = `status-${booking.status.toLowerCase()}`;
                const isActionable = booking.status === 'Pending';

                const row = document.createElement('tr');
                row.innerHTML = `
                    <td><span class="booking-id">${booking.booking_id}</span></td>
                    <td>
                        <div class="applicant-info">
                            <span class="applicant-name">${booking.fullname}</span>
                            <span class="applicant-id">${booking.student_id}</span>
                        </div>
                    </td>
                    <td>${booking.venue}</td>
                    <td>
                        <div class="date-time">
                            <span class="date">${formatDate(booking.date)}</span>
                            <span class="time">${booking.time}</span>
                        </div>
                    </td>
                    <td>
                        <a class="document-link" onclick="viewDocument('${booking.document}')">
                            📄 ${booking.document}
                        </a>
                    </td>
                    <td>
                        <span class="status-badge ${statusClass}">
                            ${booking.status}
                        </span>
                    </td>
                    <td>
                        <div class="actions-cell">
                            ${isActionable ? `
                                <button class="action-btn btn-approve" onclick="approveBooking(${booking.id}, '${booking.booking_id}')">
                                    ✓ Approve
                                </button>
                                <button class="action-btn btn-reject" onclick="openRejectModal(${booking.id}, '${booking.booking_id}')">
                                    ✕ Reject
                                </button>
                            ` : `
                                <span class="action-btn btn-disabled">No Actions</span>
                            `}
                        </div>
                    </td>
                `;
                tableBody.appendChild(row);
            });
        }

        /**
         * Filter bookings based on search input
         */
        function filterBookings() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();

            filteredData = bookingsData.filter(booking => {
                const bookingId = booking.booking_id.toLowerCase();
                const name = booking.fullname.toLowerCase();
                const studentId = booking.student_id.toLowerCase();

                return (
                    bookingId.includes(searchTerm) ||
                    name.includes(searchTerm) ||
                    studentId.includes(searchTerm)
                );
            });

            renderTable();
            updateStats();
        }

        /**
         * Update statistics
         */
        function updateStats() {
            const pending = filteredData.filter(b => b.status === 'Pending').length;
            const approved = filteredData.filter(b => b.status === 'Approved').length;
            const rejected = filteredData.filter(b => b.status === 'Rejected').length;

            document.getElementById('stat-pending').textContent = pending;
            document.getElementById('stat-approved').textContent = approved;
            document.getElementById('stat-rejected').textContent = rejected;
        }

        /**
         * Approve a booking
         */
        function approveBooking(bookingId, bookingRef) {
            if (confirm(`Are you sure you want to approve ${bookingRef}?`)) {
                submitBookingAction(bookingId, 'approve', '');
            }
        }

        /**
         * Open rejection modal
         */
        function openRejectModal(bookingId, bookingRef) {
            currentRejectBookingId = bookingId;
            document.getElementById('rejectionInfo').textContent = `Booking ID: ${bookingRef}`;
            document.getElementById('rejectionReason').value = '';
            document.getElementById('rejectionModal').classList.add('show');
        }

        /**
         * Close rejection modal
         */
        function closeModal() {
            document.getElementById('rejectionModal').classList.remove('show');
            document.getElementById('rejectionReason').value = '';
            currentRejectBookingId = null;
        }

        /**
         * Confirm rejection with remarks
         */
        function confirmReject() {
            const remarks = document.getElementById('rejectionReason').value.trim();

            if (!remarks) {
                alert('Please provide a reason for rejection.');
                return;
            }

            submitBookingAction(currentRejectBookingId, 'reject', remarks);
            closeModal();
        }

        /**
         * Submit booking action (approve/reject) to server
         */
        function submitBookingAction(bookingId, action, remarks) {
            const formData = new FormData();
            formData.append('booking_id', bookingId);
            formData.append('action', action);
            formData.append('admin_remarks', remarks);

            fetch(window.location.href, {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    showAlert(data.message, 'success');
                    // Update the booking status in the local data
                    const booking = bookingsData.find(b => b.id === bookingId);
                    if (booking) {
                        booking.status = action === 'approve' ? 'Approved' : 'Rejected';
                    }
                    // Re-render the table
                    filteredData = [...bookingsData];
                    renderTable();
                    updateStats();
                } else {
                    showAlert(data.message, 'error');
                }
            })
            .catch(error => {
                showAlert('An error occurred. Please try again.', 'error');
                console.error('Error:', error);
            });
        }

        /**
         * Show alert message
         */
        function showAlert(message, type) {
            const alert = document.getElementById('alertMessage');
            alert.textContent = message;
            alert.className = `alert alert-${type} show`;

            setTimeout(() => {
                alert.classList.remove('show');
            }, 4000);
        }

        /**
         * View document (placeholder function)
         */
        function viewDocument(filename) {
            alert(`Opening document: ${filename}`);
            // TODO: Implement actual document viewing
            // window.open(`/uploads/bookings/${filename}`, '_blank');
        }

        /**
         * Format date to readable format
         */
        function formatDate(dateString) {
            const options = { year: 'numeric', month: 'short', day: 'numeric' };
            return new Date(dateString).toLocaleDateString('en-US', options);
        }

        // Close modal when clicking outside
        document.getElementById('rejectionModal')?.addEventListener('click', function(event) {
            if (event.target === this) {
                closeModal();
            }
        });
    </script>
</body>
</html>
