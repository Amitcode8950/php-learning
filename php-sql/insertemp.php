<html><head><title>PHP-login-Page</title></head>
<body>
  <?php
  // 1.connect
  //2 query
  //3 close
  $mycon = mysqli_connect("localhost","root","","mynewdata");
if($mycon){
    echo "Connected successfully"; 
 }
 $eid=501;
  $ename="Amit";
  $esal = 1000;
  $edept="CS";
 // 2query 
  $sql = "insert into emp values(?,?,?,?)";
  $ps=$mycon->prepare($sql);
$ps->bind_param("isis",$eid,$ename,$esal,$edept);
$ps->execute();
echo "<br>";
echo "Inserted Successfully";
  ?>
</body>
</html>