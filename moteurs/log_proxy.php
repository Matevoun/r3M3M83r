<?php
/**
 * r3M3M83r/moteurs/log_proxy.php
 *
 * Affiche les journaux du moteur (moteurs/log/), plus recent en haut.
 * HTML au navigateur, texte brut avec ?plain=1.
 *
 *   ?name=error_log|requests_log     journal a afficher
 *   ?n=500                           nombre de lignes (defaut 500, max 5000)
 *   ?f=mot                           filtre : lignes contenant le mot
 *   ?plain=1                         texte brut
 *   POST action=clear                vide le journal
 *
 * CRÉÉ : décembre 2026 (remplace la version perdue)
 */

declare(strict_types=1);

$mapping = [
    'error_log'    => ['log/error.log',    'Journal des erreurs'],
    'requests_log' => ['log/requests.log', 'Journal des requetes'],
];

$name = $_GET['name'] ?? '';
if (!isset($mapping[$name])) {
    http_response_code(404);
    header('Content-Type: text/plain; charset=UTF-8');
    echo 'Fichier introuvable';
    exit;
}

[$rel, $label] = $mapping[$name];
$file = __DIR__ . '/' . $rel;

header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');
header('X-Robots-Tag: noindex, nofollow');

// Vider le journal (POST uniquement)
$dir = dirname($file);
if (!is_dir($dir)) {
    @mkdir($dir, 0755, true);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'clear') {
    header('Content-Type: text/plain; charset=UTF-8');
    if (!is_dir($dir) || !is_writable($dir)) {
        http_response_code(403);
        echo "Dossier non inscriptible : {$dir}";
        exit;
    }
    if (!is_file($file)) {
        if (@touch($file) === false) {
            http_response_code(403);
            echo "Fichier absent, creation refusee : {$file}";
            exit;
        }
        @chmod($file, 0644);
    }
    $perms = substr(sprintf('%o', fileperms($file)), -4);
    if (!is_writable($file) || file_put_contents($file, '') === false) {
        http_response_code(403);
        echo "Pas le droit d'ecrire {$file} (mode {$perms}). Proprietaire different de PHP, souvent Node. Gestionnaire de fichiers : mode 644, proprietaire du compte.";
        exit;
    }
    header('Location: ?name=' . urlencode($name));
    exit;
}

$raw = is_file($file) ? @file_get_contents($file) : '';
if ($raw === false) {
    http_response_code(500);
    header('Content-Type: text/plain; charset=UTF-8');
    echo 'Impossible de lire le fichier';
    exit;
}

$lines = array_values(array_filter(
    explode("\n", $raw),
    static fn(string $l): bool => trim($l) !== ''
));
$total = count($lines);
$lines = array_reverse($lines); // plus recent en haut

// Filtre optionnel
$filter = trim($_GET['f'] ?? '');
if ($filter !== '') {
    $lines = array_values(array_filter(
        $lines,
        static fn(string $l): bool => stripos($l, $filter) !== false
    ));
}
$matched = count($lines);

// Limite d'affichage
$n = (int)($_GET['n'] ?? 500);
$n = max(10, min(5000, $n));
$shown = array_slice($lines, 0, $n);

// Texte brut
if (isset($_GET['plain']) || php_sapi_name() === 'cli') {
    header('Content-Type: text/plain; charset=UTF-8');
    echo implode("\n", $shown) . "\n";
    exit;
}

$title    = htmlspecialchars($label, ENT_QUOTES, 'UTF-8');
$nameEnc  = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
$filterEnc = htmlspecialchars($filter, ENT_QUOTES, 'UTF-8');
$mtime    = is_file($file) ? @filemtime($file) : false;
$mtimeStr = $mtime ? date('d/m/Y H:i:s', $mtime) : 'jamais';
$sizeKo   = is_file($file) ? round(filesize($file) / 1024, 1) : 0;
$perms    = is_file($file) ? substr(sprintf('%o', fileperms($file)), -4) : 'absent';
$writable = is_file($file) && is_writable($file) ? 'oui' : 'non';

