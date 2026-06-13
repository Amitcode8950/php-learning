<html><head><title>PHP-login-Page</title></head>
<body>
  <?php
  session_start();
  echo "Welcome ".$_SESSION['username'];
  echo "<br>";
  echo "Password is ".$_SESSION['password'];
  echo "<br>";
  session_unset();
  session_destroy();

  ?>
</body>
</html>