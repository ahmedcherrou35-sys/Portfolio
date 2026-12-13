<?php
// classes/Project.php

class Project {
    // (Properties)
    private $title;
    private $description;
    private $link;

    // (Constructor) Fonction pour initialiser les propriétés du projet
    public function __construct($title, $description, $link = '#') {
        $this->title = $title;
        $this->description = $description;
        $this->link = $link;
    }

    // (Project Card) Fonction d'affichage de la carte du projet
    public function displayCard() {
        echo "<div style='background:white; padding:20px; border-radius:8px; margin-bottom:20px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);'>";
        echo "<h3 style='color:#2c3e50;'>" . $this->title . "</h3>";
        echo "<p style='color:#555;'>" . $this->description . "</p>";
        echo "<a href='" . $this->link . "' class='btn' style='padding:8px 20px; font-size:0.9em;'>Voir le projet</a>";
        echo "</div>";
    }
}
?>