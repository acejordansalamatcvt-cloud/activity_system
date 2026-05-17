<?php
session_start();
include "config.php";

if(!isset($_SESSION['username'])){
    header("Location: login.php");
}

$search = "";

if(isset($_GET['search'])){
    $search = $_GET['search'];
}
?>

<h2>Search Records</h2>

<form method="GET">
    <input type="text" name="search" placeholder="Search courses or classes" value="<?php echo $search; ?>">
    <button type="submit">Search</button>
</form>

<hr>

<h3>Courses Results</h3>

<?php
$courses = mysqli_query($conn,"
SELECT * FROM courses 
WHERE course_name LIKE '%$search%'
");

while($row = mysqli_fetch_assoc($courses)){
    echo "<p>{$row['course_name']} - {$row['description']}</p>";
}
?>

<hr>

<h3>Classes Results</h3>

<?php
$classes = mysqli_query($conn,"
SELECT classes.*, courses.course_name 
FROM classes 
JOIN courses ON classes.course_id = courses.id
WHERE class_name LIKE '%$search%'
");

while($row = mysqli_fetch_assoc($classes)){
    echo "<p>{$row['class_name']} ({$row['course_name']}) - {$row['start_time']}</p>";
}
?>