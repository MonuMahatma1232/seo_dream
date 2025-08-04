<?php
// Database connection details
$servername = "localhost"; 
$username = "root";        
$password = "";            
$dbname = "project_db";    
$port = 3307; // Add this line to specify the port

try {
    // Create a connection with the specified port
    $conn = new mysqli($servername, $username, $password, $dbname, $port);
    
    // Check the connection
    if ($conn->connect_error) {
        throw new Exception("Connection failed: " . $conn->connect_error);
    }

    // Check if form data is submitted
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Validate and sanitize inputs
        $name = isset($_POST['name']) ? $conn->real_escape_string($_POST['name']) : '';
        $country = isset($_POST['surname']) ? $conn->real_escape_string($_POST['surname']) : '';
        $email = isset($_POST['email']) ? $conn->real_escape_string($_POST['email']) : '';
        $phone = isset($_POST['phone']) ? $conn->real_escape_string($_POST['phone']) : '';
        $message = isset($_POST['message']) ? $conn->real_escape_string($_POST['message']) : '';

        // Validate required fields
        if (empty($name) || empty($email) || empty($message)) {
            throw new Exception("Required fields are missing");
        }

        // SQL query with prepared statement (better security)
        $stmt = $conn->prepare("INSERT INTO form_data (name, surname, email, phone, message) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $name, $username, $email, $phone, $message);
        
        // Execute the query
        if ($stmt->execute()) {
            echo "Form data submitted successfully!";
        } else {
            throw new Exception("Error: " . $stmt->error);
        }
        
        $stmt->close();
    }
} catch (Exception $e) {
    // Display user-friendly error message
    echo "An error occurred: " . $e->getMessage();
    
    // For debugging only (remove in production)
    error_log($e->getMessage());
} finally {
    // Close the connection if it exists
    if (isset($conn)) {
        $conn->close();
    }
}
?>