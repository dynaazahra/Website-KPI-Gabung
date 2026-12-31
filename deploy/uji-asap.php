<?php
// Uji singkat lewat HTTP seperti pengguna biasa. Pakai: php uji-asap.php <alamat> < keluaran-seeder
$url = $argv[1];
preg_match_all('/AKUN (\S+) (\S+)/', stream_get_contents(STDIN), $m);
$akun = array_combine($m[1], $m[2]);
$gagal = 0;
function cek(string $nama, bool $ok, string $info = ''): void { global $gagal; echo ($ok ? 'LULUS: ' : 'GAGAL: ') . $nama . ($ok ? '' : " [$info]") . "\n"; $gagal += $ok ? 0 : 1; }
function klien() { $c = curl_init(); curl_setopt_array($c, [CURLOPT_RETURNTRANSFER => true, CURLOPT_COOKIEFILE => '', CURLOPT_TIMEOUT => 30]); return $c; }
function minta($c, string $jalur, $isi = null): array {
    global $url;
    curl_setopt_array($c, [CURLOPT_URL => str_starts_with($jalur, 'http') ? $jalur : $url . $jalur, CURLOPT_HTTPGET => true]);
    if ($isi !== null) curl_setopt_array($c, [CURLOPT_POST => true, CURLOPT_POSTFIELDS => $isi]);
    $b = (string) curl_exec($c);
    return [curl_getinfo($c, CURLINFO_RESPONSE_CODE), $b, (string) curl_getinfo($c, CURLINFO_REDIRECT_URL)];
}
function token(string $html): string { return preg_match('/name="_token"[^>]*value="([^"]+)"/', $html, $m) ? $m[1] : ''; }
function masuk($c, string $email, string $sandi, string $role, string $unit = ''): string {
    return minta($c, '/login', ['_token' => token(minta($c, '/')[1]), 'login_id' => $email, 'password' => $sandi, 'role' => $role, 'unit' => $unit])[2];
}
[$emailA, $emailB] = array_slice(array_values(array_filter(array_keys($akun), fn ($e) => str_ends_with($e, '@example.com'))), 0, 2);
$nama = fn ($e) => 'Unit ' . str_replace('-', ' ', strstr($e, '@', true));

$admin = klien();
cek('login admin', str_contains($r = masuk($admin, 'admin@nps.co.id', $akun['admin@nps.co.id'], 'admin'), 'dashboardAdminNew'), $r);
foreach (['/dashboardAdminNew', '/dashboarML', '/dashboardVerifikasiKPI', '/manajemenUnit', '/verifikasiMLUnit'] as $h) { [$k] = minta($admin, $h); cek("admin $h", $k === 200, "$k"); }
$a = klien();
cek('login unit', str_contains($r = masuk($a, $emailA, $akun[$emailA], 'unit', $nama($emailA)), 'dashboardUnit'), $r);
foreach (['/dashboardUnit', '/riwayatKpi', '/riwayatMl', '/unit/notifikasi'] as $h) { [$k] = minta($a, $h); cek("unit $h", $k === 200, "$k"); }
[$k] = minta($a, '/dashboardAdminNew'); cek('unit ditolak di halaman admin', $k === 403, "$k");

$db = new PDO('mysql:host=' . getenv('DB_HOST') . ';dbname=' . getenv('DB_DATABASE'), getenv('DB_USERNAME'), getenv('DB_PASSWORD'));
$periode = $db->query("select id from assessment_periods where status='aktif' and jenis='triwulan'")->fetchColumn();
$krit = $db->query('select id, kpi_sub_area_id s from kpi_assessment_criteria_unit order by id limit 1')->fetch();
[$k, $html] = minta($a, "/Unit/penilaianKpi/{$krit['s']}?periode=$periode"); cek('unit membuka penilaian KPI', $k === 200, "$k");
$t = tempnam('/tmp', 'b'); file_put_contents($t, base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg=='));
$router = trim((string) shell_exec("cd /var/www/html && php artisan route:list --name=Unit.kpi.upload --json"));
$uri = '/' . strtr(json_decode($router, true)[0]['uri'], ['{subAreaId}' => $krit['s'], '{criterionId}' => $krit['id'], '{subArea}' => $krit['s'], '{criterion}' => $krit['id'], '{id}' => $krit['s'], '{kriteria}' => $krit['id']]);
minta($a, $uri, ['_token' => token($html), 'periode' => $periode, 'file' => new CURLFile($t, 'image/png', 'bukti.png')]);
$berkas = $db->query('select file_path from kpi_attachments order by id desc limit 1')->fetchColumn();
cek('unggah bukti', (bool) $berkas, $uri);
[$k] = minta($a, "/storage/$berkas"); cek('pemilik membuka bukti', $k === 200, "$k");
[$k] = minta($admin, "/storage/$berkas"); cek('admin membuka bukti', $k === 200, "$k");
[$k] = minta(klien(), "/storage/$berkas"); cek('tanpa login ditolak', $k === 302, "$k");
$b = klien(); masuk($b, $emailB, $akun[$emailB], 'unit', $nama($emailB));
[$k] = minta($b, "/storage/$berkas"); cek('unit lain ditolak', $k === 403, "$k");
[$k] = minta($a, '/storage/bukti-kriteria/1/..%2f..%2f..%2f.env'); cek('jalur aneh ditolak', in_array($k, [400, 403, 404], true), "$k");
foreach (['/dashboardUnit', '/riwayatKpi', '/unit/notifikasi'] as $h) { [$k] = minta($a, $h); cek("unit $h setelah unggah", $k === 200, "$k"); }
[$k] = minta($admin, '/verifikasiMLUnit?unit_id=' . explode('/', $berkas)[1] . "&periode=$periode"); cek('admin membuka verifikasi KPI', $k === 200, "$k");
$x = klien(); $t = token(minta($x, '/')[1]);
for ($i = 0; $i < 6; $i++) [$k] = minta($x, '/login', ['_token' => $t, 'login_id' => 'coba@example.com', 'password' => 'salah', 'role' => 'admin']);
cek('login salah berulang dibatasi', $k === 429, "$k");
exit($gagal ? 1 : 0);
