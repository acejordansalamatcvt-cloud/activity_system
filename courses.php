<?php
session_start();
include "config.php";

if(!isset($_SESSION['username'])){
    header("Location: login.php");
}

/* =========================
   ADD COURSE
========================= */
if(isset($_POST['add'])){
    $course = $_POST['course_name'];
    $desc = $_POST['description'];

    mysqli_query($conn,"INSERT INTO courses(course_name,description)
    VALUES('$course','$desc')");

    mysqli_query($conn,"INSERT INTO activity_logs(username,action)
    VALUES('{$_SESSION['username']}','Added course: $course')");
}

/* =========================
   LOAD COURSE FOR EDIT
========================= */
$edit_mode = false;
$edit_data = null;

if(isset($_GET['edit'])){
    $edit_mode = true;
    $id = $_GET['edit'];

    $result = mysqli_query($conn,"SELECT * FROM courses WHERE id=$id");
    $edit_data = mysqli_fetch_assoc($result);
}

/* =========================
   UPDATE COURSE
========================= */
if(isset($_POST['update'])){
    $id = $_POST['id'];
    $course = $_POST['course_name'];
    $desc = $_POST['description'];

    mysqli_query($conn,"UPDATE courses SET 
    course_name='$course',
    description='$desc'
    WHERE id=$id");

    mysqli_query($conn,"INSERT INTO activity_logs(username,action)
    VALUES('{$_SESSION['username']}','Updated course ID: $id')");
}

/* =========================
   DELETE COURSE
========================= */
if(isset($_GET['delete'])){
    $id = $_GET['delete'];

    mysqli_query($conn,"DELETE FROM courses WHERE id=$id");

    mysqli_query($conn,"INSERT INTO activity_logs(username,action)
    VALUES('{$_SESSION['username']}','Deleted course ID: $id')");
}
?>

<h2>Courses</h2>

<!-- =========================
     COURSE FORM
========================= -->
<form method="POST">

    <?php if($edit_mode){ ?>
        <input type="hidden" name="id" value="<?php echo $edit_data['id']; ?>">
    <?php } ?>

    Course Name:
    <input type="text" name="course_name"
    value="<?php echo $edit_mode ? $edit_data['course_name'] : ''; ?>" required>
    <br><br>

    Description:
    <input type="text" name="description"
    value="<?php echo $edit_mode ? $edit_data['description'] : ''; ?>">
    <br><br>

    <?php if($edit_mode){ ?>
        <button name="update">Update Course</button>
    <?php } else { ?>
        <button name="add">Add Course</button>
    <?php } ?>

</form>

<hr>

<!-- =========================
     COURSE LIST
========================= -->
<?php
$result = mysqli_query($conn,"SELECT * FROM courses");

while($row = mysqli_fetch_assoc($result)){
    echo "<p>
    <b>{$row['course_name']}</b> - {$row['description']}
    <a href='courses.php?edit={$row['id']}'>Edit</a> |
    <a href='courses.php?delete={$row['id']}'>Delete</a>
    </p>";
}
?>