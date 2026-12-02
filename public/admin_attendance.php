<?php
require_once '../config/database.php';
require_once '../app/Helpers/security.php';

// Protect the page
if (!isLoggedIn() || $_SESSION['role'] !== 'admin') redirect('login.php');

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM attendance_logs WHERE log_id = ?");
    $stmt->execute([$id]);
    $_SESSION['success'] = "Attendance log deleted successfully.";
    redirect('admin_attendance.php');
}

// Fetch buses for filter dropdown (if needed later)
$buses = $pdo->query("SELECT bus_id, plate_no FROM buses")->fetchAll();

require_once '../app/Views/layouts/admin_header.php';
?>

<!-- Filter Bar -->
<div style="background: white; padding: 15px; border-radius: 8px; margin-bottom: 20px; box-shadow: 0 2px 5px rgba(0,0,0,0.05);">
    <div style="display: flex; gap: 15px; align-items: flex-end;">
        <div>
            <label style="display:block; font-size:12px; font-weight:bold; margin-bottom:5px;">Live Student Search</label>
            <input type="text" id="searchBox" placeholder="Type student name or reg no..." style="padding: 8px; border: 1px solid #ccc; border-radius: 5px; width: 300px;">
        </div>
        <div>
            <label style="display:block; font-size:12px; font-weight:bold; margin-bottom:5px;">Filter by Date</label>
            <input type="date" id="dateFilter" style="padding: 8px; border: 1px solid #ccc; border-radius: 5px;">
        </div>
    </div>
</div>

<!-- Data Table -->
<table class="data-table">
    <thead>
        <tr>
            <th>Date</th>
            <th>Student Name</th>
            <th>Reg No</th>
            <th>Bus</th>
            <th>Boarded At</th>
            <th>Alighted At</th>
            <th>Status</th>
            <th>Action</th> <!-- Added Action Column -->
        </tr>
    </thead>
    <tbody id="attendanceTableBody">
        <tr><td colspan="8" style="text-align:center;">Loading records...</td></tr>
    </tbody>
</table>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const searchBox = document.getElementById('searchBox');
    const dateFilter = document.getElementById('dateFilter');
    const tableBody = document.getElementById('attendanceTableBody');

    // Debounce function to prevent too many API calls while typing
    function debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }

    async function fetchAttendance() {
        const query = searchBox.value;
        const date = dateFilter.value;
        
        tableBody.innerHTML = '<tr><td colspan="8" style="text-align:center;">Searching...</td></tr>';

        try {
            const response = await fetch(`api/search_attendance.php?q=${encodeURIComponent(query)}&date=${encodeURIComponent(date)}`);
            if (!response.ok) throw new Error('Network response was not ok');
            
            const data = await response.json();

            tableBody.innerHTML = '';
            
            if (data.length === 0) {
                tableBody.innerHTML = '<tr><td colspan="8" style="text-align:center;">No records found.</td></tr>';
                return;
            }

            data.forEach(log => {
                const statusColor = log.status === 'Completed' ? '#2e7d32' : '#e65100';
                const tr = document.createElement('tr');
                
                // Added the Delete button inside the JS rendering
                tr.innerHTML = `
                    <td>${log.date}</td>
                    <td>${log.student_name}</td>
                    <td>${log.reg_number}</td>
                    <td>${log.bus_plate}</td>
                    <td>${log.boarded_at}</td>
                    <td>${log.alighted_at ? log.alighted_at : '--'}</td>
                    <td><span style="color: ${statusColor}; font-weight: bold;">${log.status}</span></td>
                    <td>
                        <a href="?delete=${log.id}" class="btn-action btn-delete" onclick="return confirm('Are you sure you want to delete this log?');">
                            <i class="fa-solid fa-trash"></i> Delete
                        </a>
                    </td>
                `;
                tableBody.appendChild(tr);
            });

        } catch (error) {
            console.error('Error:', error);
            tableBody.innerHTML = '<tr><td colspan="8" style="text-align:center; color:red;">Error loading data.</td></tr>';
        }
    }

    // Attach event listeners
    searchBox.addEventListener('input', debounce(fetchAttendance, 300));
    dateFilter.addEventListener('change', fetchAttendance);

    // Initial load
    fetchAttendance();
});
</script>

<?php require_once '../app/Views/layouts/admin_footer.php'; ?>