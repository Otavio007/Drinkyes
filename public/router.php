<?php
if(PHP_SAPI!=='cli-server'){http_response_code(404);exit;}
$path=parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH);
if(in_array($path,['/sitemap.xml','/robots.txt'],true)){
    $_GET['type']=$path==='/sitemap.xml'?'sitemap':'robots';
    require __DIR__.'/seo.php';
    return true;
}
return false;
