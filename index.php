<?php
if (isset($_POST["submit"])) {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    $confirmPass = $_POST["confirmPass"];
    
    $nameErr = $emailErr = $passErr = $confirmErr = "";

    if (empty($name)) {
        $nameErr = "Name is empty";
    }
    if (empty($email)) {
        $emailErr = "Email is empty";
    }

    if (empty($password)) {
        $passErr = "Password is empty";
    } elseif (strlen($password) < 8) {
        $passErr = "Password too short";
    }

    if (empty($confirmPass)) {
        $confirmErr = "You haven't confirmed your password";
    } elseif ($password != $confirmPass) {
        $confirmErr = "Passwords do not match";
    }

    if (empty($nameErr) && empty($emailErr) && empty($passErr) && empty($confirmErr)) {
        
        echo "Registration Successful";

        $userData = [
            "name"     => $name,
            "email"    => $email,
            "password" => password_hash($password, PASSWORD_DEFAULT)
        ];

        $filename = "users.json";

        if (!file_exists($filename)) {
            file_put_contents($filename, "[]");
        }

        $users = json_decode(file_get_contents($filename), true);
        $users[] = $userData;

        file_put_contents($filename, json_encode($users, JSON_PRETTY_PRINT));

    } else {

        echo $nameErr . "<br>";
        echo $emailErr . "<br>";
        echo $passErr . "<br>";
        echo $confirmErr . "<br>";

    }
}
?>


<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Usre Registration System.</title>
  </head>
  <body>
    <form action="" method="post">
      <label for="name">Name</label><br />
      <input type="text" name="name" id="name" /><br />
      <label for="email">Email</label><br />
      <input type="text" name="email" id="email" /><br />
      <label for="password">Password</label><br />
      <input type="password" name="password" id="password" /><br />
      <label for="confirmPass">Confirm Password</label><br />
      <input type="password" name="confirmPass" id="confirmPass" /><br />
      <input type="submit" name="submit" id="submit" />
    </form>
  </body>
</html>
