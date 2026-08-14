<?php

include "db.php";

if(isset($_POST['token']))
{
    $token = $_POST['token'];
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirm_password'];

    // Check if passwords match
    if($password != $confirmPassword)
    {
        die("Passwords do not match!");
    }

    // Check if token is valid and not expired
    $sql = "SELECT * FROM password_resets
            WHERE token='$token'
            AND expires_at > NOW()";

    $result = $conn->query($sql);

    if($result->num_rows > 0)
    {
        $row = $result->fetch_assoc();

        $email = $row['email'];

        // Hash the password
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

        // Update password
        $update = "UPDATE users
                   SET password='$hashedPassword'
                   WHERE email='$email'";

        if($conn->query($update))
        {
            // Delete used token
            $conn->query("DELETE FROM password_resets WHERE token='$token'");

            echo "
            <!DOCTYPE html>
            <html>
            <head>
                <title>Success</title>
                <style>
                body{
                    font-family:Arial;
                    background:#f2f2f2;
                }

                .container{
                    width:400px;
                    margin:100px auto;
                    background:white;
                    padding:25px;
                    text-align:center;
                    border-radius:8px;
                    box-shadow:0px 0px 10px gray;
                }

                a{
                    text-decoration:none;
                    background:#007BFF;
                    color:white;
                    padding:10px 20px;
                    display:inline-block;
                    margin-top:20px;
                    border-radius:5px;
                }
                </style>
            </head>

            <body>

            <div class='container'>

            <h2>✅ Password Updated Successfully</h2>

            <p>Your password has been changed successfully.</p>

            <a href='forgot_password.html'>Back to Forgot Password</a>

            </div>

            </body>

            </html>
            ";
        }
        else
        {
            echo "Error updating password.";
        }

    }
    else
    {
        echo "Invalid or Expired Token.";
    }
}
else
{
    echo "Invalid Request.";
}

?>