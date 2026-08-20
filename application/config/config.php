<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$config['base_url'] = 'http://localhost/nexora-games/';
$config['index_page'] = '';
$config['uri_protocol'] = 'REQUEST_URI';
$config['encryption_key'] = 'nexora_games_secret_key_2026';
$config['sess_driver'] = 'files';
$config['sess_cookie_name'] = 'nexora_session';
$config['csrf_protection'] = TRUE;
$config['csrf_token_name'] = 'csrf_nexora';
$config['csrf_cookie_name'] = 'csrf_nexora_cookie';
$config['cookie_secure'] = FALSE;
$config['log_threshold'] = 0;
$config['log_path'] = '';
$config['log_file_extension'] = '';
$config['log_file_permissions'] = 0644;
$config['subclass_prefix'] = 'MY_';
