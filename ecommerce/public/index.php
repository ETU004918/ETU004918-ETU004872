<?php
// public/index.php 
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../app/models/categorie.php';
require __DIR__ . '/../app/models/produit.php';

Flight::set('flight.views.path', __DIR__ . '/../app/views');

Flight::register('db', 'PDO', ['sqlite:' . __DIR__ . '/../data/shop.db'], function ($pdo) {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
});


function page($vue, $donnees = []) {
    $titre = $donnees['titre'] ?? 'Hexashop';
    $donnees['categories'] = liste_categories();
    Flight::render('partials/header', $donnees, 'header');
    Flight::render('partials/footer', $donnees, 'footer');
    Flight::render($vue, $donnees, 'contenu');
    Flight::render('layout', ['titre' => $titre]);
}

Flight::route('/', function () {
    page('home', ['titre' => 'Accueil']);
});


Flight::route('/produits', function () {
    page('produits', ['titre' => 'Produits']);
});

Flight::route('/produit/@id:[0-9]+', function ($id) {
    page('fiche', ['titre' => 'Produit']);
});

Flight::start();