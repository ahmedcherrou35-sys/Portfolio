<?php
// Configurer la page actuelle et le titre تحديد الصفحة الحالية والعنوان
$currentPage = 'competences';
$pageTitle = 'Compétences';
include '../header.php'; // Inclure l'en-tête commun 
?>

    <!-- ===== le contenu concernant les compétences ===== -->
    <div class="container">
        <h1>Mes Compétences</h1>
        <ul class="skills-list">
        <?php
        // Inclure le fichier de connexion à la base de données
        require_once '../config/database.php';

        $sql = "SELECT * FROM skills";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo '<li>' . $row['name'] . ' - <span class="percent">' . $row['percentage'] . '%</span></li>';
            }
        } else {
            echo '<li>Il n\'y a pas de compétences enregistrées pour le moment.</li>';
        }
        $conn->close();
        ?>
        </ul>
    </div>

    
</body>
</html>