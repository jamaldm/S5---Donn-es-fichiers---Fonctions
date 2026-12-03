<?php 

/**
 * function get projects from json file 
 */

function get_projets() {
$chemin= __DIR__. '/data/projets.json';

if (!file_exists($chemin))
    {
        return[];
    }
$json = file_get_contents($chemin);
$projets = json_decode($json,true);
return is_array ($projets)? ($projets): [];
}