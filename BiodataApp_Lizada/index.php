<?php

require_once 'db_connection.php';
$page_title = "Add Biodata Record";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>BiodataApp - Add Record</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500&family=IBM+Plex+Sans:wght@400;500;600;700&family=Source+Serif+4:ital,wght@0,600;0,700;1,500;1,600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>
<body>


<header class="site-header">
    <div class="header-inner">
        <div class="brand">
            <span class="seal" aria-hidden="true">B</span>
            <div>
                <div class="site-title">BiodataApp</div>
                <div class="site-subtitle">Student Records &amp; Biodata Registry</div>
            </div>
        </div>
    </div>
</header>


<nav class="navbar">
    <div class="nav-inner">
        <button class="nav-toggle" id="navToggle" aria-label="Toggle navigation">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
        </button>
        <ul class="nav-menu" id="navMenu">
            <li><a href="index.php" class="active">Home</a></li>
            <li><a href="index.php">Add Record</a></li>
            <li><a href="view.php">View Records</a></li>
        </ul>
    </div>
</nav>


<div class="container">
    <div class="card">
        <h2>Student Biodata Form</h2>
        <p class="card-desc">Please fill out all required fields marked with <span class="asterisk">*</span></p>

        <form action="save.php" method="POST" enctype="multipart/form-data" id="biodataForm" novalidate>

          
            <div class="form-section">
                <div class="form-section-title">Personal Information</div>
                <div class="form-grid">

                    <div class="form-group full-width">
                        <label for="photo">Profile Picture</label>
                        <input type="file" id="photo" name="photo" accept="image/*">
                        <small class="field-hint">Optional. Accepted formats: JPG, PNG, GIF (max 2MB).</small>
                    </div>

                    <div class="form-group">
                        <label for="full_name">Full Name<span class="required">*</span></label>
                        <input type="text" id="full_name" name="full_name" placeholder="Juan Dela Cruz" required>
                        <span class="error-text">Full name is required.</span>
                    </div>

                    <div class="form-group">
                        <label for="age">Age<span class="required">*</span></label>
                        <input type="number" id="age" name="age" min="1" max="120" placeholder="21" required>
                        <span class="error-text">Please enter a valid age.</span>
                    </div>

                    <div class="form-group">
                        <label for="gender">Gender<span class="required">*</span></label>
                        <select id="gender" name="gender" required>
                            <option value="" disabled selected>Select gender</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                            <option value="Other">Other</option>
                            <option value="Prefer not to say">Prefer not to say</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="birthday">Birthday<span class="required">*</span></label>
                        <input type="date" id="birthday" name="birthday"
                               min="1900-01-01" max="<?php echo date('Y-m-d'); ?>" required>
                        <span class="error-text">Please enter a valid birthday (year 1900 to present).</span>
                    </div>

                    <div class="form-group full-width">
                        <label for="address">Address<span class="required">*</span></label>
                        <textarea id="address" name="address" placeholder="House No., Street, City, Province" required></textarea>
                    </div>

                    <div class="form-group">
                        <label for="contact_number">Contact Number<span class="required">*</span></label>
                        <input type="tel" id="contact_number" name="contact_number" placeholder="09XXXXXXXXX" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address<span class="required">*</span></label>
                        <input type="email" id="email" name="email" placeholder="juandelacruz@email.com" required>
                    </div>

                    <div class="form-group">
                        <label for="nationality">Nationality<span class="required">*</span></label>
                        <input type="text" id="nationality" name="nationality" placeholder="Filipino" required>
                    </div>

                    <div class="form-group">
                        <label for="civil_status">Civil Status<span class="required">*</span></label>
                        <select id="civil_status" name="civil_status" required>
                            <option value="" disabled selected>Select status</option>
                            <option value="Single">Single</option>
                            <option value="Married">Married</option>
                            <option value="Widowed">Widowed</option>
                            <option value="Separated">Separated</option>
                        </select>
                    </div>

                </div>
            </div>

          
            <div class="form-section">
                <div class="form-section-title">Educational Information</div>
                <div class="form-grid">

                    <div class="form-group full-width">
                        <label for="school">School / University<span class="required">*</span></label>
                        <input type="text" id="school" name="school" placeholder="Jose Rizal Memorial State University" required>
                    </div>

                    <div class="form-group">
                        <label for="course">Course / Program<span class="required">*</span></label>
                        <input type="text" id="course" name="course" placeholder="BS Computer Science" required>
                    </div>

                    <div class="form-group">
                        <label for="year_level">Year Level<span class="required">*</span></label>
                        <select id="year_level" name="year_level" required>
                            <option value="" disabled selected>Select year level</option>
                            <option value="1st Year">1st Year</option>
                            <option value="2nd Year">2nd Year</option>
                            <option value="3rd Year">3rd Year</option>
                            <option value="4th Year">4th Year</option>
                            <option value="5th Year">5th Year</option>
                            <option value="Graduate">Graduate</option>
                        </select>
                    </div>

                    <div class="form-group full-width">
                        <label for="student_id">Student ID Number<span class="required">*</span></label>
                        <input type="text" id="student_id" name="student_id" placeholder="2023-00123" required>
                    </div>

                </div>
            </div>

            <div class="form-section">
                <div class="form-section-title">Skills and Interests</div>
                <div class="form-grid">

                    <div class="form-group full-width">
                        <label for="skills">Skills</label>
                        <textarea id="skills" name="skills" placeholder="e.g. PHP, MySQL, Communication, Leadership"></textarea>
                    </div>

                    <div class="form-group full-width">
                        <label for="hobbies">Hobbies</label>
                        <textarea id="hobbies" name="hobbies" placeholder="e.g. Reading, Basketball, Coding"></textarea>
                    </div>

                </div>
            </div>

          
            <div class="form-section">
                <div class="form-section-title">Additional Information</div>
                <div class="form-grid">
                    <div class="form-group full-width">
                        <label for="self_introduction">Self Introduction</label>
                        <textarea id="self_introduction" name="self_introduction" placeholder="Tell us briefly about yourself..." style="min-height:120px;"></textarea>
                    </div>
                </div>
            </div>

   
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <svg class="btn-icon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                    Submit Biodata
                </button>
                <button type="reset" class="btn btn-secondary">Clear Form</button>
            </div>

        </form>
    </div>
</div>


<footer class="site-footer">
    &copy; <?php echo date('Y'); ?> BiodataApp. All rights reserved.
</footer>

<script src="assets/script.js"></script>
</body>
</html>
