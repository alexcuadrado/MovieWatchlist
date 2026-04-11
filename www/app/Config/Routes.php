<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->get('/sign-up', 'AuthController::signUp');
$routes->post('/sign-up', 'AuthController::attemptSignUp');

$routes->get('/sign-in', 'AuthController::signIn');
$routes->post('/sign-in', 'AuthController::attemptSignIn');
$routes->get('/sign-out', 'AuthController::signOut', ['filter' => 'auth']);

$routes->group('', ['filter' => 'auth'], static function ($routes) {
	$routes->get('/movies', 'MoviesController::index');
	$routes->get('/movie/(:segment)', 'MoviesController::details/$1');
	$routes->post('/movie/(:segment)', 'MoviesController::addComment/$1');

	$routes->post('/favorites', 'MoviesController::toggleFavorite');
	$routes->get('/favorites', 'MoviesController::favorites');

	$routes->post('/shared', 'MoviesController::toggleShared');
	$routes->get('/shared', 'MoviesController::shared');
});
