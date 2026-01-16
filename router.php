<?php

/*
  The variable $_SERVER['REQUEST_URI'] contains the endpoint requested by client.
  For example /index.php; This endpoint can be extracted and routed to a different file.
 */
$request_uri = $_SERVER['REQUEST_URI']; 
$uri = parse_url($request_uri, PHP_URL_PATH); // Remove query parameters
$uri = trim($uri, '/'); // Remove trailing slash, if any
 
if($uri === '')
    $uri = 'home';

$file = __DIR__ . '/pages/' . $uri . '.php';

if (file_exists($file)){
    require $file;
} else {
    require '404.php';
}

exit();
?>
