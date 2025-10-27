<?php 

if(isset($_POST['distance'])){
   $distance = $_POST['distance'];
    $time = $_POST['time'];

    $speed = $distance/ $time;

    echo "The speed is: $speed";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Speed Calculator</title>
</head>
<body>
    <h1>Speed Caculator</h1>
    <form action="" method="post">
        <div>
            <label>Enter Distance</label>
            <input type="number" name="distance" min="1"/>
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