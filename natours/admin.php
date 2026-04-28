<?php
require 'php/config.php';
require_admin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel | Natours</title>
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
        <h1>Admin Panel</h1>
        
        <div class="admin-tabs">
            <button class="tab-btn active" onclick="showTab('tours')">Manage Tours</button>
            <button class="tab-btn" onclick="showTab('bookings')">View Bookings</button>
        </div>

        <!-- Tours Tab -->
        <div id="tours" class="tab-content active">
            <h2>Tours Management</h2>
            <button class="btn btn-primary" onclick="showAddTourForm()">Add New Tour</button>
            
            <!-- Search Filter for Tours -->
            <div class="search-filters">
                <div class="filter-group">
                    <input type="text" id="toursSearchInput" placeholder="🔍 Search tours by name..." class="search-input">
                </div>
                <div class="filter-group">
                    <select id="toursDifficultyFilter" class="filter-select">
                        <option value="">All Difficulty Levels</option>
                        <option value="easy">Easy</option>
                        <option value="medium">Medium</option>
                        <option value="difficult">Difficult</option>
                    </select>
                </div>
                <button id="resetToursFilters" class="btn btn-secondary">Reset</button>
            </div>
            
            <div id="addTourForm" class="form-container" style="display:none;">
                <h3>Add New Tour</h3>
                <form id="tourForm">
                    <div class="form-group">
                        <label for="tourId">Tour ID *</label>
                        <input type="number" id="tourId" name="id" min="1" required>
                        <small>Enter a unique numeric ID for this tour</small>
                    </div>
                    <div class="form-group">
                        <label for="tourName">Tour Name</label>
                        <input type="text" id="tourName" name="name" required>
                    </div>
                    <div class="form-group">
                        <label for="tourSummary">Summary</label>
                        <textarea id="tourSummary" name="summary" required></textarea>
                    </div>
                    <div class="form-group">
                        <label for="tourDescription">Description</label>
                        <textarea id="tourDescription" name="description" required></textarea>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="tourDuration">Duration (days)</label>
                            <input type="number" id="tourDuration" name="duration" min="1" required>
                        </div>
                        <div class="form-group">
                            <label for="tourPrice">Price per Person</label>
                            <input type="number" id="tourPrice" name="price" min="0" step="0.01" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="maxGroupSize">Max Group Size</label>
                            <input type="number" id="maxGroupSize" name="max_group_size" min="1" required>
                        </div>
                        <div class="form-group">
                            <label for="difficulty">Difficulty</label>
                            <select id="difficulty" name="difficulty" required>
                                <option value="easy">Easy</option>
                                <option value="medium">Medium</option>
                                <option value="difficult">Difficult</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="startLocation">Start Location</label>
                        <input type="text" id="startLocation" name="start_location" required>
                    </div>
                    <div id="tourMessage" class="message"></div>
                    <button type="submit" class="btn btn-primary">Create Tour</button>
                    <button type="button" class="btn btn-secondary" onclick="hideAddTourForm()">Cancel</button>
                </form>
            </div>

            <div id="toursTable" class="table-responsive">
                <div class="loader">Loading tours...</div>
            </div>
        </div>

        <!-- Bookings Tab -->
        <div id="bookings" class="tab-content">
            <h2>All Bookings</h2>
            
            <!-- Search Filter for Bookings -->
            <div class="search-filters">
                <div class="filter-group">
                    <input type="text" id="bookingsSearchInput" placeholder="🔍 Search by user or tour name..." class="search-input">
                </div>
                <div class="filter-group">
                    <select id="bookingsStatusFilter" class="filter-select">
                        <option value="">All Statuses</option>
                        <option value="pending">Pending</option>
                        <option value="confirmed">Confirmed</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>
                <button id="resetBookingsFilters" class="btn btn-secondary">Reset</button>
            </div>
            
            <div id="bookingsTable" class="table-responsive">
                <div class="loader">Loading bookings...</div>
            </div>
        </div>
    </div>

    <script>
        let allToursData = [];
        let allBookingsData = [];

        document.addEventListener('DOMContentLoaded', function() {
            loadToursForAdmin();
            document.getElementById('tourForm').addEventListener('submit', createTour);
            setupToursFilterListeners();
        });

        function setupToursFilterListeners() {
            const searchInput = document.getElementById('toursSearchInput');
            const difficultyFilter = document.getElementById('toursDifficultyFilter');
            const resetBtn = document.getElementById('resetToursFilters');

            searchInput.addEventListener('input', applyToursFilters);
            difficultyFilter.addEventListener('change', applyToursFilters);
            resetBtn.addEventListener('click', resetToursFilters);
        }

        function setupBookingsFilterListeners() {
            const searchInput = document.getElementById('bookingsSearchInput');
            const statusFilter = document.getElementById('bookingsStatusFilter');
            const resetBtn = document.getElementById('resetBookingsFilters');

            searchInput.addEventListener('input', applyBookingsFilters);
            statusFilter.addEventListener('change', applyBookingsFilters);
            resetBtn.addEventListener('click', resetBookingsFilters);
        }

        function showTab(tabName) {
            const tabs = document.querySelectorAll('.tab-content');
            const btns = document.querySelectorAll('.tab-btn');
            
            tabs.forEach(tab => tab.classList.remove('active'));
            btns.forEach(btn => btn.classList.remove('active'));
            
            document.getElementById(tabName).classList.add('active');
            event.target.classList.add('active');
            
            if (tabName === 'bookings') {
                loadBookings();
                setupBookingsFilterListeners();
            }
        }

        function showAddTourForm() {
            document.getElementById('addTourForm').style.display = 'block';
        }

        function hideAddTourForm() {
            document.getElementById('addTourForm').style.display = 'none';
            document.getElementById('tourForm').reset();
        }

        function loadToursForAdmin() {
            fetch('php/tours.php?action=get_all')
                .then(res => res.json())
                .then(data => {
                    if (data.success && data.data) {
                        allToursData = data.data;
                        renderToursTable(allToursData);
                    }
                });
        }

        function applyToursFilters() {
            const searchTerm = document.getElementById('toursSearchInput').value.toLowerCase();
            const difficulty = document.getElementById('toursDifficultyFilter').value;

            const filtered = allToursData.filter(tour => {
                const matchesSearch = tour.name.toLowerCase().includes(searchTerm);
                const matchesDifficulty = !difficulty || tour.difficulty === difficulty;

                return matchesSearch && matchesDifficulty;
            });

            renderToursTable(filtered);
        }

        function resetToursFilters() {
            document.getElementById('toursSearchInput').value = '';
            document.getElementById('toursDifficultyFilter').value = '';
            renderToursTable(allToursData);
        }

        function renderToursTable(tours) {
            const table = document.getElementById('toursTable');
            table.innerHTML = '';
            
            if (tours.length === 0) {
                table.innerHTML = '<div class="no-results">No tours found.</div>';
                return;
            }

            let html = '<table class="admin-table"><thead><tr><th>Name</th><th>Price</th><th>Duration</th><th>Max Size</th><th>Difficulty</th><th>Actions</th></tr></thead><tbody>';
            
            tours.forEach(tour => {
                html += `
                    <tr>
                        <td>${tour.name}</td>
                        <td>$${tour.price}</td>
                        <td>${tour.duration} days</td>
                        <td>${tour.max_group_size}</td>
                        <td><span class="difficulty ${tour.difficulty}">${tour.difficulty}</span></td>
                        <td>
                            <button class="btn btn-small btn-danger" onclick="deleteTour(${tour.id})">Delete</button>
                        </td>
                    </tr>
                `;
            });
            
            html += '</tbody></table>';
            table.innerHTML = html;
        }

        function createTour(e) {
            e.preventDefault();
            const formData = new FormData(document.getElementById('tourForm'));
            
            fetch('php/tours.php?action=create', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                const msg = document.getElementById('tourMessage');
                if (data.success) {
                    msg.className = 'message success';
                    msg.textContent = data.message;
                    setTimeout(() => {
                        hideAddTourForm();
                        loadToursForAdmin();
                    }, 1000);
                } else {
                    msg.className = 'message error';
                    msg.textContent = data.message;
                }
            });
        }

        function deleteTour(tourId) {
            if (!confirm('Are you sure?')) return;
            
            const formData = new FormData();
            formData.append('id', tourId);
            
            fetch('php/tours.php?action=delete', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                alert(data.message);
                if (data.success) loadToursForAdmin();
            });
        }

        function loadBookings() {
            fetch('php/bookings.php?action=get_all')
                .then(res => res.json())
                .then(data => {
                    if (data.success && data.data) {
                        allBookingsData = data.data;
                        renderBookingsTable(allBookingsData);
                    }
                });
        }

        function applyBookingsFilters() {
            const searchTerm = document.getElementById('bookingsSearchInput').value.toLowerCase();
            const status = document.getElementById('bookingsStatusFilter').value;

            const filtered = allBookingsData.filter(booking => {
                const matchesSearch = booking.user_name.toLowerCase().includes(searchTerm) ||
                                     booking.tour_name.toLowerCase().includes(searchTerm);
                const matchesStatus = !status || booking.status === status;

                return matchesSearch && matchesStatus;
            });

            renderBookingsTable(filtered);
        }

        function resetBookingsFilters() {
            document.getElementById('bookingsSearchInput').value = '';
            document.getElementById('bookingsStatusFilter').value = '';
            renderBookingsTable(allBookingsData);
        }

        function renderBookingsTable(bookings) {
            const table = document.getElementById('bookingsTable');
            table.innerHTML = '';

            if (bookings.length === 0) {
                table.innerHTML = '<div class="no-results">No bookings found.</div>';
                return;
            }

            let html = '<table class="admin-table"><thead><tr><th>User</th><th>Tour</th><th>Date</th><th>Participants</th><th>Price</th><th>Status</th></tr></thead><tbody>';
            
            bookings.forEach(booking => {
                html += `
                    <tr>
                        <td>${booking.user_name}</td>
                        <td>${booking.tour_name}</td>
                        <td>${booking.tour_date}</td>
                        <td>${booking.num_participants}</td>
                        <td>$${booking.price}</td>
                        <td><span class="status-${booking.status}">${booking.status}</span></td>
                    </tr>
                `;
            });
            
            html += '</tbody></table>';
            table.innerHTML = html;
        }
    </script>
</body>
</html>
