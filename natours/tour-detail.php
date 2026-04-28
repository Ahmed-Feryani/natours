<?php
require 'php/config.php';
$slug = $_GET['slug'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tour Details | Natours</title>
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
                <li id="profileLink" style="display:none;"><a href="profile.php">Profile</a></li>
                <li id="logoutLink" style="display:none;"><a href="php/auth.php?action=logout">Logout</a></li>
                <li id="loginLink"><a href="login.php" class="btn-login">Login</a></li>
            </ul>
        </div>
    </nav>

    <div class="container page-content">
        <div id="tourDetail" class="loader">Loading tour details...</div>
    </div>

    <!-- Booking Modal -->
    <div id="bookingModal" class="modal" style="display:none;">
        <div class="modal-content">
            <span class="close" onclick="closeBookingModal()">&times;</span>
            <h2>Book Your Tour</h2>
            <form id="bookingForm">
                <div class="form-group">
                    <label for="tourDate">Tour Date</label>
                    <input type="date" id="tourDate" required>
                </div>
                <div class="form-group">
                    <label for="participants">Number of Participants</label>
                    <input type="number" id="participants" min="1" value="1" required>
                </div>
                <div class="form-group">
                    <label>Total Price: <span id="totalPrice">$0</span></label>
                </div>
                <div id="bookingMessage" class="message"></div>
                <button type="submit" class="btn btn-primary btn-block">Confirm Booking</button>
            </form>
        </div>
    </div>

    <script>
        let currentTour = null;

        document.addEventListener('DOMContentLoaded', function() {
            loadTourDetail();
            checkAuth();
        });

        function loadTourDetail() {
            fetch(`php/tours.php?action=get_one&slug=<?php echo $slug; ?>`)
                .then(res => res.json())
                .then(data => {
                    if (!data.success) {
                        document.getElementById('tourDetail').innerHTML = '<p>Tour not found</p>';
                        return;
                    }

                    currentTour = data.data;
                    const tour = data.data;
                    
                    let html = `
                        <div class="tour-detail">
                            <h1>${tour.name}</h1>
                            <div class="tour-meta">
                                <span>⏱️ ${tour.duration} days</span>
                                <span>👥 Max ${tour.max_group_size} people</span>
                                <span>📍 ${tour.start_location}</span>
                                <span class="difficulty ${tour.difficulty}">${tour.difficulty}</span>
                            </div>
                            
                            <div class="tour-description">
                                <h2>About This Tour</h2>
                                <p>${tour.description}</p>
                            </div>

                            <div class="tour-stats">
                                <div class="stat">
                                    <h3>${tour.num_reviews || 0}</h3>
                                    <p>Reviews</p>
                                </div>
                                <div class="stat">
                                    <h3>${tour.avg_rating ? parseFloat(tour.avg_rating).toFixed(1) : 'N/A'}</h3>
                                    <p>Average Rating</p>
                                </div>
                                <div class="stat">
                                    <h3>$${tour.price}</h3>
                                    <p>Per Person</p>
                                </div>
                            </div>

                            <div class="booking-section">
                                <button id="bookBtn" class="btn btn-primary btn-large" onclick="openBookingModal()">Book Now</button>
                            </div>

                            <div class="reviews-section">
                                <h2>Reviews</h2>
                                <div id="reviewsList"></div>
                                
                                <div id="reviewForm" style="display:none;" class="review-form">
                                    <h3>Leave a Review</h3>
                                    <form id="addReviewForm">
                                        <div class="form-group">
                                            <label for="rating">Rating</label>
                                            <select id="rating" required>
                                                <option value="5">⭐⭐⭐⭐⭐ Excellent</option>
                                                <option value="4">⭐⭐⭐⭐ Good</option>
                                                <option value="3">⭐⭐⭐ Average</option>
                                                <option value="2">⭐⭐ Poor</option>
                                                <option value="1">⭐ Very Poor</option>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="review">Your Review</label>
                                            <textarea id="review" required></textarea>
                                        </div>
                                        <button type="submit" class="btn btn-primary">Submit Review</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    `;

                    document.getElementById('tourDetail').innerHTML = html;
                    loadReviews(tour.id);
                    
                    document.getElementById('addReviewForm').addEventListener('submit', submitReview);
                });
        }

        function loadReviews(tourId) {
            fetch(`php/reviews.php?action=get_tour_reviews&tour_id=${tourId}`)
                .then(res => res.json())
                .then(data => {
                    const reviewsList = document.getElementById('reviewsList');
                    
                    if (data.data && data.data.length > 0) {
                        let html = '<div class="reviews-list">';
                        data.data.forEach(review => {
                            html += `
                                <div class="review-item">
                                    <div class="review-header">
                                        <strong>${review.name}</strong>
                                        <span class="rating">${'⭐'.repeat(review.rating)}</span>
                                    </div>
                                    <p>${review.review}</p>
                                    <small>${new Date(review.created_at).toLocaleDateString()}</small>
                                </div>
                            `;
                        });
                        html += '</div>';
                        reviewsList.innerHTML = html;
                    } else {
                        reviewsList.innerHTML = '<p>No reviews yet</p>';
                    }
                });
        }

        function openBookingModal() {
            if (!isLoggedIn()) {
                window.location.href = 'login.php';
                return;
            }
            document.getElementById('bookingModal').style.display = 'block';
            updateTotalPrice();
        }

        function closeBookingModal() {
            document.getElementById('bookingModal').style.display = 'none';
        }

        function updateTotalPrice() {
            const participants = parseInt(document.getElementById('participants').value) || 1;
            const total = participants * currentTour.price;
            document.getElementById('totalPrice').textContent = '$' + total.toFixed(2);
        }

        document.getElementById('participants').addEventListener('change', updateTotalPrice);

        document.getElementById('bookingForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData();
            formData.append('tour_id', currentTour.id);
            formData.append('tour_date', document.getElementById('tourDate').value);
            formData.append('num_participants', document.getElementById('participants').value);

            fetch('php/bookings.php?action=create', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    alert('Tour booked successfully! Total: ' + data.data.total_price);
                    closeBookingModal();
                    window.location.href = 'my-bookings.php';
                } else {
                    alert(data.message);
                }
            });
        });

        function submitReview(e) {
            e.preventDefault();
            const formData = new FormData();
            formData.append('tour_id', currentTour.id);
            formData.append('rating', document.getElementById('rating').value);
            formData.append('review', document.getElementById('review').value);

            fetch('php/reviews.php?action=create', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    alert('Review submitted!');
                    document.getElementById('addReviewForm').reset();
                    loadReviews(currentTour.id);
                } else {
                    alert(data.message);
                }
            });
        }

        let isLoggedIn = () => {
            return localStorage.getItem('loggedIn') === 'true';
        };

        function checkAuth() {
            fetch('php/auth.php?action=check')
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        document.getElementById('profileLink').style.display = 'block';
                        document.getElementById('logoutLink').style.display = 'block';
                        document.getElementById('loginLink').style.display = 'none';
                        localStorage.setItem('loggedIn', 'true');
                        document.getElementById('reviewForm').style.display = 'block';
                    } else {
                        localStorage.setItem('loggedIn', 'false');
                    }
                });
        }
    </script>
</body>
</html>
