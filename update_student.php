<?php

include "db.php";

$id=$_POST['id'];
$name=$_POST['name'];
$email=$_POST['email'];
$phone=$_POST['phone'];
$course=$_POST['course'];

$sql="UPDATE studentdata SET
NAME='$name',
EMAIL='$email',
PHONE='$phone',
course='$course'
WHERE ID='$id'";

if(mysqli_query($conn,$sql)){
echo "Student Updated";
}
else{
echo "Error";
}

?>