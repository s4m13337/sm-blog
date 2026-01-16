<?php

/*
  The variable $_SERVER['REQUEST_URI'] contains the endpoint requested by client.
  For example /index.php; This endpoint can be extracted and routed to a different file.
 */
$request_uri = $_SERVER['REQUEST_URI']; 
$uri = parse_url($request_uri, PHP_URL_PATH); // Remove query parameters

// If uri ends with a trailing /, then redirect
if($uri !== '/' && str_ends_with($uri, '/')){
    $uri_new = '/' . trim($uri, '/'); // Add a leading slash & Remove trailing slash
    header("Location: $uri_new", true, 301);
    exit();
}

$uri = trim($uri, '/'); // Remove slashes
$uri_segments = explode('/', $uri);
$uri_base = $uri_segments[0];

$page_routes = ['', 'home', 'about', 'blog', 'contact', 'post'];

if(!in_array($uri_base, $page_routes)
   || ( $uri_base === 'post' && count($uri_segments) == 1)) {
    require '404.php';
}

if($uri_segments[0] === '' || $uri_segments[0] === 'home')
    sm_render('page', ['contents' => 'Home page' ]);

if($uri_segments[0] === 'about')
    sm_render('page', ['contents' => 'About page' ]);

if($uri_segments[0] === 'blog')
    sm_render('page', ['contents' => 'Blog page' ]);

if($uri_segments[0] === 'contact')
    sm_render('page', ['contents' => 'Contact page' ] );

if($uri_segments[0] === 'post' && count($uri_segments) == 2)
    sm_render('page', ['contents' => 'Post page' ]);

exit();
?>
