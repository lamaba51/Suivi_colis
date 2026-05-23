/*==============================================================*/
/* Nom de SGBD :  MySQL 5.0                                     */
/* Date de création :  25/03/2026 13:45:30                      */
/*==============================================================*/


drop table if exists Commune;

drop table if exists Contrat;

drop table if exists Locataire;

drop table if exists Logement;

drop table if exists Quartier;

drop table if exists TypeLogement;

/*==============================================================*/
/* Table : Commune                                              */
/*==============================================================*/
create table Commune
(
   codeCom              int not null,
   nomCom               varchar(254),
   nbrHabitCom          int,
   distanceComAgence    int,
   primary key (codeCom)
);

/*==============================================================*/
/* Table : Contrat                                              */
/*==============================================================*/
create table Contrat
(
   idContrat            int not null,
   idLoc                int not null,
   idLogment            int not null,
   dateDeb              datetime,
   dateFin              datetime,
   loyer                int,
   primary key (idContrat),
   key AK_Identifiant_2 (idContrat)
);

/*==============================================================*/
/* Table : Locataire                                            */
/*==============================================================*/
create table Locataire
(
   idLoc                int not null,
   nomLoc               varchar(254),
   prenomLoc            varchar(254),
   dateNasissLoc        datetime,
   telLoc               varchar(254),
   primary key (idLoc)
);

/*==============================================================*/
/* Table : Logement                                             */
/*==============================================================*/
create table Logement
(
   idLogment            int not null,
   codeType             int not null,
   idQuar               int not null,
   nom                  varchar(254),
   superficieLog        int,
   adresseLog           varchar(254),
   statutLog            varchar(254),
   primary key (idLogment),
   key AK_idLog (idLogment),
   key AK_idLogement (idLogment)
);

/*==============================================================*/
/* Table : Quartier                                             */
/*==============================================================*/
create table Quartier
(
   idQuar               int not null,
   codeCom              int not null,
   nomQuar              varchar(254),
   primary key (idQuar)
);

/*==============================================================*/
/* Table : TypeLogement                                         */
/*==============================================================*/
create table TypeLogement
(
   codeType             int not null,
   libelle              varchar(254),
   somForfait           int,
   primary key (codeType)
);

alter table Contrat add constraint FK_concerner foreign key (idLogment)
      references Logement (idLogment) on delete restrict on update restrict;

alter table Contrat add constraint FK_signer foreign key (idLoc)
      references Locataire (idLoc) on delete restrict on update restrict;

alter table Logement add constraint FK_avoir foreign key (codeType)
      references TypeLogement (codeType) on delete restrict on update restrict;

alter table Logement add constraint FK_situer foreign key (idQuar)
      references Quartier (idQuar) on delete restrict on update restrict;

alter table Quartier add constraint FK_appartient foreign key (codeCom)
      references Commune (codeCom) on delete restrict on update restrict;

