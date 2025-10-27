<?php
if(isset($_POST['distance'])){
    $distance = $_POST['distance'];
     $speed = $_POST['speed'];
 
     $time = $distance/ $speed;
 
     echo "Time is: $time hrs";
 }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>time calculator</h1>
    <form action="" method ="post">
        <div> 
            <label>Enter Distance</label>
            <input type ="number" name ="distance" min = "1" />

        </div>
        <br>
        <div>
            <label>Enter Speed</lebel>
            <input type ="number" name ="speed" min="1"/>

        </div>
        <br>
        <br>
      
        <button type ="submit" name="submit">calculate</button>
</form>
</body>
</html>