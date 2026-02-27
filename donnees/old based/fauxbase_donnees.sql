

create table debouches(
	id_debouches int,
	nom varchar(100),
	salaire int,
	categorie varchar(100), 
	primary key(id_debouches)
);

create table filieres(
	id_filieres int,
	nom varchar(100),
	domaine varchar(100),
	id_debouches int,
	primary key (id_filieres),
	foreign key (id_debouches) references(id_debouches) 
);


create table ecoles(
	id_ecoles int,
	nom varchar(100),
	effectif int,
	localisation varchar(100),
	primary key (id_ecoles)
);


create table utilisateurs(
	id_utilisateurs int,
	nom varchar(100),
	email varchar(100),
    phone int,
	commentaire varchar(1000),
	primary key (id_utilisateurs)

);

