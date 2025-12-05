<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Traitement - HAU</title>
    <link rel="stylesheet" href="style_traitement.css">
</head>
<body>
    <div class="container">
        <?php
        // Vérifier si les données ont été soumises
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            // Récupérer les données du formulaire
            $nom = isset($_POST['nom']) ? trim($_POST['nom']) : '';
            $prenom = isset($_POST['prenom']) ? trim($_POST['prenom']) : '';
            $nationalite = isset($_POST['nationalite']) ? trim($_POST['nationalite']) : '';
            $mot_de_passe = isset($_POST['mot_de_passe']) ? trim($_POST['mot_de_passe']) : '';
            
            // Vérifier le mot de passe
            $mot_de_passe_correct = "GGT2025_B";
            
            if ($mot_de_passe === $mot_de_passe_correct) {
                // Mot de passe correct - Afficher les informations
                ?>
                <h1>Bienvenue !</h1>
                <div class="success-message">
                    <p>✓ Mot de passe correct !</p>
                </div>
                
                <div class="user-info">
                    <p><strong>Nom :</strong> <?php echo htmlspecialchars($nom); ?></p>
                    <p><strong>Prénom :</strong> <?php echo htmlspecialchars($prenom); ?></p>
                </div>
                
                <a href="https://www.hau.bi/" target="_blank" class="btn-link">
                    Accéder au site de l'Université Espoir d'Afrique
                </a>
                <?php
            } else {
                // Mot de passe incorrect
                ?>
                <h1>Erreur d'authentification</h1>
                <div class="error">
                    <p>✗ Mot de passe incorrect. Veuillez réessayer.</p>
                </div>
                <a href="formulaire.php" class="back-link">← Retour au formulaire</a>
                <?php
            }
        } else {
            // Redirection si accès direct sans formulaire
            ?>
            <h1>Accès non autorisé</h1>
            <div class="error">
                <p>Cette page nécessite la soumission d'un formulaire.</p>
            </div>
            <a href="formulaire.php" class="back-link">← Retour au formulaire</a>
            <?php
        }
        ?>
    </div>
</body>
</html>
