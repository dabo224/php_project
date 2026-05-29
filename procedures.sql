-- Procédures stockées pour la gestion de la base de données AppiV24

Use AppiV24;

DELIMITER //;
drop PROCEDURE IF EXISTS insertionclient;
-- Création de la procédure d'insertion des clients
CREATE PROCEDURE insertionclient(pnom varchar(20),psexe varchar(10),pville varchar(20),ptel bigint,pphoto varchar(34))
begin
    insert into clients(libelle,sexe,adresse,tel,photo)
    values(pnom,psexe,pville,ptel,pphoto);
end//
call insertionclient('Delamou','Homme','Hafia',623435679,'photo.jpg');
SELECT * from clients;


-- Création de la procédure d'insertion des comptes
CREATE PROCEDURE insertioncomptes(pnumcompte varchar(12),
    pcodeclient int)
begin
    insert into comptes(numcompte,codeclient)
    values(pnumcompte,pcodeclient);
end//

-- Création de la procédure des versements
CREATE PROCEDURE insertionversement(pnumcompte varchar(12),pB20000 int,pB10000 int,pB5000 int,pB2000 int,
    pB1000 int,pB500 int)
begin
    insert into versements(numcompte,B20000,B10000,B5000,B2000,B1000,B500,montant) values(
    pnumcompte,pB20000,pB10000,pB5000,pB2000,pB1000,pB500,pB20000*20000+pB10000*10000
    +pB5000*5000+pB2000*2000+pB1000*1000+pB500*500);
end//

-- Création de la procédure des retraits
CREATE PROCEDURE insertionretraits(pnumcompte varchar(12),pB20000 int,pB10000 int,pB5000 int,pB2000
    int,pB1000 int,pB500 int)
begin
    insert into Retraits(numcompte,B20000,B10000,B5000,B2000,B1000,B500,montant)
    values(pnumcompte,pB20000,pB10000,pB5000,pB2000,pB1000,pB500,pB20000*20000+pB10000*10000+pB5000*5000+pB2000*2000+pB1000*100
    0+pB500*500);
end//
