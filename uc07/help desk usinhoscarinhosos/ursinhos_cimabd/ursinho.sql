create database ursinhos_carinhosos;
use ursinhos_carinhosos;

create table usuarios (
    id_usuario int primary key auto_increment,
    nome varchar(120),
    email varchar(120) unique,
    senha varchar(100),
    perfil varchar(50)
);

create table chamados (
    id_chamado int primary key auto_increment,
    titulo varchar(90),
    categoria varchar(90), 
    descricao longtext, 
    id_usuario int,
    status_chamado varchar(50),
    descricao_tecnico longtext,
    valor double,
    constraint fkchamadousuario foreign key (id_usuario) references usuarios (id_usuario)
);

insert into usuarios (nome, email, senha, perfil) values 
('gustavo', 'gustavo@gmail.com', '123456', 'Adm');

UPDATE usuarios 
SET 
    senha = MD5('123456')
WHERE
    email = 'gustavo@gmail.com';
