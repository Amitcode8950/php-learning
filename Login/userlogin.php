<html><head><title>PHP-login-Page</title></head>
<body>
    <center>
        <form method=post action="page1.php">
            <table border=1>
            <tr>
                <th>Username</th>
                <td><input type="text" name="txtuser"></td>
            </tr>
            <tr>
                <th>Password</th>
                <td><input type="password" name="txtpass"></td>
            </tr>
            <tr>
                <td colspan="2"><input type="submit" value='submitbtn' name='submitbtn' ></td>
                <td colspan="2"><input type="reset" ></td>
            </tr>
        </table>
        </form>
        <?php
       if(Isset($_POST['submitbtn'])){
          $user =$_POST['txtuser'];
      $pass =$_POST['txtpass'];
      if(strcmp($user,"Amit")==0 && strcasecmp($pass,"123456")==0)
      {
          echo "<font color=green style=bold>Welcome $user";
          header("location:submit.php");
      }
      else
      {
          echo "<font color=red style=bold>Invalid User";
      }
       }
        ?>
    </center>
</body>

</html>