<?php include '../includes/db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Login</title>

  <style>
    *{
      box-sizing: border-box;
      font-family: "Segoe UI", Arial, sans-serif;
    }

    body{
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      background: linear-gradient(135deg, #00575a, #0b8f8a);
    }

    .login-box{
      width: 380px;
      background: #ffffff;
      padding: 35px 30px;
      border-radius: 10px;
      box-shadow: 0 15px 40px rgba(0,0,0,0.15);
    }

    .login-box h2{
      text-align: center;
      margin-bottom: 25px;
      color: #00575a;
      font-size: 26px;
    }

    .form-group{
      margin-bottom: 18px;
    }

    .form-group label{
      display: block;
      font-size: 14px;
      margin-bottom: 6px;
      color: #333;
    }

    .form-group input{
      width: 100%;
      padding: 12px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 15px;
      transition: border 0.2s;
    }

    .form-group input:focus{
      border-color: #00575a;
      outline: none;
    }

    .login-btn{
      width: 100%;
      padding: 12px;
      border: none;
      border-radius: 6px;
      background: #00575a;
      color: #fff;
      font-size: 16px;
      cursor: pointer;
      transition: background 0.3s;
    }

    .login-btn:hover{
      background: #004447;
    }

    .login-footer{
      text-align: center;
      margin-top: 15px;
      font-size: 13px;
      color: #777;
    }
  </style>

</head>
<body>

<div class="login-box">
  <h2>Admin Login</h2>

  <form method="post" action="login-check.php">

    <div class="form-group">
      <label>Username</label>
      <input type="text" name="username" placeholder="Enter username" required>
    </div>

    <div class="form-group">
      <label>Password</label>
      <input type="password" name="password" placeholder="Enter password" required>
    </div>

    <button type="submit" class="login-btn">Login</button>
  </form>

  <div class="login-footer">
    © <?php echo date("Y"); ?> ABC  Retreat
  </div>
</div>

</body>
</html>
