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
} catch (PDOException $e) {
    die("Σφάλμα σύνδεσης στη βάση: " . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action          = $_POST['action'] ?? '';
    $email1          = trim($_POST['email1'] ?? '');
    $currentPassword = $_POST['current_password'] ?? '';

    if (empty($email1) || empty($currentPassword)) {
        die("Παρακαλώ συμπληρώστε email και τρέχοντα κωδικό.");
    }

    // 1. Βρίσκουμε τον χρήστη στη βάση με βάση το email1
    $stmt = $pdo->prepare("SELECT id, password1 FROM users1 WHERE email1 = :email");
    $stmt->execute([':email' => $email1]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // 2. Ελέγχουμε αν υπάρχει ο χρήστης και αν ταιριάζει ο κωδικός (hash)
    if (!$user || !password_verify($currentPassword, $user['password1'])) {
        die("Λάθος email ή κωδικός πρόσβασης.");
    }

    // =========================================================================
    // ΠΕΡΙΠΤΩΣΗ Α: ΤΡΟΠΟΠΟΙΗΣΗ (UPDATE)
    // =========================================================================
    if ($action === 'update') {
        $newUsername = trim($_POST['new_username'] ?? '');
        $newPassword = $_POST['new_password'] ?? '';

        if (empty($newUsername)) {
            die("Το νέο όνομα χρήστη δεν μπορεί να είναι κενό.");
        }

        if (!empty($newPassword)) {
            // Αν έβαλε ΚΑΙ νέο κωδικό, ενημερώνουμε username1 και password1
            $hashedNewPassword = password_hash($newPassword, PASSWORD_DEFAULT);
            $updateStmt = $pdo->prepare("UPDATE users1 SET username1 = :username, password1 = :password WHERE id = :id");
            $updateStmt->execute([
                ':username' => $newUsername,
                ':password' => $hashedNewPassword,
                ':id'       => $user['id']
            ]);
        } else {
            // Αν άφησε κενό τον νέο κωδικό, ενημερώνουμε μόνο το username1
            $updateStmt = $pdo->prepare("UPDATE users1 SET username1 = :username WHERE id = :id");
            $updateStmt->execute([
                ':username' => $newUsername,
                ':id'       => $user['id']
            ]);
        }

        header("Location: index.html?account=updated");
        exit();
    }

    // =========================================================================
    // ΠΕΡΙΠΤΩΣΗ Β: ΔΙΑΓΡΑΦΗ (DELETE)
    // =========================================================================
    if ($action === 'delete') {
        $deleteStmt = $pdo->prepare("DELETE FROM users1 WHERE id = :id");
        $deleteStmt->execute([':id' => $user['id']]);

        header("Location: index.html?account=deleted");
        exit();
    }
}
?>
