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

    // Διόρθωση: FROM users1 αντί για FROM users
    $stmt = $pdo->query("SELECT id, username1, email1, created_at FROM users1 ORDER BY id DESC");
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

    <?php if (count($users) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Όνομα Χρήστη</th>
                    <th>Email</th>
                    <th>Ημερομηνία Εγγραφής</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?= htmlspecialchars($user['id']) ?></td>
                        <td><?= htmlspecialchars($user['username1']) ?></td>
                        <td><?= htmlspecialchars($user['email1']) ?></td>
                        <td><?= htmlspecialchars($user['created_at']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Δεν υπάρχουν ακόμη εγγραφές στη βάση.</p>
    <?php endif; ?>
</body>
</html>
