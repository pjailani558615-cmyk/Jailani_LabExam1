<?php
include "data.php";
$id = $_GET['IDNumber'];
 
$get = mysqli_query($conn, "SELECT * FROM student WHERE IDNumber = $id");
$student = mysqli_fetch_assoc($get);
 
if (isset($_POST['update'])) {
  $IDNumber = $_POST['IDNumber'];
  $Name = $_POST['Name'];
  $Email = $_POST['Email'];
  $Course = $_POST['Course'];
 
  mysqli_query($conn, "UPDATE student
    SET IDNumber='$IDNumber', Name='$Name', Email='$Email', Course='$Course'
    WHERE IDNumber=$id");
 
  header("Location: student_records.php");
  exit;
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Edit Student</title>
</head>
<body>
<h2>Edit Student</h2>
 
<form method="post">
  <label>IDNumber</label><br>
  <input type="text" name="id" value="<?php echo $student['IDNumber']; ?>"><br><br>
 
  <label>Name</label><br>
  <input type="text" name="name" value="<?php echo $student['Name']; ?>"><br><br>
 
  <label>Email</label><br>
  <input type="email" name="email" value="<?php echo $student['Email']; ?>"><br><br>
 
  <label>Course</label><br>
  <input type="text" name="course" value="<?php echo $student['Course']; ?>"><br><br>
 
  <button type="submit" name="update">Update</button>
</form>
</body>
</html>