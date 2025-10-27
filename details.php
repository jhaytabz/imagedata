<?php
if(isset($_SESSION)){
    session_start();
}
include_once("db.php");
$conn = connection();

$sql = "SELECT * FROM repairs";
$result = mysqli_query($conn, $sql);

 $ext = pathinfo($row['file_name'], PATHINFO_EXTENSION);


 do {
 if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png', 'gif'])) {
    echo "<img src='{$row['file_path']}' width='150'><br>";
    } else {
    echo "<a href='{$row['file_path']}' target='_blank'>Download File</a><br>";
    }
 }while($row  = mysqli_fetch_assoc($result));
   




?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
 
    <table> 
        <thead>
           <tr>
               <th>firstname</th>
               <th>lastname</th>
               <th>problem</th>
               <th>brand</th>
               <th>model</th>
               <th>image</th>
           </tr>
        </thead>
        <tbody>
              <tr>
                
              </tr>
        </tbody>
    </table>
</body>
</html>