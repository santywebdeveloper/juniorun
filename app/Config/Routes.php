<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');

$routes->get('/disclaimer', 'Home::disclaimer');
$routes->get('/event-rules-regulations', 'Home::eventRulesRegulations');
$routes->get('/privacy-policy', 'Home::privacyPolicy');
$routes->get('/about/juniorun', 'Home::aboutJuniorun');
$routes->get('/about/fit-kid-healthy-adult', 'Home::aboutFitKidHealthyAdult');
$routes->get('/contact-us', 'Home::contactUs');

$routes->get('/city/gurgaon', 'Home::cityEvents');
$routes->get('/city/new-delhi', 'Home::newDelhiEvents');
$routes->get('/city/jaipur', 'Home::jaipurEvents');

$routes->get('/events', 'Home::events');
$routes->get('/events/juniorun-gurgaon-2027', 'Home::singleEvent');
$routes->get('/events/juniorun-gurgaon-2027/bib-expo', 'Home::bibExpo');
$routes->get('/events/juniorun-gurgaon-2027/race-day-information', 'Home::raceDayInformation');
$routes->get('/events/juniorun-gurgaon-2027/faqs', 'Home::faqs');


$routes->group('admin', static function($routes){
    $routes->group('', [], static function($routes){
        $routes->view('example-page', 'example-page');
    });

    $routes->group('', [], static function($routes){
        $routes->view('example-auth', 'example-auth');
    });
});
