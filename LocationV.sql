DROP TABLE IF EXISTS `LocationV`;
CREATE TABLE LocationV (
  id INT NOT NULL PRIMARY KEY AUTO_INCREMENT,

  nom_client VARCHAR(50) NOT NULL,
  telephone_client VARCHAR(20) NOT NULL,  
  num_permis VARCHAR(30) NOT NULL,

  marque VARCHAR(30) NOT NULL,
  modele VARCHAR(30) NOT NULL,
  num_immatriculation VARCHAR(10) NOT NULL,

  date_debut DATE NOT NULL,
  date_fin DATE NOT NULL,
  prix float(10,2) NOT NULL

);

INSERT INTO LocationV (nom_client, telephone_client, num_permis,marque, modele, num_immatriculation,date_debut,date_fin,prix) VALUES

('Élodie', '0698765432', '13PL24MK56F9', 'Citroën', 'C4', 'GH-357-PL','2024-03-15', '2024-03-22',45.00),
('Dupont', '0611223344', '69BB12LY01D3','Peugeot', '208', 'AA-123-BB', '2024-07-01', '2024-07-08',60.00),


('Martin', '0788996655', '31DD45TO72M9','Renault', 'Clio', 'CC-456-DD', '2024-08-15', '2024-08-22',55.00),


('Ali', '0699887766', '13FF78MA23P5','Citroën', 'C3', 'EE-789-FF', '2024-09-10', '2024-09-17',50.00);