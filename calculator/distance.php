<?php
if(!isset($_POST['speed'])){
    $speed = $_POST['speed'];
    $time = $_POST['time'];

    $distance = $speed*$time;

    echo "Distance is:$distance meters";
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
    <h1>Distance calculator</h1>
    <form action=""   method ="post">
<div> 
    <label>Enter Speed</label> 
    <input type = "number" name =speed min ="1">
    </div>
        <br>
        <div>
            <label>Enter Time</label>
            <input type="number" name="time" min="1"/>
        </div>
        <br>
        <br>

        <button type="submit" name="submit">Calculate</button>
    </form>


</body>
</html>