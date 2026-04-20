<?php
//// Database credentials
//$servername = "localhost";
//$username = "root";  // Update if necessary
//$password = "";  // Update if necessary
//$dbname = "projectdb";
//
//// Establish connection
//$conn = new mysqli($servername, $username, $password, $dbname);
//
//// Check connection
//if ($conn->connect_error) {
//    die("Connection failed: " . $conn->connect_error);
//}
//
//// Check if form is submitted
//if ($_SERVER["REQUEST_METHOD"] == "POST") {
//    // Capture form data
//    $email = $_POST['email'];
//    $password = $_POST['password'];
//
//    // Prepare SQL query to retrieve user by email
//    $sql = "SELECT * FROM users WHERE email = ?";
//
//    // Prepare statement
//    if ($stmt = $conn->prepare($sql)) {
//        $stmt->bind_param("s", $email); // Bind the email parameter
//        $stmt->execute(); // Execute the query
//        $result = $stmt->get_result(); // Get the result
//
//        // Check if user exists
//        if ($result->num_rows > 0) {
//            $user = $result->fetch_assoc(); // Fetch the user data
//            $stored_password = $user['password']; // Get the stored hashed password
//
//            // Verify the entered password against the stored hash
//            if (password_verify($password, $stored_password)) {
//                // Password is correct, proceed with login
//                session_start();
//          
//                $_SESSION['user_name'] = $user['name']; // Store user name in session
//
//                echo "Login successful! Welcome, " . $user['name'] . ". <a href='dashboard.html'>Go to dashboard</a>";
//            } else {
//                // Incorrect password
//                echo "Invalid password. Please try again.";
//            }
//        } else {
//            // No user found with the given email
//            echo "No account found with that email address.";
//        }
//
//        // Close the statement
//        $stmt->close();
//    } else {
//        echo "Error: " . $conn->error;
//    }
//
//    // Close the connection
//    $conn->close();
//}

// Database credentials
$servername = "localhost";
$username = "root";  // Update if necessary
$password = "";  // Update if necessary
$dbname = "projectdb";

// Establish connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Capture form data
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Prepare SQL query to retrieve user by email
    $sql = "SELECT * FROM users WHERE email = ?";

    // Prepare statement
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("s", $email); // Bind the email parameter
        $stmt->execute(); // Execute the query
        $result = $stmt->get_result(); // Get the result

        // Check if user exists
        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc(); // Fetch the user data
            $stored_password = $user['password']; // Get the stored hashed password

            // Verify the entered password against the stored hash
            if (password_verify($password, $stored_password)) {
                // Password is correct, proceed with login
                session_start();
                
                $_SESSION['user_name'] = $user['name']; // Store user name in session

                // Redirect to the desired page after successful login
                header("Location: project.php"); // Change this to the desired page URL
                exit; // Ensure that further code is not executed after the redirect
            } else {
                // Incorrect password
                echo "Invalid password. Please try again.";
            }
        } else {
            // No user found with the given email
            echo "No account found with that email address.";
        }

        // Close the statement
        $stmt->close();
    } else {
        echo "Error: " . $conn->error;
    }

    // Close the connection
    $conn->close();
}

?>
