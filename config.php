<?php
$db = new mysqli("localhost","root","","teacherData");
if($db)
{
}
else{
    throw new Exception("cannot connect to database try checking you connection with database");
}

?>