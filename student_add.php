<?php

include "data.php";

$message = "";

if (isset($_POST['save'])) {
    $IDNumber = $_POST['IDNumber'];
    $Name = $_POST['Name'];
    $Email = $_POST['Email'];
    $Course = $_POST['Course'];

    if ($IDNumber == "" || $Name == "" || $Email == "") {
    $message = "IDnumber, Name, and Email are required!";
  } else {
    $sql = "INSERT INTO student (IDNumber, Name, Email, Course)
            VALUES ('$IDNumber', '$Name', '$Email', '$Course')";
    mysqli_query($conn, $sql);
    header("Location: student_records.php");
    exit;
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student</title>
</head>
<body>
    <h2>Add Student</h2>

    <form method="post">
        <label>IDNumber*</label><br>
        <input type="text" name="id"><br><br>

        <label>Name*</label><br>
        <input type="text" name="name"><br><br>

        <label>Email*</label><br>
        <input type="text" name="email"><br><br>

        <label>Course*</label><br>
        <input type="text" name="course"><br><br>

        <button type="submit" name="save">Submit</button>
    </form>
</body>
</html>