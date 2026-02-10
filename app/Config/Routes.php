<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->get('/berita', function() {
    return view('berita');
});

$routes->get('/berita/details/(:any)', 'Berita::details/1');

$routes->get('/home', 'Home::index');



/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'Home::index');

$routes->get('/mahasiswa', 'Mahasiswa::index');          
$routes->get('/mahasiswa/create', 'Mahasiswa::create');  
$routes->post('/mahasiswa/store', 'Mahasiswa::store');   


$routes->get('/berita', function() {
    return view('berita_view');
});
$routes->get('/berita/details/(:any)', 'Berita::details/$1');
$routes->get('/home', 'Home::index');
$routes->get('/profil-NamaMahasiswa', 'NamaMahasiswa::index'); 