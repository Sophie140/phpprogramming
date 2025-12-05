
<?php
include "connection.php";

if (isset($_POST["submit"])) {

    $sname = $_POST["sname"];
    $gender = $_POST["gender"];
    $password = $_POST["password"];
    $email = $_POST["email"];
    $classe = $_POST["classe"];

    $sql = "INSERT INTO student (sname, gender, password, email, classe)
            VALUES ('$sname', '$gender', '$password', '$email', '$classe')";

    $result = mysqli_query($conn, $sql);

    if ($result) {
        echo "inserted";
    } else {
        echo "not inserted: " . mysqli_error($conn);
    }
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>form registaration</title>

    
</head>
<style>


<body>
   
    <form action="form.php" method="post">
    

    <h1>registration form</h1>

    sname<br>
    <input type="text" name="sname" placeholder="enter your name"><br><br>

    gender<br>
    <input type="text" name="gender" placeholder="enter your gender"><br><br>

    password<br>
    <input type="text" name="password" placeholder="enter your password"><br><br>

    email<br>
    <input type="text" name="email" placeholder="enter your email"><br><br>

    classe<br>
    <input type="text" name="classe" placeholder="enter your classe"><br><br>

    <button type="submit" name="submit">submit</button>
    
</form>

</html>
</body>
</html>