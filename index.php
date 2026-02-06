<?php
error_reporting(E_ALL & ~E_WARNING);
include('LocationV.php');

// Détection de l'action à effectuer
$action = isset($_GET['action']) ? trim($_GET['action']) : null;


switch ($action) {
    case "tester":
        // Test de connexion à la base
        $connection = connecter();
        if($connection != null){
            $zonePrincipale = "<div> <h1>Connexion établie ! </h1> </div>";
        }
        else {
            $zonePrincipale= "<div> <h1>Connexion échouer ! </h1> </div>";
        }
    break; 

    case "afficher":
        // Affichage de la liste des locations
        $corps = "<h1>Liste de Locations</h1>";
        // Connexion a la base
        $connection = connecter();
        // Requete de selection 
        $requete = "SELECT * FROM LocationV";

        try {
            
            // Preparation et exécution de la requête
            $stmt = $connection->prepare($requete);   
            $stmt->execute();
            $stmt->setFetchMode(PDO::FETCH_OBJ);
            $corps .= "<div class='grid-container'>";
            $corps .= "<div class='item'>Id</div>";
            $corps .= "<div class='item'>Nom</div>";
            $corps .= "<div class='item'>Debut de location</div>";
            $corps .= "<div class='item'>Fin de location</div>";
            $corps .= "<div class='item'>Action</div>";
            $corps .="</div>";

            // Lignes des locations
            foreach($stmt as $location){
                $corps.="<div class='grid-container'>";
                $corps.= "<span> <u> $location->id </u> </span>";
                $corps .= "<span> $location->nom_client </span>";
                $corps.= "<span> $location->date_debut </span>";
                $corps.= "<span> $location->date_fin  </span>";
                $corps.= "<span>
                	    <a href='index.php?action=appercu&id=$location->id'>
                		    <img src='icons/view.png' alt='apercu' width='20'>
            			</a>
                        <a href='index.php?action=modifier&id=$location->id'>
                            <img src='icons/edit.png' alt='modifier' width='20'>
                             </a>
                        <a href='index.php?action=supprimer&id=$location->id'>
                            <img src='icons/delete.png' alt='supprimer' width='20'>
                        </a>
                    </span>";
                $corps.="</div>";
            }
                
        } catch (PDOException $e) {
            echo "Erreur lors de l'exécution de la requête : ", $e->getMessage();
        } finally {
            // Fermeture de la connexion et libération de la ressource
            $stmt = null;
            $connection = null;
        }
        $zonePrincipale = $corps;
        break;
    
    case "delete":
        // Suppression d'une location
        // Connexion a la base
        $connection =connecter();
         // Récupération de l'id
        $id = key_exists('id',$_POST)? $_POST['id']: null;

        $corps="<h1>Suppression de la location ".$id."</h1>" ;

        // Récupération des données de la location à supprimer
        try{
            $requete = "SELECT * FROM LocationV WHERE id = :id";
            $stmt = $connection->prepare($requete);
            $data = array(
                ':id' => $id,
            );
            $stmt->execute($data);
            $stmt->setFetchMode(PDO::FETCH_OBJ);
            $location=$stmt->fetch();

            if($location){
                $nom_client = $location->nom_client;
                $telephone_client = $location->telephone_client;
                $num_permis = $location->num_permis;
                $marque = $location->marque;
                $modele = $location->modele;
                $num_immatriculation = $location->num_immatriculation;
                $date_debut = $location->date_debut;
                $date_fin = $location->date_fin;
                $prix = $location->prix;
        
                // Création de l'objet LocationV avec les données récupérées
                $l = new LocationV($nom_client,$telephone_client,$num_permis,$marque,$modele,$num_immatriculation,$date_debut,$date_fin,$prix);
                $l->setId($id);
                $l->supprimer();
            }
        } catch (PDOException $e) {
            echo "Erreur lors de la suppression des données : ", $e->getMessage();
        }

        // Fermeture de la connexion et libération de la ressource
        $stmt = null;
        $connection = null;
        $zonePrincipale=$corps ;
        
        break;

    case "update": // Mise à jour d'une location après confirmation
        // Connexion a la base
        $connection =connecter();
         // Récupération des données du formulaire
        $type = key_exists('type',$_POST)? trim($_POST['type']): null;
        $id = key_exists('id',$_POST)? trim($_POST['id']): null;
        $nom_client = key_exists('nom_client',$_POST)? trim($_POST['nom_client']): null;
	    $telephone_client = key_exists('telephone_client',$_POST)? trim($_POST['telephone_client']): null;
	    $num_permis = key_exists('num_permis',$_POST)? trim($_POST['num_permis']): null;
        $marque = key_exists('marque',$_POST)? trim($_POST['marque']): null;
        $modele = key_exists('modele',$_POST)? trim($_POST['modele']): null;
        $num_immatriculation = key_exists('num_immatriculation',$_POST) ? trim($_POST['num_immatriculation']): null;
	    $date_debut = key_exists('date_debut',$_POST)? trim($_POST['date_debut']): null;
	    $date_fin = key_exists('date_fin',$_POST)? trim($_POST['date_fin']): null;
        $prix = key_exists('prix',$_POST)? trim($_POST['prix']): null;
	

        // Conversion du format des dates (d-m-Y vers Y-m-d pour MySQL)
        $date1 = DateTime::createFromFormat('d-m-Y', $date_debut);
        $date_debut = $date1->format('Y-m-d');

        $date2 = DateTime::createFromFormat('d-m-Y', $date_fin);
        $date_fin = $date2->format('Y-m-d');

        // Création et mise à jour de l'objet LocationV
        $l = new LocationV($nom_client,$telephone_client,$num_permis,$marque,$modele,$num_immatriculation,$date_debut,$date_fin,$prix);
        $l->setId($id);
        $l->modifier($nom_client,$telephone_client,$num_permis,$marque,$modele,$num_immatriculation,$date_debut,$date_fin,$prix);

             
        $corps="<h1>Mise à jour de la location ".$id."</h1>" ;
        $corps.= '<h2>'.$l->getId().' '.$l->getNom().' '.$l->getDateDebut().' '.$l->getDateFin().'</h2>';
       
        // Fermeture de la connexion et libération de la ressource
        $zonePrincipale=$corps ;
        $connection = null;
       
        break;

    case "modifier": //un id particulier
         // Récupération de l'id
        $id=$_GET["id"];
        // Connexion à la base de données
        $connection =connecter();
         // Récupération des données de la location à modifier
        $requete = "SELECT * FROM LocationV WHERE id = :id";
        $stmt = $connection->prepare($requete);
        $data = array(
            ':id' => $id,
        );
        $stmt->execute($data);
        $stmt->setFetchMode(PDO::FETCH_OBJ);
        $location=$stmt->fetch();
        
        // Récupération des données du formulaire
        if($_SERVER['REQUEST_METHOD'] === 'POST') {
        
        $nom_client = $_POST['nom_client'] ?? null;
        $telephone_client = $_POST['telephone_client'] ?? null;
        $num_permis = $_POST['num_permis'] ?? null;

        $marque = $_POST['marque'] ?? null;
        $modele = $_POST['modele'] ?? null;
        $num_immatriculation = $_POST['num_immatriculation'] ?? null;

        $date_debut = $_POST['date_debut'] ?? null;
        $date_fin = $_POST['date_fin'] ?? null;
        $prix = $_POST['prix'] ?? null;
        
        // Vérification des champs du formulaire 
        $erreur = [];
            
        if (empty($nom_client)) {
            $erreur["nom_client"] = "il manque le nom du client";
        }
        elseif (is_numeric($nom_client)) {
            $erreur["nom_client"] = "nom du client ne doit pas être un nombre";
        } elseif (is_numeric($nom_client[0])) {
            $erreur["nom_client"] = "nom du client ne doit pas commencer par un chiffre";
        }

        if (empty($telephone_client)) {
            $erreur["telephone_client"] = "il manque le numéro de téléphone du client";
        } elseif (!controlerTel($telephone_client)) {
            $erreur["telephone_client"] = "téléphone incorrect";
        }

        if (empty($num_permis)) {
            $erreur["num_permis"] = "il manque le numéro de permis du client";
        }
        elseif (!controlerPermis($num_permis)) {
            $erreur["num_permis"] = "numéro de permis incorrect";
        } 

        if (empty($marque)) {
            $erreur["marque"] = "il manque la marque";
        }
        elseif (is_numeric($marque)) {
            $erreur["marque"] = "marque ne doit pas être un nombre";
        } elseif (is_numeric($marque[0])) {
            $erreur["marque"] = "marque ne doit pas commencer par un chiffre";
        }
            
        if (empty($modele)) {
            $erreur["modele"] = "il manque le modele";
        }

        if (empty($num_immatriculation)) {
            $erreur["num_immatriculation"] = "il manque le numéro d'immatriculation ";
        }
        elseif (!controlerPlaque($num_immatriculation)) {
            $erreur["num_immatriculation"] = "numéro d'immatriculation incorrect";
        } 
               
        if (empty($date_debut)){
            $erreur["date_debut"] = "il manque la date debut de location";
        } elseif (!controlerDate($date_debut)) {
            $erreur["date_debut"] = "date debut incorrect";
        }

        if (empty($date_fin)){
            $erreur["date_fin"] = "il manque la date fin de location";
        } elseif (!controlerDate($date_fin)) {
            $erreur["date_fin"] = "date fin incorrect";
        }

        if (empty($prix)){
            $erreur["prix"] = "il manque le prix de location";
        } elseif (!is_numeric($prix)) {
            $erreur["prix"] = "le prix doit être un nombre";
        }               

        // Si aucune erreur, affichage le message de confirmation    
        $compteur_erreur = count($erreur);
        if ($compteur_erreur == 0) {
            $corps = '<form action="index.php?action=update" method="post">
                <input type="hidden" name="type" value="' . 'confirmupdate' . '">
                <input type="hidden" name="id" value="' . $id. '">
                <input type="hidden" name="nom_client" value="' . $nom_client. '">
		        <input type="hidden" name="telephone_client" value="' . $telephone_client. '">
                <input type="hidden" name="num_permis" value="' . $num_permis. '">
                <input type="hidden" name="marque" value="' . $marque. '">
                <input type="hidden" name="modele" value="' . $modele. '">
		        <input type="hidden" name="num_immatriculation" value="' . $num_immatriculation. '">
                <input type="hidden" name="date_debut" value="' . $date_debut. '">
    		    <input type="hidden" name="date_fin" value="' . $date_fin. '">
                <input type="hidden" name="prix" value="' . $prix. '">
    		
    		
                <p>Etes vous sûr de vouloir modifier cette location  ?</p>
                <p>
                    <input type="submit" value="Enregistrer" class="btn btn-primary">
                    <a href="index.php" class="btn btn-secondary">Annuler</a>
                </p>
            </form>';
            $zonePrincipale=$corps;
        }
        else{
            // Si erreurs, réaffichage du formulaire avec les messages d'erreur
            $cible = "modifier";
            include("formulaire.html");
            $zonePrincipale = $corps;
            
        }
        }else{ // Affichage initial du formulaire avec les données existantes
            // Récupération des données de la location
            $nom_client = $location->nom_client;
            $telephone_client = $location->telephone_client;
            $num_permis = $location->num_permis;
            $marque = $location->marque;
            $modele = $location->modele;
            $num_immatriculation = $location->num_immatriculation;
            $date_debut = $location->date_debut;
            $date_fin = $location->date_fin;
            $prix = $location->prix;

            // Conversion du format des dates (Y-m-d vers d-m-Y pour l'affichage)
            $date1 = DateTime::createFromFormat('Y-m-d', $date_debut);
            $date_debut = $date1->format('d-m-Y');

            $date2 = DateTime::createFromFormat('Y-m-d', $date_fin);
            $date_fin = $date2->format('d-m-Y');
        
            $cible = "modifier";
     
            include("formulaire.html");
        
            $zonePrincipale=$corps;
        }
        break;

    case "saisir": // Insertion d'une nouvelle location
        $cible='saisir'; 
        // affichage du formulaire vierge 
        if (!isset($_POST["nom_client"]) && !isset($_POST["telephone_client"]) && !isset($_POST["num_permis"]) && !isset($_POST["marque"]) && !isset($_POST["modele"]) && !isset($_POST["num_immatriculation"]) &&  !isset($_POST["date_debut"]) && !isset($_POST["date_fin"]) && !isset($_POST["prix"]) ) {
            include("formulaire.html");
            $zonePrincipale = $corps;

        } else { // Traitement du formulaire soumis
            // Récupération des données du formulaire
            $id = isset($_POST['id'])? trim($_POST['id']): null;
            $nom_client = isset($_POST['nom_client'])? trim($_POST['nom_client']):null;
		    $telephone_client = isset($_POST['telephone_client'])? trim($_POST['telephone_client']): null;
            $num_permis = isset($_POST['num_permis'])? trim($_POST['num_permis']): null;

        	$marque = isset($_POST['marque'])? trim($_POST['marque']): null;
        	$modele = isset($_POST['modele'])? trim($_POST['modele']): null;
		    $num_immatriculation = isset($_POST['num_immatriculation'])? trim($_POST['num_immatriculation']): null;

		    $date_debut = isset($_POST['date_debut'])? trim($_POST['date_debut']): null;
		    $date_fin = isset($_POST['date_fin'])? trim($_POST['date_fin']): null;
            $prix = isset($_POST['prix'])? trim($_POST['prix']): null;

            // Vérification des champs
            $erreur = [];
            if (empty($nom_client)) {
                $erreur["nom_client"] = "il manque le nom du client";
            }
            elseif (is_numeric($nom_client)) {
                $erreur["nom_client"] = "nom du client ne doit pas être un nombre";
            } elseif (is_numeric($nom_client[0])) {
                $erreur["nom_client"] = "nom du client ne doit pas commencer par un chiffre";
            }

            if (empty($telephone_client)) {
                $erreur["telephone_client"] = "il manque le numéro de téléphone du client";
            } elseif (!controlerTel($telephone_client)) {
                $erreur["telephone_client"] = "téléphone incorrect";
            }

            if (empty($num_permis)) {
                $erreur["num_permis"] = "il manque le numéro de permis du client";
            }
            elseif (!controlerPermis($num_permis)) {
                $erreur["num_permis"] = "numéro de permis incorrect";
            } 

            if (empty($marque)) {
                $erreur["marque"] = "il manque la marque";
            }
            elseif (is_numeric($marque)) {
                $erreur["marque"] = "marque ne doit pas être un nombre";
            } elseif (is_numeric($marque[0])) {
                $erreur["marque"] = "marque ne doit pas commencer par un chiffre";
            }
            
            if (empty($modele)) {
                $erreur["modele"] = "il manque le modele";
            }

            if (empty($num_immatriculation)) {
                $erreur["num_immatriculation"] = "il manque le numéro d'immatriculation ";
            }
            elseif (!controlerPlaque($num_immatriculation)) {
                $erreur["num_immatriculation"] = "numéro d'immatriculation incorrect";
            } 

            if (empty($date_debut)){
                $erreur["date_debut"] = "il manque la date debut de location";
            } elseif (!controlerDate($date_debut)) {
                $erreur["date_debut"] = "date debut incorrect";
            }
    
            if (empty($date_fin)){
                $erreur["date_fin"] = "il manque la date fin de location";
            } elseif (!controlerDate($date_fin)) {
                $erreur["date_fin"] = "date fin incorrect";
            }

            if (empty($prix)){
                $erreur["prix"] = "il manque le prix de location";
            } elseif (!is_numeric($prix)) {
                $erreur["prix"] = "le prix doit être un nombre";
            }               
            
            $compteur_erreur = count($erreur);
            // Si aucune erreur
            if ($compteur_erreur == 0) {
                // Conversion du format des dates pour MySQL
                $date1 = DateTime::createFromFormat('d-m-Y', $date_debut);
                $date_debut = $date1->format('Y-m-d');
                    
                $date2 = DateTime::createFromFormat('d-m-Y', $date_fin);
                $date_fin = $date2->format('Y-m-d');
                
                // Création et sauvegarde de la nouvelle location
                $l = new LocationV($nom_client,$telephone_client,$num_permis,$marque,$modele,$num_immatriculation,$date_debut,$date_fin,$prix);
                $l->sauvegarder();

                
                $corps .= '<h1> Insertion de location : '. $l->getId() .'</h1>';
                $corps .= '<h2>'.$l->getId().' '.$l->getNom().' '.$l->getDateDebut().' '.$l->getDateFin().'</h2>';
                $zonePrincipale = $corps;

            } else {
                // Réaffichage du formulaire avec les erreurs
                include("formulaire.html");
                $zonePrincipale = $corps;
            }
        }
        break;
    case "supprimer": // Confirmation de suppression
        // Récupération de l'id
        $id=$_GET["id"];
        //Connexion a la base
        $connection =connecter();
        $tab = '<form action="index.php?action=delete" method="post">
                <input type="hidden" name="type" value="' . 'confirmdelete' . '">
                <input type="hidden" name="id" value="' . $id. '">
    
                 <p>Etes vous sûr de vouloir supprimer cette location  ?</p>
                <p>
                    <input type="submit" value="Enregistrer" class="btn">
                    <a href="index.php" class="btn">Annuler</a>
                </p>
        </form>';
        
        // Fermeture de la connexion et libération de la ressource
        $corps = $tab;
        $zonePrincipale=$corps ;
        $connection = null;
        break;

    case "appercu" : // Affichage détaillé d'une location    
        // Récupération de l'id
        $id=$_GET["id"];
        // Initialisation du contenu
        $corps = "";
        //Connexion a la base
        $connection =connecter();
        // Requête de selection de la location à afficher
        $requete = "SELECT * FROM LocationV WHERE id = :id";
        // Preparation et exécution de la requête
        $stmt = $connection->prepare($requete);
        $data = array(
        ':id' => $id,
        );
        $stmt->execute($data);
        $stmt->setFetchMode(PDO::FETCH_OBJ);
        $location=$stmt->fetch();

        // Récupération des données de la location à afficher
        $nom_client = $location->nom_client;
        $telephone_client = $location->telephone_client;
        $num_permis = $location->num_permis;
        $marque = $location->marque;
        $modele = $location->modele;
        $num_immatriculation = $location->num_immatriculation;
        $date_debut = $location->date_debut;
        $date_fin = $location->date_fin;
        $prix = $location->prix;
        
        // Création de l'objet LocationV
        $l = new LocationV($nom_client,$telephone_client,$num_permis,$marque,$modele,$num_immatriculation,$date_debut,$date_fin,$prix);
        $l->setId($id);

        $corps .="<div class='l-details'>";
        $corps .= $l ; // maj du contenu avec les informations de la location on utilisant la la méthode toString()
        $corps .= "</div>";

        $zonePrincipale = $corps;

        break;


        case "search": // la recherche de locations // moteur de recherche 
            // Récupération et traitement des mots-clés
            $mots_cles = isset($_POST['mots_cles']) ? trim($_POST['mots_cles']) : null;
            // Séparation des termes de recherche
            $tab = explode("+",$mots_cles);
            $conditions = []; // tableau pour stocker les conditions de recherche 
            $param = []; // tableau pour stocker les paramètres de recherche

            foreach($tab as $mot){
                // Condition de recherche pour chaque champ
                $conditions[] = "nom_client LIKE ? OR telephone_client LIKE ? OR num_permis LIKE ? OR marque LIKE ? OR modele LIKE ? OR num_immatriculation LIKE ? OR date_debut LIKE ? OR date_fin LIKE ? OR prix LIKE ?";
                // Ajout du motif de recherche pour chaque champ 
                $param[] = "%$mot%";
                $param[] = "%$mot%";
                $param[] = "%$mot%";
                $param[] = "%$mot%";
                $param[] = "%$mot%";
                $param[] = "%$mot%";
                $param[] = "%$mot%";
                $param[] = "%$mot%";
                $param[] = "%$mot%";
            }


            $corps = "<h1>Resultat de la recherche des locations </h1>";
            $connection = connecter();
            $requete = "SELECT * FROM LocationV WHERE " . implode(" OR ", $conditions);


            try {
            
                // Exécution de la requête préparée
                $stmt = $connection->prepare($requete);   
                $stmt->execute($param);
                $stmt->setFetchMode(PDO::FETCH_OBJ);
                $corps .= "<div class='grid-container'>";
                $corps .= "<div class='item'>Id</div>";
                $corps .= "<div class='item'>Nom</div>";
                $corps .= "<div class='item'>Debut de location</div>";
                $corps .= "<div class='item'>Fin de location</div>";
                $corps .= "<div class='item'>Action</div>";
                $corps .="</div>";
    
                // Affichage des résultats
                foreach($stmt as $location){
                    $corps.="<div class='grid-container'>";
                    $corps.= "<span> <u> $location->id </u> </span>";
                    $corps .= "<span> $location->nom_client </span>";
                    $corps.= "<span> $location->date_debut </span>";
                    $corps.= "<span> $location->date_fin  </span>";
                    $corps.= "<span>
                            <a href='index.php?action=appercu&id=$location->id'>
                		        <img src='icons/view.png' alt='apercu' width='20'>
            			    </a>
                            <a href='index.php?action=modifier&id=$location->id'>
                                <img src='icons/edit.png' alt='modifier' width='20'>
                             </a>
                            <a href='index.php?action=supprimer&id=$location->id'>
                               <img src='icons/delete.png' alt='supprimer' width='20'>
                             </a>
                    </span>";
                    $corps.="</div>";
                }
                    
            } catch (PDOException $e) {
                echo "Erreur lors de l'exécution de la requête : ", $e->getMessage();
            } finally {
                // Fermeture de la connexion et libération de la ressource
                $stmt = null;
                $connection = null;
            }
            $zonePrincipale = $corps;
            break;

        case "rechercher" : 
        // Affichage du formulaire de recherche
        $tab = '<div class = "search-container">
                    <form action="index.php?action=search" method="post" class = "search-form">
                        <div class = "search-input-group">
                            
                            <input type="text" id="mots_cles" name="mots_cles" placeholder="Nom, téléphone, marque, ..." class = "search-input" required>
                            <br><br>
                            <button type="submit" class = "search-button">Rechercher</button>
                        </div>    
                    </form>
                </div>';
        
        $corps = $tab;
        $zonePrincipale=$corps ;   
        break;
        
        case "apropos" : 
            /*Page "À propos" contenant les informations sur le projet
            ** Information personnelle 
            ** Point réalisés dans le projet
            */
            $corps = "<div class='l-details'>
                <h2>À propos de ce projet</h2>

                <section class='info-etudiant'>
                    <h3>Informations de l'étudiant</h3>
                    <ul>
                        <li><strong>Nom :</strong> HAILI</li>
                        <li><strong>Prénom :</strong> Rayane</li>
                        <li><strong>Numéro étudiant :</strong> 22409411</li>
                        <li><strong>Groupe de TP :</strong> 4A</li>
                    </ul>
                </section>
            
            
                <section class='realisation'>
                    <h3>Fonctionnalités réalisées</h3>
                    <ul>
                        <li>Liste d'objet, affichables indépendamment</li>
                        <li>Utilisation de classe pour la manipulation d'objet</li>
                        <li>Gestion de la BD avec PHP</li>
                        <li> Création d'objets </li>
                        <li>Modification d'objets </li>
                        <li>Suppression d'objets </li>
                        <li>Système de recherche/filtrage</li>
                    </ul>
                </section>
            </div>";

            $zonePrincipale=$corps ;
            break;

        default:
            $zonePrincipale = "";
            break;
}

// Inclusion du squelette HTML
include("squelette.php");
?>
