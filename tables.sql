-- Création de la base de données
Create database AppiV24 charset=utf8 collate=utf8_general_ci;


-- Utilisation de la base de données
Use AppiV24;
SHOW TABLEs;
DESC clients;
-- Chaîne de création de la table Clients
CREATE TABLE Clients (
    CodeClient int unsigned NOT NULL AUTO_INCREMENT,
    Libelle varchar(25) DEFAULT NULL,
    Sexe enum('Femme','Homme') DEFAULT NULL,
    Adresse varchar(20) DEFAULT NULL,
    Tel decimal(12,0) DEFAULT NULL,
    Photo blob,
    PRIMARY KEY (CodeClient)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
 ALTER TABLE CLIENTS MODIFY PHOTO varchar(34);
-- Chaîne de création de la table Comptes
CREATE TABLE Comptes (
    numcompte varchar(12) NOT NULL,
    CodeClient int unsigned DEFAULT NULL,
    DateCreation timestamp NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (numcompte),
    CONSTRAINT Fk_CodeClient FOREIGN KEY (CodeClient) REFERENCES Clients (CodeClient) On delete cascade on update cascade
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Chaîne de création de la table Retraits
CREATE TABLE Retraits (
    NumeroBordereau int(10) unsigned NOT NULL AUTO_INCREMENT,
    numcompte varchar(12) DEFAULT NULL,
    B20000 int NOT NULL,
    B10000 int NOT NULL,
    B5000 int NOT NULL,
    B2000 int NOT NULL,
    B1000 int NOT NULL,
    B500 int NOT NULL,
    Montant bigint NOT NULL,
    DateRetrait timestamp NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (NumeroBordereau),
    CONSTRAINT fk_numcompte2 FOREIGN KEY (numcompte) REFERENCES Comptes (numcompte) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Chaîne de création de la table Versements
CREATE TABLE Versements (
    NumeroBordereau int unsigned NOT NULL AUTO_INCREMENT,
    numcompte varchar(12) DEFAULT NULL,
    B20000 int NOT NULL,
    B10000 int NOT NULL,
    B5000 int NOT NULL,
    B2000 int NOT NULL,
    B1000 int NOT NULL,
    B500 int NOT NULL,
    montant bigint DEFAULT NULL,
    DateVersement timestamp NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (NumeroBordereau),
    CONSTRAINT fk_numcompte FOREIGN KEY (numcompte) REFERENCES Comptes (numcompte) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;



SHOW TABLEs;
DESC CLIENTS;
SELECT * FROM CLIENTS;