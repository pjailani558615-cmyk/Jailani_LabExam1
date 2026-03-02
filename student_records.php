<?php
include "data.php";
 
 
if (isset($_GET['delete_id'])) {
  $delete_id = $_GET['delete_id'];
 
  mysqli_query($conn, "UPDATE student DELETE IDNumber WHERE IDNumber=$delete_id");
 
 
  header("Location: student_records.php");
  exit;
}

$result = mysqli_query($conn, "SELECT * FROM student");
?>
 
 
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Student Records</title>
</head>
<body>
 
 
<h2>Student Records</h2>
 
 
<p>
  <a href="student_add.php">+ Add Student</a>
</p>
 
 
<table border="1" cellpadding="8">
  <tr>
    <th>IDNumber</th>
    <th>Name</th>
    <th>Email</th>
    <th>Course</th>
  </tr>
 
 
  <?php while($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
      <td><?php echo $row['IDNumber']; ?></td>
      <td><?php echo $row['Name']; ?></td>
      <td><?php echo $row['Email']; ?></td>
      <td><?php echo $row['Course'] ?></td>
 
 
      <td>
        <a href="student_edit.php?id=<?php echo $row['IDNumber']; ?>">Edit</a>
 
        <a href="student_records.php?delete_id=<?php echo $row['IDNumber']; ?>"
             onclick="return confirm('Delete this record?')">
             Deactivate
      </td>
    </tr>
</table>
 
 
</body>
</html>