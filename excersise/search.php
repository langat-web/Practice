<?php

if ($_SERVER["REQUEST_METHOD"] == "POST"){
    $usersearch = $_POST["usersearch"];
    
    try{
        require_once "includes/dbh.inc.php";
      
        $query = " SELECT *FROM comments WHERE username = :usersearch;";
        
        $stmt = $pdo->prepare($query);
     
        $stmt->bindparam(":usersearch",$usersearch);

     
        $stmt->execute();

        $research = $stmt->fetchAll(PDO::FETCH_ASSOC);
     
        $pdo = null;
        $stmt = null;
    }catch (PDOException $e) {
        die ("query failed: " . $e->getmassage());
    
    
    }
}
else {
    header ("Location: ../index.php");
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
<selected>
    <h3>search results:</h3>

    <?php

    if(empty($results)){
        echo "<div>";
        echo "<p>There was no results!</p>";
        echo "</div>";
    }
else {
    foreach($results as $row ){
        echo "<div>";
        echo "<h4>" . htmlspecialchars($rows["username"]). "</h4>";
        echo "<p>" . htmlspecialchars($rows["comment_text"]). "</p>";
        echo "<p>" . htmlspecialchars($rows["created_at"]). "</p>";
        echo "</div>";
    }
    
}


    ?>
    <selected/>

</body>
</html>