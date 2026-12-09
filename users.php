<?php
session_start();
$adminPassword = getenv('ADMIN_PASS') ?: '1234';

if (isset($_GET['admim_logout'])) {
    unset($_SESSION['is_admin']);
    header("Location: users.php");
    exit();
}
  $loginError = "" ;

if($_SERVER['REQUEST_METHOD'] === 'POST'  && isset($_POST['admin_pass'])){
  if($_POST['admin_pass'] === $adminPassword) {
   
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

    $stmt = $pdo->query("SELECT id, username1, email1, password1 FROM users1 ORDER BY id DESC");
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Σφάλμα βάσης δεδομένων: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <title>Λίστα Χρηστών</title>
    <style>
        table { border-collapse: collapse; width: 60%; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background-color: #f4f4f4; }
    </style>
</head>
<body>
     <h2>Εγγεγραμμένοι Χρήστες</h2>
<p><a href="users.php?admin_logout=1"> έξοδος </a></p>
    <?php if (count($users) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Όνομα Χρήστη</th>
                    <th>Email</th>
                    <th>Password</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?= htmlspecialchars($user['id']) ?></td>
                        <td><?= htmlspecialchars($user['username1']) ?></td>
                        <td><?= htmlspecialchars($user['email1']) ?></td>
                        <td><?= htmlspecialchars($user['password1']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Δεν υπάρχουν ακόμη εγγραφές στη βάση.</p>
    <?php endif; ?>
</body>
</html>
