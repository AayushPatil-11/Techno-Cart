<?php
include "db.php";

$firstname = $_POST['firstname'];
$lastname = $_POST['lastname'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$password = $_POST['password'];
$dob = $_POST['dob'];
$gender = $_POST['gender'];
$address = $_POST['address'];
$city = $_POST['city'];
$pincode = $_POST['pincode'];
$state = $_POST['state'];

$sql = "INSERT INTO users 
(firstname, lastname, email, phone, password, dob, gender, address, city, pincode, state)
VALUES
('$firstname', '$lastname', '$email', '$phone', '$password', '$dob', '$gender', '$address', '$city', '$pincode', '$state')";

if (mysqli_query($conn, $sql)) {
    echo "<script>alert('Registration successful!'); window.location.href='Signin.html';</script>";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>