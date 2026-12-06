<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Public directory
$routes->get('/', 'Home::index');
$routes->get('search', 'Home::search');
$routes->get('profile/(:segment)', 'Home::profile/$1');

// Authentication
$routes->get('register', 'Auth::register');
$routes->post('register', 'Auth::attemptRegister');
$routes->get('verify', 'Auth::verify');
$routes->post('verify', 'Auth::attemptVerify');
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attemptLogin');
$routes->get('logout', 'Auth::logout');
$routes->get('forgot-password', 'Auth::forgot');
$routes->post('forgot-password', 'Auth::sendReset');
$routes->get('change-password', 'Auth::changePassword');
$routes->post('change-password', 'Auth::attemptChangePassword');

// Authenticated dashboard
$routes->group('dashboard', ['filter' => 'auth'], static function (RouteCollection $routes): void {
    $routes->get('/', 'Dashboard::index');
    $routes->get('account', 'Dashboard::account');
    $routes->post('account', 'Dashboard::updateAccount');

    $routes->get('basic-info', 'Dashboard::basicInfo');
    $routes->post('basic-info', 'Dashboard::updateBasicInfo');

    $routes->get('summary', 'Dashboard::summary');
    $routes->post('summary', 'Dashboard::updateSummary');

    $routes->get('portfolio', 'Dashboard::portfolio');
    $routes->post('portfolio', 'Dashboard::savePortfolio');
    $routes->post('portfolio/delete/(:num)', 'Dashboard::deletePortfolio/$1');

    $routes->get('education', 'Dashboard::education');
    $routes->post('education', 'Dashboard::saveEducation');
    $routes->post('education/delete/(:num)', 'Dashboard::deleteEducation/$1');

    $routes->get('employment', 'Dashboard::employment');
    $routes->post('employment', 'Dashboard::saveEmployment');
    $routes->post('employment/delete/(:num)', 'Dashboard::deleteEmployment/$1');

    $routes->get('certification', 'Dashboard::certification');
    $routes->post('certification', 'Dashboard::saveCertification');
    $routes->post('certification/delete/(:num)', 'Dashboard::deleteCertification/$1');

    $routes->get('skills', 'Dashboard::skills');
    $routes->post('skills', 'Dashboard::saveSkill');
    $routes->post('skills/delete/(:num)', 'Dashboard::deleteSkill/$1');

    $routes->get('languages', 'Dashboard::languages');
    $routes->post('languages', 'Dashboard::saveLanguage');
    $routes->post('languages/delete/(:num)', 'Dashboard::deleteLanguage/$1');

    $routes->get('membership', 'Dashboard::membership');
    $routes->post('membership', 'Dashboard::saveMembership');
    $routes->post('membership/delete/(:num)', 'Dashboard::deleteMembership/$1');

    $routes->get('honors', 'Dashboard::honors');
    $routes->post('honors', 'Dashboard::saveHonor');
    $routes->post('honors/delete/(:num)', 'Dashboard::deleteHonor/$1');

    $routes->get('hobbies', 'Dashboard::hobbies');
    $routes->post('hobbies', 'Dashboard::saveHobby');
    $routes->post('hobbies/delete/(:num)', 'Dashboard::deleteHobby/$1');

    $routes->get('references', 'Dashboard::references');
    $routes->post('references', 'Dashboard::saveReference');
    $routes->post('references/delete/(:num)', 'Dashboard::deleteReference/$1');

    $routes->get('cv', 'Dashboard::downloadCv');
});

// Vanity profile URLs (keep last so named routes win).
$routes->get('/(:segment)', 'Home::profile/$1');
