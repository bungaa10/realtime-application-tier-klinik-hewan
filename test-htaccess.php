<?php
header("Content-Type: application/json; charset=UTF-8");

/*
 * Debug Routing & .htaccess
 * Studi Kasus: Klinik Hewan
 */

$info = [
    'project' => 'Klinik Hewan API',
    'status' => 'HTACCESS WORKING',
    'request' => [
        'request_uri'  => $_SERVER['REQUEST_URI'],
        'script_name'  => $_SERVER['SCRIPT_NAME'],
        'query_string' => $_SERVER['QUERY_STRING'] ?? 'empty',
        'get_params'   => $_GET
    ],
    'server' => [
        'mod_rewrite' => function_exists('apache_get_modules')
            ? (in_array('mod_rewrite', apache_get_modules()) ? 'ENABLED' : 'DISABLED')
            : 'UNKNOWN'
    ],
    'endpoints_example' => [
        'GET /hewan',
        'POST /hewan',
        'PUT /hewan/{id}',
        'DELETE /hewan/{id}',
        'GET /queue',
        'POST /queue',
        'PUT /queue/{id}',
        'DELETE /queue/{id}'
    ]
];

echo json_encode($info, JSON_PRETTY_PRINT);