header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="robots" content="noindex,nofollow">
<title><?php echo $title; ?> — moteurs</title>
<style>
*{box-sizing:border-box}
body{margin:0;font-family:Menlo,Consolas,'Courier New',monospace;background:#0f1117;color:#c9d1d9;font-size:.88rem;line-height:1.5}
.bar{background:#16275b;color:#fff;padding:.7rem 1.2rem;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:.5rem;position:sticky;top:0;z-index:10}
.bar h1{font-size:1rem;margin:0;font-family:Arial,sans-serif}
.bar .meta{font-size:.82rem;color:#a0aec0}
.bar-actions{display:flex;gap:.5rem;align-items:center;flex-wrap:wrap}
a.btn,button.btn{background:#374e8c;color:#fff;border:none;padding:.35rem .8rem;border-radius:5px;text-decoration:none;font-size:.82rem;cursor:pointer;font-family:Arial,sans-serif}
a.btn:hover,button.btn:hover{background:#2e4475}
button.btn-danger{background:#7f1d1d}
button.btn-danger:hover{background:#991b1b}
.filter{display:flex;gap:.4rem}
.filter input{background:#0f1117;color:#c9d1d9;border:1px solid #374e8c;border-radius:5px;padding:.35rem .6rem;font-size:.82rem}
.empty{color:#6e7681;font-style:italic;padding:2rem 1.2rem}
.log-wrap{padding:.8rem 1.2rem}
.entry{border-bottom:1px solid #21262d;padding:.45rem 0;white-space:pre-wrap;word-break:break-all}
.entry:first-child{border-top:1px solid #21262d}
.ts{color:#58a6ff;margin-right:.4rem}
.err{color:#f85149}
.req{color:#3fb950}
</style>
</head>
<body>
<div class="bar">
  <div>
    <h1><?php echo $title; ?></h1>
    <div class="meta">Modifie : <?php echo $mtimeStr; ?> — <?php echo $sizeKo; ?> Ko — mode <?php echo $perms; ?> — inscriptible : <?php echo $writable; ?> — <?php echo $total; ?> lignes<?php if ($filter !== ''): ?>, <?php echo $matched; ?> apres filtre<?php endif; ?>, <?php echo count($shown); ?> affichees — plus recent en haut</div>
  </div>
  <div class="bar-actions">
    <form class="filter" method="get">
      <input type="hidden" name="name" value="<?php echo $nameEnc; ?>">
      <input type="search" name="f" value="<?php echo $filterEnc; ?>" placeholder="Filtrer…">
      <button class="btn" type="submit">Filtrer</button>
    </form>
    <button class="btn" onclick="copyAll(this)">Copier tout</button>
    <a class="btn" href="?name=<?php echo $nameEnc; ?>&amp;plain=1<?php echo $filter !== '' ? '&amp;f=' . urlencode($filter) : ''; ?>" target="_blank">Texte brut</a>
    <form method="post" action="?name=<?php echo $nameEnc; ?>" style="display:inline" onsubmit="return confirm('Vider ce journal ? Cette action est irréversible.')">
      <input type="hidden" name="action" value="clear">
      <button type="submit" class="btn btn-danger">Vider le journal</button>
    </form>
    <a class="btn" href="../" style="background:#2f855a;">← Retour</a>
  </div>
</div>
<?php if ($shown === []): ?>
<p class="empty">Aucune entree<?php echo $filter !== '' ? ' pour ce filtre' : ' dans ce journal'; ?>.</p>
<?php else: ?>
<div class="log-wrap" id="log-content">
<?php foreach ($shown as $line): ?>
<?php
    $escaped = htmlspecialchars($line, ENT_QUOTES, 'UTF-8');
    $escaped = preg_replace('/^(\[[^\]]+\])/', '<span class="ts">$1</span>', $escaped);
    $isErr = (stripos($line, 'error') !== false || stripos($line, 'exception') !== false || stripos($line, 'fatal') !== false);
    $cls = $isErr ? ' err' : (stripos($line, 'REFORMULER') !== false || stripos($line, 'TEST_CURL') !== false ? ' req' : '');
?>
<div class="entry<?php echo $cls; ?>"><?php echo $escaped; ?></div>
<?php endforeach; ?>
</div>
<?php endif; ?>
<script>
function copyAll(btn) {
    var lines = [];
    document.querySelectorAll('.entry').forEach(function(el) { lines.push(el.textContent); });
    navigator.clipboard.writeText(lines.join('\n')).then(function() {
        var orig = btn.textContent;
        btn.textContent = 'Copie !';
        setTimeout(function() { btn.textContent = orig; }, 1800);
    });
}
</script>
</body>
</html>