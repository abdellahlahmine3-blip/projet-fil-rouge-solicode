<?php

function get_menu() {

    $fichier = __DIR__ . '/data/data.json';

    // 1. Vérification de sécurité
    if (!file_exists($fichier)) {
        return [];
    }

    // 2. Lecture du fichier JSON
    $contenu_json = file_get_contents($fichier);

    // 3. Décodage en tableau associatif
    $collection = json_decode($contenu_json, true);

    // 4. Renvoi des données ou d'un tableau vide en cas d'erreur
    return is_array($collection) ? $collection : [];
}

function get_categories() {

    $fichier = __DIR__ . '/data/data.json';

    // 1. Vérification de sécurité
    if (!file_exists($fichier)) {
        return [];
    }

    // 2. Lecture du fichier JSON
    $contenu_json = file_get_contents($fichier);

    // 3. Décodage en tableau associatif
    $collection = json_decode($contenu_json, true);

    // 4. Renvoi des données ou d'un tableau vide en cas d'erreur
    return is_array($collection['categories']?? null) ? $collection['categories'] : [];
}

function get_socials() {

    $fichier = __DIR__ . '/data/data.json';

    // 1. Vérification de sécurité
    if (!file_exists($fichier)) {
        return [];
    }

    // 2. Lecture du fichier JSON
    $contenu_json = file_get_contents($fichier);

    // 3. Décodage en tableau associatif
    $collection = json_decode($contenu_json, true);

    // 4. Renvoi des données ou d'un tableau vide en cas d'erreur
    return is_array($collection) ? $collection : [];
}

?>