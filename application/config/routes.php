<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$route['default_controller'] = 'login';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

// Route untuk login
$route['login'] = 'login';
$route['login/auth'] = 'login/auth';
$route['logout'] = 'login/logout';

// Route untuk dashboard (setelah login)
$route['dashboard'] = 'dashboard';