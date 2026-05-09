<?php
session_start();
require_once __DIR__ . '/includes/config.php';
header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

function clean($str, $max = 255) {
    return mb_substr(trim(strip_tags($str)), 0, $max);
}

switch ($action) {

    // ════════════════════════════════════════════
    //  AUTH
    // ════════════════════════════════════════════
    case 'admin_login':
        if ($method !== 'POST') jsonResponse(['error' => 'Method not allowed'], 405);
        $body = json_decode(file_get_contents('php://input'), true);
        $pass = $body['password'] ?? '';
        if ($pass === ADMIN_PASSWORD) {
            $_SESSION[ADMIN_SESSION_KEY] = true;
            jsonResponse(['ok' => true]);
        }
        jsonResponse(['error' => 'Password salah'], 401);

    case 'admin_logout':
        unset($_SESSION[ADMIN_SESSION_KEY]);
        jsonResponse(['ok' => true]);

    case 'check_auth':
        jsonResponse(['admin' => isAdmin()]);

    // ════════════════════════════════════════════
    //  RSVP
    // ════════════════════════════════════════════
    case 'rsvp_submit':
        if ($method !== 'POST') jsonResponse(['error' => 'Method not allowed'], 405);
        $body   = json_decode(file_get_contents('php://input'), true);
        $nama   = clean($body['nama'] ?? '', 120);
        $jumlah = max(1, min(20, (int)($body['jumlah'] ?? 1)));
        $status = in_array($body['status'] ?? '', ['hadir','tidak']) ? $body['status'] : null;
        if (!$nama)   jsonResponse(['error' => 'Nama tidak boleh kosong'], 422);
        if (!$status) jsonResponse(['error' => 'Status tidak valid'], 422);
        $pdo  = getDB();
        $stmt = $pdo->prepare('INSERT INTO rsvp (nama, jumlah, status) VALUES (?, ?, ?)');
        $stmt->execute([$nama, $jumlah, $status]);
        jsonResponse(['ok' => true, 'id' => $pdo->lastInsertId()]);

    case 'rsvp_list':
        requireAdmin();
        $pdo  = getDB();
        $rows = $pdo->query('SELECT * FROM rsvp ORDER BY created_at DESC')->fetchAll();
        $stats = $pdo->query('
            SELECT
                COUNT(*) AS total_entri,
                SUM(status="hadir") AS total_hadir_entri,
                SUM(status="tidak") AS total_tidak,
                COALESCE(SUM(CASE WHEN status="hadir" THEN jumlah ELSE 0 END),0) AS total_tamu_hadir
            FROM rsvp
        ')->fetch();
        jsonResponse(['data' => $rows, 'stats' => $stats]);

    case 'rsvp_update':
        requireAdmin();
        if ($method !== 'POST') jsonResponse(['error' => 'Method not allowed'], 405);
        $body   = json_decode(file_get_contents('php://input'), true);
        $id     = (int)($body['id'] ?? 0);
        $nama   = clean($body['nama'] ?? '', 120);
        $jumlah = max(1, min(20, (int)($body['jumlah'] ?? 1)));
        $status = in_array($body['status'] ?? '', ['hadir','tidak']) ? $body['status'] : null;
        if (!$id || !$nama || !$status) jsonResponse(['error' => 'Data tidak lengkap'], 422);
        $pdo  = getDB();
        $stmt = $pdo->prepare('UPDATE rsvp SET nama=?, jumlah=?, status=? WHERE id=?');
        $stmt->execute([$nama, $jumlah, $status, $id]);
        jsonResponse(['ok' => true]);

    case 'rsvp_delete':
        requireAdmin();
        if ($method !== 'POST') jsonResponse(['error' => 'Method not allowed'], 405);
        $body = json_decode(file_get_contents('php://input'), true);
        $id   = (int)($body['id'] ?? 0);
        if (!$id) jsonResponse(['error' => 'ID tidak valid'], 422);
        $pdo  = getDB();
        $stmt = $pdo->prepare('DELETE FROM rsvp WHERE id=?');
        $stmt->execute([$id]);
        jsonResponse(['ok' => true]);

    case 'rsvp_export':
        requireAdmin();
        $pdo  = getDB();
        $rows = $pdo->query('SELECT id,nama,jumlah,status,created_at FROM rsvp ORDER BY created_at DESC')->fetchAll();
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="rsvp-'.date('Ymd-His').'.csv"');
        $out = fopen('php://output', 'w');
        fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF));
        fputcsv($out, ['No','Nama','Jumlah Tamu','Status','Tanggal Daftar'], ';');
        foreach ($rows as $i => $r) {
            fputcsv($out, [
                $i+1, $r['nama'], $r['jumlah'],
                $r['status']==='hadir' ? 'Insyā Allah Hadir' : 'Berhalangan Hadir',
                date('d M Y H:i', strtotime($r['created_at']))
            ], ';');
        }
        fclose($out);
        exit;

    // ════════════════════════════════════════════
    //  UCAPAN
    // ════════════════════════════════════════════
    case 'ucapan_submit':
        if ($method !== 'POST') jsonResponse(['error' => 'Method not allowed'], 405);
        $body  = json_decode(file_get_contents('php://input'), true);
        $nama  = clean($body['nama'] ?? '', 120);
        $pesan = clean($body['pesan'] ?? '', 1000);
        if (!$nama)  jsonResponse(['error' => 'Nama tidak boleh kosong'], 422);
        if (!$pesan) jsonResponse(['error' => 'Pesan tidak boleh kosong'], 422);
        $pdo  = getDB();
        $stmt = $pdo->prepare('INSERT INTO ucapan (nama, pesan) VALUES (?, ?)');
        $stmt->execute([$nama, $pesan]);
        $new  = $pdo->query('SELECT * FROM ucapan ORDER BY id DESC LIMIT 1')->fetch();
        jsonResponse(['ok' => true, 'data' => $new]);

    case 'ucapan_list':
        $pdo  = getDB();
        $rows = $pdo->query('SELECT id,nama,pesan,created_at FROM ucapan ORDER BY created_at DESC LIMIT 50')->fetchAll();
        jsonResponse(['data' => $rows]);

    case 'ucapan_list_admin':
        requireAdmin();
        $pdo  = getDB();
        $rows = $pdo->query('SELECT * FROM ucapan ORDER BY created_at DESC')->fetchAll();
        jsonResponse(['data' => $rows]);

    case 'ucapan_delete':
        requireAdmin();
        if ($method !== 'POST') jsonResponse(['error' => 'Method not allowed'], 405);
        $body = json_decode(file_get_contents('php://input'), true);
        $id   = (int)($body['id'] ?? 0);
        if (!$id) jsonResponse(['error' => 'ID tidak valid'], 422);
        $pdo  = getDB();
        $stmt = $pdo->prepare('DELETE FROM ucapan WHERE id=?');
        $stmt->execute([$id]);
        jsonResponse(['ok' => true]);

    // ════════════════════════════════════════════
    //  GALERI / FOTO PREWEDDING
    // ════════════════════════════════════════════

    // GET: ambil semua foto aktif (publik)
    case 'gallery_list':
        $pdo  = getDB();
        $rows = $pdo->query('SELECT id, filename, filepath FROM gallery_photos WHERE aktif=1 ORDER BY urutan ASC, id ASC')->fetchAll();
        // Buat URL publik
        foreach ($rows as &$r) {
            $r['url'] = UPLOAD_URL_BASE . 'photos/' . $r['filename'];
        }
        jsonResponse(['data' => $rows]);

    // GET: semua foto (termasuk non-aktif) untuk admin
    case 'gallery_list_admin':
        requireAdmin();
        $pdo  = getDB();
        $rows = $pdo->query('SELECT * FROM gallery_photos ORDER BY urutan ASC, id ASC')->fetchAll();
        foreach ($rows as &$r) {
            $r['url'] = UPLOAD_URL_BASE . 'photos/' . $r['filename'];
        }
        jsonResponse(['data' => $rows]);

    // POST multipart: upload foto baru
    case 'gallery_upload':
        requireAdmin();
        if ($method !== 'POST') jsonResponse(['error' => 'Method not allowed'], 405);
        $result = uploadFile('foto', UPLOAD_PHOTO_DIR,
            ['image/jpeg','image/png','image/webp','image/gif'],
            8 * 1024 * 1024 // 8 MB
        );
        if (!$result['ok']) jsonResponse(['error' => $result['error']], 422);
        $pdo  = getDB();
        // urutan = max + 1
        $maxUrutan = $pdo->query('SELECT COALESCE(MAX(urutan),0)+1 FROM gallery_photos')->fetchColumn();
        $stmt = $pdo->prepare('INSERT INTO gallery_photos (filename, filepath, urutan) VALUES (?,?,?)');
        $stmt->execute([$result['filename'], $result['path'], $maxUrutan]);
        jsonResponse(['ok' => true, 'id' => $pdo->lastInsertId(), 'url' => UPLOAD_URL_BASE.'photos/'.$result['filename']]);

    // POST JSON: toggle aktif/nonaktif
    case 'gallery_toggle':
        requireAdmin();
        if ($method !== 'POST') jsonResponse(['error' => 'Method not allowed'], 405);
        $body  = json_decode(file_get_contents('php://input'), true);
        $id    = (int)($body['id'] ?? 0);
        $aktif = (int)(bool)($body['aktif'] ?? 0);
        if (!$id) jsonResponse(['error' => 'ID tidak valid'], 422);
        $pdo  = getDB();
        $stmt = $pdo->prepare('UPDATE gallery_photos SET aktif=? WHERE id=?');
        $stmt->execute([$aktif, $id]);
        jsonResponse(['ok' => true]);

    // POST JSON: ubah urutan
    case 'gallery_reorder':
        requireAdmin();
        if ($method !== 'POST') jsonResponse(['error' => 'Method not allowed'], 405);
        $body = json_decode(file_get_contents('php://input'), true);
        // body = { order: [id1, id2, id3, ...] }
        $order = $body['order'] ?? [];
        $pdo   = getDB();
        $stmt  = $pdo->prepare('UPDATE gallery_photos SET urutan=? WHERE id=?');
        foreach ($order as $i => $id) {
            $stmt->execute([$i + 1, (int)$id]);
        }
        jsonResponse(['ok' => true]);

    // POST JSON: hapus foto
    case 'gallery_delete':
        requireAdmin();
        if ($method !== 'POST') jsonResponse(['error' => 'Method not allowed'], 405);
        $body = json_decode(file_get_contents('php://input'), true);
        $id   = (int)($body['id'] ?? 0);
        if (!$id) jsonResponse(['error' => 'ID tidak valid'], 422);
        $pdo  = getDB();
        $row  = $pdo->prepare('SELECT filepath FROM gallery_photos WHERE id=?');
        $row->execute([$id]);
        $file = $row->fetch();
        if ($file && file_exists($file['filepath'])) {
            @unlink($file['filepath']);
        }
        $pdo->prepare('DELETE FROM gallery_photos WHERE id=?')->execute([$id]);
        jsonResponse(['ok' => true]);

    // ════════════════════════════════════════════
    //  MUSIK BACKGROUND
    // ════════════════════════════════════════════

    // GET: ambil musik yang sedang aktif (publik)
    case 'music_active':
        $pdo = getDB();
        $row = $pdo->query('SELECT id, filename, judul FROM background_music WHERE aktif=1 LIMIT 1')->fetch();
        if ($row) {
            $row['url'] = UPLOAD_URL_BASE . 'music/' . $row['filename'];
            jsonResponse(['data' => $row]);
        }
        jsonResponse(['data' => null]);

    // GET: semua musik untuk admin
    case 'music_list_admin':
        requireAdmin();
        $pdo  = getDB();
        $rows = $pdo->query('SELECT * FROM background_music ORDER BY created_at DESC')->fetchAll();
        foreach ($rows as &$r) {
            $r['url'] = UPLOAD_URL_BASE . 'music/' . $r['filename'];
        }
        jsonResponse(['data' => $rows]);

    // POST multipart: upload musik baru
    case 'music_upload':
        requireAdmin();
        if ($method !== 'POST') jsonResponse(['error' => 'Method not allowed'], 405);
        $judul  = clean($_POST['judul'] ?? '', 200);
        $result = uploadFile('musik', UPLOAD_MUSIC_DIR,
            ['audio/mpeg','audio/mp4','audio/ogg','audio/wav','audio/x-wav'],
            20 * 1024 * 1024 // 20 MB
        );
        if (!$result['ok']) jsonResponse(['error' => $result['error']], 422);
        $pdo  = getDB();
        $stmt = $pdo->prepare('INSERT INTO background_music (filename, filepath, judul, aktif) VALUES (?,?,?,0)');
        $stmt->execute([$result['filename'], $result['path'], $judul ?: $result['filename']]);
        jsonResponse(['ok' => true, 'id' => $pdo->lastInsertId(), 'url' => UPLOAD_URL_BASE.'music/'.$result['filename']]);

    // POST JSON: aktifkan musik tertentu (nonaktifkan yang lain)
    case 'music_activate':
        requireAdmin();
        if ($method !== 'POST') jsonResponse(['error' => 'Method not allowed'], 405);
        $body = json_decode(file_get_contents('php://input'), true);
        $id   = (int)($body['id'] ?? 0);
        if (!$id) jsonResponse(['error' => 'ID tidak valid'], 422);
        $pdo  = getDB();
        $pdo->exec('UPDATE background_music SET aktif=0');
        $pdo->prepare('UPDATE background_music SET aktif=1 WHERE id=?')->execute([$id]);
        jsonResponse(['ok' => true]);

    // POST JSON: nonaktifkan semua musik
    case 'music_deactivate_all':
        requireAdmin();
        getDB()->exec('UPDATE background_music SET aktif=0');
        jsonResponse(['ok' => true]);

    // POST JSON: hapus musik
    case 'music_delete':
        requireAdmin();
        if ($method !== 'POST') jsonResponse(['error' => 'Method not allowed'], 405);
        $body = json_decode(file_get_contents('php://input'), true);
        $id   = (int)($body['id'] ?? 0);
        if (!$id) jsonResponse(['error' => 'ID tidak valid'], 422);
        $pdo  = getDB();
        $row  = $pdo->prepare('SELECT filepath FROM background_music WHERE id=?');
        $row->execute([$id]);
        $file = $row->fetch();
        if ($file && file_exists($file['filepath'])) {
            @unlink($file['filepath']);
        }
        $pdo->prepare('DELETE FROM background_music WHERE id=?')->execute([$id]);
        jsonResponse(['ok' => true]);

    // ════════════════════════════════════════════
    //  SETTINGS (Dana, dll)
    // ════════════════════════════════════════════

    // GET: ambil semua settings Dana (publik — hanya yang perlu ditampilkan)
    case 'dana_get':
        jsonResponse([
            'dana_nomor'     => getSetting('dana_nomor', ''),
            'dana_nama'      => getSetting('dana_nama', ''),
            'dana_aktif'     => getSetting('dana_aktif', '0'),
            'dana_ovo_nomor' => getSetting('dana_ovo_nomor', ''),
            'dana_ovo_nama'  => getSetting('dana_ovo_nama', ''),
            'dana_ovo_aktif' => getSetting('dana_ovo_aktif', '0'),
        ]);

    // POST JSON: simpan settings Dana (admin)
    case 'dana_save':
        requireAdmin();
        if ($method !== 'POST') jsonResponse(['error' => 'Method not allowed'], 405);
        $body = json_decode(file_get_contents('php://input'), true);
        $allowed = ['dana_nomor','dana_nama','dana_aktif','dana_ovo_nomor','dana_ovo_nama','dana_ovo_aktif'];
        foreach ($allowed as $k) {
            if (array_key_exists($k, $body)) {
                setSetting($k, clean((string)$body[$k], 200));
            }
        }
        jsonResponse(['ok' => true]);

    default:
        jsonResponse(['error' => 'Action tidak dikenal'], 404);
}
?>
