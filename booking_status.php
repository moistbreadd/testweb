<?php
/**
 * UiTM RaubPoint - Booking Status & History Page
 * Displays user's facility booking requests with expandable details and seamless pagination
 */

session_start();

// TODO: Replace this dummy data with real database query
// Example: $result = mysqli_query($dbconn_main, "SELECT * FROM bookings WHERE student_id = '$_SESSION[student_id]'");
// Then encode: $bookings_json = json_encode(mysqli_fetch_all($result, MYSQLI_ASSOC));

$bookings_json = json_encode([
    [
        "id" => 1,
        "fullname" => "Ahmad Albab",
        "date" => "2026-07-15",
        "time" => "08:00 AM - 10:00 AM",
        "venue" => "Main Hall",
        "booking_id" => "REQ-10024",
        "status" => "Approved",
        "reason" => "Student club meeting and workshop session for new members.",
        "document" => "club_approval_2026.pdf",
        "remarks" => "Approved. Please ensure setup is complete 30 minutes before event."
    ],
    [
        "id" => 2,
        "fullname" => "Ahmad Albab",
        "date" => "2026-08-02",
        "time" => "10:00 AM - 12:00 PM",
        "venue" => "Seminar Room A",
        "booking_id" => "REQ-10025",
        "status" => "Pending",
        "reason" => "Departmental seminar on emerging technologies.",
        "document" => "dept_letter_aug2026.pdf",
        "remarks" => "Under review by facilities manager."
    ],
    [
        "id" => 3,
        "fullname" => "Ahmad Albab",
        "date" => "2026-06-10",
        "time" => "14:00 PM - 16:00 PM",
        "venue" => "Futsal Court",
        "booking_id" => "REQ-10023",
        "status" => "Approved",
        "reason" => "Sports tournament qualifying round.",
        "document" => "sports_approval_june.pdf",
        "remarks" => "Approved. Equipment checklist sent via email."
    ],
    [
        "id" => 4,
        "fullname" => "Ahmad Albab",
        "date" => "2026-05-20",
        "time" => "12:00 PM - 02:00 PM",
        "venue" => "Computer Lab",
        "booking_id" => "REQ-10022",
        "status" => "Rejected",
        "reason" => "Programming bootcamp workshop.",
        "document" => "bootcamp_letter_may.pdf",
        "remarks" => "Rejected due to scheduling conflict with maintenance work."
    ],
    [
        "id" => 5,
        "fullname" => "Ahmad Albab",
        "date" => "2026-07-01",
        "time" => "16:00 PM - 18:00 PM",
        "venue" => "Seminar Room B",
        "booking_id" => "REQ-10026",
        "status" => "Pending",
        "reason" => "Academic discussion panel with industry experts.",
        "document" => "industry_partnership_letter.pdf",
        "remarks" => "Awaiting confirmation from participants."
    ],
    [
        "id" => 6,
        "fullname" => "Ahmad Albab",
        "date" => "2026-06-25",
        "time" => "10:00 AM - 12:00 PM",
        "venue" => "Meeting Room",
        "booking_id" => "REQ-10027",
        "status" => "Approved",
        "reason" => "Committee meeting for student affairs.",
        "document" => "committee_approval_letter.pdf",
        "remarks" => "Approved. Catering service can be arranged upon request."
    ],
    [
        "id" => 7,
        "fullname" => "Ahmad Albab",
        "date" => "2026-08-15",
        "time" => "18:00 PM - 20:00 PM",
        "venue" => "Auditorium",
        "booking_id" => "REQ-10028",
        "status" => "Pending",
        "reason" => "Annual university cultural night and performances.",
        "document" => "cultural_event_proposal.pdf",
        "remarks" => "Under review. May require additional safety documentation."
    ]
]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UiTM RaubPoint - Booking Status & History</title>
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
            padding: 40px 20px;
        }

        .container {
            width: 100%;
            max-width: 1000px;
            margin: 0 auto;
        }

        .page-header {
            margin-bottom: 32px;
        }

        .page-header h1 {
            color: #1f2937;
            font-size: 32px;
            margin-bottom: 8px;
            font-weight: 700;
        }

        .page-header p {
            color: #6b7280;
            font-size: 15px;
        }

        .table-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            overflow: hidden;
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
            border-bottom: 1px solid #e5e7eb;
        }

        th {
            padding: 16px;
            text-align: left;
            font-size: 13px;
            font-weight: 600;
            color: #374151;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        tbody tr {
            border-bottom: 1px solid #e5e7eb;
            transition: background-color 0.2s ease;
            cursor: pointer;
        }

        tbody tr:hover {
            background-color: #f9fafb;
        }

        tbody tr.expanded {
            background-color: #f0f9ff;
        }

        td {
            padding: 16px;
            font-size: 14px;
            color: #1f2937;
        }

        .index-col {
            color: #9ca3af;
            font-weight: 500;
            width: 50px;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            font-weight: 500;
        }

        .status-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            display: inline-block;
        }

        .status-approved .status-dot {
            background-color: #10b981;
        }

        .status-pending .status-dot {
            background-color: #9ca3af;
        }

        .status-rejected .status-dot {
            background-color: #ef4444;
        }

        .booking-id {
            font-weight: 600;
            color: #3b82f6;
        }

        .toggle-icon {
            width: 20px;
            height: 20px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #6b7280;
            font-size: 16px;
            transition: transform 0.3s ease;
            margin-right: 8px;
        }

        tbody tr.expanded .toggle-icon {
            transform: rotate(180deg);
        }

        .expanded-row {
            display: none;
        }

        .expanded-row.show {
            display: table-row;
        }

        .expanded-content {
            padding: 24px;
            background-color: #f0f9ff;
            grid-column: 1 / -1;
        }

        .expanded-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 24px;
        }

        @media (max-width: 768px) {
            .expanded-details {
                grid-template-columns: 1fr;
            }
        }

        .detail-group {
            display: flex;
            flex-direction: column;
        }

        .detail-label {
            font-size: 12px;
            font-weight: 600;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 6px;
        }

        .detail-value {
            font-size: 14px;
            color: #1f2937;
            line-height: 1.5;
            word-break: break-word;
        }

        .pagination-container {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 12px;
            padding: 24px;
            border-top: 1px solid #e5e7eb;
            background-color: #f9fafb;
        }

        .pagination-btn {
            padding: 10px 16px;
            border: 1px solid #d1d5db;
            background-color: white;
            color: #374151;
            border-radius: 8px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .pagination-btn:hover:not(:disabled) {
            background-color: #f3f4f6;
            border-color: #9ca3af;
        }

        .pagination-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .pagination-btn.active {
            background-color: #3b82f6;
            color: white;
            border-color: #3b82f6;
        }

        .pagination-info {
            font-size: 13px;
            color: #6b7280;
            min-width: 150px;
            text-align: center;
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

        @media (max-width: 768px) {
            .page-header h1 {
                font-size: 24px;
            }

            th, td {
                padding: 12px;
                font-size: 12px;
            }

            .expanded-details {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="page-header">
            <h1>Booking Status & History</h1>
            <p>View your facility booking requests and their current status</p>
        </div>

        <div class="table-card">
            <div class="table-wrapper">
                <table id="bookingsTable">
                    <thead>
                        <tr>
                            <th style="width: 50px;">#</th>
                            <th>Full Name</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Venue</th>
                            <th>Booking ID</th>
                            <th>Status</th>
                            <th style="width: 30px;"></th>
                        </tr>
                    </thead>
                    <tbody id="tableBody">
                        <!-- Populated by JavaScript -->
                    </tbody>
                </table>
            </div>

            <div class="pagination-container">
                <button class="pagination-btn" id="prevBtn" onclick="previousPage()">← Previous</button>
                <div class="pagination-info">
                    <span id="pageInfo">Page 1</span>
                </div>
                <button class="pagination-btn" id="nextBtn" onclick="nextPage()">Next →</button>
            </div>
        </div>
    </div>

    <script>
        // Booking data from PHP (can be replaced with database query using json_encode)
        const bookingsData = <?php echo $bookings_json; ?>;
        
        const ITEMS_PER_PAGE = 5;
        let currentPage = 1;
        let expandedRowId = null;

        // Initialize table on page load
        document.addEventListener('DOMContentLoaded', function() {
            renderTable();
        });

        /**
         * Render the current page of bookings
         */
        function renderTable() {
            const tableBody = document.getElementById('tableBody');
            tableBody.innerHTML = '';

            const startIndex = (currentPage - 1) * ITEMS_PER_PAGE;
            const endIndex = startIndex + ITEMS_PER_PAGE;
            const paginatedData = bookingsData.slice(startIndex, endIndex);

            if (paginatedData.length === 0) {
                tableBody.innerHTML = '<tr><td colspan="8" style="text-align: center; padding: 40px; color: #9ca3af;">No bookings found</td></tr>';
                updatePaginationButtons();
                return;
            }

            paginatedData.forEach((booking, index) => {
                const rowIndex = startIndex + index + 1;
                const statusClass = `status-${booking.status.toLowerCase()}`;

                // Main row
                const mainRow = document.createElement('tr');
                mainRow.id = `row-${booking.id}`;
                mainRow.className = expandedRowId === booking.id ? 'expanded' : '';
                mainRow.innerHTML = `
                    <td class="index-col">${rowIndex}</td>
                    <td>${booking.fullname}</td>
                    <td>${formatDate(booking.date)}</td>
                    <td>${booking.time}</td>
                    <td>${booking.venue}</td>
                    <td><span class="booking-id">${booking.booking_id}</span></td>
                    <td>
                        <div class="status-badge ${statusClass}">
                            <span class="status-dot"></span>
                            ${booking.status}
                        </div>
                    </td>
                    <td style="text-align: center; cursor: pointer;">
                        <span class="toggle-icon">▼</span>
                    </td>
                `;
                mainRow.onclick = () => toggleRow(booking.id);
                tableBody.appendChild(mainRow);

                // Expanded row
                const expandedRow = document.createElement('tr');
                expandedRow.id = `expanded-${booking.id}`;
                expandedRow.className = `expanded-row ${expandedRowId === booking.id ? 'show' : ''}`;
                expandedRow.innerHTML = `
                    <td colspan="8">
                        <div class="expanded-content">
                            <div class="expanded-details">
                                <div class="detail-group">
                                    <div class="detail-label">Reason for Booking</div>
                                    <div class="detail-value">${booking.reason}</div>
                                </div>
                                <div class="detail-group">
                                    <div class="detail-label">Uploaded Document</div>
                                    <div class="detail-value">${booking.document}</div>
                                </div>
                                <div class="detail-group">
                                    <div class="detail-label">Admin Remarks</div>
                                    <div class="detail-value">${booking.remarks}</div>
                                </div>
                            </div>
                        </div>
                    </td>
                `;
                tableBody.appendChild(expandedRow);
            });

            updatePaginationButtons();
        }

        /**
         * Toggle row expansion
         */
        function toggleRow(bookingId) {
            const row = document.getElementById(`row-${bookingId}`);
            const expandedRow = document.getElementById(`expanded-${bookingId}`);

            if (expandedRowId === bookingId) {
                // Close currently expanded row
                expandedRowId = null;
                row.classList.remove('expanded');
                expandedRow.classList.remove('show');
            } else {
                // Close previously expanded row
                if (expandedRowId !== null) {
                    const prevRow = document.getElementById(`row-${expandedRowId}`);
                    const prevExpandedRow = document.getElementById(`expanded-${expandedRowId}`);
                    prevRow.classList.remove('expanded');
                    prevExpandedRow.classList.remove('show');
                }

                // Open new row
                expandedRowId = bookingId;
                row.classList.add('expanded');
                expandedRow.classList.add('show');
            }
        }

        /**
         * Navigate to next page
         */
        function nextPage() {
            const maxPage = Math.ceil(bookingsData.length / ITEMS_PER_PAGE);
            if (currentPage < maxPage) {
                currentPage++;
                expandedRowId = null; // Close expanded rows on page change
                renderTable();
            }
        }

        /**
         * Navigate to previous page
         */
        function previousPage() {
            if (currentPage > 1) {
                currentPage--;
                expandedRowId = null; // Close expanded rows on page change
                renderTable();
            }
        }

        /**
         * Update pagination button states
         */
        function updatePaginationButtons() {
            const maxPage = Math.ceil(bookingsData.length / ITEMS_PER_PAGE);
            const prevBtn = document.getElementById('prevBtn');
            const nextBtn = document.getElementById('nextBtn');
            const pageInfo = document.getElementById('pageInfo');

            prevBtn.disabled = currentPage === 1;
            nextBtn.disabled = currentPage === maxPage;
            pageInfo.textContent = `Page ${currentPage} of ${maxPage}`;
        }

        /**
         * Format date to readable format (e.g., "Jul 15, 2026")
         */
        function formatDate(dateString) {
            const options = { year: 'numeric', month: 'short', day: 'numeric' };
            return new Date(dateString).toLocaleDateString('en-US', options);
        }
    </script>
</body>
</html>
