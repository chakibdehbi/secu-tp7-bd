<?php
// Connexion PDO partagée par toutes les pages (voir cours slides 77 et 81-82)
// Slide 77 : on utilise PDO (et non MySQLi) comme connecteur PHP-MySQL

// Configuration de la connexion au SGBD (voir cours slide 81)
$host     = "localhost";
$user     = "root";
$password = "";            // vide par défaut (voir cours slide 81)
$dbname   = "db_persons";  // BD créée à l'exo 4
$port     = 3306;

// Data Source Name (DSN) (voir cours slide 82)
$dsn = "mysql:host=".$host.";dbname=".$dbname.";port=".$port;

// Création d'une instance de la classe PDO : se connecte au SGBD (voir cours slide 82)
$pdo = new PDO($dsn, $user, $password);

// Lève une exception en cas d'erreur SQL (pour détecter les problèmes)
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
