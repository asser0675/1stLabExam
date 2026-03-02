<?php
include "../db.php";


$id = $_GET['id'] ?? '';

if (!$id) {
    die("No student ID provided.");
}


$get = mysqli_query($conn, "SELECT * FROM student WHERE IdNumber = $id");
$student = mysqli_fetch_assoc($get);

if (!$student) {
    die("Student not found.");
}

$message = "";


if (isset($_POST['update'])) {
    $full_name = $_POST['Name'] ?? '';
    $email = $_POST['Email'] ?? '';
    $course = $_POST['Course'] ?? '';
    $id_number = $_POST['IdNumber'] ?? '';

    if ($full_name == "" || $email == "") {
        $message = "Name and Email are required!";
    } else {
        $sql = "UPDATE student
                SET Name='$full_name', Email='$email', Course='$course', IdNumber='$id_number'
                WHERE IdNumber=$id";
        mysqli_query($conn, $sql);
        header("Location: list_students.php");
        exit;
    }
}
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Edit Student</title>
    <link rel="stylesheet" href="/assessment_beginner/style.css">
</head>
<body>

<h2 id="title">Edit Student</h2>

<form id="form" method="post">
    <p id="form-message"><?php echo $message; ?></p>

    <label>Full Name*</label>
    <input type="text" name="Name" value="<?php echo htmlspecialchars($student['Name']); ?>">

    <label>Email*</label>
    <input type="text" name="Email" value="<?php echo htmlspecialchars($student['Email']); ?>">

    <label>Course</label>
    <input type="text" name="Course" value="<?php echo htmlspecialchars($student['Course']); ?>">

    <label>Id Number</label>
    <input type="text" name="IdNumber" value="<?php echo htmlspecialchars($student['IdNumber']); ?>">

    <div class="form-actions">
        <button type="button" id="cancel-btn" onclick="window.location='list_students.php'">Cancel</button>
        <button type="submit" name="update" id="update-btn">Update</button>
    </div>
</form>

</body>
</html>