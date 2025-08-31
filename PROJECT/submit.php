<?php
// Database Connection
$host = "localhost";
$username = "root";
$password = "";
$dbname = "student_registration";

try {
    $mysqli = new mysqli($host, $username, $password, $dbname);

    if ($mysqli->connect_error) {
        throw new Exception("Database connection error: " . htmlspecialchars($mysqli->connect_error));
    }

    // Handle POST request
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        // Sanitize inputs
        $fullName = trim($_POST['fullName'] ?? '');
        $rollNumber = trim($_POST['rollNumber'] ?? '');
        $phoneNumber = trim($_POST['phoneNumber'] ?? '');
        $fatherPhone = trim($_POST['fatherPhone'] ?? '');
        $motherPhone = trim($_POST['motherPhone'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $dob = trim($_POST['dob'] ?? '');
        $gender = trim($_POST['gender'] ?? '');
        $street = trim($_POST['street'] ?? '');
        $city = trim($_POST['city'] ?? '');
        $district = trim($_POST['district'] ?? '');
        $state = trim($_POST['state'] ?? '');
        $pinCode = trim($_POST['pinCode'] ?? '');
        $country = trim($_POST['country'] ?? '');
        $degree = trim($_POST['degree'] ?? '');
        $branch = trim($_POST['branch'] ?? '');
        $gradYear = trim($_POST['gradYear'] ?? '');
        $contactMethod = trim($_POST['contactMethod'] ?? '');

        // Validate required fields
        if (empty($fullName) || empty($rollNumber) || empty($email)) {
            throw new Exception("Required fields are missing.");
        }

        // Insert data into the database
        $stmt = $mysqli->prepare("
            INSERT INTO registrations (
                fullName, rollNumber, phoneNumber, fatherPhone, motherPhone, email, dob, gender, 
                street, city, district, state, pinCode, country, degree, branch, gradYear, contactMethod
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");

        if (!$stmt) {
            throw new Exception("Failed to prepare statement: " . htmlspecialchars($mysqli->error));
        }

        $stmt->bind_param("ssssssssssssssssss",
            $fullName, $rollNumber, $phoneNumber, $fatherPhone, $motherPhone, $email, $dob, $gender,
            $street, $city, $district, $state, $pinCode, $country, $degree, $branch, $gradYear, $contactMethod
        );

        if ($stmt->execute()) {
            echo "<h1 style='color: green; text-align: center;'>Registered successfully!</h1>";
            echo "<h1 style='color: green; text-align: center;'>All the best for your future endeavors...</h1>";
        } else {
            throw new Exception("Failed to insert data: " . htmlspecialchars($stmt->error));
        }

        $stmt->close();
    }
} catch (Exception $e) {
    echo "<h3 style='color: red; text-align: center;'>Error: " . htmlspecialchars($e->getMessage()) . "</h3>";
} finally {
    if (isset($mysqli)) {
        $mysqli->close();
    }
}
?>
