<?php
include "./config.php";
$teacherId=  intval($_POST["teacherId"]);
$name=$_POST["name"];
$age=intval($_POST["age"]);
$dob=$_POST["dob"];
$qualification=$_POST["qualification"];
$mobile=$_POST["mobile"];
$gender=$_POST["gender"];
if(isset($_POST["active"]))
$active=$_POST["active"];
else{
    $active="inactive";
}
 

// code to upload profile photo of teacher


// code to upload data 

$uploads_dir = '/uploads';
// move_uploaded_file($_FILES["profilePhoto"]["tmp_name"],$uploads_dir."/".$_FILES["profilePhoto"]["name"]);
// as of now we need to make a directory "uploads"
 $pathParts = pathinfo($_FILES["profilePhoto"]["name"]);
 $extension = $pathParts["extension"];
  move_uploaded_file($_FILES['profilePhoto']['tmp_name'], 'uploads/' .$name.".".$extension);
// $img_data = file_get_contents($_FILES["profilePhoto"]["name"]);
// $base64_code = base64_encode($img_data);


// if you want to save img in database you can ask.



$date = new DateTime($dob);
$dob= $date->format("y-m-d");


// $date = strtotime($dob);
// $date=date("d/m/Y",$date);


$qualification= implode(",",$qualification);
$stmt= $db->prepare("update teachers set name=?,age=? , dob=?, qualification=?, mobile=?,gender=?, active=? where teacherId=?");
$stmt->bind_param("sisssssi",$name,$age,$dob,$qualification,$mobile,$gender,$active,$teacherId);
$result = $stmt->execute();

header("Location:http://localhost:80/teacherData/allrecords.php");

?>