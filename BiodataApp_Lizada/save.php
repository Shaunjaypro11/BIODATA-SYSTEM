<?php

require_once 'db_connection.php';


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$errors = [];


function clean_input($value) {
    return htmlspecialchars(trim($value ?? ''), ENT_QUOTES, 'UTF-8');
}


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
    'full_name'      => $full_name,
    'age'            => $age,
    'gender'         => $gender,
    'birthday'       => $birthday,
    'address'        => $address,
    'contact_number' => $contact_number,
    'email'          => $email,
    'nationality'    => $nationality,
    'civil_status'   => $civil_status,
    'school'         => $school,
    'course'         => $course,
    'year_level'     => $year_level,
    'student_id'     => $student_id,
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


$photo_filename = null;

if (isset($_FILES['photo']) && $_FILES['photo']['error'] !== UPLOAD_ERR_NO_FILE) {

    $file = $_FILES['photo'];
    $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
    $max_size = 2 * 1024 * 1024; // 2MB

    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors[] = "There was an error uploading the profile picture.";
    } elseif (!in_array(mime_content_type($file['tmp_name']), $allowed_types)) {
        $errors[] = "Profile picture must be a JPG, PNG, or GIF image.";
    } elseif ($file['size'] > $max_size) {
        $errors[] = "Profile picture must be smaller than 2MB.";
    } else {
        $upload_dir = __DIR__ . '/assets/uploads/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }

        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $photo_filename = 'student_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $target_path = $upload_dir . $photo_filename;

        if (!move_uploaded_file($file['tmp_name'], $target_path)) {
            $errors[] = "Failed to save the uploaded profile picture.";
            $photo_filename = null;
        }
    }
}


if (!empty($errors)) {
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>BiodataApp - Error</title>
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
                    <div class="site-title">BiodataApp</div>
                </div>
            </div>
        </header>
        <div class="container">
            <div class="card">
                <div class="alert alert-error">
                    <strong>We found some problems with your submission:</strong>
                    <ul>
                        <?php foreach ($errors as $err): ?>
                            <li><?php echo htmlspecialchars($err); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <div class="form-actions">
                    <a href="javascript:history.back()" class="btn btn-primary">
                        <svg class="btn-icon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                        Go Back and Fix
                    </a>
                </div>
            </div>
        </div>
    </body>
    </html>
    <?php
    exit;
}


$sql = "INSERT INTO students
        (full_name, age, gender, birthday, address, contact_number, email, nationality,
         civil_status, school, course, year_level, student_id, skills, hobbies, self_introduction, photo)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Prepare failed: " . htmlspecialchars($conn->error));
}

$stmt->bind_param(
    "sisssssssssssssss",
    $full_name, $age, $gender, $birthday, $address, $contact_number, $email, $nationality,
    $civil_status, $school, $course, $year_level, $student_id, $skills, $hobbies, $self_introduction, $photo_filename
);

$success = $stmt->execute();

if ($success) {
    $new_id = $stmt->insert_id;
    $stmt->close();
    $conn->close();
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>BiodataApp - Success</title>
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
                    <div class="site-title">BiodataApp</div>
                </div>
            </div>
        </header>
        <div class="container">
            <div class="card success-box">
                <div class="success-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                </div>
                <h2>Record Saved Successfully</h2>
                <p class="card-desc">
                    Biodata for <strong><?php echo htmlspecialchars($full_name); ?></strong>
                    (Record #<?php echo (int) $new_id; ?>) has been added to the registry.
                </p>
                <div class="form-actions" style="justify-content:center;">
                    <a href="view_biodata.php?id=<?php echo (int) $new_id; ?>" class="btn btn-primary">
                        <svg class="btn-icon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7z"/><circle cx="12" cy="12" r="3"/></svg>
                        View Biodata Card
                    </a>
                    <a href="index.php" class="btn btn-secondary">Add Another Record</a>
                    <a href="view.php" class="btn btn-secondary">View Records</a>
                </div>
            </div>
        </div>
    </body>
    </html>
    <?php
} else {
    $error_msg = $stmt->error;
    $stmt->close();
    $conn->close();
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>BiodataApp - Error</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500&family=IBM+Plex+Sans:wght@400;500;600;700&family=Source+Serif+4:ital,wght@0,600;0,700;1,500;1,600&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <div class="container">
            <div class="card">
                <div class="alert alert-error">
                    <strong>Database Error:</strong> <?php echo htmlspecialchars($error_msg); ?>
                </div>
                <a href="index.php" class="btn btn-primary">
                    <svg class="btn-icon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                    Go Back
                </a>
            </div>
        </div>
    </body>
    </html>
    <?php
}
?>
