<html><head><title>PHP-login-Page</title></head>
<body>
    <form method="post" action="inputdata.php">
       Id <input type="text" name="txtid">
       <br>
       Name <input type="text" name="txtename">
       <br>
       Salary <input type="text" name="txtesal">
       <br>
       Dept <input type="text" name="txtedept">
       <br>
       <input type="submit" value="submit" name="submit">
       <br>
       <input type="reset" value="reset">
    </form>
  <?php
 if(Isset($_POST['submit'])){
   // 1.connect
  //2 query
  //3 close
  $mycon = mysqli_connect("localhost","root","","mynewdata");
if($mycon){
    echo "Connected successfully"; 
 }
  $eid=$_POST['txtid'];
  $ename=$_POST['txtename'];
  $esal = $_POST['txtesal'];
  $edept=$_POST['txtedept'];
 // 2query 
  $sql = "insert into emp values(?,?,?,?)";
  $ps=$mycon->prepare($sql);
$ps->bind_param("isis",$eid,$ename,$esal,$edept);
$ps->execute();
echo "<br>";
echo "Inserted Successfully";
 }
  ?>
</body>
</html>