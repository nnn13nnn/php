<?php
session_start();

if(!isset($_SESSION['user_id'])){
  header("Location : login.html");
  exit();
}


$databaseUrl = getenv('DATABASE_URL');
if (!$databaseUrl) {
    die("Δεν βρέθηκε το DATABASE_URL.");
}

$db = parse_url($databaseUrl);
$dsn = "pgsql:host=" . $db['host'] . ";port=" . ($db['port'] ?? 5432) . ";dbname=" . ltrim($db['path'], '/') . ";";

try {
    $pdo = new PDO($dsn, $db['user'], $db['pass'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
    $stmt = $pdo->prepare("SELECT id, username1, email1, created_at FROM  users1 WHERE id= :id");
    $stmt-> execute([':id'=>$_SESSION['user_id']]);
    $currentUser = $stmt->fetch(PDO::FETCH_ASSOC);

   if(!$currentUser) {
     session_destroy();
     header("Location: login.html");
     exit();
        
     }
  

  
} catch (PDOException $e) {
    die("Σφάλμα σύνδεσης στη βάση: " . $e->getMessage());
}

?>

<!DOCTYPE html>
<html>
<head>
  <title> My personal page</title>
</head>

<body>
<div>
<h2> Καλώς ήρθες <?= htmlspecialchars($currentUser['username1']) ?></h2>
<p> ID Λογαριασμού <?= htmlspecialchars($currentUser['id']) ?> </p>
  <p> Email <?= htmlspecialchars($currentUser['email1']) ?> </p>
    <p> Μέλος από <?= htmlspecialchars($currentUser['created_at']) ?> </p>

<a href="logout.php"> Αποσύνδεση </a>
</div>

  
</body>

  
</html>



