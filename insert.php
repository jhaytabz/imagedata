<?php
if(!isset($_SESSION)){
    session_start();
}
include_once("db.php");
$conn = connection();


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
      Adding Client Data<br><br>
       <form action="insert.php" method="post" enctype="multipart/form-data">
             firstname:
             <input type="text" name="firstname" id="" required><br><br>
             lastname:
             <input type="text" name="lastname" id="" required><br><br>
             Problem:
              <input type="text" name="problem" id="" required><br><br>
                  Brand:
              <input type="text" name="brand" id="" required><br><br>
             Model:
              <input type="text" name="model" id="" required><br><br>
            
             Image File:
              <input type="file" name="file" id="" required><br><br>
         
              <input type="submit" name="submit" value="Submit">
       </form>
       <a href="viewfiles.php">view all clients</a>
    
</body>
</html>

<?php

  if($_SERVER['REQUEST_METHOD'] == "POST"){

    if(isset($_POST['submit'])){
       $firstname = $_POST['firstname'];
       $lastname = $_POST['lastname'];
       $problem = $_POST['problem'];
       $brand = $_POST['brand'];
       $model = $_POST['model'];
       
    
       // file image
    
       $targetdir = "uploads/";
       $filename = basename($_FILES["file"]['name']);
       $targetfilepath = $targetdir . $filename;
       $filetype = pathinfo($targetfilepath, PATHINFO_EXTENSION);

       $allowtypes = array('jpg','png','jpeg','gif');

       if(in_array($filetype, $allowtypes)){
        if(move_uploaded_file($_FILES["file"]["tmp_name"], $targetfilepath)){
     //  inserting to database;
      $sql = "INSERT INTO repairs (firstname, lastname , problem, brand,
          model, file_name, file_path)
          VALUES(' $firstname','$lastname','$problem','$brand',
          '$model','$filename','$targetfilepath')";
         if(mysqli_query($conn, $sql)){
            echo "<p>File Uploaded sucessfully</p>";
         }else{
            echo "Database error" . mysqli_error($conn);
         }

        }else {
            echo "<p> Sorry, theres an error uploading your file </p>";
        }

       }else {
           echo "<p>Only JPG, JPEG, PNG, GIF allowed types </p>";
       }
       
    }


  }



?>