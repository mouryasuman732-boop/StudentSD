<?php
include "header.php";
include "db.php";
?>

<div class="search-box">

<h2>Search Student</h2>

<form method="GET">

<input type="text" name="search" placeholder="Enter ID or Name">

<br>

<button class="search-btn">Search</button>

</form>

</div>

<?php

if(isset($_GET['search'])){

$search=$_GET['search'];

$sql="SELECT * FROM studentdata 
WHERE ID LIKE '%$search%' 
OR NAME LIKE '%$search%'";

}
else{

$sql="SELECT * FROM studentdata";

}

$result=mysqli_query($conn,$sql);

echo "<table class='result-table'>";

echo "<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Phone</th>
<th>Course</th>
</tr>";

while($row=mysqli_fetch_assoc($result)){

echo "<tr>";

echo "<td>".$row['ID']."</td>";
echo "<td>".$row['NAME']."</td>";
echo "<td>".$row['EMAIL']."</td>";
echo "<td>".$row['PHONE']."</td>";
echo "<td>".$row['course']."</td>";

echo "</tr>";

}

echo "</table>";

?>