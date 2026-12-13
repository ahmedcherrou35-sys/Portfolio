<?php
session_start();

if (empty($_SESSION['admin_logged'])) {
    header('Location: login.php');
    exit;
}

require_once '../config/database.php';

$sql = "SELECT id, nom, email, sujet, message, date_envoi FROM messages ORDER BY id DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages | Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root { --ink:#142033; --muted:#5d6b82; --line:#e5eaf2; --primary:#1d63d8; --bg:#f6f8fb; --danger:#c0392b; }
        *{box-sizing:border-box;margin:0;padding:0}
        body{font-family:"Inter",system-ui,Arial,sans-serif;background:var(--bg);color:var(--ink);line-height:1.6}
        .topbar{background:#fff;border-bottom:1px solid var(--line);padding:16px 24px;position:sticky;top:0}
        .topbar-inner{max-width:1000px;margin:0 auto;display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap}
        .brand{font-weight:800;display:flex;align-items:center;gap:10px}
        .mark{width:34px;height:34px;display:grid;place-items:center;background:var(--primary);color:#fff;border-radius:9px;font-size:.75rem}
        .actions{display:flex;gap:10px;align-items:center}
        .btn{display:inline-flex;align-items:center;gap:8px;padding:10px 16px;border-radius:10px;font-size:.88rem;font-weight:700;text-decoration:none;border:1px solid var(--line);background:#fff;color:var(--ink)}
        .btn-danger{background:#fff5f5;color:#b4232c;border-color:#f2d7d9}
        .wrap{max-width:1000px;margin:0 auto;padding:32px 24px 56px}
        .page-head{margin-bottom:24px}
        .page-head h1{font-size:1.9rem;letter-spacing:-.02em;margin-bottom:6px}
        .page-head p{color:var(--muted)}
        .card{background:#fff;border:1px solid var(--line);border-radius:14px;padding:22px;margin-bottom:16px;box-shadow:0 2px 8px rgba(20,32,51,.03)}
        .card-head{display:flex;justify-content:space-between;gap:16px;align-items:flex-start;margin-bottom:10px;flex-wrap:wrap}
        .subject{font-size:1.1rem;font-weight:700;color:var(--ink)}
        .meta{font-size:.86rem;color:var(--muted);margin-top:4px}
        .meta strong{color:#334155}
        .date{font-size:.82rem;color:var(--muted);white-space:nowrap}
        .content{color:#334155;white-space:pre-wrap;line-height:1.75;font-size:.95rem}
        .empty{padding:40px 24px;text-align:center;color:var(--muted);background:#fff;border:1px dashed #ccd7e6;border-radius:14px}
        .count{display:inline-block;margin-left:8px;font-size:.85rem;font-weight:700;color:var(--primary);background:#eaf2ff;padding:4px 10px;border-radius:999px;vertical-align:middle}
    </style>
</head>
<body>
    <div class="topbar">
        <div class="topbar-inner">
            <div class="brand"><span class="mark">&lt;/&gt;</span> Administration</div>
            <div class="actions">
                <a class="btn" href="/monportfolio/index.php"><i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i> Voir le site</a>
                <a class="btn btn-danger" href="logout.php"><i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i> Déconnexion</a>
            </div>
        </div>
    </div>
    <main class="wrap">
        <div class="page-head">
            <h1>Messages reçus <?php if ($result) { echo '<span class="count">' . (int)$result->num_rows . '</span>'; } ?></h1>
            <p>Messages envoyés depuis le formulaire de contact du portfolio.</p>
        </div>

        <?php if ($result && $result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <article class="card">
                    <div class="card-head">
                        <div>
                            <div class="subject"><?php echo htmlspecialchars((string)$row['sujet'], ENT_QUOTES, 'UTF-8'); ?></div>
                            <div class="meta">De : <strong><?php echo htmlspecialchars((string)$row['nom'], ENT_QUOTES, 'UTF-8'); ?></strong> &lt;<?php echo htmlspecialchars((string)$row['email'], ENT_QUOTES, 'UTF-8'); ?>&gt;</div>
                        </div>
                        <div class="date"><?php echo htmlspecialchars((string)$row['date_envoi'], ENT_QUOTES, 'UTF-8'); ?></div>
                    </div>
                    <div class="content"><?php echo htmlspecialchars((string)$row['message'], ENT_QUOTES, 'UTF-8'); ?></div>
                </article>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="empty">Aucun message reçu pour le moment.</div>
        <?php endif; ?>
    </main>
</body>
</html>
<?php
$conn->close();
?>
