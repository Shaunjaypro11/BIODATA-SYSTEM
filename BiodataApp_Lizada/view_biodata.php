<?php

require_once 'db_connection.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id <= 0) {
    header('Location: view.php');
    exit;
}

$stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$record = $stmt->get_result()->fetch_assoc();
$stmt->close();
$conn->close();

if (!$record) {
    header('Location: view.php');
    exit;
}


function biodata_row($label, $value, $mono = false) {
    $value = trim((string) $value);
    if ($value === '') return;
    $value_class = $mono ? 'bio-value mono' : 'bio-value';
    echo '<div class="bio-row"><span class="bio-label">' . htmlspecialchars($label) . ':</span>'
       . '<span class="' . $value_class . '">' . nl2br(htmlspecialchars($value)) . '</span></div>';
}

$has_photo = !empty($record['photo']) && file_exists(__DIR__ . '/assets/uploads/' . $record['photo']);
$dob_formatted = $record['birthday'] ? date('m/d/Y', strtotime($record['birthday'])) : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>BiodataApp - Biodata Card: <?php echo htmlspecialchars($record['full_name']); ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500&family=IBM+Plex+Sans:wght@400;500;600;700&family=Source+Serif+4:ital,wght@0,600;0,700;1,500;1,600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>
<body>


<header class="site-header no-print">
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

<nav class="navbar no-print">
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

    <div class="form-actions no-print" style="margin-bottom:18px;">
        <a href="view.php" class="btn btn-secondary">
            <svg class="btn-icon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
            Back to Records
        </a>
        <a href="edit.php?id=<?php echo (int) $record['id']; ?>" class="btn btn-secondary">
            <svg class="btn-icon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 013 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
            Edit This Record
        </a>
        <button onclick="window.print()" class="btn btn-primary">
            <svg class="btn-icon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9V2h12v7"/><path d="M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
            Print / Save as PDF
        </button>
    </div>


    <div class="biodata-card">

        <div class="biodata-seal" aria-hidden="true">B</div>

        <div class="biodata-title">BIODATA</div>

        <div class="biodata-top">
            <div class="biodata-photo-wrap">
                <?php if ($has_photo): ?>
                    <img class="biodata-photo" src="assets/uploads/<?php echo htmlspecialchars($record['photo']); ?>"
                         alt="<?php echo htmlspecialchars($record['full_name']); ?>">
                <?php else: ?>
                    <div class="biodata-photo biodata-photo-placeholder">
                        <?php echo strtoupper(substr($record['full_name'], 0, 1)); ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="biodata-top-info">
                <h1 class="biodata-name"><?php echo htmlspecialchars($record['full_name']); ?></h1>
                <?php if ($dob_formatted): ?>
                    <div class="bio-row bio-row-inline">
                        <span class="bio-label">Date of Birth:</span>
                        <span class="bio-value"><?php echo htmlspecialchars($dob_formatted); ?></span>
                    </div>
                <?php endif; ?>
                <div class="bio-row bio-row-inline">
                    <span class="bio-label">Nationality:</span>
                    <span class="bio-value"><?php echo htmlspecialchars($record['nationality']); ?></span>
                </div>
            </div>
        </div>

       
        <div class="biodata-section">
            <h2 class="biodata-section-title">Personal Details</h2>
            <?php
                biodata_row('Name', $record['full_name']);
                biodata_row('Date of Birth', $dob_formatted);
                biodata_row('Age', $record['age']);
                biodata_row('Gender', $record['gender']);
                biodata_row('Civil Status', $record['civil_status']);
                biodata_row('Nationality', $record['nationality']);
                biodata_row('Address', $record['address']);
                biodata_row('Skills', $record['skills']);
                biodata_row('Hobbies', $record['hobbies']);
            ?>
        </div>


        <div class="biodata-section">
            <h2 class="biodata-section-title">Educational Details</h2>
            <?php
                biodata_row('School / University', $record['school']);
                biodata_row('Course / Program', $record['course']);
                biodata_row('Year Level', $record['year_level']);
                biodata_row('Student ID Number', $record['student_id'], true);
            ?>
        </div>


        <?php if (trim((string) $record['self_introduction']) !== ''): ?>
        <div class="biodata-section">
            <h2 class="biodata-section-title">About Me</h2>
            <p class="biodata-about"><?php echo nl2br(htmlspecialchars($record['self_introduction'])); ?></p>
        </div>
        <?php endif; ?>


        <div class="biodata-section">
            <h2 class="biodata-section-title">Contact Details</h2>
            <?php
                biodata_row('Contact Number', $record['contact_number'], true);
                biodata_row('Email', $record['email'], true);
            ?>
        </div>

        <div class="biodata-footer">
            Record added on <?php echo date('F j, Y \a\t g:i A', strtotime($record['created_at'])); ?>
        </div>

    </div>

</div>

<footer class="site-footer no-print">
    &copy; <?php echo date('Y'); ?> BiodataApp. All rights reserved.
</footer>

<script src="assets/script.js"></script>
</body>
</html>
