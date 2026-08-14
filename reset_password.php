<?php

include "db.php";

if(isset($_GET['token']))
{
    $token = $_GET['token'];

    // Validate token and check expiration
    $sql = "SELECT * FROM password_resets
            WHERE token='$token'
            AND expires_at > NOW()";

    $result = $conn->query($sql);

    if($result->num_rows > 0)
    {
?>

<!DOCTYPE html>
<html>
<head>

    <title>Reset Password</title>

    <style>

        body{
            font-family:Arial, sans-serif;
            background:#f2f2f2;
        }

        .container{
            width:400px;
            margin:60px auto;
            background:white;
            padding:25px;
            border-radius:8px;
            box-shadow:0px 0px 10px rgba(0,0,0,0.3);
        }

        h2{
            text-align:center;
        }

        label{
            font-weight:bold;
        }

        input{
            width:100%;
            padding:10px;
            margin-top:8px;
            margin-bottom:15px;
            box-sizing:border-box;
        }

        button{
            width:100%;
            padding:12px;
            background:#007BFF;
            color:white;
            border:none;
            cursor:pointer;
            font-size:16px;
        }

        button:hover{
            background:#0056b3;
        }

        #message{
            font-weight:bold;
        }

        #strengthText{
            font-weight:bold;
        }

        progress{
            width:100%;
            height:18px;
            margin-bottom:10px;
        }

    </style>

</head>

<body>

<div class="container">

<h2>Reset Password</h2>

<form action="update_password.php" method="POST">

<input
type="hidden"
name="token"
value="<?php echo $token; ?>">

<label>New Password</label>

<input
type="password"
name="password"
id="password"
required>

<progress
id="strength"
value="0"
max="100">
</progress>

<p id="strengthText"></p>

<label>Confirm Password</label>

<input
type="password"
name="confirm_password"
id="confirm_password"
required>

<p id="message"></p>

<button type="submit">
Update Password
</button>

</form>

</div>

<script>

let password = document.getElementById("password");
let confirmPassword = document.getElementById("confirm_password");
let message = document.getElementById("message");

let strengthBar = document.getElementById("strength");
let strengthText = document.getElementById("strengthText");

// Password Matching
function checkPasswords()
{
    if(confirmPassword.value=="")
    {
        message.innerHTML="";
        return;
    }

    if(password.value===confirmPassword.value)
    {
        message.innerHTML="✅ Passwords Match";
        message.style.color="green";
    }
    else
    {
        message.innerHTML="❌ Passwords Do Not Match";
        message.style.color="red";
    }
}

password.addEventListener("keyup",checkPasswords);
confirmPassword.addEventListener("keyup",checkPasswords);

// Password Strength Meter

password.addEventListener("keyup",function(){

    let value=password.value;
    let strength=0;

    if(value.length>=8)
        strength+=25;

    if(/[A-Z]/.test(value))
        strength+=25;

    if(/[0-9]/.test(value))
        strength+=25;

    if(/[^A-Za-z0-9]/.test(value))
        strength+=25;

    strengthBar.value=strength;

    if(strength<=25)
    {
        strengthText.innerHTML="Weak Password";
        strengthText.style.color="red";
    }
    else if(strength<=50)
    {
        strengthText.innerHTML="Medium Password";
        strengthText.style.color="orange";
    }
    else if(strength<=75)
    {
        strengthText.innerHTML="Good Password";
        strengthText.style.color="blue";
    }
    else
    {
        strengthText.innerHTML="Strong Password";
        strengthText.style.color="green";
    }

});

</script>

</body>

</html>

<?php
    }
    else
    {
        echo "<h2>Invalid or Expired Token</h2>";
    }
}
else
{
    echo "<h2>No Token Found</h2>";
}
?>