<?php

 // Variable contenant l'identifiant de la location
$id = null;


 // Variable contenant la marque du véhicule
$marque = null;


 // Variable contenant le modèle du véhicule
$modele = null;


 // Variable contenant le numéro d'immatriculation du véhicule
$num_immatriculation = null;


 // Variable contenant le nom du client
$nom_client = null;


 // Variable contenant le téléphone du client
$telephone_client = null;


 // Variable contenant le numéro de permis du client
$num_permis = null;


 // Variable contenant la date de début de location
$date_debut = null;


 // Variable contenant la date de fin de location
$date_fin = null;


 // Variable contenant le prix de la location par jour
$prix = null;


 // Tableau contenant les messages d'erreur pour chaque champ
$erreur = ["id" => null, "nom_client" => null, "telephone_client" => null, "num_permis" => null,
            "marque" => null, "modele" => null, "num_immatriculation" => null,
            "date_debut" => null, "date_fin" => null, "prix" => null];


 // Fonction qui contrôle la validité d'une date

function controlerDate(string $valeur): bool {
    if (preg_match("/^(\d{1,2})[\/|\-|\.](\d{1,2})[\/|\-|\.](\d\d)(\d\d)?$/", $valeur, $regs)) {
        $jour = ($regs[1] < 10) ? "0" . $regs[1] : $regs[1];
        $mois = ($regs[2] < 10) ? "0" . $regs[2] : $regs[2];
        if ($regs[4]) {
            $an = $regs[3] . $regs[4];
        } else {
            return false;
        }
        return checkdate((int)$mois, (int)$jour, (int)$an);
    } else {
        return false;
    }
}

 // Fonction qui controle la validité d'un numéro de téléphone  

function controlerTel(string $valeur): bool {    
    $motif = '/^(0[1-9]\d{8}|\+33[1-9]\d{8})$/';
    // supprime tous les espaces et caractères non numériques sauf +
    $tel = preg_replace('/[^0-9+]/', '', $valeur);
    return preg_match($motif, $tel);
}


 // Fonction qui controle la validité d'une plaque d'immatriculation 

function controlerPlaque(string $plaque): bool {
    $motif = '/^[A-Z]{2}-[0-9]{3}-[A-Z]{2}$/';
    return preg_match($motif, $plaque);
}

// Fonction qui controle la validité d'un permis 

function controlerPermis(string $permis): bool {
    // Supprime les espaces
    $permis = preg_replace('/[^A-Z0-9]/', '',$permis);
    return preg_match('/^\d{2}[A-Z]{2}\d{2}[A-Z]{2}\d{2}[A-Z]\d$/', $permis);
}

 // Établit une connexion à la base de données

function connecter(): ?PDO
{
    require_once('../../../private/cache_tp9/config.php');

    // Options de connexion
    $options = [
        PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8",
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ];

    // Connexion à la base de données
    try {
        $dsn = DB_HOST . DB_NAME;
        $connection = new PDO($dsn, DB_USER, DB_PASS, $options);
        return $connection;
    } catch (PDOException $e) {
        echo "Connexion à MySQL impossible : ", $e->getMessage();
        return null;
    }
}

/**
 * Classe représentant une location de véhicule
 */
class LocationV {

    private int $id = 0; // Identifiant de la location
    

    private string $nom_client; // Nom du client
    

    private string $telephone_client; // Téléphone du client
    

    private string $num_permis; // Numéro de permis du client
    

    private string $marque; // Marque du véhicule
    

    private string $modele; // Modèle du véhicule
    

    private string $num_immatriculation; // Numéro d'immatriculation du véhicule
    

    private string $date_debut; // Date de début de location
    

    private string $date_fin; // Date de fin de location
    

    private float $prix; // Prix de la location par jour

    
     // Constructeur de la classe LocationV

    public function __construct(string $nom_client, string $telephone_client, string $num_permis, string $marque, string $modele, string $num_immatriculation, string $date_debut, string $date_fin, float $prix) {
        $this->setNom($nom_client);
        $this->setTelephone($telephone_client);
        $this->setPermis($num_permis);
        $this->setMarque($marque);
        $this->setModele($modele);
        $this->setImmatriculation($num_immatriculation);
        $this->setDateDebut($date_debut);
        $this->setDateFin($date_fin);
        $this->setPrix($prix);
    }

    
     // Setter qui définit l'identifiant de la location

    public function setId($id): void {
        $this->id = $id;
    }

    
     // setter qui définit le nom du client

    public function setNom($nom_client): void {
        $this->nom_client = $nom_client;
    }

    
     // Setter qui définit le téléphone du client
     
    public function setTelephone($telephone_client): void {
        $this->telephone_client = $telephone_client;
    }

    
     // Setter qui définit le numéro de permis du client

    public function setPermis($num_permis): void {
        $this->num_permis = $num_permis;
    }

    
     // Setter qui définit la marque du véhicule

    public function setMarque($marque): void {
        $this->marque = $marque;
    }

    
     // Setter qui définit le modèle du véhicule

    public function setModele($modele): void {
        $this->modele = $modele;
    }

    
     // Setter qui définit le numéro d'immatriculation du véhicule

    public function setImmatriculation($num_immatriculation): void {
        $this->num_immatriculation = $num_immatriculation;
    }

    
     // Setter qui définit la date de début de location

    public function setDateDebut($date_debut): void {
        $this->date_debut = $date_debut;
    }

    
     // Setter qui définit la date de fin de location

