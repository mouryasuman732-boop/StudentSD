<?php
include "header.php";
include "db.php";

$sql="SELECT * FROM studentdata";
$result=mysqli_query($conn,$sql);

echo "<h2>Student List</h2>";

echo "<table>";

echo "<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Phone</th>
<th>Course</th>
<th>Action</th>
</tr>";

while($row=mysqli_fetch_assoc($result))
{

echo "<tr>";

echo "<td>".$row['ID']."</td>";
echo "<td>".$row['NAME']."</td>";
echo "<td>".$row['EMAIL']."</td>";
echo "<td>".$row['PHONE']."</td>";
echo "<td>".$row['course']."</td>";

echo "<td>
<a href='delete_student.php?id=".$row['ID']."'>Delete</a>
</td>";

echo "</tr>";

}

echo "</table>";
?>

</div>
</body>
</html>