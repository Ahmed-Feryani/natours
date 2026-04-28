<?php
require 'php/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Natours | Discover Your Adventure</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-logo">
                <a href="index.php">🏔️ NATOURS</a>
            </div>
            <ul class="nav-menu" id="navMenu">
                <li><a href="index.php">Home</a></li>
                <li><a href="#tours">Tours</a></li>
                <li id="profileLink" style="display:none;"><a href="profile.php">Profile</a></li>
                <li id="adminLink" style="display:none;"><a href="admin.php">Admin</a></li>
                <li id="bookingLink" style="display:none;"><a href="my-bookings.php">My Bookings</a></li>
                <li id="logoutLink" style="display:none;"><a href="php/auth.php?action=logout">Logout</a></li>
                <li id="loginLink"><a href="login.php" class="btn-login">Login</a></li>
                <li id="signupLink"><a href="signup.php" class="btn-signup">Sign Up</a></li>
            </ul>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1>Discover Your Next Adventure</h1>
            <p>Exciting tours and experiences around the world</p>
            <a href="#tours" class="btn btn-primary">Explore Tours</a>
        </div>
    </section>

    <!-- Tours Section -->
    <section id="tours" class="tours-section">
        <div class="container">
            <h2>Featured Tours</h2>
            
            <!-- Search Filters -->
            <div class="search-filters">
                <div class="filter-group">
                    <input type="text" id="searchInput" placeholder="🔍 Search tours by name or location..." class="search-input">
                </div>
                <div class="filter-group">
                    <select id="difficultyFilter" class="filter-select">
                        <option value="">All Difficulty Levels</option>
                        <option value="easy">Easy</option>
                        <option value="medium">Medium</option>
                        <option value="difficult">Difficult</option>
                    </select>
                </div>
                <div class="filter-group">
                    <input type="number" id="priceFilter" placeholder="Max Price ($)" class="filter-input" min="0">
                </div>
                <button id="resetFilters" class="btn btn-secondary">Reset Filters</button>
            </div>

            <div class="tours-grid" id="toursGrid">
                <div class="loader">Loading tours...</div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <p>&copy; 2026.</p>
    </footer>

    <script src="js/main.js"></script>
    <script>
        let allTours = [];

        // Load tours on page load
        document.addEventListener('DOMContentLoaded', function() {
            loadTours();
            checkAuth();
            setupFilterListeners();
        });

        function loadTours() {
            fetch('php/tours.php?action=get_all')
                .then(res => res.json())
                .then(data => {
                    if (data.success && data.data) {
                        allTours = data.data;
                        renderTours(allTours);
                    }
                });
        }

        function setupFilterListeners() {
            const searchInput = document.getElementById('searchInput');
            const difficultyFilter = document.getElementById('difficultyFilter');
            const priceFilter = document.getElementById('priceFilter');
            const resetBtn = document.getElementById('resetFilters');

            searchInput.addEventListener('input', applyFilters);
            difficultyFilter.addEventListener('change', applyFilters);
            priceFilter.addEventListener('input', applyFilters);
            resetBtn.addEventListener('click', resetFilters);
        }

        function applyFilters() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();
            const difficulty = document.getElementById('difficultyFilter').value;
            const maxPrice = parseFloat(document.getElementById('priceFilter').value) || Infinity;

            const filtered = allTours.filter(tour => {
                const matchesSearch = tour.name.toLowerCase().includes(searchTerm) || 
                                     (tour.start_location && tour.start_location.toLowerCase().includes(searchTerm)) ||
                                     (tour.summary && tour.summary.toLowerCase().includes(searchTerm));
                const matchesDifficulty = !difficulty || tour.difficulty === difficulty;
                const matchesPrice = tour.price <= maxPrice;

                return matchesSearch && matchesDifficulty && matchesPrice;
            });

            renderTours(filtered);
        }

        function resetFilters() {
            document.getElementById('searchInput').value = '';
            document.getElementById('difficultyFilter').value = '';
            document.getElementById('priceFilter').value = '';
            renderTours(allTours);
        }

        function renderTours(tours) {
            const grid = document.getElementById('toursGrid');
            grid.innerHTML = '';

            if (tours.length === 0) {
                grid.innerHTML = '<div class="no-results">No tours found matching your criteria.</div>';
                return;
            }

            tours.forEach(tour => {
                const slug = tour.slug || tour.name.toLowerCase().replace(/\s+/g, '-');
                grid.innerHTML += `
                    <div class="tour-card">
                        <div class="tour-image">
                            <span class="difficulty ${tour.difficulty}">${tour.difficulty}</span>
                        </div>
                        <div class="tour-info">
                            <h3>${tour.name}</h3>
                            <p>${tour.summary}</p>
                            <div class="tour-details">
                                <span>⏱️ ${tour.duration} days</span>
                                <span>👥 Max ${tour.max_group_size}</span>
                            </div>
                            <div class="tour-footer">
                                <span class="price">$${tour.price}</span>
                                <a href="tour-detail.php?slug=${slug}" class="btn btn-small">View Details</a>
                            </div>
                        </div>
                    </div>
                `;
            });
        }

        function checkAuth() {
            fetch('php/auth.php?action=check')
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        document.getElementById('loginLink').style.display = 'none';
                        document.getElementById('signupLink').style.display = 'none';
                        document.getElementById('profileLink').style.display = 'block';
                        document.getElementById('bookingLink').style.display = 'block';
                        document.getElementById('logoutLink').style.display = 'block';
                        
                        if (data.data.role === 'admin') {
                            document.getElementById('adminLink').style.display = 'block';
                        }
                    }
                });
        }
    </script>
</body>
</html>
