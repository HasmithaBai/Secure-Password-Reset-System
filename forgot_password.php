<?php

include "db.php";

if(isset($_POST['email']))
{
    $email = $_POST['email'];

    // Check if email exists
    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($sql);

    if($result->num_rows > 0)
    {
        // Generate secure token
        $token = bin2hex(random_bytes(16));

        // Set PHP timezone (change if needed)
        date_default_timezone_set("Asia/Kolkata");

        // Token expires in 1 hour
        $expires = date("Y-m-d H:i:s", strtotime("+1 hour"));

        // Delete old token
        $conn->query("DELETE FROM password_resets WHERE email='$email'");

        // Insert new token
        $insert = "INSERT INTO password_resets(email, token, expires_at)
                   VALUES('$email', '$token', '$expires')";

        if($conn->query($insert))
        {
            echo "<h2>Password Reset Link</h2>";
            echo "<a href='reset_password.php?token=$token'>
                    Click Here To Reset Password
                  </a>";
        }
        else
        {
            echo "Error: ".$conn->error;
        }
    }
    else
    {
        echo "Email Not Found";
    }
}
?>