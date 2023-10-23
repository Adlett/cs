<?php

use Illuminate\Routing\Router;

Admin::routes();

Route::group([
    'prefix'        => config('admin.route.prefix'),
    'namespace'     => config('admin.route.namespace'),
    'middleware'    => config('admin.route.middleware'),
    'as'            => config('admin.route.prefix') . '.',
], function (Router $router) {

    $router->get('/', 'HomeController@index')->name('home');
    $router->resource('/countries', 'CountryController');
    $router->resource('/cities', 'CityController');
    $router->resource('/leagues', 'LeagueController');
    $router->get('/matches', 'MatchController@index');
    $router->get('/matches/create', 'MatchController@create');
    $router->post('/matches', 'MatchController@store');

});
