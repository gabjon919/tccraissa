CREATE TABLE `gas_safe`.`dispositivo` (
  `id_dispositivo` INT NOT NULL AUTO_INCREMENT,
  `status` VARCHAR(1) NULL,
  `data_compra` DATE NULL,
  `id_usuario` INT NULL,
  PRIMARY KEY (`id_dispositivo`));

ALTER TABLE `gas_safe`.`dispositivo` 
ADD COLUMN `nome` VARCHAR(30) NULL AFTER `id_usuario`,
ADD COLUMN `descricao_tecnica` VARCHAR(45) NULL AFTER `nome`;

//altera dado da tabela
UPDATE `gas_safe`.`dispositivo` SET `nome` = 'gas-safe', `descricao_tecnica` = ';

//consulta da interseçao entre duas tabelas//

SELECT usuario.nome, dispositivo.nome, dispositivo.data_compra FROM dispositivo inner join usuario 
on usuario.id_usuario = dispositivo.id_usuario;
