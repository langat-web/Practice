<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
<p>This is a <?php echo "awesome"; ?> paragraph!</P>
<?php echo "this is also a paragraph!"; ?>

</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
     $name = "Emmanuel kipkirui";
     echo $name;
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
<body>
    <?php
    //Scalar types(contains one value)
    $string = "Emmanuel";
    $intager = 12345;
    $float = 2.4567;
    $boolean = true;

    //array types
    $names = ["Daniel,bella,frida,"];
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
<body>
    <?php
$name = "Emmanuel kipkirui";
$test = $name;
    ?>
    <p> Hi! my name is <?php echo $test; ?>,and i am learning php!</p>
</body>
</html>