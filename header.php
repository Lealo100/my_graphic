<?php
$page_title = $page_title ?? SITE_NAME;
$description = $description ?? 'Creative graphic design, visual storytelling and ideas from LAELO DESIGNS.';
?>
<!doctype html><html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="<?=e($description)?>">
<title><?=e($page_title)?> | <?=SITE_NAME?></title>
<link rel="stylesheet" href="<?=url('assets/css/style.css')?>"></head><body>
<header class="site-header"><div class="container nav-wrap">
<a class="brand" href="<?=url('index.php')?>"><span class="brand-mark">L</span><span>LAELO <b>DESIGNS</b><small>CREATIVE STUDIO</small></span></a>
<button class="menu-toggle" aria-label="Toggle navigation" aria-expanded="false">☰</button>
<nav class="main-nav"><a href="<?=url('index.php')?>">Home</a><a href="<?=url('portfolio.php')?>">Portfolio</a><a href="<?=url('blog.php')?>">Blog</a><a href="<?=url('index.php#services')?>">Services</a><a class="nav-cta" href="<?=url('contact.php')?>">Let's talk</a></nav>
</div></header><main>
