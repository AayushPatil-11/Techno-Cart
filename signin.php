<?php
session_start();
include "db.php";
$identifier = $_POST['identifier'];
$password = $_POST['password'];

$sql = "SELECT * FROM users 
        WHERE email='$identifier' OR phone='$identifier'";

$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    $user = mysqli_fetch_assoc($result);

   if ($user['password'] == $password) {

    $_SESSION['user_id'] = $user['id'];
    $_SESSION['firstname'] = $user['firstname'];

    echo "<script>
        localStorage.setItem('loggedInUser', '".$user['firstname']."');
        alert('Signed in successfully!');
        window.location.href='Techno-Cart.html';
      </script>";
} else {
        echo "<script>
                alert('Incorrect password!');
                window.location.href='Signin.html';
              </script>";
    }
} else {
    echo "<script>
            alert('User not found!');
            window.location.href='Signin.html';
          </script>";
}
?>