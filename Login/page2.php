<html><head><title>PHP</title></head>
<body>
    <center>
        <?php
            $user=$_COOKIE['username'];
            $pass=$_COOKIE['password'];
            
            echo "Welcome $user";
            echo "<br>";
            echo "Password is: $pass";
            echo "<br>";
            echo "<a href='logout.php'>Logout</a>";
        ?>
        
    </center>
</body></html>