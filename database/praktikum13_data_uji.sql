-- Praktikum 13: data uji untuk pagination dan pencarian (tidak mengubah data asli).
-- Jalankan di phpMyAdmin pada database latihan_oop.
USE latihan_oop;

-- 40 artikel uji; judulnya diawali "[UJI]" supaya mudah dikenali dan dihapus lagi.
INSERT INTO artikel (judul, kategori_id, status, tag, isi)
SELECT CONCAT('[UJI] Artikel nomor ', n), 1 + (n % 3), IF(n % 2 = 0, 'terbit', 'draft'), 'Web',
       CONCAT('Isi artikel uji nomor ', n, ' untuk pengujian pagination.')
FROM (
    SELECT a.i + b.i * 10 + 1 AS n
    FROM (SELECT 0 i UNION SELECT 1 UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6 UNION SELECT 7 UNION SELECT 8 UNION SELECT 9) a
    CROSS JOIN (SELECT 0 i UNION SELECT 1 UNION SELECT 2 UNION SELECT 3) b
) angka;

-- Dua artikel untuk menguji kata kunci khusus (karakter % dan _ dianggap huruf biasa).
INSERT INTO artikel (judul, kategori_id, status, tag, isi) VALUES
('[UJI] Diskon 50% semua kelas', 3, 'terbit', 'Web', 'Uji karakter persen pada pencarian.'),
('[UJI] nama_file_contoh', 3, 'terbit', 'Web', 'Uji karakter garis bawah pada pencarian.');

-- Untuk memulihkan data seperti semula setelah praktikum, jalankan:
-- DELETE FROM artikel WHERE LEFT(judul, 6) = '[UJI] ';
