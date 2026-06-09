<?php
require_once 'db/config.php';

$error = '';
$success = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nic = trim($_POST['nic'] ?? '');
    $name = trim($_POST['name'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $course = trim($_POST['course'] ?? '');
    
    // Validate inputs
    if (empty($nic) || empty($name) || empty($address) || empty($phone) || empty($course)) {
        $error = "All fields are required.";
    } else {
        // Check if NIC already exists
        $stmt = $conn->prepare("SELECT id FROM students WHERE nic = ?");
        $stmt->bind_param("s", $nic);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $error = "A student with this NIC already exists.";
            $stmt->close();
        } else {
            $stmt->close();
            
            // Insert new student using prepared statement
            $stmt = $conn->prepare("INSERT INTO students (nic, name, address, phone, course) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $nic, $name, $address, $phone, $course);
            
            if ($stmt->execute()) {
                $success = "Student registered successfully!";
                // Clear form
                $_POST = array();
            } else {
                $error = "Error registering student: " . $stmt->error;
            }
            
            $stmt->close();
        }
    }
}

include 'includes/header.php';
?>

<h2>Register New Student</h2>

<?php if ($error): ?>
    <div class="message error"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<?php if ($success): ?>
    <div class="message success"><?php echo htmlspecialchars($success); ?></div>
<?php endif; ?>

<form method="POST" action="">
    <div class="form-group">
        <label for="nic">NIC Number:</label>
        <input type="text" id="nic" name="nic" required 
               value="<?php echo htmlspecialchars($_POST['nic'] ?? ''); ?>"
               placeholder="e.g., 123456789V">
    </div>
    
    <div class="form-group">
        <label for="name">Full Name:</label>
        <input type="text" id="name" name="name" required 
               value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>"
               placeholder="Enter student's full name (letters only)"
               title="Name should contain only letters and spaces">
    </div>
    
    <div class="form-group">
        <label for="address">Address:</label>
        <textarea id="address" name="address" required 
                  placeholder="Enter student's address"><?php echo htmlspecialchars($_POST['address'] ?? ''); ?></textarea>
    </div>
    
    <div class="form-group">
        <label for="phone">Phone Number:</label>
        <input type="tel" id="phone" name="phone" required 
               value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>"
               placeholder="e.g., 0771234567 (digits only)"
               title="Phone number should contain only digits"
               minlength="10"
               maxlength="15">
    </div>
    
    <div class="form-group">
        <label for="course">Course:</label>
        <input type="text" id="course" name="course" required 
               value="<?php echo htmlspecialchars($_POST['course'] ?? ''); ?>"
               placeholder="e.g., Computer Science">
    </div>
    
    <button type="submit" class="btn">Register Student</button>
</form>

<?php include 'includes/footer.php'; ?>

