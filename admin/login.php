<?php
session_start();

$adminPasswordHash = '$2y$10$lj6SzTxjOkjFsaA7.0BQMeXVm03nD93ZrACQaq37/2r/h.hdljRni';

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if (!empty($_SESSION['admin_logged'])) {
    header('Location: messages.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    $password = $_POST['password'] ?? '';

    if (!hash_equals($_SESSION['csrf_token'], $token)) {
        $error = "Session invalide. Veuillez réessayer.";
    } elseif (password_verify($password, $adminPasswordHash)) {
        session_regenerate_id(true);
        $_SESSION['admin_logged'] = true;
        unset($_SESSION['csrf_token']);
        header('Location: messages.php');
        exit;
    } else {
        $error = "Mot de passe incorrect.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion Admin | Portfolio</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --ink:#142033; --muted:#5d6b82; --line:#e5eaf2; --primary:#1d63d8; --primary-dark:#154da8; --bg:#f6f8fb; }
        *{box-sizing:border-box}
        body{margin:0;min-height:100vh;display:grid;place-items:center;padding:24px;font-family:"Inter",system-ui,Arial,sans-serif;background:var(--bg);color:var(--ink)}
        .card{width:min(100%,420px);background:#fff;border:1px solid var(--line);border-radius:18px;padding:32px;box-shadow:0 10px 30px rgba(20,32,51,.08)}
        .brand{display:inline-flex;align-items:center;gap:10px;font-weight:800;margin-bottom:18px}
        .mark{width:36px;height:36px;display:grid;place-items:center;background:var(--primary);color:#fff;border-radius:10px;font-size:.8rem}
        h1{font-size:1.5rem;margin:0 0 8px;letter-spacing:-.02em}
        p{margin:0 0 22px;color:var(--muted);line-height:1.7;font-size:.95rem}
        label{display:block;font-size:.9rem;font-weight:600;margin-bottom:8px}
        input{width:100%;padding:14px 16px;border:1px solid #d5ddea;border-radius:10px;font:inherit;font-size:.95rem}
        input:focus{outline:none;border-color:#7aa7ea;box-shadow:0 0 0 4px rgba(29,99,216,.1)}
        button{margin-top:18px;width:100%;padding:14px 18px;border:0;border-radius:10px;background:var(--primary);color:#fff;font:inherit;font-weight:700;cursor:pointer}
        button:hover{background:var(--primary-dark)}
        .error{margin-bottom:16px;padding:12px 14px;border-radius:10px;background:#fdf1f2;color:#a12a35;border:1px solid #f3d5d8;font-size:.92rem}
        .back{display:inline-block;margin-top:18px;color:var(--muted);font-size:.9rem;text-decoration:none}
        .back:hover{color:var(--primary)}
    </style>
</head>
<body>
    <div class="card">
        <div class="brand"><span class="mark">&lt;/&gt;</span> Ahmed Cherrou</div>
        <h1>Espace administrateur</h1>
        <p>Connectez-vous pour consulter les messages reçus depuis le portfolio.</p>
        <?php if ($error): ?><div class="error"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div><?php endif; ?>
        <form method="POST" action="">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">
            <label for="password">Mot de passe</label>
            <input type="password" id="password" name="password" required autocomplete="current-password" placeholder="Votre mot de passe">
            <button type="submit">Se connecter</button>
        </form>
        <a class="back" href="/monportfolio/index.php">← Retour au site</a>
    </div>
</body>
</html>
