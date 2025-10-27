

<?php
require_once 'c:\xampp\htdocs\Practice\includes\config_session.inc.php';
require_once 'c:\xampp\htdocs\Practice\includes\signup_view.inc.php';
?>
 

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>
<body>
  <h3>Login</h3>
  <form action="includes/login.inc.php" method="post">
    <input type="text" name="username" placeholder="username">
    <input type="password" name="pwd" placeholder="password">
    <button>Login</button>
  </form>
  
  <h3>Signup</h3>
  <form action="includes/signup.inc.php" method="post">
    <?php
    signup_inputs();
    ?>
    <button>Signup</button>
  </form>
<?php
  check_signup_errors();
  ?>

  <h3>logout</h3>
  <form action="includes/logout.inc.php" method="post";>
    <button>logout</button>
</body>
</html>
