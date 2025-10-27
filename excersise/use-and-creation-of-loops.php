<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php

   /* $test = 5;
   for ($i = 0; $i <= 10; $i++) {
        echo "This is iteration number " . $i ."<br>";
    }*/
    
    /*$test = 10;
    do {
        echo $test;
        $test++;
    }while ($test < 10)*/

    $fruits = array("Apple" =>"Red", "Banana" =>"yellow", "Orange");

    foreach($fruits as $fruit =>$color){
        echo "This is a " . $fruit .",that has a color of " .$color.   "<br>";
    }

    ?>
</body>
</html>
