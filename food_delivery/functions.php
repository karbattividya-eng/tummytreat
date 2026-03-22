<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Database connection details
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "tummytreat2";

    // Create connection
    $con = mysqli_connect("localhost", "root", "", "tummytreat2");

    // Check connection
    if (mysqli_connect_errno()) {
        error_log("Failed to connect to MySQL: " . mysqli_connect_error());
        echo "Failed to connect to MySQL: " . mysqli_connect_error();
        exit();
    }

    // Retrieve form data and sanitize inputs
    $full_name = mysqli_real_escape_string($con, $_POST['full_name']);
    $mob_no = mysqli_real_escape_string($con, $_POST['mob_no']);
    $email_id = mysqli_real_escape_string($con, $_POST['email_id']);
    $pwd = mysqli_real_escape_string($con, $_POST['pwd']);
    $city = mysqli_real_escape_string($con, $_POST['city']);

    // Hash the password for security
    $hashed_pwd = password_hash($pwd, PASSWORD_BCRYPT);

    // Insert data into the database
    $sql = "INSERT INTO registration (full_name, mob_no, email_id, pwd, city)
            VALUES ('$full_name', '$mob_no', '$email_id', '$hashed_pwd', '$city')";

    // Execute the query
    mysqli_query($con, $sql);

    // Close the database connection
    mysqli_close($con);
}
?>
