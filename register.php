<?php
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

    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id SERIAL PRIMARY KEY,
        username1 VARCHAR(100) NOT NULL,
        email1 VARCHAR(150) UNIQUE NOT NULL,
        password1 VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

   

} catch (PDOException $e) {
    die("Σφάλμα σύνδεσης στη βάση: " . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username1 = trim($_POST['username1'] ?? '');
    $email1 = trim($_POST['email1'] ?? '');
    $Password1 = $_POST['password1'] ?? '';

    if (empty($username1) || empty($email1) || empty($Password1)) {
        die("Παρακαλώ συμπληρώστε όλα τα πεδία.");
    }

   

        // Αυτόματη μεταφορά (redirect) στη σελίδα του newsletter
        header("Location: index.html?signup=success");
        exit();

    } catch (PDOException $e) {
        if ($e->getCode() == '23505') { 
            echo "Αυτό το email υπάρχει ήδη! <a href='index.html'>Δοκίμασε ξανά</a>";
        } else {
            echo "Σφάλμα: " . $e->getMessage();
        }
    }
}
?>
