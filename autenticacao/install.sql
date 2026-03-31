create table usuarios(
	ID_USUARIOS int(10) auto_increment primary key not null,
	NOME varchar(250) not null,
	USUARIO varchar(60) not null,
	EMAIL varchar(200) not null,
	SENHA varchar(16) not null
);

insert into usuarios (ID_USUARIOS, NOME, USUARIO, EMAIL, SENHA) values (null, 'Administrador', 'Renato', 'renatolimaandrade2006@gmail.com', 'renato557');

create table projetos(
	ID_PROJETO int(10) auto_increment primary key not null,
	ID_USUARIOS int not null,
	TITULO varchar(40) not null,
	DATA_INICIO varchar(10) not null,
	DESCRICAO longtext not null
);
