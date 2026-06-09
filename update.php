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

// Handle update form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    $id = intval($_POST['id'] ?? 0);
    $nic = trim($_POST['nic'] ?? '');
    $name = trim($_POST['name'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $course = trim($_POST['course'] ?? '');
    
    if (empty($nic) || empty($name) || empty($address) || empty($phone) || empty($course)) {
        $error = "All fields are required.";
        // Reload student data for the form
        $stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $student = $result->fetch_assoc();
        $stmt->close();
    } else {
        // Update student using prepared statement
        $stmt = $conn->prepare("UPDATE students SET nic = ?, name = ?, address = ?, phone = ?, course = ? WHERE id = ?");
        $stmt->bind_param("sssssi", $nic, $name, $address, $phone, $course, $id);
        
        if ($stmt->execute()) {
            if ($stmt->affected_rows > 0) {
                $success = "Student information updated successfully!";
                // Reload updated student data
                $stmt2 = $conn->prepare("SELECT * FROM students WHERE id = ?");
                $stmt2->bind_param("i", $id);
                $stmt2->execute();
                $result = $stmt2->get_result();
                $student = $result->fetch_assoc();
                $stmt2->close();
            } else {
                $error = "No changes were made.";
                // Reload student data for the form
                $stmt2 = $conn->prepare("SELECT * FROM students WHERE id = ?");
                $stmt2->bind_param("i", $id);
                $stmt2->execute();
                $result = $stmt2->get_result();
                $student = $result->fetch_assoc();
                $stmt2->close();
            }
        } else {
            $error = "Error updating student: " . $stmt->error;
        }
        
        $stmt->close();
    }
}

include 'includes/header.php';
?>

<h2>Update Student Information</h2>

<?php if (!$student): ?>
    <div class="message info">Search for a student by NIC to update their information.</div>
    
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
<?php endif; ?>

<?php if ($student): ?>
    <form method="POST" action="">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($student['id']); ?>">
        
        <div class="form-group">
            <label for="nic">NIC Number:</label>
            <input type="text" id="nic" name="nic" required 
                   value="<?php echo htmlspecialchars($student['nic']); ?>">
        </div>
        
        <div class="form-group">
            <label for="name">Full Name:</label>
            <input type="text" id="name" name="name" required 
                   value="<?php echo htmlspecialchars($student['name']); ?>"
                   placeholder="Enter student's full name (letters only)"
                   title="Name should contain only letters and spaces">
        </div>
        
        <div class="form-group">
            <label for="address">Address:</label>
            <textarea id="address" name="address" required 
                      placeholder="Enter student's address"><?php echo htmlspecialchars($student['address']); ?></textarea>
        </div>
        
        <div class="form-group">
            <label for="phone">Phone Number:</label>
            <input type="tel" id="phone" name="phone" required 
                   value="<?php echo htmlspecialchars($student['phone']); ?>"
                   placeholder="e.g., 0771234567 (digits only)"
                   title="Phone number should contain only digits"
                   minlength="10"
                   maxlength="15">
        </div>
        
        <div class="form-group">
            <label for="course">Course:</label>
            <input type="text" id="course" name="course" required 
                   value="<?php echo htmlspecialchars($student['course']); ?>">
        </div>
        
        <button type="submit" name="update" class="btn btn-update">Update Student</button>
        <a href="update.php" class="btn btn-cancel">Cancel / Search Another</a>
    </form>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>

