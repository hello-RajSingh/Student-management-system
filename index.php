<?php
require_once "db.php";

$message = "";
$messageType = "success";

// Add a student
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["add_student"])) {
    $enrollment = trim($_POST["enrollment_no"] ?? "");
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $department = trim($_POST["department"] ?? "");
    $semester = (int)($_POST["semester"] ?? 0);

    if ($enrollment === "" || $name === "" || $department === "" || $semester < 1 || $semester > 8) {
        $message = "Please complete all required fields and choose a semester from 1 to 8.";
        $messageType = "error";
    } else {
        $stmt = $conn->prepare("INSERT INTO students (enrollment_no, name, email, department, semester) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssi", $enrollment, $name, $email, $department, $semester);
        if ($stmt->execute()) {
            header("Location: index.php?added=1");
            exit;
        } else {
            $message = ($conn->errno === 1062)
                ? "That enrollment number already exists. Please use a unique number."
                : "Could not save the student. Please check the database setup.";
            $messageType = "error";
        }
        $stmt->close();
    }
}

if (isset($_GET["added"])) {
    $message = "Student added successfully.";
}

if (isset($_GET["deleted"])) {
    $message = "Student record deleted.";
}

$search = trim($_GET["search"] ?? "");
if ($search !== "") {
    $stmt = $conn->prepare("SELECT id, enrollment_no, name, email, department, semester FROM students WHERE name LIKE CONCAT('%', ?, '%') OR enrollment_no LIKE CONCAT('%', ?, '%') ORDER BY id DESC");
    $stmt->bind_param("ss", $search, $search);
    $stmt->execute();
    $students = $stmt->get_result();
    $stmt->close();
} else {
    $students = $conn->query("SELECT id, enrollment_no, name, email, department, semester FROM students ORDER BY id DESC");
}

$countResult = $conn->query("SELECT COUNT(*) AS total FROM students");
$totalStudents = (int)$countResult->fetch_assoc()["total"];
function h($value) { return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8"); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management System</title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js" defer></script>
</head>
<body>
<header class="topbar">
    <div class="brand-mark">SMS</div>
    <div>
        <h1>Student Management System</h1>
        <p>Manage student records in one place</p>
    </div>
</header>

<main class="container">
    <section class="welcome-row">
        <div>
            <p class="eyebrow">STUDENT ADMINISTRATION</p>
            <h2>Dashboard</h2>
            <p class="muted">Add, search, and manage student information.</p>
        </div>
        <div class="stat-card"><span>Total students</span><strong><?= $totalStudents ?></strong></div>
    </section>

    <?php if ($message !== ""): ?>
        <div class="notice <?= h($messageType) ?>" role="status"><?= h($message) ?></div>
    <?php endif; ?>

    <div class="layout-grid">
        <section class="panel">
            <div class="panel-heading">
                <div><p class="eyebrow">NEW RECORD</p><h3>Add a student</h3></div>
            </div>
            <form id="studentForm" method="POST" action="index.php" novalidate>
                <label for="enrollment_no">Enrollment number <span>*</span></label>
                <input id="enrollment_no" name="enrollment_no" maxlength="20" required placeholder="e.g. 250840131165">

                <label for="name">Full name <span>*</span></label>
                <input id="name" name="name" maxlength="100" required placeholder="Student full name">

                <label for="email">Email address</label>
                <input id="email" name="email" type="email" maxlength="100" placeholder="student@example.com">

                <label for="department">Department <span>*</span></label>
                <select id="department" name="department" required>
                    <option value="">Select department</option>
                    <option>CSE</option><option>IT</option><option>ECE</option>
                    <option>Electrical</option><option>Mechanical</option><option>Civil</option>
                    <option>Other</option>
                </select>

                <label for="semester">Semester <span>*</span></label>
                <select id="semester" name="semester" required>
                    <option value="">Select semester</option>
                    <?php for ($i = 1; $i <= 8; $i++): ?>
                        <option value="<?= $i ?>">Semester <?= $i ?></option>
                    <?php endfor; ?>
                </select>
                <p id="formError" class="form-error" aria-live="polite"></p>
                <button class="btn primary full-width" type="submit" name="add_student" value="1">Add student</button>
            </form>
        </section>

        <section class="panel records-panel">
            <div class="records-top">
                <div><p class="eyebrow">DATABASE RECORDS</p><h3>Student directory</h3></div>
                <span class="record-count"><?= $students->num_rows ?> shown</span>
            </div>
            <form class="search-form" method="GET" action="index.php">
                <label class="sr-only" for="search">Search by name or enrollment number</label>
                <input id="search" name="search" value="<?= h($search) ?>" placeholder="Search name or enrollment number">
                <button class="btn secondary" type="submit">Search</button>
                <?php if ($search !== ""): ?><a class="clear-link" href="index.php">Clear</a><?php endif; ?>
            </form>

            <div class="table-wrap">
                <table>
                    <thead><tr><th>Student</th><th>Enrollment</th><th>Department</th><th>Semester</th><th>Action</th></tr></thead>
                    <tbody>
                    <?php if ($students->num_rows > 0): ?>
                        <?php while ($student = $students->fetch_assoc()): ?>
                            <tr>
                                <td><strong><?= h($student["name"]) ?></strong><small><?= h($student["email"] ?: "No email provided") ?></small></td>
                                <td><?= h($student["enrollment_no"]) ?></td>
                                <td><span class="dept-pill"><?= h($student["department"]) ?></span></td>
                                <td><?= h($student["semester"]) ?></td>
                                <td>
                                    <form method="POST" action="delete.php" class="delete-form">
                                        <input type="hidden" name="id" value="<?= (int)$student["id"] ?>">
                                        <button class="delete-btn" type="submit" aria-label="Delete <?= h($student["name"]) ?>">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="5" class="empty-state">No student records found. Add a student using the form.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <p class="table-note">Records are stored in your local MySQL database.</p>
        </section>
    </div>
    <footer>Student Management System · Mini Project · PHP + MySQL</footer>
</main>
</body>
</html>
