<?php
session_start();
include('database.php');

if (isset($_POST['login'])) {
    $name = $_POST['name'];
    $password = $_POST['password'];

    // ⚠️ Use prepared statement for safety
    $stmt = $conn->prepare("SELECT id, name, email, password, phone, address FROM users WHERE name = ? AND password = ?");
    $stmt->bind_param("ss", $name, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        $_SESSION['id'] = $user['id'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['phone'] = $user['phone'];
        $_SESSION['address'] = $user['address'];

        header("Location: home.php");
        exit();
    } else {
        echo "<script>alert('Invalid username or password');</script>";
    }

    $stmt->close();
}
?>


<!DOCTYPE html>
<html>
<head>
  <title>Login</title>
  <style>
    body {
      font-family: Arial;
    }
        img {
    width: 100%;
    position:relative
}
    .login-box {
      width: 300px;
      background: white;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 0 10px gray;
      position:absolute;
      top:155px;
      right: 210px;
    }
    input[type=text], input[type=password] {
      width: 100%;
      padding: 10px;
      margin: 8px 0;
      border: 1px solid #ccc;
      border-radius: 5px;
      padding-right: 0px;
    }
    button {
      background-color: #e30c6dff;
      color: white;
      padding: 10px;
      border: none;
      width: 100%;
      border-radius: 5px;
      cursor: pointer;
    }
    .register{
        padding:20px 0px
    }
    div {
    margin: 10px 0px 16px 223px;
}
.register {
    margin: 10px 0px 10px 200px;
}
  </style>
</head>
<body>
    <img src="about-bg.jpg">
    <div class="login-box">
        <h2>Login</h2>
        <form method="POST">
        <label>name</label>
        <input type="text" name="name" required>

        <label>Password</label>
        <input type="password" name="password" required>
        <div class="register" >
            <a href="registration.php">Registration?</a>
        </div>

        <button type="submit" name="login">Login</button>
        </form>
    </div>
    </img>
</body>
</html>
