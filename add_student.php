<?php
include "header.php";
include "db.php";

if(isset($_POST['submit']))
{

$name=$_POST['name'];
$email=$_POST['email'];
$phone=$_POST['phone'];
$course=$_POST['course'];

$sql="INSERT INTO studentdata(NAME,EMAIL,PHONE,course)
VALUES('$name','$email','$phone','$course')";

if(mysqli_query($conn,$sql)){
echo "<p style='color:green;text-align:center;'>Student Added Successfully</p>";
}
else{
echo "Error";
}

}
?>

<style>

.form-container{
width:400px;
margin:40px auto;
background:white;
padding:30px;
border-radius:10px;
box-shadow:0px 5px 15px rgba(0,0,0,0.2);
}

.form-container h2{
text-align:center;
margin-bottom:20px;
color:#2c3e50;
}

.form-group{
margin-bottom:15px;
}

.form-group label{
font-weight:bold;
}

.form-group input{
width:100%;
padding:10px;
border:1px solid #ccc;
border-radius:5px;
margin-top:5px;
}

.btn{
width:100%;
padding:10px;
background:#3498db;
border:none;
color:white;
font-size:16px;
border-radius:5px;
cursor:pointer;
}

.btn:hover{
background:#2980b9;
}

</style>


<div class="form-container">

<h2>Add Student</h2>

<form method="post">

<div class="form-group">
<label>Name</label>
<input type="text" name="name" required>
</div>

<div class="form-group">
<label>Email</label>
<input type="email" name="email" required>
</div>

<div class="form-group">
<label>Phone</label>
<input type="text" name="phone" required>
</div>

<div class="form-group">
<label>Course</label>
<input type="text" name="course" required>
</div>

<button type="submit" name="submit" class="btn">Add Student</button>

</form>

</div>

</body>
</html>