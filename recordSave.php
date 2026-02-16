<?php
include("./config.php");

// if(!isset($_POST["submit"]))
// {
    
//         // header("Location:http://localhost:80/teacherData");
//         // header("Location:http://localhost:80/teacherData");
//         print_r($_POST);
//         die();
//     }
$name = $_POST["name"];
$age = $_POST["age"];
$dob = $_POST["dob"];
$qualification = $_POST["qualification"];
$phone = $_POST["phone"];
$gender = $_POST["gender"];
if($_POST["active"])
$active = $_POST["active"];
else{
    $active="inactive";
}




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


//coversion of date to specific format 

$date = new DateTime($dob);
$dob= $date->format("Y-m-d"); 
echo $dob;
$qualification= implode(",",$qualification);


//  sending data to backend 
// $sql = "insert into teachers (name,age,dob,qualification,mobile,active,gender,profilePhoto) values (?,?,? ,? ,? ,?,? ,? )";
$sql = "insert into teachers (name,age,dob,qualification,mobile,active,gender) values (?,?,? ,? ,? ,?,?  )";
$stmt= $db->prepare($sql);
$stmt->bind_param("sisssss",$name,$age,$dob,$qualification,$phone,$active,$gender);
if($stmt->execute())
{
    echo '<script language="javascript">';
echo 'alert("record has been saved on database")';
echo '</script>';
    echo '<script language="javascript">';

echo 'window.location.replace("http://localhost:80/teacherData")';
echo '</script>';
}
else{
     echo '<script language="javascript">';
echo 'alert("something went wrong")';
echo '</script>';
  echo '<script language="javascript">';
echo 'window.location.replace("http://localhost:80/teacherData")';
echo '</script>';
}







?>

 