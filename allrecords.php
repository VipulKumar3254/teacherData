<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
   <!-- cdn link for select tag  -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/habibmhamadi/multi-select-tag/dist/css/multi-select-tag.css">
    <!-- cdn link of bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <!-- cdn link of jquery calender -->
      <link rel="stylesheet" href="//code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
  <link rel="stylesheet" href="/resources/demos/style.css">
  <script src="https://code.jquery.com/jquery-3.6.0.js"></script>
  <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.css" />
    <link rel="stylesheet" href="//code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
  
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.js"></script>

<script src="https://code.jquery.com/jquery-3.6.0.js"></script>
  <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>

  <style>
 
    button a {
        color:black;
        text-decoration:none;
    }
  </style>
  
</head>
<body>
    
<div class=" d-flex justify-content-end container "> 

        <button type="button" class="  mt-2 right btn btn-primary"> <a href="http://localhost/teacherData/" >Create Record</a></button>
</div>
<script>
    $(document).ready( function () {
    $('#table').DataTable(
        {
             "order": [[ 2, 'desc' ],]
        }
    );
} );
</script>

<?php
include "./config.php";
$result = $db->query("select * from teachers");


?>

<div class="container mt-3">
    

    <table id="table" class="display">
        <thead>
            <tr>
                <th>name</th>
                <th>DOB</th>
                <th>Age</th>
                <th>Qualification</th>
                <th>Mobile</th>
                <th>Gender</th>
                <th>Status</th>
                <th>Edit</th>
                <th>Delete</th>
            </tr>
        </thead>
        <tbody >
            <?php
$result = $db->query("select * from teachers");

                if($result->num_rows>0)
                {
                    while($row=$result->fetch_assoc())
                    {
                        $dob= new DateTime($row["dob"]);
                        $row["dob"]= $dob->format("m-d-Y");
                            echo "<tr  key=\"$row[teacherId]\"  onclick='clicker()'>";
                            echo "<td contenteditable=\"true\"  id=\"name\">".$row["name"]."</td>";
                            echo "<td  contenteditable=\"false\" id=\"dob\">".$row["dob"]."</td>";
                            echo "<td id=\"age\">".$row["age"]."</td>";
                            echo "<td id=\"qualification\">".$row["qualification"]."</td>";
                            echo "<td id=\"mobile\">".$row["mobile"]."</td>";
                            echo "<td id=\"gender\">".$row["gender"]."</td>";
                            echo "<td id=\"active \">".$row["active"]."</td>";
                            echo "<td id=\"skip\"> <a class=\" btn btn-secondary\" href=\"http://localhost/teacherData/recordUpdateTemplate.php?teacherId=".$row["teacherId"]."\">Edit</a> </td>";
                            echo "<td id=\"skip\" onclick=\"remove(event,this)\" ><button class=\" btn btn-secondary\" >Delete </button></td>";
                            
                            
                            echo "</tr/>";


                    }

                }
                else{
                    echo " <td?> no data to show </td>";
                }
            ?>
           
        </tbody>
    </table>
    
</div>
<script defer src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.js"></script>
<script>
    function clicker(){
        // console.log("clicker");
    }
</script>

<script defer src="./actionScripts.js"></script>
</body>
</html>