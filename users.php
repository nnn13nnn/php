<?php
session_start();
$adminPassword = getenv('ADMIN_PASS') ?: '1234';

if (isset($_GET['admim_logout'])) {
    unset($_SESSION['is_admin']);
    header("Location: users.php");
    exit();
}
  $loginError = "" ;

if(_SERVER['REQUEST_METHOD'] === 'POST'  && isset($_POST['admin_pass'])){
  if(_SESSION['admin_pass'] === $adminPassword) {
   
    $_SESSION['is_admin']= true ; 
   }
     else {
  $loginError = "Λάθος κωδικός " ;
}
}

if(!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true):
  ?>


<!DOCTYPE html>
<head> Πρόσβαση διαχειριστή 
</head>

<body>
<h2> Περιοχή Διαχειριστή</h2>
    <p> Εισάγετε τον κωδικό διαχειριστή  για να δείτε τους χρήστες</p>
    <?php if ($loginError): ?>
      <p><?= htmlspecialchars($loginError) ?></p>
    <?php endif; ?>
    <form method="POST" action="users.php">
        <input type="password" name ="admin_pass" placeholder="Κωδικός" required>
        <button type="submit"> Είσοδος  </button>
    </form>

    
</body>
</html>
  



<?php 
    exit();
endif;

?>





