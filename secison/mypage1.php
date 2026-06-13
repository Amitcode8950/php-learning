<html><head><title>PHP-login-Page</title></head>
<body>
  <?php
  $user =$_POST['txtuser'];
  $pass =$_POST['txtpass'];
 echo "Username is : ".$user;
 echo "Password is : ".$pass;
 session_start();
$_SESSION['username'] = $user;
$_SESSION['password'] = $pass;
  echo "<a href='mypage2.php'>Next Page</a>";
  ?>
</body>
</html>