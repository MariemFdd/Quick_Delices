-- MySQL Workbench Synchronization
-- Generated: 2020-07-08 02:08
-- Model: New Model
-- Version: 1.0
-- Project: Name of the project
-- Author: meriem

SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0;
SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0;
SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION';

CREATE SCHEMA IF NOT EXISTS `quick_delices_DB` DEFAULT CHARACTER SET utf8 ;

CREATE TABLE IF NOT EXISTS `quick_delices_DB`.`Personne` (
  `idPersonne` INT(11) NOT NULL AUTO_INCREMENT,
  `nom` VARCHAR(45) NOT NULL,
  `prenom` VARCHAR(45) NOT NULL,
  `email` VARCHAR(45) NOT NULL,
  `adresse` VARCHAR(45) NOT NULL,
  `tel` VARCHAR(45) NOT NULL,
  PRIMARY KEY (`idPersonne`))
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8;

CREATE TABLE IF NOT EXISTS `quick_delices_DB`.`Admin` (
  `loginAdmin` VARCHAR(45) NOT NULL,
  `mdpAdmin` VARCHAR(45) NOT NULL,
  `idPersonne` INT(11) NOT NULL,
  PRIMARY KEY (`idPersonne`),
  CONSTRAINT `fk_Admin_Personne1`
    FOREIGN KEY (`idPersonne`)
    REFERENCES `quick_delices_DB`.`Personne` (`idPersonne`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8;

CREATE TABLE IF NOT EXISTS `quick_delices_DB`.`Ingredient` (
  `idIngredient` INT(11) NOT NULL AUTO_INCREMENT,
  `libelleIngredient` VARCHAR(45) NOT NULL,
  `quantiteIngredient` INT(11) NOT NULL,
  `prixIngredient` DOUBLE NOT NULL,
  PRIMARY KEY (`idIngredient`))
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8;

CREATE TABLE IF NOT EXISTS `quick_delices_DB`.`Paiement_CB` (
  `idPaiement_CB` INT(11) NOT NULL AUTO_INCREMENT,
  `montant` DOUBLE NOT NULL,
  `datePaiement` DATE NOT NULL,
  PRIMARY KEY (`idPaiement_CB`))
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8;

CREATE TABLE IF NOT EXISTS `quick_delices_DB`.`Commentaire` (
  `idCommentaire` INT(11) NOT NULL AUTO_INCREMENT,
  `contenuCom` VARCHAR(45) NOT NULL,
  `dateCom` DATE NOT NULL,
  `noteCom` INT(11) NOT NULL,
  `idPersonne` INT(11) NOT NULL,
  PRIMARY KEY (`idCommentaire`),
  INDEX `fk_Commentaire_Client2_idx` (`idPersonne` ASC) VISIBLE,
  CONSTRAINT `fk_Commentaire_Client2`
    FOREIGN KEY (`idPersonne`)
    REFERENCES `quick_delices_DB`.`Client` (`idPersonne`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8;

CREATE TABLE IF NOT EXISTS `quick_delices_DB`.`Client` (
  `loginClient` VARCHAR(45) NOT NULL,
  `mdpClient` VARCHAR(45) NOT NULL,
  `idPersonne` INT(11) NOT NULL,
  `Admin_idPersonne` INT(11) NOT NULL,
  PRIMARY KEY (`idPersonne`),
  INDEX `fk_Client_Admin2_idx` (`Admin_idPersonne` ASC) VISIBLE,
  CONSTRAINT `fk_Client_Personne2`
    FOREIGN KEY (`idPersonne`)
    REFERENCES `quick_delices_DB`.`Personne` (`idPersonne`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION,
  CONSTRAINT `fk_Client_Admin2`
    FOREIGN KEY (`Admin_idPersonne`)
    REFERENCES `quick_delices_DB`.`Admin` (`idPersonne`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8;

CREATE TABLE IF NOT EXISTS `quick_delices_DB`.`Facture` (
  `idFacture` INT(11) NOT NULL AUTO_INCREMENT,
  `dateFacture` DATE NOT NULL,
  `idCommande` INT(11) NOT NULL,
  PRIMARY KEY (`idFacture`),
  INDEX `fk_Facture_Commande2_idx` (`idCommande` ASC) VISIBLE,
  CONSTRAINT `fk_Facture_Commande2`
    FOREIGN KEY (`idCommande`)
    REFERENCES `quick_delices_DB`.`Commande` (`idCommande`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8;

CREATE TABLE IF NOT EXISTS `quick_delices_DB`.`Panier` (
  `idPanier` INT(11) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`idPanier`))
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8;

CREATE TABLE IF NOT EXISTS `quick_delices_DB`.`Plat` (
  `idPlat` INT(11) NOT NULL AUTO_INCREMENT,
  `libellePlat` VARCHAR(45) NOT NULL,
  `typePlat` VARCHAR(45) NOT NULL,
  `quantitePlat` INT(11) NOT NULL,
  `prixPlat` DOUBLE NOT NULL,
  `idIngredient` INT(11) NOT NULL,
  `idPanier` INT(11) NULL DEFAULT NULL,
  `imgPlat` VARCHAR(255) NULL DEFAULT NULL,
  PRIMARY KEY (`idPlat`),
  INDEX `fk_Plat_Ingredient2_idx` (`idIngredient` ASC) VISIBLE,
  INDEX `fk_Plat_Panier1_idx` (`idPanier` ASC) VISIBLE,
  CONSTRAINT `fk_Plat_Ingredient2`
    FOREIGN KEY (`idIngredient`)
    REFERENCES `quick_delices_DB`.`Ingredient` (`idIngredient`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION,
  CONSTRAINT `fk_Plat_Panier1`
    FOREIGN KEY (`idPanier`)
    REFERENCES `quick_delices_DB`.`Panier` (`idPanier`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8;

CREATE TABLE IF NOT EXISTS `quick_delices_DB`.`Livraison` (
  `idLivraison` INT(11) NOT NULL AUTO_INCREMENT,
  `dateLivraison` DATE NOT NULL,
  `idCommande` INT(11) NOT NULL,
  PRIMARY KEY (`idLivraison`),
  INDEX `fk_Livraison_Commande2_idx` (`idCommande` ASC) VISIBLE,
  CONSTRAINT `fk_Livraison_Commande2`
    FOREIGN KEY (`idCommande`)
    REFERENCES `quick_delices_DB`.`Commande` (`idCommande`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8;

CREATE TABLE IF NOT EXISTS `quick_delices_DB`.`Commande` (
  `idPersonne` INT(11) NOT NULL,
  `idPlat` INT(11) NOT NULL,
  `idCommande` INT(11) NOT NULL AUTO_INCREMENT,
  `DateCommande` DATE NOT NULL,
  `idPaiement_CB` INT(11) NOT NULL,
  INDEX `fk_Client_has_Plat_Plat2_idx` (`idPlat` ASC) VISIBLE,
  INDEX `fk_Client_has_Plat_Client2_idx` (`idPersonne` ASC) VISIBLE,
  PRIMARY KEY (`idCommande`),
  INDEX `fk_Commande_Paiement_CB2_idx` (`idPaiement_CB` ASC) VISIBLE,
  CONSTRAINT `fk_Client_has_Plat_Client2`
    FOREIGN KEY (`idPersonne`)
    REFERENCES `quick_delices_DB`.`Client` (`idPersonne`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION,
  CONSTRAINT `fk_Client_has_Plat_Plat2`
    FOREIGN KEY (`idPlat`)
    REFERENCES `quick_delices_DB`.`Plat` (`idPlat`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION,
  CONSTRAINT `fk_Commande_Paiement_CB2`
    FOREIGN KEY (`idPaiement_CB`)
    REFERENCES `quick_delices_DB`.`Paiement_CB` (`idPaiement_CB`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8;


SET SQL_MODE=@OLD_SQL_MODE;
SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS;
SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS;
