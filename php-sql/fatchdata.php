<html><head><title>PHP-login-Page</title></head>
<body>
  <?php
//fatch_row(),fatch_assoc(),fatch_all()
$mycon=mysqli_connect("localhost","root","","mynewdata");
if($mycon){
    echo "Connected successfully";
}
//all data
$sql="select*from emp where emp='501'";
$result=$mycon->query($sql);
$n =mysqli_num_rows($result);
echo" total no of rows : ".$n;
echo "<br>";
if($n > 0){
  echo " id "," ", " name "," ", " salary "," ", " dept ","<br>";
while($row = mysqli_fetch_row($result))
  echo $row[0]," ", $row[1]," ",$row[2]," ",$row[3],"<br>"; 
}
else{
    echo" No records found";
}
$mycon->close();
  ?>
</body>
</html>