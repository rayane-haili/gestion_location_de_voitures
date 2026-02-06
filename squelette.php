<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Euro-Cars</title>
    <link rel="stylesheet" href="style/style1.css">
    <link rel="icon" href ="icons/logo.png">    
 
</head>
<body>
        <div class="header-content">
            <h1>Euro-Cars</h1>
            <p>Location de voitures au meilleur prix</p>
        </div>
    <hr>
    <div class="Ycontainer">
        <div class="Ymain">
            <?php echo $zonePrincipale; ?>
        </div>
        <div class="Ysidebar">
            <p>
                <a href="index.php?action=tester">Vérifier connection </a>
                <a href="index.php?action=afficher">Affichage des locations</a>
                <a href="index.php?action=saisir">Saisie d'une location</a>
                <a href="index.php?action=rechercher">Recherche d'une location</a>
                <a href="index.php?action=apropos">À propos</a>
            </p>
        </div>
    </div>
    <hr>
</body>
</html>
