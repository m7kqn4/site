<?php

$request_uri = $_SERVER['REQUEST_URI'];

if (strpos($request_uri, '/api/') === 0) {
    require_once('settings.php');
    require_once('init.php');
    require_once('db.php');
    
    $request = array(
        'url' => isset($_GET['q']) ? trim($_GET['q'], '/') : '',
        'method' => strtolower($_SERVER['REQUEST_METHOD']),
    );
    
    $urlconf = array(
        '#^api/save$#' => array('module' => 'api'),
        '#^api/save/(\d+)$#' => array('module' => 'api'),
    );
    
    $response = init($request, $urlconf);
    
    if (!empty($response['headers'])) {
        foreach ($response['headers'] as $header) {
            header($header);
        }
    }
    
    echo isset($response['entity']) ? $response['entity'] : '';
    exit;
}

include('try_page.tpl.php');