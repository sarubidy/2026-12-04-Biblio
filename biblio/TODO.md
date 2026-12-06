
+ [ ] conception base de données
	+ [x] rôles
		+ [x] id
		+ [x] nom_rôle
	+ [x] utilisateurs
		+ [x] id
		+ [x] nom
		+ [x] prénom
		+ [x] mail
		+ [x] hashcode ( du mot de passe )
		+ [x] nom_user
		+ [x] id_rôle
	+ [x] catégories
		+ [x] nom 
		+ [x] id
	+ [x] status_objet
		+ [x] nom
		+ [x] id
	+ [x] objet 
		+ [x] id
		+ [x] propriétaire
		+ [x] nom
		+ [x] cat_id
		+ [x] status_id
		+ [x] description
		+ [x] prix_estim
	+ [X] proposition
		+ [X] id
		+ [X] date_proposition
		+ [X] id_prop (objet proposée)
		+ [X] id_dest (objet objectif)
		+ [X] id_prop_user (utilisateur qui propose)
		+ [X] id_dest_user (utilisateur qui reçoit la proposition)
	+ [X] transaction
		+ [X] id
		+ [X] id_prop_user (nouveau proprio)
		+ [X] id_dest_user (ancien proprio)
		+ [X] date_transaction
		+ [X] id_prop (objet propose)
		+ [X] id_dest (objet reçu)
+ [ ] pages a faire (et composants)
	+ [ ] page login(admin)
		+ [ ] champs:
			+ [ ] email 
			+ [ ] mot de passe
		+ [ ] check_admin(email, mot_de_passe)
		+ [ ] success --> rediriger gestion administrateur 
		+ [ ] fail --> message d'erreur

	+ [ ] modele
		+ [ ]  header 
			+ [ ]  navbar
			+ [ ]  information compte
		+ [ ] footer

	+ [ ] page gestion administrateur :
		+ [ ]  CRUD categorie
			+ [ ]  Create
			+ [ ]  Replace
			+ [ ]  Update
			+ [ ]  delete
			
	+ [ ] page inscription  utilisateur :
			+ [ ] champs:
				+ [ ] nom
				+ [ ] prénom
				+ [ ] email
				+ [ ] mot de passe
	+ [ ] page login 
		+ [ ] champs:
			+ [ ] email 
			+ [ ] mot de passe
		+ [ ] check_user(email, mot_de_passe)
		+ [ ] success --> rediriger gestion object d ' utilisateur
		+ [ ] fail --> message d'erreur 
	+ [ ] page gestion d object d ' utilisateur : 
		+ [ ] liste des objets de l'utilisateur
			+ [ ] CRUD Object :
			+ [ ] description object :
				+ [ ] nom
				+ [ ] catégorie
				+ [ ] état
				+ [ ] prix estimé
				+ [ ] description
				+ [ ] images
	+ [ ] page liste  d ' objects des autres utilisateurs :
		+ [ ] liste des objets de tous les utilisateurs
		+ [ ] possibilité de faire une proposition d ' échange 
			+ [ ] choix de l ' objet proposé
			+ [ ] choix de l ' objet objectif
			+ [ ] validation de la proposition
	+ [ ] page echanges de objects avec les autres utilisateurs :
		+ [ ] liste des propositions d ' échange faites par l ' utilisateur
		+ [ ] liste des propositions d ' échange reçues par l ' utilisateur
		+ [ ] possibilité de valider ou refuser une proposition d ' échange reçue
		
	+ [x] accueil liste des objets (juste)
	+ [x] navbar 
		+ [] information compte
		+ [x] liste objet
		+ [ ] liste des propositions
		+ [ ] déconnexion
+ [ ] 