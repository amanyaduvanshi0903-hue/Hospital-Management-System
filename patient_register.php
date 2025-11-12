<?php
// Include the database connection file
require_once 'includes/db_connection.php';

$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect and sanitize form data
    $username = $conn->real_escape_string($_POST['username']);
    $password = $_POST['password']; // Get the raw password
    $first_name = $conn->real_escape_string($_POST['first_name']);
    $last_name = $conn->real_escape_string($_POST['last_name']);
    $contact_number = $conn->real_escape_string($_POST['contact_number']);
    $date_of_birth = $conn->real_escape_string($_POST['date_of_birth']);
    $gender = $conn->real_escape_string($_POST['gender']);
    $address = $conn->real_escape_string($_POST['address']);

    // 1. Hash the password for security
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Start a transaction (best practice for multiple inserts)
    $conn->begin_transaction();

    try {
        // 2. Insert into users table (role is 'patient')
        $sql_user = "INSERT INTO users (username, password_hash, role) VALUES (?, ?, 'patient')";
        $stmt_user = $conn->prepare($sql_user);
        $stmt_user->bind_param("ss", $username, $hashed_password);
        $stmt_user->execute();
        $new_user_id = $conn->insert_id; // Get the ID of the new user

        // 3. Insert into patients table
        $sql_patient = "INSERT INTO patients (user_id, first_name, last_name, date_of_birth, gender, contact_number, address) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt_patient = $conn->prepare($sql_patient);
        $stmt_patient->bind_param("issssss", $new_user_id, $first_name, $last_name, $date_of_birth, $gender, $contact_number, $address);
        $stmt_patient->execute();

        // 4. Commit the transaction
        $conn->commit();
        $message = "Registration successful! You can now log in.";
        
    } catch (Exception $e) {
        // Rollback on error
        $conn->rollback();
        // Check for specific error like duplicate username
        if ($conn->errno == 1062) {
            $message = "Error: Username already exists. Please choose a different one.";
        } else {
             $message = "Registration failed: " . $e->getMessage();
        }
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Registration</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="login-container">
        <h1>Patient Registration</h1>
        <?php if ($message): ?>
            <p style="color: green; font-weight: bold;"><?php echo $message; ?></p>
        <?php endif; ?>
        <form action="patient_register.php" method="POST" class="login-form">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>
            
            <label for="first_name">First Name:</label>
            <input type="text" id="first_name" name="first_name" required>
            
            <label for="last_name">Last Name:</label>
            <input type="text" id="last_name" name="last_name" required>

            <label for="date_of_birth">Date of Birth:</label>
            <input type="date" id="date_of_birth" name="date_of_birth">
            
            <label for="gender">Gender:</label>
            <select id="gender" name="gender">
                <option value="Male">Male</option>
                <option value="Female">Female</option>
                <option value="Other">Other</option>
            </select>
            
            <label for="contact_number">Contact Number:</label>
            <input type="text" id="contact_number" name="contact_number">

            <label for="address">Address:</label>
            <textarea id="address" name="address"></textarea>

            <button type="submit">Register</button>
        </form>
        <p>Already have an account? <a href="index.html">Login</a></p>
    </div>
</body>
</html>