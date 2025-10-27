<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    //string operators

    $a = "Hello";
    $b = "world!";
    $c = $a . " " . $b;
    echo $c;
    ?>
</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<br>
<body>
    <?php 
    // Arithmetic operator
     
    echo 1 + 2
    ?>
</body>
</html>
<br>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
     // assignment operators

     $a = 2;
     $a *= 4;
     echo $a;

    ?>

    
</body>
</html>
<br>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php
     // comparisson operators

     $a = 2;
     $b = 2;

     if ($a == $b){
        echo "This statement is true!";
     }
    

    ?>
</body>
</html>
<br>
<?php
     // logical operators

     $a = 4;
     $b = 4;

     $c = 2;
     $d = 6;
     

     if ($a == $b || $c == $d && $a == $c){
        echo "This statement is true!";
     }
     ?>
     <?php
     // incrimenting/dicrimenting operators

     $a =1;
     echo $a++;
     ?>