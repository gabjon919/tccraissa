CREATE TABLE `cb_raissa`.`pessoa` (
  `idpessoa` INT NOT NULL AUTO_INCREMENT,
  `nome` VARCHAR(45) NULL,
  `endereco` VARCHAR(45) NULL,
  `bairro` VARCHAR(25) NULL,
  `cidade` VARCHAR(45) NULL,
  `uf` VARCHAR(2) NULL,
  `cep` VARCHAR(9) NULL,
  `email` VARCHAR(60) NULL,
  `senha` VARCHAR(12) NULL,
  `data_nascimento` DATE NULL,
  PRIMARY KEY (`idpessoa`));
