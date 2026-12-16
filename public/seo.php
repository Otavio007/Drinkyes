<?php
require __DIR__.'/../app/bootstrap.php';
$url=rtrim(setting('url'),'/');
if (($_GET['type']??'')==='sitemap'){
    header('Content-Type: application/xml; charset=utf-8');
    echo '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'.($url?'<url><loc>'.h($url).'/</loc></url>':'').'</urlset>';
} else {
    header('Content-Type: text/plain; charset=utf-8');
    echo "User-agent: *\nAllow: /\nDisallow: /admin/\n";
    if($url) echo "Sitemap: ".$url."/sitemap.xml\n";
}
