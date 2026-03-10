<?php

include "db.php";

$id=$_GET['id'];

$sql="DELETE FROM studentdata WHERE ID='$id'";

mysqli_query($conn,$sql);

header("Location:get_students.php");

?>