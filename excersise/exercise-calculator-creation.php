<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
<form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="post">
<input type="number" name="num01" placeholder="number one" required>
<select name="operator">
<option value="add">+</option>
<option value="sabtruct">-</option>
<option value="multiply">*</option>
<option value="divide">/</option>
<input type="number" name="num02" placeholder="number two" required>
<button>calculate</button>
</form>

<?php

if ($_SERVER["REQUEST_METHOD"] =="get"){
    //Grab data from input
    $num01 = filter_input(INPUT_POST, "num01", FILTER_SANITIZE_NUMBER_FLOAT);
    $num02 = filter_input(INPUT_POST, "num02", FILTER_SANITIZE_NUMBER_FLOAT);
    $operator= htmlspecialchars($_POST["operator"]);

    //Errors handlers
    $errors = false;

    if (empty($num01) || empty($num02) || empty($operator)){
        echo "<p class ='calc-error'>fill in all fields!</p>";
    }
    if (!is_numeric($num01) || !is_numeric($num02)){ echo "<p class ='calc-error'>only write numbers!</p>";
        $errors = true;
    }
    //calculate the numbers if no errors
    if(!$errors){
        $value = 0;
        switch ($operator) {
            case"add":
                $value = $num01 + $num02;
                case"sabruct":
                    $value = $num01 - $num02;
                    case"multiply":
                        $value = $num01 * $num02;
                        case"divide":
                            $value = $num01 / $num02;
                break;
                default:
                echo "<p class ='calc-error'>something went HORRIBLY wrong!</p>";

        }
        echo "<p class ='calc-result'>Result = " .
        $value ."</P>";
    }
}
?>

   
</body>
</html>