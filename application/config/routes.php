<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$route['default_controller'] = 'home';
$route['games'] = 'games/index';
$route['games/(:num)'] = 'games/detail/$1';
$route['admin'] = 'admin/index';
$route['admin/login'] = 'admin/login';
$route['admin/logout'] = 'admin/logout';
$route['admin/dashboard'] = 'admin_dashboard/index';
$route['admin/games'] = 'admin_games/index';
$route['admin/games/create'] = 'admin_games/create';
$route['admin/games/store'] = 'admin_games/store';
$route['admin/games/edit/(:num)'] = 'admin_games/edit/$1';
$route['admin/games/update/(:num)'] = 'admin_games/update/$1';
$route['admin/games/delete/(:num)'] = 'admin_games/delete/$1';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;
