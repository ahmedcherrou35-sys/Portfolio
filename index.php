<?php
session_start();
require_once 'config/database.php';

$success_msg = '';
$error_msg = '';

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_contact'])) {
    $token = $_POST['csrf_token'] ?? '';
    $nom = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $sujet = trim($_POST['sujet'] ?? '');
    $message = trim($_POST['message'] ?? '');
    $website = trim($_POST['website'] ?? ''); // honeypot

    if (!hash_equals($_SESSION['csrf_token'], $token)) {
        $error_msg = "La session a expiré. Veuillez réessayer.";
    } elseif ($website !== '') {
        $success_msg = "Merci ! Votre message a bien été envoyé.";
    } elseif ($nom === '' || $email === '' || $sujet === '' || $message === '') {
        $error_msg = "Veuillez remplir tous les champs.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_msg = "Veuillez entrer une adresse email valide.";
    } elseif (strlen($nom) > 100 || strlen($email) > 150 || strlen($sujet) > 150 || strlen($message) > 3000) {
        $error_msg = "Un ou plusieurs champs sont trop longs.";
    } else {
        $sql = "INSERT INTO messages (nom, email, sujet, message) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $stmt->bind_param("ssss", $nom, $email, $sujet, $message);
            if ($stmt->execute()) {
                $success_msg = "Merci " . htmlspecialchars($nom, ENT_QUOTES, 'UTF-8') . " ! Votre message a bien été envoyé. Je vous répondrai rapidement.";
                $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
            } else {
                $error_msg = "Une erreur est survenue lors de l'envoi. Veuillez réessayer.";
            }
            $stmt->close();
        } else {
            $error_msg = "Une erreur est survenue. Veuillez réessayer plus tard.";
        }
    }
}

$skills = [];
$skillsResult = $conn->query("SELECT name, percentage FROM skills ORDER BY percentage DESC, name ASC");
if ($skillsResult) {
    while ($row = $skillsResult->fetch_assoc()) {
        $skills[] = $row;
    }
}

$projects = [];
$projectsResult = $conn->query("SELECT id, title, description, link FROM projects ORDER BY id DESC");
if ($projectsResult) {
    while ($row = $projectsResult->fetch_assoc()) {
        $projects[] = $row;
    }
}

