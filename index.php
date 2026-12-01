<?php
/**
 * Render the README as the GitHub Pages homepage.
 */

declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

$markdown = file_get_contents( __DIR__ . '/README.md' );
if ($markdown === false) {
	throw new RuntimeException( 'Unable to read README.md.' );
}

$converter = new League\CommonMark\GithubFlavoredMarkdownConverter();
?><!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Columbus City Bulletins RSS</title>
	<link rel="stylesheet" href="style.css">
	<link rel="alternate" type="application/rss+xml" title="Columbus City Bulletins RSS feed" href="feed.xml">
</head>
<body>
	<header class="site-header">
		<div class="site-header__inner">
			<a class="site-name" href="./">Columbus City Bulletins RSS</a>
			<a class="feed-link" href="https://github.com/benlk/columbus-govdelivery-rss">GitHub</a>
			<a class="feed-link" href="feed.xml">Subscribe to RSS <span aria-hidden="true"><img class="inline" src="./Feed-icon.svg" alt="RSS Feed Icon"/></span></a>
		</div>
	</header>
	<main class="content">
		<?php echo $converter->convert( $markdown ); ?>
	</main>
	<footer class="site-footer">
		<p>Columbus City Bulletins RSS</p>
		<p><a href="https://benlk.github.io/">More projects like this, from Ben Keith</a></p>
	</footer>
</body>
</html>
