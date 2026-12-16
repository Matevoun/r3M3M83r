<?php
/**
 * r3M3M83r/sitemap.php — sitemap dynamique du fichier memoire.
 * Genere les URLs des sections et sous-sections depuis instructions.md,
 * avec lastmod = date de modification du fichier. Aucun entretien.
 * Servi comme sitemap.xml via .htaccess.
 */

declare(strict_types=1);

$base = 'https://mathieu.charreyre.net/r3M3M83r/';
$file = __DIR__ . '/instructions.md';
$lastmod = is_file($file) ? date('Y-m-d', filemtime($file)) : date('Y-m-d');
$text = is_file($file) ? (string)file_get_contents($file) : '';

$urls = [
    [$base, '0.9'],
    [$base . 'sections', '0.85'],
    [$base . 'Rebecca/', '0.7'],
    [$base . 'llms.txt', '0.6'],
];

// Sections ## numerotees + faq/table
$aliases = ['faq', 'table'];
for ($i = 1; $i <= 13; $i++) {
    $aliases[] = 's' . $i;
}
foreach ($aliases as $alias) {
    $urls[] = [$base . $alias, '0.7'];
}

// Sous-sections ### et ####, URL ?sub= prete a indexer
$section = null;
foreach (explode("\n", $text) as $line) {
    if (preg_match('/^##\s+(\d+)\./', $line, $m)) {
        $section = 's' . $m[1];
        continue;
    }
    if ($section !== null && preg_match('/^#{3,4}\s+(.+)$/', $line, $m)) {
        $urls[] = [$base . $section . '?sub=' . rawurlencode(trim($m[1])), '0.5'];
    }
}

header('Content-Type: application/xml; charset=UTF-8');
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($urls as [$loc, $priority]) {
    echo "  <url>\n";
    echo '    <loc>' . htmlspecialchars($loc, ENT_XML1, 'UTF-8') . "</loc>\n";
    echo "    <lastmod>{$lastmod}</lastmod>\n";
    echo "    <changefreq>weekly</changefreq>\n";
    echo "    <priority>{$priority}</priority>\n";
    echo "  </url>\n";
}
echo '</urlset>' . "\n";