<?php
require 'php/config.php';
require_admin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tour ID Test | Natours</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .test-container {
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
        }
        .test-result {
            margin: 20px 0;
            padding: 15px;
            border-radius: 5px;
            border-left: 4px solid #333;
        }
        .test-result.success {
            background-color: #d4edda;
            border-left-color: #28a745;
            color: #155724;
        }
        .test-result.error {
            background-color: #f8d7da;
            border-left-color: #dc3545;
            color: #721c24;
        }
        .test-result.info {
            background-color: #d1ecf1;
            border-left-color: #17a2b8;
            color: #0c5460;
        }
        .test-section {
            margin: 30px 0;
            padding: 20px;
            background-color: #f9f9f9;
            border-radius: 5px;
        }
        code {
            background-color: #f4f4f4;
            padding: 2px 6px;
            border-radius: 3px;
            font-family: 'Courier New', monospace;
        }
        pre {
            background-color: #f4f4f4;
            padding: 10px;
            border-radius: 3px;
            overflow-x: auto;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-logo">
                <a href="index.php">🏔️ NATOURS</a>
            </div>
            <ul class="nav-menu">
                <li><a href="index.php">Home</a></li>
                <li><a href="admin.php">Admin Panel</a></li>
                <li><a href="php/auth.php?action=logout">Logout</a></li>
            </ul>
        </div>
    </nav>

    <div class="test-container">
        <h1>Tour ID Manual Entry Test</h1>
        <p>This page tests the new manual Tour ID entry system with existence checking.</p>

        <div class="test-section">
            <h2>Test 1: Check if Tour ID Exists</h2>
            <form id="checkIdForm">
                <div class="form-group">
                    <label for="checkId">Enter Tour ID to Check:</label>
                    <input type="number" id="checkId" name="check_id" min="1" required>
                </div>
                <button type="submit" class="btn btn-primary">Check ID</button>
            </form>
            <div id="checkResult"></div>
        </div>

        <div class="test-section">
            <h2>Test 2: Create Tour with Manual ID</h2>
            <form id="createTourForm">
                <div class="form-group">
                    <label for="testTourId">Tour ID</label>
                    <input type="number" id="testTourId" name="id" min="1" required>
                </div>
                <div class="form-group">
                    <label for="testTourName">Tour Name</label>
                    <input type="text" id="testTourName" name="name" required>
                </div>
                <div class="form-group">
                    <label for="testTourSummary">Summary</label>
                    <textarea id="testTourSummary" name="summary" required></textarea>
                </div>
                <div class="form-group">
                    <label for="testTourDesc">Description</label>
                    <textarea id="testTourDesc" name="description" required></textarea>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="testDuration">Duration (days)</label>
                        <input type="number" id="testDuration" name="duration" min="1" value="5" required>
                    </div>
                    <div class="form-group">
                        <label for="testPrice">Price</label>
                        <input type="number" id="testPrice" name="price" min="0" step="0.01" value="299" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="testMaxGroup">Max Group Size</label>
                        <input type="number" id="testMaxGroup" name="max_group_size" min="1" value="20" required>
                    </div>
                    <div class="form-group">
                        <label for="testDifficulty">Difficulty</label>
                        <select id="testDifficulty" name="difficulty" required>
                            <option value="easy">Easy</option>
                            <option value="medium" selected>Medium</option>
                            <option value="difficult">Difficult</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label for="testLocation">Start Location</label>
                    <input type="text" id="testLocation" name="start_location" value="Test Location" required>
                </div>
                <button type="submit" class="btn btn-primary">Create Tour</button>
            </form>
            <div id="createResult"></div>
        </div>

        <div class="test-section">
            <h2>Test Cases</h2>
            <ul>
                <li><strong>Test 1A:</strong> Check if Tour ID 1 exists (should exist from sample data)</li>
                <li><strong>Test 1B:</strong> Check if Tour ID 999 exists (should not exist)</li>
                <li><strong>Test 2A:</strong> Create tour with ID 999 (should succeed)</li>
                <li><strong>Test 2B:</strong> Try to create another tour with same ID 999 (should fail with "Tour ID already exists")</li>
                <li><strong>Test 2C:</strong> Create tour without ID (should fail with "Tour ID is required")</li>
            </ul>
        </div>

        <div class="test-section" id="savedTests" style="display:none;">
            <h2>Test History</h2>
            <div id="testHistory"></div>
        </div>
    </div>

    <script>
        // Test 1: Check if ID exists
        document.getElementById('checkIdForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            const tourId = document.getElementById('checkId').value;
            
            try {
                const formData = new FormData();
                formData.append('check_id', tourId);
                
                const response = await fetch('php/tours.php?action=check_id', {
                    method: 'POST',
                    body: formData
                });
                
                const data = await response.json();
                
                let resultHtml = '';
                if (data.exists) {
                    resultHtml = `<div class="test-result info">✓ Tour ID <code>${tourId}</code> EXISTS in the database</div>`;
                } else {
                    resultHtml = `<div class="test-result info">✗ Tour ID <code>${tourId}</code> DOES NOT EXIST</div>`;
                }
                
                document.getElementById('checkResult').innerHTML = resultHtml;
                addToHistory(`Check ID: ${tourId} - ${data.exists ? 'EXISTS' : 'NOT FOUND'}`);
                
            } catch (error) {
                document.getElementById('checkResult').innerHTML = 
                    `<div class="test-result error">Error checking ID: ${error.message}</div>`;
            }
        });

        // Test 2: Create tour
        document.getElementById('createTourForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            
            try {
                const response = await fetch('php/tours.php?action=create', {
                    method: 'POST',
                    body: formData
                });
                
                const data = await response.json();
                
                let resultHtml = '';
                if (data.success) {
                    resultHtml = `<div class="test-result success">✓ Tour created successfully!<br><strong>Tour ID:</strong> ${data.data.tour_id}</div>`;
                    addToHistory(`Create Tour: ID ${data.data.tour_id} - SUCCESS`);
                } else {
                    resultHtml = `<div class="test-result error">✗ Error: ${data.message || 'Failed to create tour'}</div>`;
                    addToHistory(`Create Tour: ${data.message || 'FAILED'}`);
                }
                
                document.getElementById('createResult').innerHTML = resultHtml;
                this.reset();
                
            } catch (error) {
                document.getElementById('createResult').innerHTML = 
                    `<div class="test-result error">Error creating tour: ${error.message}</div>`;
            }
        });

        function addToHistory(message) {
            document.getElementById('savedTests').style.display = 'block';
            const history = document.getElementById('testHistory');
            const timestamp = new Date().toLocaleTimeString();
            const entry = document.createElement('div');
            entry.className = 'test-result info';
            entry.textContent = `[${timestamp}] ${message}`;
            history.insertBefore(entry, history.firstChild);
        }
    </script>
</body>
</html>
