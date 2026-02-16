<?php


include "./config.php";
$stmt = $db->prepare("delete from teachers where teacherId=?");
$stmt->bind_param("i",$_POST["key"]);
$result = $stmt->execute();
$resp = array('success'=>$result);
$resp= json_encode($resp);
header('Content-type: application/json');
echo $resp;








?>