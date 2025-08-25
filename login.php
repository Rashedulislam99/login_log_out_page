<?php
    session_start();
    $_name="rashed";
    $_pass= "1234";



    if (isset($_POST['btn_login'])) {
        $name= $_POST['name'];
        $pass= $_POST['pass'];
        $message=[];          
        // print_r($_POST);

        if ($_name==$name && $_pass == $pass) {
            $message= ["login"=>"welcome $name"];
            $_SESSION["name"]=$name;
            header("location:index.php");
        
       
        }else{
            $message=["login"=>"Incorrect user name or password"];
               
        }

        
            echo $message["login"];
    }


// echo md5(1234);











?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
<div>
    <h1> Login Form</h1>
    <form action="login.php" method="POST">
        <label for="name">User Name</label> 
        <input type="text" id="name" name="name" ><br><br>
         <label for="pass">Password</label>
         <input type="password" name="pass" id="pass">
         <input type="submit" name="btn_login" value="login">

    </form>
</div>

</body>
</html>