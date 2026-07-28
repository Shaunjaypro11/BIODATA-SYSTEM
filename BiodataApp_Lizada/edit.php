<?php


require_once 'db_connection.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : (isset($_POST['id']) ? (int) $_POST['id'] : 0);

if ($id <= 0) {
    header('Location: view.php');
    exit;
}

$errors = [];
$success = false;

function clean_input($value) {
    return htmlspecialchars(trim($value ?? ''), ENT_QUOTES, 'UTF-8');
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $full_name         = clean_input($_POST['full_name'] ?? '');
    $age               = clean_input($_POST['age'] ?? '');
    $gender            = clean_input($_POST['gender'] ?? '');
    $birthday          = clean_input($_POST['birthday'] ?? '');
    $address           = clean_input($_POST['address'] ?? '');
    $contact_number    = clean_input($_POST['contact_number'] ?? '');
    $email             = clean_input($_POST['email'] ?? '');
    $nationality       = clean_input($_POST['nationality'] ?? '');
    $civil_status      = clean_input($_POST['civil_status'] ?? '');
    $school            = clean_input($_POST['school'] ?? '');
    $course            = clean_input($_POST['course'] ?? '');
    $year_level        = clean_input($_POST['year_level'] ?? '');
    $student_id        = clean_input($_POST['student_id'] ?? '');
    $skills            = clean_input($_POST['skills'] ?? '');
    $hobbies           = clean_input($_POST['hobbies'] ?? '');
    $self_introduction = clean_input($_POST['self_introduction'] ?? '');

    $required_fields = [
        'full_name' => $full_name, 'age' => $age, 'gender' => $gender, 'birthday' => $birthday,
        'address' => $address, 'contact_number' => $contact_number, 'email' => $email,
        'nationality' => $nationality, 'civil_status' => $civil_status, 'school' => $school,
        'course' => $course, 'year_level' => $year_level, 'student_id' => $student_id,
    ];

    foreach ($required_fields as $field => $value) {
        if ($value === '') {
            $errors[] = ucwords(str_replace('_', ' ', $field)) . " is required.";
        }
    }

    if ($age !== '' && (!is_numeric($age) || $age < 1 || $age > 120)) {
        $errors[] = "Age must be a valid number between 1 and 120.";
    }

    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please provide a valid email address.";
    }

    if ($birthday !== '' && !DateTime::createFromFormat('Y-m-d', $birthday)) {
        $errors[] = "Please provide a valid birthday.";
    } elseif ($birthday !== '') {
        $min_date = new DateTime('1900-01-01');
        $max_date = new DateTime('today');
        $birthday_date = DateTime::createFromFormat('Y-m-d', $birthday);
        if ($birthday_date < $min_date || $birthday_date > $max_date) {
            $errors[] = "Birthday must be between January 1, 1900 and today.";
        }
    }

   
    $photo_filename = clean_input($_POST['existing_photo'] ?? '');

    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['photo'];
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
        $max_size = 2 * 1024 * 1024;

        if (!in_array(mime_content_type($file['tmp_name']), $allowed_types)) {
            $errors[] = "Profile picture must be a JPG, PNG, or GIF image.";
        } elseif ($file['size'] > $max_size) {
            $errors[] = "Profile picture must be smaller than 2MB.";
        } else {
            $upload_dir = __DIR__ . '/assets/uploads/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $new_filename = 'student_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;

            if (move_uploaded_file($file['tmp_name'], $upload_dir . $new_filename)) {
                // Delete old photo if it exists
                if ($photo_filename !== '' && file_exists($upload_dir . $photo_filename)) {
                    @unlink($upload_dir . $photo_filename);
                }
                $photo_filename = $new_filename;
            } else {
                $errors[] = "Failed to upload the new profile picture.";
            }
        }
    }

    if (empty($errors)) {
        $sql = "UPDATE students SET
                    full_name = ?, age = ?, gender = ?, birthday = ?, address = ?,
                    contact_number = ?, email = ?, nationality = ?, civil_status = ?,
                    school = ?, course = ?, year_level = ?, student_id = ?,
                    skills = ?, hobbies = ?, self_introduction = ?, photo = ?
                WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param(
            "sisssssssssssssssi",
            $full_name, $age, $gender, $birthday, $address, $contact_number, $email, $nationality,
            $civil_status, $school, $course, $year_level, $student_id, $skills, $hobbies,
            $self_introduction, $photo_filename, $id
        );

        if ($stmt->execute()) {
            $success = true;
        } else {
            $errors[] = "Database error: " . $stmt->error;
        }
        $stmt->close();
    }
}


$stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$record = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$record) {
    header('Location: view.php');
    exit;
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($errors)) {
    $record = array_merge($record, [
        'full_name' => $full_name, 'age' => $age, 'gender' => $gender, 'birthday' => $birthday,
        'address' => $address, 'contact_number' => $contact_number, 'email' => $email,
        'nationality' => $nationality, 'civil_status' => $civil_status, 'school' => $school,
        'course' => $course, 'year_level' => $year_level, 'student_id' => $student_id,
        'skills' => $skills, 'hobbies' => $hobbies, 'self_introduction' => $self_introduction,
    ]);
}


function sel($current, $value) {
    return $current === $value ? 'selected' : '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>BiodataApp - Edit Record</title>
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
            <li><a href="index.php">Home</a></li>
            <li><a href="index.php">Add Record</a></li>
            <li><a href="view.php" class="active">View Records</a></li>
        </ul>
    </div>
</nav>

<div class="container">
    <div class="card">
        <h2>Edit Student Biodata</h2>
        <p class="card-desc">Update the fields below and click Save Changes.</p>

        <?php if ($success): ?>
            <div class="alert alert-success">
                Record updated successfully.
                <div class="form-actions" style="margin-top:12px;">
                    <a href="view.php" class="btn btn-primary">Back to Records</a>
                </div>
            </div>
        <?php else: ?>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-error">
                    <strong>Please fix the following:</strong>
                    <ul>
                        <?php foreach ($errors as $err): ?>
                            <li><?php echo htmlspecialchars($err); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="edit.php?id=<?php echo (int) $record['id']; ?>" method="POST" enctype="multipart/form-data" id="biodataForm" novalidate>
                <input type="hidden" name="id" value="<?php echo (int) $record['id']; ?>">
                <input type="hidden" name="existing_photo" value="<?php echo htmlspecialchars($record['photo'] ?? ''); ?>">

                <div class="form-section">
                    <div class="form-section-title">Personal Information</div>
                    <div class="form-grid">

                        <div class="form-group full-width">
                            <label for="photo">Profile Picture</label>
                            <?php if (!empty($record['photo']) && file_exists(__DIR__ . '/assets/uploads/' . $record['photo'])): ?>
                                <img class="avatar-thumb" style="width:70px;height:70px;margin-bottom:10px;"
                                     src="assets/uploads/<?php echo htmlspecialchars($record['photo']); ?>" alt="Current photo">
                            <?php endif; ?>
                            <input type="file" id="photo" name="photo" accept="image/*">
                            <small class="field-hint">Leave blank to keep the current photo.</small>
                        </div>

                        <div class="form-group">
                            <label for="full_name">Full Name<span class="required">*</span></label>
                            <input type="text" id="full_name" name="full_name" value="<?php echo htmlspecialchars($record['full_name']); ?>" required>
                            <span class="error-text">Full name is required.</span>
                        </div>

                        <div class="form-group">
                            <label for="age">Age<span class="required">*</span></label>
                            <input type="number" id="age" name="age" min="1" max="120" value="<?php echo htmlspecialchars($record['age']); ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="gender">Gender<span class="required">*</span></label>
                            <select id="gender" name="gender" required>
                                <option value="" disabled>Select gender</option>
                                <option value="Male" <?php echo sel($record['gender'], 'Male'); ?>>Male</option>
                                <option value="Female" <?php echo sel($record['gender'], 'Female'); ?>>Female</option>
                                <option value="Other" <?php echo sel($record['gender'], 'Other'); ?>>Other</option>
                                <option value="Prefer not to say" <?php echo sel($record['gender'], 'Prefer not to say'); ?>>Prefer not to say</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="birthday">Birthday<span class="required">*</span></label>
                            <input type="date" id="birthday" name="birthday"
                                   min="1900-01-01" max="<?php echo date('Y-m-d'); ?>"
                                   value="<?php echo htmlspecialchars($record['birthday']); ?>" required>
                            <span class="error-text">Please enter a valid birthday (year 1900 to present).</span>
                        </div>

                        <div class="form-group full-width">
                            <label for="address">Address<span class="required">*</span></label>
                            <textarea id="address" name="address" required><?php echo htmlspecialchars($record['address']); ?></textarea>
                        </div>

                        <div class="form-group">
                            <label for="contact_number">Contact Number<span class="required">*</span></label>
                            <input type="tel" id="contact_number" name="contact_number" value="<?php echo htmlspecialchars($record['contact_number']); ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="email">Email Address<span class="required">*</span></label>
                            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($record['email']); ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="nationality">Nationality<span class="required">*</span></label>
                            <input type="text" id="nationality" name="nationality" value="<?php echo htmlspecialchars($record['nationality']); ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="civil_status">Civil Status<span class="required">*</span></label>
                            <select id="civil_status" name="civil_status" required>
                                <option value="" disabled>Select status</option>
                                <option value="Single" <?php echo sel($record['civil_status'], 'Single'); ?>>Single</option>
                                <option value="Married" <?php echo sel($record['civil_status'], 'Married'); ?>>Married</option>
                                <option value="Widowed" <?php echo sel($record['civil_status'], 'Widowed'); ?>>Widowed</option>
                                <option value="Separated" <?php echo sel($record['civil_status'], 'Separated'); ?>>Separated</option>
                            </select>
                        </div>

                    </div>
                </div>

                <div class="form-section">
                    <div class="form-section-title">Educational Information</div>
                    <div class="form-grid">

                        <div class="form-group full-width">
                            <label for="school">School / University<span class="required">*</span></label>
                            <input type="text" id="school" name="school" value="<?php echo htmlspecialchars($record['school']); ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="course">Course / Program<span class="required">*</span></label>
                            <input type="text" id="course" name="course" value="<?php echo htmlspecialchars($record['course']); ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="year_level">Year Level<span class="required">*</span></label>
                            <select id="year_level" name="year_level" required>
                                <option value="" disabled>Select year level</option>
                                <?php foreach (['1st Year','2nd Year','3rd Year','4th Year','5th Year','Graduate'] as $yl): ?>
                                    <option value="<?php echo $yl; ?>" <?php echo sel($record['year_level'], $yl); ?>><?php echo $yl; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group full-width">
                            <label for="student_id">Student ID Number<span class="required">*</span></label>
                            <input type="text" id="student_id" name="student_id" value="<?php echo htmlspecialchars($record['student_id']); ?>" required>
                        </div>

                    </div>
                </div>

                <div class="form-section">
                    <div class="form-section-title">Skills and Interests</div>
                    <div class="form-grid">
                        <div class="form-group full-width">
                            <label for="skills">Skills</label>
                            <textarea id="skills" name="skills"><?php echo htmlspecialchars($record['skills']); ?></textarea>
                        </div>
                        <div class="form-group full-width">
                            <label for="hobbies">Hobbies</label>
                            <textarea id="hobbies" name="hobbies"><?php echo htmlspecialchars($record['hobbies']); ?></textarea>
                        </div>
                    </div>
                </div>

                <div class="form-section">
                    <div class="form-section-title">Additional Information</div>
                    <div class="form-grid">
                        <div class="form-group full-width">
                            <label for="self_introduction">Self Introduction</label>
                            <textarea id="self_introduction" name="self_introduction" style="min-height:120px;"><?php echo htmlspecialchars($record['self_introduction']); ?></textarea>
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <svg class="btn-icon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                        Save Changes
                    </button>
                    <a href="view.php" class="btn btn-secondary">Cancel</a>
                </div>
            </form>

        <?php endif; ?>
    </div>
</div>

<footer class="site-footer">
    &copy; <?php echo date('Y'); ?> BiodataApp. All rights reserved.
</footer>

<script src="assets/script.js"></script>
</body>
</html>
<?php $conn->close(); ?>
