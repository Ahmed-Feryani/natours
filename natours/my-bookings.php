<?php
require 'php/config.php';
require_login();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bookings | Natours</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-logo">
                <a href="index.php">🏔️ NATOURS</a>
            </div>
            <ul class="nav-menu">
                <li><a href="index.php">Home</a></li>
                <li><a href="profile.php">Profile</a></li>
                <li><a href="php/auth.php?action=logout">Logout</a></li>
            </ul>
        </div>
    </nav>

    <div class="container page-content">
        <h1>My Bookings</h1>
        
        <!-- Search Filters -->
        <div class="search-filters">
            <div class="filter-group">
                <input type="text" id="searchInput" placeholder="🔍 Search bookings by tour name..." class="search-input">
            </div>
            <div class="filter-group">
                <select id="statusFilter" class="filter-select">
                    <option value="">All Statuses</option>
                    <option value="pending">Pending</option>
                    <option value="confirmed">Confirmed</option>
                    <option value="cancelled">Cancelled</option>
                </select>
            </div>
            <button id="resetFilters" class="btn btn-secondary">Reset Filters</button>
        </div>
        
        <div id="bookingsTable" class="table-responsive">
            <div class="loader">Loading bookings...</div>
        </div>
    </div>

    <script>
        let allBookings = [];

        document.addEventListener('DOMContentLoaded', function() {
            loadBookings();
            setupFilterListeners();
        });

        function setupFilterListeners() {
            const searchInput = document.getElementById('searchInput');
            const statusFilter = document.getElementById('statusFilter');
            const resetBtn = document.getElementById('resetFilters');

            searchInput.addEventListener('input', applyFilters);
            statusFilter.addEventListener('change', applyFilters);
            resetBtn.addEventListener('click', resetFilters);
        }

        function loadBookings() {
            fetch('php/bookings.php?action=get_my_bookings')
                .then(res => res.json())
                .then(data => {
                    if (data.success && data.data) {
                        allBookings = data.data;
                        renderBookings(allBookings);
                    } else {
                        const container = document.getElementById('bookingsTable');
                        container.innerHTML = '<p>You have no bookings yet. <a href="index.php">Browse tours</a></p>';
                    }
                });
        }

        function applyFilters() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();
            const status = document.getElementById('statusFilter').value;

            const filtered = allBookings.filter(booking => {
                const matchesSearch = booking.tour_name.toLowerCase().includes(searchTerm);
                const matchesStatus = !status || booking.status === status;

                return matchesSearch && matchesStatus;
            });

            renderBookings(filtered);
        }

        function resetFilters() {
            document.getElementById('searchInput').value = '';
            document.getElementById('statusFilter').value = '';
            renderBookings(allBookings);
        }

        function renderBookings(bookings) {
            const container = document.getElementById('bookingsTable');
            container.innerHTML = '';

            if (bookings.length === 0) {
                container.innerHTML = '<p>No bookings found matching your criteria. <a href="index.php">Browse tours</a></p>';
                return;
            }

            let html = '<table class="bookings-table"><thead><tr><th>Tour</th><th>Date</th><th>Participants</th><th>Total Price</th><th>Status</th><th>Action</th></tr></thead><tbody>';
            
            bookings.forEach(booking => {
                html += `
                    <tr>
                        <td><a href="tour-detail.php?slug=${booking.slug}">${booking.tour_name}</a></td>
                        <td>${booking.tour_date}</td>
                        <td>${booking.num_participants}</td>
                        <td>$${booking.price}</td>
                        <td><span class="status-${booking.status}">${booking.status}</span></td>
                        <td>
                            ${booking.status === 'confirmed' ? 
                                `<button class="btn btn-small btn-danger" onclick="cancelBooking(${booking.id})">Cancel</button>` 
                                : 'N/A'}
                        </td>
                    </tr>
                `;
            });
            
            html += '</tbody></table>';
            container.innerHTML = html;
        }

        function cancelBooking(bookingId) {
            if (!confirm('Are you sure you want to cancel this booking?')) return;
            
            const formData = new FormData();
            formData.append('booking_id', bookingId);

            fetch('php/bookings.php?action=cancel', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                alert(data.message);
                if (data.success) loadBookings();
            });
        }
    </script>
</body>
</html>
