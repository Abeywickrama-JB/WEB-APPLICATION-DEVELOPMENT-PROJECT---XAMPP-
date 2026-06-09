<?php
require_once 'db/config.php';

$error = '';
$student = null;
$searched = false;

// Handle search form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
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

include 'includes/header.php';
?>

<h2>Search Student</h2>

<form method="POST" action="" class="search-form">
    <input type="text" name="nic" placeholder="Enter NIC Number" required
           value="<?php echo htmlspecialchars($_POST['nic'] ?? ''); ?>">
    <button type="submit" class="btn btn-search">Search</button>
</form>

<?php if ($error): ?>
    <div class="message error"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<?php if ($student): ?>
    <div class="student-details">
        <h3>Student Details</h3>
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
<?php elseif ($searched && !$student && !$error): ?>
    <div class="message info">No student found. Try a different NIC number.</div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>

