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

  
  









