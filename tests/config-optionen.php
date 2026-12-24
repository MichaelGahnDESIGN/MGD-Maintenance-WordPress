<?php
/** config/optionen.json: Katalog gültig, Standardwerte = Plugin-Standard, Export/Import-Rundreise, kein Geheimnis, Manipulation, Rollback. */
declare(strict_types=1);

define('ABSPATH', __DIR__);
final class WP_Error { private array $e = []; public function add($c, $m) { $this->e[$c] = $m; } public function has_errors() { return $this->e !== []; } }
function is_wp_error($x) { return $x instanceof WP_Error; }
function sanitize_key($k) { return preg_replace('/[^a-z0-9_\-]/', '', strtolower((string) $k)); }
function sanitize_text_field($t) { return trim(strip_tags((string) $t)); }
function sanitize_textarea_field($t) { return trim(strip_tags((string) $t)); }
function sanitize_hex_color($c) { return preg_match('/^#([A-Fa-f0-9]{3}){1,2}$/', (string) $c) ? $c : null; }
function sanitize_email($t) { return (string) $t; }
function is_email($t) { return str_contains((string) $t, '@'); }
function esc_url_raw($u) { return (string) $u; }
function absint($v) { return abs((int) $v); }
function wp_roles() { return (object) ['roles' => ['editor' => [], 'administrator' => []]]; }

$root = dirname(__DIR__) . '/mg-maintenance-studio/';
require $root . 'includes/class-schema.php';
require $root . 'includes/class-ip.php';
require $root . 'includes/class-settings.php';
spl_autoload_register(static function (string $c) use ($root): void {
    $p = 'Mgd\\Maintenance\\Kit\\';
    if (str_starts_with($c, $p)) {
        $f = $root . 'includes/Kit/' . str_replace('\\', '/', substr($c, strlen($p))) . '.php';
        if (is_file($f)) {
            require $f;
        }
    }
});
function check(bool $ok, string $name): void
{
    if (!$ok) {
        fwrite(STDERR, 'FAIL ' . $name . "\n");
        exit(1);
    }
}

use Mgd\Maintenance\Kit\Config\{Blocklist, ConfigFile, ConfigService, ConfigStore, OptionCatalog};
use MGMS\{Schema, Settings};

$cat = OptionCatalog::fromJson((string) file_get_contents($root . 'config/optionen.json'));
check($cat !== null, 'Katalog gültig');
check($cat->product === 'mgd-maintenance-wordpress', 'Produkt passt zu Setup::tools');
foreach ($cat->ids() as $id) {
    check(!Blocklist::id($id), 'Sperrliste: ' . $id);
}
// Standardwerte + Auswahlen wie im Plugin (eine Wahrheit)
$defaults = Schema::defaults();
$fields = Schema::fields(false);
foreach ($cat->exportable() as $id) {
    check(array_key_exists($id, $defaults), 'Option bekannt: ' . $id);
    check($defaults[$id] === $cat->option($id)['default'], 'Standard gleich: ' . $id);
    // Layout hat extra die Pro Szenen
    if ($cat->option($id)['type'] === 'enum' && $id !== 'layout') {
        $soll = array_map('strval', array_keys($fields[$id][4]));
        $ist = $cat->option($id)['enum'];
        sort($soll);
        sort($ist);
        check($soll === $ist, 'Auswahl gleich: ' . $id);
    }
}
check(array_diff(array_keys($fields['layout'][4]), $cat->option('layout')['enum']) === [], 'alle Layouts dabei');
// Zugangsregeln + Kontaktdaten nie
foreach (['ip_enabled', 'ip_list', 'proxies', 'users', 'roles', 'admin_bypass', 'preview_enabled', 'delete_data', 'email', 'phone', 'contact_url', 'credit_url'] as $id) {
    check(!in_array($id, $cat->exportable(), true), 'nicht exportierbar: ' . $id);
}

final class Mem implements ConfigStore
{
    public array $v = [];
    public array $s = [];
    public function values(): array { return $this->v; }
    public function save(array $values): bool { $this->v = $values; return true; }
    public function snapshots(): array { return $this->s; }
    public function saveSnapshots(array $snapshots): bool { $this->s = $snapshots; return true; }
}
$clean = static fn (array $w): ?array => Settings::import_clean($w);
$mine = ['title' => 'Kurz weg', 'layout' => 'cinema', 'retry' => 600, 'robots' => true, 'accent' => '#112233', 'status' => '200'];
$secret = ['ip_enabled' => true, 'ip_list' => '203.0.113.7', 'users' => 'all', 'roles' => ['editor'], 'admin_bypass' => false, 'email' => 'geheim@example.com', 'brand' => 'GEHEIM'];

// Export hier
$st = new Mem();
$st->v = array_merge($defaults, $mine, $secret);
$r = (new ConfigService($cat, $st, null, $clean))->export('wordpress', '2.5.10');
check($r['skipped'] === [], 'nix übersprungen');
foreach ($mine as $k => $v) {
    check(($r['file']['options'][$k] ?? null) === $v, 'im Export: ' . $k);
}
check(array_keys($r['file']['options']) === $cat->exportable(), 'nur Katalog im Export');
$json = ConfigFile::toJson($r['file']);
check(!str_contains($json, 'GEHEIM') && !str_contains($json, '@') && !str_contains($json, '203.0.113.7'), 'kein Geheimnis in der Datei');

// Import auf frischem System
$st2 = new Mem();
$st2->v = $defaults;
$svc2 = new ConfigService($cat, $st2, null, $clean);
$p = $svc2->previewFile($json, 'wordpress');
check($p['ok'], 'Datei-Vorschau ok');
$f = ConfigFile::parse($json)['file'];
$a = $svc2->apply($f['options'], $p['revision'], array_column($p['changes'], 'id'));
check($a['ok'], 'Import ok');
foreach ($mine as $k => $v) {
    check($st2->v[$k] === $v, 'übernommen: ' . $k);
}
foreach (array_keys($secret) as $k) {
    check($st2->v[$k] === $defaults[$k], 'unangetastet: ' . $k);
}
// veränderte Datei + gesperrte Option
check(!$svc2->previewFile(str_replace('"cinema"', '"swiss"', $json), 'wordpress')['ok'], 'veränderte Datei abgelehnt');
foreach ($secret as $k => $v) {
    check(!$svc2->preview([$k => $v], '')['ok'], 'Patch abgelehnt: ' . $k);
}
// Rollback
check($svc2->rollback($a['snapshot'])['ok'], 'Rollback');
foreach (array_keys($mine) as $k) {
    check($st2->v[$k] === $defaults[$k], 'zurück: ' . $k);
}
// Pro Szene ohne Paket > Plugin lehnt ab
$pv = $svc2->preview(['layout' => 'zen'], '');
check(!$svc2->apply(['layout' => 'zen'], $pv['revision'], ['layout'])['ok'], 'Pro Layout ohne Paket abgelehnt');
echo "ok\n";
