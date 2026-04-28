<?php
require 'php/config.php';
require_login();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile | Natours</title>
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
                <li><a href="my-bookings.php">My Bookings</a></li>
                <li><a href="php/auth.php?action=logout">Logout</a></li>
            </ul>
        </div>
    </nav>

    <div class="container page-content">
        <div class="profile-container">
            <div class="profile-sidebar">
                <div class="profile-photo">
                    <img id="profilePhoto" src="uploads/default-user.png" alt="Profile">
                    <button class="btn btn-small" onclick="document.getElementById('photoInput').click()">Change Photo</button>
                    <input type="file" id="photoInput" style="display:none;" accept="image/*">
                </div>
            </div>

            <div class="profile-main">
                <h1>My Profile</h1>
                
                <div class="profile-tabs">
                    <button class="tab-btn active" onclick="showTab('info')">Personal Info</button>
                    <button class="tab-btn" onclick="showTab('password')">Change Password</button>
                </div>

                <!-- Personal Info Tab -->
                <div id="info" class="tab-content active">
                    <form id="profileForm">
                        <div class="form-group">
                            <label for="name">Full Name</label>
                            <input type="text" id="name" name="name" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" name="email" required>
                        </div>
                        <div class="form-group">
                            <label for="phone">Phone</label>
                            <input type="tel" id="phone" name="phone">
                        </div>
                        <div class="form-group">
                            <label for="bio">Bio</label>
                            <textarea id="bio" name="bio" rows="4"></textarea>
                        </div>
                        <div id="profileMessage" class="message"></div>
                        <button type="submit" class="btn btn-primary">Update Profile</button>
                    </form>
                </div>

                <!-- Password Tab -->
                <div id="password" class="tab-content">
                    <form id="passwordForm">
                        <div class="form-group">
                            <label for="currentPassword">Current Password</label>
                            <input type="password" id="currentPassword" name="current_password" required>
                        </div>
                        <div class="form-group">
                            <label for="newPassword">New Password</label>
                            <input type="password" id="newPassword" name="new_password" required>
                        </div>
                        <div class="form-group">
                            <label for="confirmPassword">Confirm Password</label>
                            <input type="password" id="confirmPassword" name="confirm_password" required>
                        </div>
                        <div id="passwordMessage" class="message"></div>
                        <button type="submit" class="btn btn-primary">Change Password</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            loadProfile();
            setupEventListeners();
        });

        function loadProfile() {
            fetch('php/user.php?action=get_profile')
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        const user = data.data;
                        document.getElementById('name').value = user.name;
                        document.getElementById('email').value = user.email;
                        document.getElementById('phone').value = user.phone || '';
                        document.getElementById('bio').value = user.bio || '';
                        
                        if (user.photo) {
                            document.getElementById('profilePhoto').src = 'uploads/' + user.photo;
                        }
                    }
                });
        }

        function setupEventListeners() {
            document.getElementById('profileForm').addEventListener('submit', function(e) {
                e.preventDefault();
                const formData = new FormData(this);
                
                fetch('php/user.php?action=update_profile', {
                    method: 'POST',
                    body: formData
                })
                .then(res => res.json())
                .then(data => {
                    const msg = document.getElementById('profileMessage');
                    if (data.success) {
                        msg.className = 'message success';
                        msg.textContent = data.message;
                    } else {
                        msg.className = 'message error';
                        msg.textContent = data.message;
                    }
                });
            });

            document.getElementById('passwordForm').addEventListener('submit', function(e) {
                e.preventDefault();
                const formData = new FormData(this);
                
                fetch('php/user.php?action=change_password', {
                    method: 'POST',
                    body: formData
                })
                .then(res => res.json())
                .then(data => {
                    const msg = document.getElementById('passwordMessage');
                    if (data.success) {
                        msg.className = 'message success';
                        msg.textContent = data.message;
                        document.getElementById('passwordForm').reset();
                    } else {
                        msg.className = 'message error';
                        msg.textContent = data.message;
                    }
                });
            });

            document.getElementById('photoInput').addEventListener('change', function(e) {
                if (this.files.length > 0) {
                    const formData = new FormData();
                    formData.append('photo', this.files[0]);
                    
                    fetch('php/user.php?action=upload_photo', {
                        method: 'POST',
                        body: formData
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            document.getElementById('profilePhoto').src = 'uploads/' + data.data.filename;
                        }
                    });
                }
            });
        }

        function showTab(tabName) {
            const tabs = document.querySelectorAll('.tab-content');
            const btns = document.querySelectorAll('.tab-btn');
            
            tabs.forEach(tab => tab.classList.remove('active'));
            btns.forEach(btn => btn.classList.remove('active'));
            
            document.getElementById(tabName).classList.add('active');
            event.target.classList.add('active');
        }
    </script>
</body>
</html>
