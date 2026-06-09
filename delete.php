<?php
require_once 'db/config.php';

$error = '';
$success = '';
$student = null;
$searched = false;

// Handle search form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['search'])) {
    $nic = trim($_POST['nic'] ?? '');
    
    if (empty($nic)) {
        $error = "Please enter a NIC number.";
    } else {
        $searched = true;
        
        // Search for student using prepared statement
        $stmt = $conn->prepare("SELECT * FROM students WHERE nic = ?");
        $stmt->bind_param("s", $nic);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            $student = $result->fetch_assoc();
        } else {
            $error = "No student found with NIC: " . htmlspecialchars($nic);
        }
        
        $stmt->close();
    }
}

// Handle delete confirmation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {
    $id = intval($_POST['id'] ?? 0);
    $nic = trim($_POST['nic'] ?? '');
    
    // Delete student using prepared statement
    $stmt = $conn->prepare("DELETE FROM students WHERE id = ? AND nic = ?");
    $stmt->bind_param("is", $id, $nic);
    
    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            $success = "Student deleted successfully!";
            $student = null; // Clear student data
        } else {
            $error = "Error: Student not found or already deleted.";
        }
    } else {
        $error = "Error deleting student: " . $stmt->error;
    }
    
    $stmt->close();
}

include 'includes/header.php';
?>

<h2>Delete Student</h2>

<?php if (!$student && !$success): ?>
    <div class="message info">Search for a student by NIC to delete their record.</div>
    
    <form method="POST" action="" class="search-form">
        <input type="text" name="nic" placeholder="Enter NIC Number" required
               value="<?php echo htmlspecialchars($_POST['nic'] ?? ''); ?>">
        <button type="submit" name="search" class="btn btn-search">Search</button>
    </form>
<?php endif; ?>

<?php if ($error): ?>
    <div class="message error"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<?php if ($success): ?>
    <div class="message success"><?php echo htmlspecialchars($success); ?></div>
    <a href="delete.php" class="btn">Delete Another Student</a>
<?php endif; ?>

<?php if ($student): ?>
    <div class="student-details">
        <h3>⚠️ Confirm Deletion</h3>
        <p style="color: #e74c3c; margin-bottom: 15px;">
            <strong>Warning:</strong> You are about to delete this student record. This action cannot be undone.
        </p>
        
        <div class="detail-row">
            <span class="detail-label">Student ID:</span>
            <span class="detail-value"><?php echo htmlspecialchars($student['id']); ?></span>
        </div>
        <div class="detail-row">
            <span class="detail-label">NIC:</span>
            <span class="detail-value"><?php echo htmlspecialchars($student['nic']); ?></span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Name:</span>
            <span class="detail-value"><?php echo htmlspecialchars($student['name']); ?></span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Address:</span>
            <span class="detail-value"><?php echo htmlspecialchars($student['address']); ?></span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Phone:</span>
            <span class="detail-value"><?php echo htmlspecialchars($student['phone']); ?></span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Course:</span>
            <span class="detail-value"><?php echo htmlspecialchars($student['course']); ?></span>
        </div>
    </div>
    
    <form method="POST" action="" onsubmit="return confirm('Are you sure you want to delete this student? This action cannot be undone.');">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($student['id']); ?>">
        <input type="hidden" name="nic" value="<?php echo htmlspecialchars($student['nic']); ?>">
        
        <button type="submit" name="delete" class="btn btn-delete">Yes, Delete Student</button>
        <a href="delete.php" class="btn btn-cancel">Cancel</a>
    </form>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>

