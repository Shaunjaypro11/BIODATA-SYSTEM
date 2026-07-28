<?php

require_once 'db_connection.php';


$search = isset($_GET['search']) ? trim($_GET['search']) : '';

if ($search !== '') {
    $sql = "SELECT * FROM students
            WHERE full_name LIKE CONCAT('%', ?, '%')
               OR student_id LIKE CONCAT('%', ?, '%')
            ORDER BY created_at DESC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $search, $search);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $sql = "SELECT * FROM students ORDER BY created_at DESC";
    $result = $conn->query($sql);
}

$total_records = $result ? $result->num_rows : 0;


$deleted_flash = isset($_GET['deleted']) && $_GET['deleted'] === '1';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>BiodataApp - View Records</title>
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
        <h2>All Student Records</h2>
        <p class="card-desc">Browse, search, edit, or delete submitted biodata records.</p>

        <?php if ($deleted_flash): ?>
            <div class="alert alert-success">Record deleted successfully.</div>
        <?php endif; ?>

        <form action="view.php" method="GET" class="search-bar">
            <div class="search-input-wrap">
                <svg class="search-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="text" name="search" placeholder="Search by full name or student ID&hellip;"
                       value="<?php echo htmlspecialchars($search); ?>">
            </div>
            <button type="submit" class="btn btn-primary">Search</button>
            <?php if ($search !== ''): ?>
                <a href="view.php" class="btn btn-secondary">Clear</a>
            <?php endif; ?>
        </form>

        <p class="record-count">
            <?php echo (int) $total_records; ?> record<?php echo $total_records !== 1 ? 's' : ''; ?> found
            <?php if ($search !== ''): ?>
                for "<strong><?php echo htmlspecialchars($search); ?></strong>"
            <?php endif; ?>
        </p>


        <div class="table-wrapper">
            <table id="recordsTable">
                <thead>
                    <tr>
                        <th>Photo</th>
                        <th>Full Name</th>
                        <th>Age</th>
                        <th>Gender</th>
                        <th>Course</th>
                        <th>Student ID</th>
                        <th>Email</th>
                        <th>Contact Number</th>
                        <th>Date Added</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result && $total_records > 0): ?>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td>
                                    <?php if (!empty($row['photo']) && file_exists(__DIR__ . '/assets/uploads/' . $row['photo'])): ?>
                                        <img class="avatar-thumb"
                                             src="assets/uploads/<?php echo htmlspecialchars($row['photo']); ?>"
                                             alt="<?php echo htmlspecialchars($row['full_name']); ?>">
                                    <?php else: ?>
                                        <div class="avatar-thumb avatar-placeholder">
                                            <?php echo strtoupper(substr($row['full_name'], 0, 1)); ?>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                                <td><?php echo (int) $row['age']; ?></td>
                                <td><?php echo htmlspecialchars($row['gender']); ?></td>
                                <td><?php echo htmlspecialchars($row['course']); ?></td>
                                <td class="mono"><?php echo htmlspecialchars($row['student_id']); ?></td>
                                <td class="mono"><?php echo htmlspecialchars($row['email']); ?></td>
                                <td class="mono"><?php echo htmlspecialchars($row['contact_number']); ?></td>
                                <td class="mono"><?php echo date('M d, Y g:i A', strtotime($row['created_at'])); ?></td>
                                <td>
                                    <div class="actions-cell">
                                        <a href="view_biodata.php?id=<?php echo (int) $row['id']; ?>"
                                           class="btn btn-secondary btn-small" title="View biodata card">
                                            <svg class="btn-icon" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7z"/><circle cx="12" cy="12" r="3"/></svg>
                                            View
                                        </a>
                                        <a href="edit.php?id=<?php echo (int) $row['id']; ?>"
                                           class="btn btn-secondary btn-small" title="Edit record">
                                            <svg class="btn-icon" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 013 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
                                            Edit
                                        </a>
                                        <a href="delete.php?id=<?php echo (int) $row['id']; ?>"
                                           class="btn btn-danger btn-small btn-delete-confirm"
                                           data-name="<?php echo htmlspecialchars($row['full_name']); ?>" title="Delete record">
                                            <svg class="btn-icon" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M8 6V4a2 2 0 012-2h4a2 2 0 012 2v2"/><path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/></svg>
                                            Delete
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="10" class="no-records">
                                No records found<?php echo $search !== '' ? ' for your search.' : '. Add your first biodata record!'; ?>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="form-actions">
            <a href="index.php" class="btn btn-primary">
                <svg class="btn-icon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                Add New Record
            </a>
        </div>
    </div>
</div>


<footer class="site-footer">
    &copy; <?php echo date('Y'); ?> BiodataApp. All rights reserved.
</footer>

<script src="assets/script.js"></script>
</body>
</html>
<?php
if (isset($stmt)) {
    $stmt->close();
}
$conn->close();
?>
