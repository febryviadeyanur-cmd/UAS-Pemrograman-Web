<?php
define("APP_RUN", true);
ini_set("display_errors", "0");

require_once __DIR__ . "/../class/Database.php";

header("Content-Type: application/json; charset=utf-8");
header("X-Content-Type-Options: nosniff");
header("Cache-Control: no-store");

function kirim($status, array $body)
{
    http_response_code($status);
    echo json_encode($body, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

if (($_SERVER["REQUEST_METHOD"] ?? "GET") !== "GET") {
    header("Allow: GET");
    kirim(405, ["success" => false, "message" => "Method tidak diizinkan"]);
}

try {
    $db = new Database();

    /* ---------- validasi parameter ---------- */
    $keyword = trim((string)($_GET["q"] ?? ""));
    if (mb_strlen($keyword) > 100) {
        $keyword = mb_substr($keyword, 0, 100);
    }

    $page = filter_input(INPUT_GET, "page", FILTER_VALIDATE_INT);
    $page = ($page && $page > 0) ? $page : 1;

    $perPage = filter_input(INPUT_GET, "per_page", FILTER_VALIDATE_INT);
    $perPage = in_array($perPage, [5, 10, 20], true) ? $perPage : 10;

    // Karakter khusus LIKE (% dan _) dianggap huruf biasa, bukan wildcard.
    $escaped = str_replace(["|", "%", "_"], ["||", "|%", "|_"], $keyword);
    $like    = "%" . $escaped . "%";

    $hitung = $db->query(
        "SELECT COUNT(*) AS total FROM artikel WHERE judul LIKE ? ESCAPE '|'",
        [$like]
    );
    $total      = (int)$hitung[0]["total"];
    $totalPages = (int)ceil($total / $perPage);

    if ($totalPages > 0 && $page > $totalPages) {
        $page = $totalPages;
    }
    $offset = ($page - 1) * $perPage;

    $rows = $db->query(
        "SELECT a.id, a.judul, a.status, a.tag, a.created_at, k.nama AS kategori
           FROM artikel a
           LEFT JOIN kategori k ON k.id = a.kategori_id
          WHERE a.judul LIKE ? ESCAPE '|'
          ORDER BY a.id DESC
          LIMIT ? OFFSET ?",
        [$like, $perPage, $offset]
    );

    $items = [];
    foreach ($rows as $r) {
        $items[] = [
            "id"         => (int)$r["id"],
            "judul"      => $r["judul"],
            "kategori"   => $r["kategori"],
            "status"     => $r["status"],
            "tag"        => ($r["tag"] === null || $r["tag"] === "") ? [] : explode(",", $r["tag"]),
            "created_at" => $r["created_at"],
        ];
    }

    kirim(200, [
        "success"    => true,
        "data"       => $items,
        "pagination" => [
            "current_page" => $page,
            "per_page"     => $perPage,
            "total"        => $total,
            "total_pages"  => $totalPages,
        ],
    ]);
} catch (Throwable $e) {
    error_log($e->getMessage());
    kirim(500, ["success" => false, "message" => "Terjadi kesalahan saat mengambil data."]);
}