    public function setDateFin($date_fin): void {
        $this->date_fin = $date_fin;
    }

    
     // Setter qui définit le prix de la location par jour

    public function setPrix($prix): void {
        $this->prix = $prix;
    }

    
     // Fonction qui retourne l'identifiant de la location

    public function getId(): int {
        return $this->id;
    }

    
     // Fonction qui retourne le nom du client

    public function getNom(): string {
        return $this->nom_client;
    }

    
     // Fonction  qui retourne le téléphone du client

    public function getTelephone(): string {
        return $this->telephone_client;
    }

    
     // Retourne le numéro de permis du client

    public function getPermis(): string {
        return $this->num_permis;
    }

    
     // Retourne la marque du véhicule

    public function getMarque(): string {
        return $this->marque;
    }

    
     // Retourne le modèle du véhicule

    public function getModele(): string {
        return $this->modele;
    }

    
     // Retourne le numéro d'immatriculation du véhicule
 
    public function getImmatriculation(): string {
        return $this->num_immatriculation;
    }

    
     // Retourne la date de début de location

    public function getDateDebut(): string {
        return $this->date_debut;
    }

    
     // Retourne la date de fin de location

    public function getDateFin(): string {
        return $this->date_fin;
    }

    
     // Retourne le prix de la location

    public function getPrix(): float {
        return $this->prix;
    }

    
     // Retourne les informations d'une location
  
    public function __toString(): string {
        $texte = "";
        $texte .= "<h2> Location n°".  $this->getId() ." : </h2>";  
        $texte .= "<ul> <li> Nom du client : " .$this->getNom()." </li> ";
        $texte .= "<li> téléphone du client : " .$this->getTelephone()."</li>" ;
        $texte .= "<li> numéro de permis du client : " .$this->getPermis()."</li>" ;
        $texte .= "<li> Marque : ". $this->getMarque()." </li> "; 
        $texte .= "<li> Modele : ". $this->getModele()."  </li>"; 
        $texte .= "<li> Plaque d'immatriculation : " .$this->getImmatriculation()." </li> ";  
        $texte .= "<li> Date debut de location : " .$this->getDateDebut()."</li>" ;
        $texte .= "<li> Date fin de location : " .$this->getDateFin()."</li>" ;
        $texte .= "<li> Prix de location : " .$this->getPrix()."€</li> </ul>" ;

        return $texte;
    }

    
     // Fonction qui sauvegarde la location dans la base de données

    public function sauvegarder() {
        try{
            $connection = connecter();
            $requete = "INSERT INTO LocationV SET nom_client = :nom_client ,
                                                telephone_client = :telephone_client,
                                                num_permis = :num_permis,
                                                marque = :marque,
                                                modele=:modele,
                                                num_immatriculation=:num_immatriculation,
                                                date_debut=:date_debut,
                                                date_fin=:date_fin,
                                                prix = :prix";

            $stmt = $connection->prepare($requete);

            $data = array(
                ':nom_client' => $this->getNom(),
                ':telephone_client' =>$this->getTelephone() ,
                ':num_permis' =>$this->getPermis() ,
                ':marque' => $this->getMarque(),
                ':modele' => $this->getModele(),
                ':num_immatriculation'=> $this->getImmatriculation(),
                ':date_debut' => $this->getDateDebut(),
                ':date_fin' => $this->getDateFin(),
                ':prix' => $this->getPrix(),
            );
            $res = $stmt->execute($data);

            if($res) {
                $id = $connection->lastInsertId();
                $this->setId($id);
            }

            return $res;
        }catch (PDOException $e) {
            echo "Erreur lors de l'insertion des données : ", $e->getMessage();
        }
    }

    
     // Fonction qui modifie les informations de la location dans la base de données


    public function modifier(string $nom_client, string $telephone_client, string $num_permis, string $marque, string $modele, string $num_immatriculation, string $date_debut, string $date_fin, float $prix): bool {
        try{
            if($this->getId() == 0) {
                return false;
            }

            $connection = connecter();
            $requete = "UPDATE LocationV SET nom_client = :nom_client ,
                                                telephone_client = :telephone_client,
                                                num_permis = :num_permis,
                                                marque = :marque,
                                                modele=:modele,
                                                num_immatriculation=:num_immatriculation,
                                                date_debut=:date_debut,
                                                date_fin=:date_fin,
                                                prix =:prix WHERE id =:id";
            $stmt = $connection->prepare($requete);

            $data = array(
                ':nom_client' =>$nom_client ,
                ':telephone_client'=> $telephone_client,
                'num_permis' => $num_permis,
                ':marque' => $marque,
                ':modele' => $modele,
                ':num_immatriculation' =>$num_immatriculation,
                ':date_debut' => $date_debut,
                ':date_fin' => $date_fin,
                ':prix' => $prix,
                ':id' => $this->getId(),
            );

            $res = $stmt->execute($data);
        
            return $res;
        }catch (PDOException $e) {
            echo "Erreur lors de la modification des données : ", $e->getMessage();
        }
    }

    
     // Supprime la location de la base de données

    public function supprimer(): bool {
        try {
            if($this->getId() == 0) {
                return false;
            }
            $connection = connecter();
            $requete = "DELETE FROM LocationV WHERE id=:id";
            $stmt = $connection->prepare($requete);

            $data = array(
                ':id' => $this->getId(),
            );

            $res = $stmt->execute($data);
        
            return $res;
        }catch (PDOException $e) {
            echo "Erreur lors de la suppression des données : ", $e->getMessage();
        }
    }


}
?>