function e($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function skillIcon(string $name): string {
    $key = strtolower(trim($name));
    $map = [
        'html & css' => ['fa-brands fa-html5', '#e34f26'],
        'html/css' => ['fa-brands fa-html5', '#e34f26'],
        'javascript' => ['fa-brands fa-js', '#d4b106'],
        'php & mysql' => ['fa-brands fa-php', '#777bb4'],
        'php' => ['fa-brands fa-php', '#777bb4'],
        'mysql' => ['fa-solid fa-database', '#4479a1'],
        'sql' => ['fa-solid fa-database', '#336791'],
        'java' => ['fa-brands fa-java', '#e76f00'],
        'python' => ['fa-brands fa-python', '#3776ab'],
        'c#' => ['fa-solid fa-code', '#68217a'],
        'react' => ['fa-brands fa-react', '#0ea5c6'],
        'laravel' => ['fa-brands fa-laravel', '#f05340'],
        'git' => ['fa-brands fa-git-alt', '#f05032'],
        'figma' => ['fa-brands fa-figma', '#f24e1e'],
    ];
    if (isset($map[$key])) {
        return '<i class="' . $map[$key][0] . '" style="color:' . $map[$key][1] . ';" aria-hidden="true"></i>';
    }
    if (strpos($key, 'sql') !== false || strpos($key, 'database') !== false || strpos($key, 'base') !== false) {
        return '<i class="fa-solid fa-database" style="color:#336791;" aria-hidden="true"></i>';
    }
    if (strpos($key, 'oop') !== false || strpos($key, 'objet') !== false) {
        return '<i class="fa-solid fa-cubes" style="color:#2563eb;" aria-hidden="true"></i>';
    }
    return '<i class="fa-solid fa-code" style="color:#2563eb;" aria-hidden="true"></i>';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Portfolio d'Ahmed Cherrou, développeur full stack. Découvrez mes projets web, mes compétences et contactez-moi pour une opportunité ou une collaboration.">
    <meta name="author" content="Ahmed Cherrou">
    <meta property="og:title" content="Ahmed Cherrou | Développeur Full Stack">
    <meta property="og:description" content="Développeur full stack passionné par la création d'applications web utiles, propres et performantes.">
    <meta property="og:type" content="website">
    <title>Ahmed Cherrou | Développeur Full Stack</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="/monportfolio/assets/css/style.css">
</head>
<body>
    <nav class="site-nav" id="site-nav">
        <div class="nav-inner">
            <a class="logo" href="#accueil" aria-label="Retour à l'accueil">
                <span class="logo-mark">&lt;/&gt;</span>
                <span>Ahmed Cherrou</span>
            </a>
            <button class="nav-toggle" id="nav-toggle" aria-label="Ouvrir le menu" aria-expanded="false" aria-controls="nav-menu">
                <span></span><span></span><span></span>
            </button>
            <ul class="nav-menu" id="nav-menu">
                <li><a class="nav-link" href="#accueil">Accueil</a></li>
                <li><a class="nav-link" href="#about">À propos</a></li>
                <li><a class="nav-link" href="#skills">Compétences</a></li>
                <li><a class="nav-link" href="#projects">Projets</a></li>
                <li><a class="nav-link nav-cta" href="#contact">Me contacter</a></li>
            </ul>
        </div>
    </nav>

    <main>
        <section id="accueil" class="hero section">
            <div class="container hero-grid">
                <div class="hero-copy">
                    <p class="eyebrow">Développeur Full Stack</p>
                    <h1>Je conçois des applications web <span class="accent">utiles et fiables</span>.</h1>
                    <p class="hero-lead">
                        Je suis Ahmed Cherrou, développeur full stack passionné par le web.
                        Je transforme des besoins concrets en produits clairs, performants et faciles à utiliser.
                    </p>
                    <div class="hero-actions">
                        <a href="#projects" class="btn btn-primary">Voir mes projets</a>
                        <a href="#contact" class="btn btn-secondary">Me contacter</a>
                    </div>
                    <div class="hero-meta">
                        <span><i class="fa-solid fa-location-dot" aria-hidden="true"></i> Maroc</span>
                        <span><i class="fa-solid fa-circle-check" aria-hidden="true"></i> Disponible pour une opportunité</span>
                    </div>
                </div>
                <div class="hero-visual">
                    <div class="portrait-card">
                        <img src="/monportfolio/assets/images/picture.png" alt="Portrait d'Ahmed Cherrou" class="portrait-img" loading="eager">
                        <div class="portrait-badge">
                            <strong>Full Stack</strong>
                            <span>PHP · JavaScript · SQL</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="about" class="section section-alt">
            <div class="container about-grid">
                <div class="about-photo-wrap">
                    <img src="/monportfolio/assets/images/photo.jpg" alt="Ahmed Cherrou" class="about-photo" loading="lazy">
                </div>
                <div class="about-copy">
                    <p class="eyebrow">À propos</p>
                    <h2>Un développeur motivé, rigoureux et orienté produit.</h2>
                    <p>
                        Étudiant et développeur full stack, j'aime construire des solutions complètes :
                        de l'interface utilisateur jusqu'à la base de données. Je m'investis dans du code
                        propre, une bonne expérience utilisateur et des fonctionnalités qui répondent à de vrais besoins.
                    </p>
                    <p>
                        Mon objectif est d'intégrer une équipe où je pourrai contribuer sur des projets réels,
                        continuer à progresser rapidement et apporter une vraie valeur dès les premières semaines.
                    </p>
                    <div class="about-highlights">
                        <div class="highlight">
                            <span class="highlight-value">Front + Back</span>
                            <span class="highlight-label">Vision complète du produit</span>
                        </div>
                        <div class="highlight">
                            <span class="highlight-value">Code propre</span>
                            <span class="highlight-label">Lisible, maintenable, structuré</span>
                        </div>
                        <div class="highlight">
                            <span class="highlight-value">Apprentissage rapide</span>
                            <span class="highlight-label">Curieux et autonome</span>
                        </div>
                    </div>
                    <div class="about-actions">
                        <a href="#contact" class="btn btn-primary">Discutons de votre projet</a>
                        <a href="https://github.com/ahmedcherrou35-sys" target="_blank" rel="noopener noreferrer" class="btn btn-secondary">
                            <i class="fa-brands fa-github" aria-hidden="true"></i> GitHub
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <section id="skills" class="section">
            <div class="container">
                <div class="section-heading">
                    <p class="eyebrow">Compétences</p>
                    <h2>Technologies que j'utilise</h2>
                    <p class="section-lead">Un socle full stack pour concevoir des interfaces modernes et des back-ends solides.</p>
                </div>
                <div class="skills-list-wrap">
                    <?php if (!empty($skills)): ?>
                        <ul class="skills-list">
                            <?php foreach ($skills as $skill): ?>
                                <?php $pct = max(0, min(100, (int)$skill['percentage'])); ?>
                                <li class="skill-row">
                                    <span class="skill-pct"><?php echo $pct; ?>%</span>
                                    <span class="skill-name"><?php echo e($skill['name']); ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <div class="empty-state">Les compétences seront bientôt disponibles.</div>
                    <?php endif; ?>
                </div>
            </div>
        </section>

        <section id="projects" class="section section-alt">
            <div class="container">
                <div class="section-heading">
                    <p class="eyebrow">Projets</p>
                    <h2>Projets sélectionnés</h2>
                    <p class="section-lead">Des réalisations concrètes qui reflètent ma progression et ma capacité à livrer.</p>
                </div>
                <div class="projects-grid">
                    <?php if (!empty($projects)): ?>
                        <?php foreach ($projects as $project): ?>
                            <?php
                                $imagePath = "/monportfolio/assets/images/projects/" . (int)$project['id'] . ".jpg";
                                $diskPath = __DIR__ . "/assets/images/projects/" . (int)$project['id'] . ".jpg";
                                $hasImage = file_exists($diskPath);
                                $link = trim((string)$project['link']);
                            ?>
                            <article class="project-card">
                                <div class="project-media">
                                    <?php if ($hasImage): ?>
                                        <img src="<?php echo e($imagePath); ?>" alt="Aperçu du projet <?php echo e($project['title']); ?>" loading="lazy">
                                    <?php else: ?>
                                        <div class="project-placeholder" aria-hidden="true">
                                            <i class="fa-solid fa-laptop-code"></i>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="project-body">
                                    <h3><?php echo e($project['title']); ?></h3>
                                    <p><?php echo e($project['description']); ?></p>
                                    <div class="project-actions">
                                        <?php if ($link !== '' && $link !== '#'): ?>
                                            <a href="<?php echo e($link); ?>" class="btn btn-primary btn-small" target="_blank" rel="noopener noreferrer">
                                                Voir le projet <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
                                            </a>
                                        <?php else: ?>
                                            <span class="project-note"><i class="fa-solid fa-lock" aria-hidden="true"></i> Démo privée / en cours</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="empty-state">Aucun projet pour le moment.</div>
                    <?php endif; ?>
                </div>
            </div>
        </section>

        <section id="contact" class="section">
            <div class="container contact-grid">
                <div class="contact-copy">
                    <p class="eyebrow">Contact</p>
                    <h2>Travaillons ensemble.</h2>
                    <p class="section-lead">
                        Vous recrutez ou vous avez un projet ? Écrivez-moi. Je suis ouvert aux opportunités
                        de stage, d'alternance et de poste junior full stack.
                    </p>
                    <div class="contact-cards">
                        <a class="contact-card" href="https://github.com/ahmedcherrou35-sys" target="_blank" rel="noopener noreferrer">
                            <i class="fa-brands fa-github" aria-hidden="true"></i>
                            <div><strong>GitHub</strong><span>Voir mon code</span></div>
                        </a>
                        <a class="contact-card" href="https://www.linkedin.com/in/ahmed-cherrou-b4aaa4245" target="_blank" rel="noopener noreferrer">
                            <i class="fa-brands fa-linkedin" aria-hidden="true"></i>
                            <div><strong>LinkedIn</strong><span>Se connecter</span></div>
                        </a>
                    </div>
                </div>
                <div class="contact-form-wrap">
                    <?php if ($success_msg): ?>
                        <div class="alert alert-success" role="status"><?php echo $success_msg; ?></div>
                    <?php elseif ($error_msg): ?>
                        <div class="alert alert-danger" role="alert"><?php echo e($error_msg); ?></div>
                    <?php endif; ?>

                    <form class="contact-form" method="POST" action="#contact" novalidate>
                        <input type="hidden" name="csrf_token" value="<?php echo e($_SESSION['csrf_token']); ?>">
                        <div class="hp-field" aria-hidden="true">
                            <label for="website">Website</label>
                            <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="nom">Nom complet</label>
                                <input type="text" id="nom" name="nom" placeholder="Votre nom" required maxlength="100" value="<?php echo e($_POST['nom'] ?? ''); ?>">
                            </div>
                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" id="email" name="email" placeholder="vous@exemple.com" required maxlength="150" value="<?php echo e($_POST['email'] ?? ''); ?>">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="sujet">Sujet</label>
                            <input type="text" id="sujet" name="sujet" placeholder="Objet de votre message" required maxlength="150" value="<?php echo e($_POST['sujet'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label for="message">Message</label>
                            <textarea id="message" name="message" placeholder="Décrivez votre besoin..." required maxlength="3000"><?php echo e($_POST['message'] ?? ''); ?></textarea>
                        </div>
                        <button type="submit" name="submit_contact" class="btn btn-primary btn-block">
                            Envoyer le message <i class="fa-solid fa-paper-plane" aria-hidden="true"></i>
                        </button>
                    </form>
                </div>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="container footer-inner">
            <div>
                <p class="footer-name">Ahmed Cherrou</p>
                <p class="footer-note">Développeur Full Stack &middot; &copy; <?php echo date('Y'); ?></p>
            </div>
            <div class="footer-links">
                <a href="https://github.com/ahmedcherrou35-sys" target="_blank" rel="noopener noreferrer" aria-label="GitHub"><i class="fa-brands fa-github"></i></a>
                <a href="https://www.linkedin.com/in/ahmed-cherrou-b4aaa4245" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
                <a href="https://www.instagram.com/ahmed__cherrou?igsh=MTZpMHhtZmJhbXN1aQ==" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
            </div>
        </div>
    </footer>

    <script src="/monportfolio/assets/js/main.js"></script>
</body>
</html>
<?php
$conn->close();
?>
