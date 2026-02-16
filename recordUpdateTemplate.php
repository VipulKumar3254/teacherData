<?php
include "./config.php";
$query= "select * from teachers where teacherId=".$_GET["teacherId"];
$result = $db->query($query);
$row1= $result->fetch_assoc();
 $dob= new DateTime($row1["dob"]);
 $row1["dob"]= $dob->format("m-d-Y");



?>


<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Teachers Database </title>
    <!-- cdn link for select tag  -->
    <link href="https://unpkg.com/multiple-select@1.6.0/dist/multiple-select.min.css" rel="stylesheet">
<script defer src="https://cdn.jsdelivr.net/npm/jquery/dist/jquery.min.js"></script>
<script defer src="https://unpkg.com/multiple-select@1.6.0/dist/multiple-select.min.js"></script>

    <!-- cdn link of bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <!-- cdn link of jquery calender -->
      <link rel="stylesheet" href="//code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
  <link rel="stylesheet" href="/resources/demos/style.css">
  <script  src="https://code.jquery.com/jquery-3.6.0.js"></script>
  <script defer src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>
  <script>
    // script to initialize data picker jquery plugin
  $( function() {
    $( "#datepicker" ).datepicker(
        {
  dateFormat: "dd-mm-yy"
}
    );
    $( "#format" ).on( "change", function() {
      $( "#datepicker" ).datepicker( "option", "date-format", $( this ).val() );
    });
  } );
  </script>
  <style>
    .ms-choice>span.placeholder {
    color: transparent;
    }

    button.ms-choice{
      border:none;
    }
    
 
    button a {
        color:black;
        text-decoration:none;
    }
  </style>

  </head>
  <body>
        
<div class=" d-flex justify-content-end container "> 

        <button type="button" class="  mt-2 right btn btn-primary"> <a href="http://localhost/teacherData/" >Create Record</a></button>
        <button type="button" class="  mt-2 right ms-1 btn btn-primary"> <a href="http://localhost/teacherData/allrecords.php" >All Records</a></button>
</div>
    <?php
    include "./config.php";
  
    ?>
    
  <?php


  ?>
    <div class="container  d-flex flex-column align-items-center justify-content-center">
        <div>
            <h1 class="text-center mb-5">Teachers Database</h1>
        </div>
        <form method="POST" action="http://localhost:80/teacherData/recordUpdate.php"  class="w-50"  enctype="multipart/form-data">
          <input type="hidden" name="teacherId" value=<?= $row1["teacherId"] ?>>

            <div class="mb-3">
    <label for="" class="form-label">Name</label>
    <input type="name" value=<?= $row1["name"] ?> required name="name" class="form-control" id="name">
  </div>
  
  <div class="mb-3">
  <label for="datapicker" class="form-label">Date of Birth</label>
      <input type="text" value=<?= $row1["dob"] ?>  required name="dob" class="form-control" id="datepicker" size="30">
  </div>
 
  <div class="mb-3">
  <label for="age" class="form-label">Age</label>
      <input type="text" value=<?= $row1["age"] ?> readonly  required name="age" class="form-control" id="age">
      <p id="ageWarning" ></p>

  </div>
  <div class="mb-3">
    <label for="qualification">Qualification</label>
    <select class="form-control  " value=<?= $row1["qualification"] ?> multiple="true" required class="qualification" name="qualification[]" id="qualification">
 
  <?php
    $qualifications =$db->query("select * from qualifications");
     if ($qualifications->num_rows > 0) 
    {
        // OUTPUT DATA OF EACH ROW
        while($row = $qualifications->fetch_assoc())
        {
          echo  " <option value=".$row["qualifications"].">".$row["qualifications"]."</option>";
        }
    } 
    else {
        echo "try refreshing the page";
    }

  ?>

</select>

  </div>

  <div class="mb-3">
    <label for="profile" class="form-label" >Profile Photo</label>
    <input    type="file" name="profilePhoto" class="form-control">
  </div>

  <div class="mb-3">
    <label for="mobile"  class="form-label">Mobile</label>
    <input type="text" value=<?= $row1["mobile"] ?> onkeyup="validating(this)" required  id="phone"  class="form-control" name="mobile" >
    <p id="result" class="mt-2"></p>
  </div>
 
<label for="gender"   class="form-label">Gender</label>
<div class="mt-2">

<div class="form-check form-check-inline mb-3">
  <input name="gender"  required class="form-check-input" type="radio" id="inlineCheckbox1" value="male">
  <label class="form-check-label" for="inlineCheckbox1">Male</label>
</div>
<div class="form-check form-check-inline">
  <input name="gender" required class="form-check-input" type="radio" id="inlineCheckbox2" value="female">
  <label class="form-check-label" for="inlineCheckbox2">Female</label>
</div>
<div class="form-check form-check-inline">
  <input name="gender" required class="form-check-input" type="radio" id="inlineCheckbox3" value="others" >
  <label class="form-check-label" for="inlineCheckbox3">Others</label>
</div>
</div>

<div class="form-check mb-3">
  <input class="form-check-input" name="active" type="checkbox" value="active" id="flexCheckDefault">
  <label class="form-check-label" for="flexCheckDefault">
    Active Teacher
  </label>
</div>

<div class=" d-flex justify-content-center">

    <input  type="submit"  id="submit" class="btn btn-primary mb-5" value="submit">
</div>

        </form>
    </div>
    <!-- bootstrap link of js -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    <!-- external js link -->
  <script src="./script.js" defer></script>
  <!-- script to initialize multiselect jquery plugin -->
 <script>
   $(function() {
     $('#qualification').multipleSelect()
   })
</script>
  </body>
</html>