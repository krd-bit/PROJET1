<?php
// Fichier traitement.php 

// 1. Sécurité & récupération: 
// J'accepte que le POST
if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    echo "Vous ne devriez pas être ici. Utilisez le formulaire.";
    exit; // Je stoppe tout si ce n'est pas du POST 
}

// Le tableau pour les erreurs
$erreurs = [];

// 2. Validations 

// On récupère les variables (je mets htmlspecialchars pour la sécurité )
// Je n'ai pas mis trim() partout, j'ai un peu oublié...
$nom = isset($_POST['nom']) ? htmlspecialchars($_POST['nom']) : '';
$email = isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : ''; // Pas de htmlspecialchars sur le mdp
$sexe = isset($_POST['sexe']) ? $_POST['sexe'] : '';
$ville = isset($_POST['ville']) ? $_POST['ville'] : '';
$loisirs = isset($_POST['loisirs']) ? $_POST['loisirs'] : [];

// Vérification Nom
if (empty($nom)) {
    $erreurs[] = "Le nom est obligatoire.";
} elseif (strlen($nom) < 2) {
    $erreurs[] = "Le nom est trop court (min 2).";
}

// Vérification Email
if (empty($email)) {
    $erreurs[] = "L'email est obligatoire.";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    // J'ai trouvé filter_var sur internet pour valider l'email
    $erreurs[] = "Le format de l'email n'est pas bon.";
}

// Vérification Mot de passe 
if (empty($password)) {
    $erreurs[] = "Le mot de passe est obligatoire.";
} elseif (strlen($password) < 8) {
    $erreurs[] = "Le mot de passe est trop court (min 8).";
}

// Vérification Sexe et Ville
if (empty($sexe)) {
    $erreurs[] = "Il faut choisir un sexe.";
}
if (empty($ville)) {
    $erreurs[] = "Il faut choisir une ville.";
}

// J'ai pas réussi à bien valider les listes autorisées pour les checkboxes, 
// j'ai juste vérifié si c'est pas vide...
if (empty($loisirs)) {
    $erreurs[] = "Il faut choisir au moins un loisir.";
}


// 3. Gestion des erreurs 
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Résultat</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .erreur { color: red; border: 1px solid red; padding: 10px; }
        .recap { color: green; border: 1px solid green; padding: 10px; }
        .resultat { margin-top: 20px; }
    </style>
</head>
<body>
    <h1>Résultat du formulaire</h1>

    <?php
    // S'il y a des erreurs, on les affiche
    if (!empty($erreurs)) {
        echo '<div class="erreur">';
        echo '<p>Désolé, il y a des problèmes :</p>';
        echo '<ul>';
        foreach ($erreurs as $erreur) {
            echo '<li>' . $erreur . '</li>'; // Messages d'erreur 
        }
        echo '</ul>';
        echo '<a href="index.html">Retour au formulaire</a>';
        echo '</div>';
    } else {
        // 4. Si tout va bien, affichage du récapitulatif 
        echo '<div class="recap">';
        echo '<h3>Merci ! Voici vos informations :</h3>';
        echo '<p><strong>Nom :</strong> ' . $nom . '</p>';
        echo '<p><strong>Email :</strong> ' . $email . '</p>';
        echo '<p><strong>Sexe :</strong> ' . $sexe . '</p>';
        echo '<p><strong>Ville :</strong> ' . $ville . '</p>';
        
        // Comme loisirs est un tableau (array)
        echo '<p><strong>Loisirs :</strong> ' . implode(', ', $loisirs) . '</p>';
        echo '</div>';


        // 5. Recherche 
        // (Aucune base de données requise [cite: 25])
        echo '<div class="resultat">';
        echo '<h3>Recherche de profils similaires :</h3>';
        
        // La liste de données côté serveur 
        $profils_serveur = [
            ['nom' => 'Alice', 'ville' => 'Paris'],
            ['nom' => 'Bob', 'ville' => 'Lyon'],
            ['nom' => 'Claire', 'ville' => 'Lyon'],
            ['nom' => 'David', 'ville' => 'Paris'],
        ];

        $resultats_trouves = [];
        
        // J'ai fait une recherche simple juste sur la ville 
        foreach ($profils_serveur as $profil) {
            if ($profil['ville'] == $ville) {
                $resultats_trouves[] = $profil['nom'];
            }
        }

        if (empty($resultats_trouves)) {
            echo '<p>Aucun autre profil trouvé dans votre ville (' . $ville . ').</p>';
        } else {
            echo '<p>Personnes trouvées dans votre ville (' . $ville . ') :</p>';
            echo '<ul>';
            foreach ($resultats_trouves as $nom_trouve) {
                echo '<li>' . $nom_trouve . '</li>';
            }
            echo '</ul>';
        }
        echo '</div>';
    }
    ?>
</body>
</html>