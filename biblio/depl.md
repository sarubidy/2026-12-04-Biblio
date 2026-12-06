# Choses a faire pour que le deployement se passe bien

Car on utilise des sous repertoire il faut configurer des choses

En premier lieux :
+ deplacer index.php et .htaccess de public vers la racine du projet

## Ajouter une ligne RewriteBase dans .htaccess

a patir de localhost il faut mettre le nom de repertoire depuis le root directory 
c'est a dire par exemple si on a projet dans xampp -> dans htdocs , on devra mettre 
/nom_repertoire si il y des sous_repertoire /repertoire/sous_repertoire
Dans notre cas c'est /ETU00XXXX/Repertoire

Et dans mon cas :

```.htaccess

RewriteBase /ETU003951/Livraison

```

## Modification dans index.php

+ definir un BASE_URL dedans , dynamiquement
+ modifier l'url qui mene vers bootstrap.php

```php

define('BASE_URL', rtrim(dirname($_SERVER['SCRIPT_NAME']), '/'));
require(__DIR__. $ds . 'app' . $ds . 'config' . $ds . 'bootstrap.php');

```

## modification dans config.php

Ne pas oublier de pas mettre la base url ici :

```php

$app->set('flight.base_url', BASE_URL ,); 

```

Il faut modifier le nom de la database , mot de passe et user 

Dans mon cas 

```php

	'database' => [
		'host'     => 'localhost',
		'dbname'   => 'db_s2_ETU003951',   
		'user'     => 'ETU003951', 
		'password' => 'asdfasdf',
        // je ne vais pas mettre mon vrai mot de passe :3 
	],

```

## Bonne pratique
Utiliser la base url sur les liens html pour ne pas avoir de probleme

```php

<a href="<?= BASE_URL ?>/test"> Test </a>

```

Comme ca on a plus besoin de modifier les liens suivant la maniere dont on va deployer le projet