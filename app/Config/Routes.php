<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Public portfolio
$routes->get('/', 'Home::index');
$routes->get('about', 'Home::about');
$routes->get('experience', 'Home::experience');
$routes->get('skills', 'Home::skills');
$routes->get('education', 'Home::education');
$routes->get('contact', 'Home::contact');

// Authentication
$routes->get('login', 'Auth::login', ['as' => 'login']);
$routes->post('login', 'Auth::attempt');
$routes->post('logout', 'Auth::logout');

// Admin area (login required)
$routes->group('admin', ['filter' => 'auth', 'namespace' => 'App\Controllers\Admin'], static function (RouteCollection $routes): void {
    $routes->get('/', 'Dashboard::index');

    $routes->get('profile', 'Profile::edit');
    $routes->post('profile', 'Profile::update');

    $routes->get('account', 'Account::edit');
    $routes->post('account', 'Account::update');


    // Experience photos
    $routes->post('experiences/(:num)/photos', 'Experiences::uploadPhotos/$1');
    $routes->post('experiences/photos/(:num)', 'Experiences::updatePhoto/$1');
    $routes->post('experiences/photos/(:num)/delete', 'Experiences::deletePhoto/$1');

    // CRUD for each portfolio list
    foreach (['experiences' => 'Experiences', 'skills' => 'Skills', 'highlights' => 'Highlights', 'affiliations' => 'Affiliations'] as $slug => $controller) {
        $routes->get($slug, "{$controller}::index");
        $routes->get("{$slug}/new", "{$controller}::new");
        $routes->post($slug, "{$controller}::create");
        $routes->get("{$slug}/(:num)/edit", "{$controller}::edit/\$1");
        $routes->post("{$slug}/(:num)", "{$controller}::update/\$1");
        $routes->post("{$slug}/(:num)/delete", "{$controller}::delete/\$1");
    }
});
