<?php
session_start();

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
} catch (PDOException $e) {
    die("Σφάλμα σύνδεσης στη βάση: " . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email1 = trim($_POST['email1'] ?? '');
    $password1 = $_POST['password1'] ?? '';

    if (empty($email1) || empty($password1)) {
        die("Παρακαλώ συμπληρώστε email και κωδικό.");
    }

    // Αναζήτηση χρήστη στη βάση
    $stmt = $pdo->prepare("SELECT id, username1, email1, password1 FROM users1 WHERE email1 = :email");
    $stmt->execute([':email' => $email1]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // Απλή σύγκριση κωδικού με κρυπτογράφηση
    if ($user && password_verify($password1, $user['password1']) ) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username1'];
        $_SESSION['email'] = $user['email1'];


        header("Location: dashboard.php");
        exit();
    } else {
        die("Λάθος email ή κωδικός πρόσβασης.");
    }
}
?>
