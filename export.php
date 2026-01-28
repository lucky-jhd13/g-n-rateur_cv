<?php
// 1. Charger l'autoload de Composer (OBLIGATOIRE pour Dompdf)
require 'vendor/autoload.php';
use Dompdf\Dompdf;

// 2. Vérifier si le formulaire a été soumis
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // ... tes htmlspecialchars existants ...

    // GESTION DE LA PHOTO (Conversion en Base64)
    $photoData = null; // Par défaut, pas de photo

    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === 0) {
        $allowed = ['image/jpeg', 'image/png', 'image/jpg'];
        $fileType = mime_content_type($_FILES['photo']['tmp_name']);
        
        if (in_array($fileType, $allowed)) {
            // Lecture du fichier et encodage
            $data = file_get_contents($_FILES['photo']['tmp_name']);
            $base64 = base64_encode($data);
            // Création de la source prête pour <img src="...">
            $photoData = 'data:' . $fileType . ';base64,' . $base64;
        }
    }

 

    // 3. Récupération et Sécurisation des données (Protection XSS)
    // On utilise htmlspecialchars pour éviter que quelqu'un injecte du code malveillant
    $nom = htmlspecialchars($_POST['nom'] ?? 'Nom');
    $prenom = htmlspecialchars($_POST['prenom'] ?? 'Prénom');
    $titre = htmlspecialchars($_POST['titre'] ?? '');
    $email = htmlspecialchars($_POST['email'] ?? '');
    $tel = htmlspecialchars($_POST['telephone'] ?? '');
    $description = htmlspecialchars($_POST['description'] ?? '');

    // Récupération des tableaux (Expériences, etc.)
    $experiences = [];
    if(isset($_POST['experiences']) && is_array($_POST['experiences'])){
        foreach($_POST['experiences'] as $exp){
            // On nettoie chaque champ du tableau
            $experiences[] = array_map('htmlspecialchars', $exp);
        }
    }

    $formations = [];
    if(isset($_POST['formations']) && is_array($_POST['formations'])){
        foreach($_POST['formations'] as $form){
            $formations[] = array_map('htmlspecialchars', $form);
        }
    }

    $competences = [];
    if(isset($_POST['competences']) && is_array($_POST['competences'])){
        foreach($_POST['competences'] as $comp){
            $competences[] = array_map('htmlspecialchars', $comp);
        }
    }

    // 4. Génération du HTML via la mise en mémoire tampon (Output Buffering)
    ob_start();
    include 'cv.php'; // On inclut le template qui va utiliser les variables ci-dessus
    $html = ob_get_clean(); // On récupère tout le HTML généré dans une variable $html

    // 5. Instanciation de Dompdf
    $dompdf = new Dompdf();
    
    // Chargement du HTML
    $dompdf->loadHtml($html);

    // Réglage du format papier (A4 vertical)
    $dompdf->setPaper('A4', 'portrait');

    $dompdf->render();
    $dompdf->stream("mon_cv_pro.pdf", ["Attachment" => true]);

} else {
    header("Location: index.php");
    exit;
}