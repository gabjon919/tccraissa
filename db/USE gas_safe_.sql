USE gas_safe;  -- garante que estamos dentro do banco certo

id_usuario int(11) AI PK 
email varchar(30) 
nome varchar(50) 
senha varchar(30) 
cep varchar(9) 
uf varchar(2) 
bairro varchar(30) 
cidade varchar(50) 
rua varchar(40) 
numero int(11) 
id_dispositivo int(7)

CREATE TABLE telefone (
id_telefone int(11) auto_increment not null,
id_usuariofk int(11),
telefone varchar(14) not null,
primary key(id_telefone),
foreign key(id_usuariofk) references usuario(id_usuario)
);

CREATE TABLE dispositivo (
  id_dispositivo INT AUTO_INCREMENT PRIMARY KEY,
  status TINYINT(1) NOT NULL,  -- 1 = ativo, 0 = desativado
  data_compra DATE NOT NULL,
  id_usuario INT,
  FOREIGN KEY (id_usuario) REFERENCES usuario(id_usuario)
);

CREATE TABLE medida (
  id_medida INT AUTO_INCREMENT PRIMARY KEY,
  data DATE NOT NULL,
  hora TIME NOT NULL,
  ppm_gas DECIMAL(10,2) NOT NULL,
  quantidade_kg DECIMAL(10,2) NOT NULL,
  id_dispositivofk INT,
  FOREIGN KEY (id_dispositivofk) REFERENCES dispositivo(id_dispositivo)
);


USE gas_safe;  -- garante que estamos usando o banco correto

CREATE TABLE notificacao (
  id_notificacao INT AUTO_INCREMENT PRIMARY KEY,
  data DATE NOT NULL,
  hora TIME NOT NULL,
  tipo ENUM('vazamento','peso baixo') NOT NULL,
  nivel ENUM('critico','normal','atencao') NOT NULL,
  mensagem VARCHAR(255) NOT NULL,
  confirmacao_usuario TINYINT(1) DEFAULT 0,  -- 0 = não confirmado, 1 = confirmado
  id_usuario INT,
  id_dispositivo INT,
  FOREIGN KEY (id_usuario) REFERENCES usuario(id_usuario),
  FOREIGN KEY (id_dispositivo) REFERENCES dispositivo(id_dispositivo)
);

CREATE TABLE pix (
  id_pagamento INT AUTO_INCREMENT PRIMARY KEY,
  data_pagamento DATE NOT NULL,
  data_vencimento DATE NOT NULL,
  valor DECIMAL(10,2) NOT NULL,
  qr_code VARCHAR(255) NOT NULL,
  codigo_pix VARCHAR(100) NOT NULL,
  id_usuario INT,
  FOREIGN KEY (id_usuario) REFERENCES usuario(id_usuario)
);

CREATE TABLE cartao_credito (
  id_pagamento INT AUTO_INCREMENT PRIMARY KEY,
  data_pagamento DATE NOT NULL,
  data_vencimento DATE NOT NULL,
  valor DECIMAL(10,2) NOT NULL,
  nome_titular VARCHAR(100) NOT NULL,
  data_validade VARCHAR(7) NOT NULL,   -- formato MM/AAAA
  numero_cartao VARCHAR(20) NOT NULL,
  numero_parcelas INT NOT NULL,
  cvv VARCHAR(4) NOT NULL,
  id_usuario INT,
  FOREIGN KEY (id_usuario) REFERENCES usuario(id_usuario)
);