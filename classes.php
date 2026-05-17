<?php
session_start();
include "config.php";

if(!isset($_SESSION['username'])){
    header("Location: login.php");
}

/* =========================
   ADD CLASS
========================= */
if(isset($_POST['add'])){
    $course_id = $_POST['course_id'];
    $class_name = $_POST['class_name'];
    $start_time = $_POST['start_time'];

    mysqli_query($conn,"INSERT INTO classes(course_id,class_name,start_time)
    VALUES('$course_id','$class_name','$start_time')");

    mysqli_query($conn,"INSERT INTO activity_logs(username,action)
    VALUES('{$_SESSION['username']}','Added class: $class_name')");
}

/* =========================
   LOAD CLASS FOR EDIT
========================= */
$edit_mode = false;
$edit_data = null;

if(isset($_GET['edit'])){
    $edit_mode = true;
    $id = $_GET['edit'];

    $result = mysqli_query($conn,"SELECT * FROM classes WHERE id=$id");
    $edit_data = mysqli_fetch_assoc($result);
}

/* =========================
   UPDATE CLASS
========================= */
if(isset($_POST['update'])){
    $id = $_POST['id'];
    $course_id = $_POST['course_id'];
    $class_name = $_POST['class_name'];
    $start_time = $_POST['start_time'];

    mysqli_query($conn,"UPDATE classes SET 
    course_id='$course_id',
    class_name='$class_name',
    start_time='$start_time'
    WHERE id=$id");

    mysqli_query($conn,"INSERT INTO activity_logs(username,action)
    VALUES('{$_SESSION['username']}','Updated class ID: $id')");
}

/* =========================
   DELETE CLASS
========================= */
if(isset($_GET['delete'])){
    $id = $_GET['delete'];

    mysqli_query($conn,"DELETE FROM classes WHERE id=$id");

    mysqli_query($conn,"INSERT INTO activity_logs(username,action)
    VALUES('{$_SESSION['username']}','Deleted class ID: $id')");
}
?>

<h2>Classes (Child Entity)</h2>

<!-- =========================
     CLASS FORM
========================= -->
<form method="POST">

    <?php if($edit_mode){ ?>
        <input type="hidden" name="id" value="<?php echo $edit_data['id']; ?>">
    <?php } ?>

    Course:
    <select name="course_id" required>
        <option value="">Select Course</option>

        <?php
        $courses = mysqli_query($conn,"SELECT * FROM courses");
        while($c = mysqli_fetch_assoc($courses)){
            $selected = ($edit_mode && $edit_data['course_id'] == $c['id']) ? "selected" : "";
            echo "<option value='{$c['id']}' $selected>{$c['course_name']}</option>";
        }
        ?>
    </select>

    <br><br>

    Class Name:
    <input type="text" name="class_name"
    value="<?php echo $edit_mode ? $edit_data['class_name'] : ''; ?>" required>

    <br><br>

    Start Time:
    <input type="text" name="start_time"
    value="<?php echo $edit_mode ? $edit_data['start_time'] : ''; ?>">

    <br><br>

    <?php if($edit_mode){ ?>
        <button name="update">Update Class</button>
    <?php } else { ?>
        <button name="add">Add Class</button>
    <?php } ?>

</form>

<hr>

<!-- =========================
     CLASS LIST
========================= -->
<?php
$result = mysqli_query($conn,"
SELECT classes.*, courses.course_name 
FROM classes 
JOIN courses ON classes.course_id = courses.id
");

while($row = mysqli_fetch_assoc($result)){
    echo "<p>
    <b>{$row['class_name']}</b> ({$row['course_name']}) - {$row['start_time']}
    <a href='classes.php?edit={$row['id']}'>Edit</a> |
    <a href='classes.php?delete={$row['id']}'>Delete</a>
    </p>";
}
?>