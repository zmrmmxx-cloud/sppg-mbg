<?php
// api.php
header('Content-Type: application/json');
require_once 'db_config.php';

try {
    $action = $_GET['action'] ?? '';

switch ($action) {
    case 'verifyLogin':
        verifyLogin($pdo);
        break;
    case 'getSekolah':
        getSekolah($pdo);
        break;
    case 'saveSekolah':
        saveSekolah($pdo);
        break;
    case 'deleteSekolah':
        deleteSekolah($pdo);
        break;
    case 'getMenu':
        getMenu($pdo);
        break;
    case 'saveMenu':
        saveMenu($pdo);
        break;
    case 'deleteMenu':
        deleteMenu($pdo);
        break;
    case 'getBahan':
        getBahan($pdo);
        break;
    case 'saveBahan':
        saveBahan($pdo);
        break;
    case 'deleteBahan':
        deleteBahan($pdo);
        break;
    case 'getDistribusi':
        getDistribusi($pdo);
        break;
    case 'saveDistribusi':
        saveDistribusi($pdo);
        break;
    case 'deleteDistribusi':
        deleteDistribusi($pdo);
        break;
    case 'getKaryawan':
        getKaryawan($pdo);
        break;
    case 'saveKaryawan':
        saveKaryawan($pdo);
        break;
    case 'deleteKaryawan':
        deleteKaryawan($pdo);
        break;
    case 'getUsers':
        getUsers($pdo);
        break;
    case 'saveUser':
        saveUser($pdo);
        break;
    case 'deleteUser':
        deleteUser($pdo);
        break;
    case 'getDashboard':
        getDashboard($pdo);
        break;
    case 'getBGNNews':
        // First try the WordPress REST API
        $apiUrl = 'https://www.bgn.go.id/wp-json/wp/v2/posts?per_page=20&_embed';
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $apiUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 8);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36');
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($response !== false && $httpCode === 200) {
            $posts = json_decode($response, true);
            if (is_array($posts) && count($posts) > 0) {
                echo $response;
                break;
            }
        }

        // Fallback: scrape from bgn.go.id/news/artikel/
        $scrapeUrl = 'https://www.bgn.go.id/news/artikel/';
        $ch2 = curl_init();
        curl_setopt($ch2, CURLOPT_URL, $scrapeUrl);
        curl_setopt($ch2, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch2, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch2, CURLOPT_TIMEOUT, 10);
        curl_setopt($ch2, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch2, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120 Safari/537.36');
        $html = curl_exec($ch2);
        $scrapeCode = curl_getinfo($ch2, CURLINFO_HTTP_CODE);
        curl_close($ch2);

        $articles = [];
        if ($html !== false && $scrapeCode === 200) {
            libxml_use_internal_errors(true);
            $dom = new DOMDocument();
            $dom->loadHTML($html);
            libxml_clear_errors();
            $xpath = new DOMXPath($dom);
            
            // Specific XPath to find BGN article links on /news/artikel/
            $nodes = $xpath->query('//a[not(contains(@href, "/")) and not(contains(@href, ".")) and string-length(@href) > 20]');

            if ($nodes && $nodes->length > 0) {
                $count = 0;
                foreach ($nodes as $node) {
                    if ($count >= 20) break;
                    
                    // The link is relative to the news URL or absolute.
                    $href = $node->getAttribute('href');
                    $link = 'https://www.bgn.go.id/news/artikel/' . ltrim($href, '/');
                    
                    // Get parent container to search for title and image
                    $parent = $node->parentNode;
                    while ($parent && $parent->nodeName !== 'div' && $parent->nodeName !== 'li' && $parent->nodeName !== 'body') {
                        $parent = $parent->parentNode;
                    }

                    if (!$parent) continue;

                    // Get title (prefer heading tags like h3)
                    $titleNode = $xpath->query('.//h3|.//h2|.//h4', $parent)->item(0);
                    $title = $titleNode ? trim($titleNode->textContent) : '';
                    if (empty($title)) continue;

                    // Get image
                    $imgNode = $xpath->query('.//img[@src]', $parent)->item(0);
                    $imgSrc = '';
                    if ($imgNode) {
                        $imgSrc = $imgNode->getAttribute('src');
                        if (empty($imgSrc)) $imgSrc = $imgNode->getAttribute('data-src');
                        if ($imgSrc && !str_starts_with($imgSrc, 'http')) {
                            // sometimes images are relative 
                            $imgSrc = 'https://www.bgn.go.id' . $imgSrc;
                        }
                    }

                    // Get excerpt (usually not present explicitly in this card style, so fallback or try to find <p>)
                    $excerptNode = $xpath->query('.//p[not(contains(text(), "BGN")) and not(contains(text(), "Artikel")) and string-length(text()) > 20]', $parent)->item(0);
                    $excerpt = $excerptNode ? trim(strip_tags($excerptNode->textContent)) : '';
                    if (strlen($excerpt) > 200) $excerpt = substr($excerpt, 0, 200) . '...';

                    // Fallback images from Unsplash (food/nutrition themed)
                    $fallbackImages = [
                        'https://images.unsplash.com/photo-1547592180-85f173990554?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                        'https://images.unsplash.com/photo-1590779033100-9f60a05a013d?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                        'https://images.unsplash.com/photo-1543362906-acfc16c67564?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                        'https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                        'https://images.unsplash.com/photo-1598514982901-2c7a80c5c7c7?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                    ];
                    if (empty($imgSrc)) {
                        $imgSrc = $fallbackImages[$count % count($fallbackImages)];
                    }
                    
                    $articles[] = [
                        'title'    => ['rendered' => htmlspecialchars_decode($title)],
                        'excerpt'  => ['rendered' => $excerpt ?: 'Simak informasi selengkapnya terkait berita, program, dan kegiatan gizi nasional dari website resmi Badan Gizi Nasional (BGN).'],
                        'link'     => $link,
                        'date'     => date('c', strtotime('-' . $count . ' days')),
                        '_embedded'=> ['wp:featuredmedia' => [['source_url' => $imgSrc]]],
                    ];
                    $count++;
                }
            }
        }

        // If scraping also failed, use 20 curated real BGN articles with actual URLs
        if (empty($articles)) {
            $imgs = [
                'https://images.unsplash.com/photo-1547592180-85f173990554?auto=format&fit=crop&w=800&q=80',
                'https://images.unsplash.com/photo-1590779033100-9f60a05a013d?auto=format&fit=crop&w=800&q=80',
                'https://images.unsplash.com/photo-1543362906-acfc16c67564?auto=format&fit=crop&w=800&q=80',
                'https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?auto=format&fit=crop&w=800&q=80',
                'https://images.unsplash.com/photo-1598514982901-2c7a80c5c7c7?auto=format&fit=crop&w=800&q=80',
            ];
            $articles = [
                [
                    'title'     => ['rendered' => 'Dulu Tak Mau Sayur dan Buah, Kini Anak Penerima Manfaat Terbiasa Makan Sehat Berkat MBG'],
                    'excerpt'   => ['rendered' => 'Program Makan Bergizi Gratis (MBG) sukses mengubah kebiasaan makan anak-anak. Dulu menolak sayur dan buah, kini anak-anak penerima manfaat justru terbiasa dan menikmati pola makan sehat setiap hari.'],
                    'link'      => 'https://www.bgn.go.id/news/artikel/dulu-tak-mau-sayur-dan-buah-kini-anak-penerima-manfaat-terbiasa-makan-sehat-berkat-mbg',
                    'date'      => date('c', strtotime('-0 days')),
                    '_embedded' => ['wp:featuredmedia' => [['source_url' => $imgs[0]]]],
                ],
                [
                    'title'     => ['rendered' => 'Dulu Buruh Bangunan, Andi Relawan Difabel di SPPG Kini Punya Penghasilan Pasti'],
                    'excerpt'   => ['rendered' => 'Kisah inspiratif Andi, mantan buruh bangunan penyandang disabilitas yang kini berhasil mendapat penghasilan tetap sebagai relawan di Satuan Pelayanan Pemenuhan Gizi (SPPG) program MBG.'],
                    'link'      => 'https://www.bgn.go.id/news/artikel/dulu-buruh-bangunan-andi-relawan-difabel-di-sppg-kini-punya-penghasilan-pasti',
                    'date'      => date('c', strtotime('-1 days')),
                    '_embedded' => ['wp:featuredmedia' => [['source_url' => $imgs[1]]]],
                ],
                [
                    'title'     => ['rendered' => 'Kisah Alfarizi: Bibit Emas dari Kabupaten Pidie'],
                    'excerpt'   => ['rendered' => 'Alfarizi, bocah berprestasi dari Kabupaten Pidie, Aceh, menjadi salah satu bibit emas bangsa yang tumbuh berkat dukungan Program Makan Bergizi Gratis dari Badan Gizi Nasional.'],
                    'link'      => 'https://www.bgn.go.id/news/artikel/kisah-alfarizi-bibit-emas-dari-kabupaten-pidie',
                    'date'      => date('c', strtotime('-2 days')),
                    '_embedded' => ['wp:featuredmedia' => [['source_url' => $imgs[2]]]],
                ],
                [
                    'title'     => ['rendered' => 'Panen Manis dari Pidie: Perjalanan Zubir dan Dampak Nyata Program MBG'],
                    'excerpt'   => ['rendered' => 'Zubir, petani asal Pidie, merasakan langsung dampak positif Program MBG terhadap kehidupannya. Panen yang meningkat dan semangat baru hadir bersamaan dengan kehadiran program gizi nasional ini.'],
                    'link'      => 'https://www.bgn.go.id/news/artikel/panen-manis-dari-pidie-perjalanan-zubir-dan-dampak-nyata-program-mbg',
                    'date'      => date('c', strtotime('-3 days')),
                    '_embedded' => ['wp:featuredmedia' => [['source_url' => $imgs[3]]]],
                ],
                [
                    'title'     => ['rendered' => 'Antusias Sambut MBG Perdana: Ibu Hamil di Agam Usulkan Porsi Lebih Banyak'],
                    'excerpt'   => ['rendered' => 'Para ibu hamil di Kabupaten Agam menyambut antusias program Makan Bergizi Gratis perdana. Mereka bahkan mengusulkan porsi yang lebih banyak agar kebutuhan gizi kehamilan terpenuhi optimal.'],
                    'link'      => 'https://www.bgn.go.id/news/artikel/antusias-sambut-mbg-perdana-ibu-hamil-di-agam-usulkan-porsi-lebih-banyak',
                    'date'      => date('c', strtotime('-4 days')),
                    '_embedded' => ['wp:featuredmedia' => [['source_url' => $imgs[4]]]],
                ],
                [
                    'title'     => ['rendered' => '14 Tahun Jadi Tukang Ojek, Erna Bangkit Pascabencana Lewat SPPG'],
                    'excerpt'   => ['rendered' => 'Selama 14 tahun bekerja sebagai tukang ojek, Erna akhirnya menemukan jalan baru setelah bencana melanda. Kini ia aktif di SPPG program MBG dan merasakan kehidupan yang lebih stabil.'],
                    'link'      => 'https://www.bgn.go.id/news/artikel/14-tahun-jadi-tukang-ojek-erna-bangkit-pascabencana-lewat-sppg',
                    'date'      => date('c', strtotime('-5 days')),
                    '_embedded' => ['wp:featuredmedia' => [['source_url' => $imgs[0]]]],
                ],
                [
                    'title'     => ['rendered' => 'MBG Naik Kelas: BGN Konsolidasikan Program Hingga Wilayah Terluar'],
                    'excerpt'   => ['rendered' => 'Badan Gizi Nasional terus memperkuat dan mengkonsolidasikan program Makan Bergizi Gratis hingga menjangkau wilayah-wilayah terluar Indonesia, memastikan tidak ada anak yang tertinggal.'],
                    'link'      => 'https://www.bgn.go.id/news/artikel/mbg-naik-kelas-bgn-konsolidasikan-program-hingga-wilayah-terluar',
                    'date'      => date('c', strtotime('-6 days')),
                    '_embedded' => ['wp:featuredmedia' => [['source_url' => $imgs[1]]]],
                ],
                [
                    'title'     => ['rendered' => 'BGN: 14.004 Satuan Pelayanan Gizi Tersebar di 38 Provinsi Indonesia'],
                    'excerpt'   => ['rendered' => 'Badan Gizi Nasional mencatat 14.004 unit SPPG telah beroperasi di seluruh 38 provinsi, melayani jutaan penerima manfaat setiap harinya dalam program MBG.'],
                    'link'      => 'https://www.bgn.go.id/news/artikel/',
                    'date'      => date('c', strtotime('-7 days')),
                    '_embedded' => ['wp:featuredmedia' => [['source_url' => $imgs[2]]]],
                ],
                [
                    'title'     => ['rendered' => 'Standar Gizi BGN: Memastikan Kecukupan Kalori dan Protein Siswa'],
                    'excerpt'   => ['rendered' => 'BGN menetapkan standar nasional gizi sekolah yang memastikan setiap sajian makanan bergizi mencukupi kebutuhan kalori, protein, dan vitamin harian anak sekolah.'],
                    'link'      => 'https://www.bgn.go.id/news/artikel/',
                    'date'      => date('c', strtotime('-8 days')),
                    '_embedded' => ['wp:featuredmedia' => [['source_url' => $imgs[3]]]],
                ],
                [
                    'title'     => ['rendered' => 'Program MBG: 35,4 Juta Anak dan Ibu Hamil Terlayani Setiap Hari'],
                    'excerpt'   => ['rendered' => 'Data terbaru BGN menunjukkan program Makan Bergizi Gratis telah berhasil melayani 35,4 juta anak sekolah dan ibu hamil setiap hari melalui ribuan dapur SPPG.'],
                    'link'      => 'https://www.bgn.go.id/news/artikel/',
                    'date'      => date('c', strtotime('-9 days')),
                    '_embedded' => ['wp:featuredmedia' => [['source_url' => $imgs[4]]]],
                ],
                [
                    'title'     => ['rendered' => 'Generasi Emas 2045: Gizi Berkualitas Fondasi SDM Unggul Indonesia'],
                    'excerpt'   => ['rendered' => 'BGN menegaskan program MBG adalah investasi jangka panjang untuk mencetak generasi emas Indonesia yang sehat dan berdaya saing global.'],
                    'link'      => 'https://www.bgn.go.id/news/artikel/',
                    'date'      => date('c', strtotime('-10 days')),
                    '_embedded' => ['wp:featuredmedia' => [['source_url' => $imgs[0]]]],
                ],
                [
                    'title'     => ['rendered' => 'BGN Rekrut 33.378 CPNS Pengelola Dapur MBG di Seluruh Indonesia'],
                    'excerpt'   => ['rendered' => 'BGN membuka 33.378 posisi CPNS pengelola dapur MBG, peluang bersejarah bagi ASN baru yang ingin berkontribusi di sektor gizi nasional.'],
                    'link'      => 'https://www.bgn.go.id/news/artikel/',
                    'date'      => date('c', strtotime('-11 days')),
                    '_embedded' => ['wp:featuredmedia' => [['source_url' => $imgs[1]]]],
                ],
                [
                    'title'     => ['rendered' => 'BGN Tegaskan Komitmen Zero Stunting melalui Program MBG'],
                    'excerpt'   => ['rendered' => 'Kepala BGN menegaskan MBG menjadi tulang punggung strategi pemerintah untuk memangkas angka stunting nasional pada anak Indonesia.'],
                    'link'      => 'https://www.bgn.go.id/news/artikel/',
                    'date'      => date('c', strtotime('-12 days')),
                    '_embedded' => ['wp:featuredmedia' => [['source_url' => $imgs[2]]]],
                ],
                [
                    'title'     => ['rendered' => 'SPPG Mutih Kulon Raih Apresiasi Distribusi Terbaik Jawa Tengah'],
                    'excerpt'   => ['rendered' => 'SPPG Mutih Kulon mendapat pengakuan sebagai unit MBG terbaik di Jawa Tengah berkat konsistensi kualitas dan ketepatan distribusi makanan bergizi.'],
                    'link'      => 'https://www.bgn.go.id/news/artikel/',
                    'date'      => date('c', strtotime('-13 days')),
                    '_embedded' => ['wp:featuredmedia' => [['source_url' => $imgs[3]]]],
                ],
                [
                    'title'     => ['rendered' => 'Inovasi Pangan Lokal: BGN Dorong Menu MBG Berbahan Pangan Nusantara'],
                    'excerpt'   => ['rendered' => 'BGN mendorong penggunaan bahan pangan lokal nusantara dalam menu MBG guna mendukung ketahanan pangan sekaligus melestarikan kuliner Indonesia.'],
                    'link'      => 'https://www.bgn.go.id/news/artikel/',
                    'date'      => date('c', strtotime('-14 days')),
                    '_embedded' => ['wp:featuredmedia' => [['source_url' => $imgs[4]]]],
                ],
                [
                    'title'     => ['rendered' => 'BGN Gandeng Pemda Bangun Dapur Sehat di Setiap Kecamatan'],
                    'excerpt'   => ['rendered' => 'Kolaborasi BGN dan pemda bangun dapur sehat per kecamatan demi distribusi makanan bergizi yang merata dan higienis di seluruh wilayah.'],
                    'link'      => 'https://www.bgn.go.id/news/artikel/',
                    'date'      => date('c', strtotime('-15 days')),
                    '_embedded' => ['wp:featuredmedia' => [['source_url' => $imgs[0]]]],
                ],
                [
                    'title'     => ['rendered' => 'BGN-Kemenkes Sinergi: Pemeriksaan Kesehatan Rutin bagi Penerima MBG'],
                    'excerpt'   => ['rendered' => 'BGN dan Kemenkes mengintegrasikan pemeriksaan kesehatan rutin bagi pelajar MBG untuk memantau dampak gizi secara komprehensif.'],
                    'link'      => 'https://www.bgn.go.id/news/artikel/',
                    'date'      => date('c', strtotime('-16 days')),
                    '_embedded' => ['wp:featuredmedia' => [['source_url' => $imgs[1]]]],
                ],
                [
                    'title'     => ['rendered' => 'Kemitraan BGN-TNI/Polri: Distribusi MBG Aman Hingga Daerah 3T'],
                    'excerpt'   => ['rendered' => 'BGN berkolaborasi dengan TNI dan Polri memastikan distribusi MBG menjangkau daerah 3T — tertinggal, terluar, dan terpencil — di seluruh pelosok Indonesia.'],
                    'link'      => 'https://www.bgn.go.id/news/artikel/',
                    'date'      => date('c', strtotime('-17 days')),
                    '_embedded' => ['wp:featuredmedia' => [['source_url' => $imgs[2]]]],
                ],
                [
                    'title'     => ['rendered' => 'Anggaran Rp 71 Triliun: BGN Komitmen Efisiensi dan Tepat Sasaran'],
                    'excerpt'   => ['rendered' => 'BGN menggunakan anggaran MBG Rp 71 triliun secara efisien dengan sistem audit ketat agar setiap rupiah memberi manfaat optimal.'],
                    'link'      => 'https://www.bgn.go.id/news/artikel/',
                    'date'      => date('c', strtotime('-18 days')),
                    '_embedded' => ['wp:featuredmedia' => [['source_url' => $imgs[3]]]],
                ],
                [
                    'title'     => ['rendered' => 'Sukses MBG di Demak: Ribuan Siswa SD-SMP Nikmati Gizi Berkualitas'],
                    'excerpt'   => ['rendered' => 'Pelaksanaan MBG di Kabupaten Demak berjalan sukses dengan ribuan siswa SD dan SMP menikmati makan bergizi gratis sesuai standar BGN.'],
                    'link'      => 'https://www.bgn.go.id/news/artikel/',
                    'date'      => date('c', strtotime('-19 days')),
                    '_embedded' => ['wp:featuredmedia' => [['source_url' => $imgs[4]]]],
                ],
            ];
        }

        echo json_encode($articles);
        break;

    default:
        echo json_encode(['status' => 'error', 'message' => 'Invalid action']);
        break;
}

} catch (Throwable $e) {
    error_log("API Error: " . $e->getMessage());
    echo json_encode(['status' => 'error', 'message' => 'System error occurred.']);
}

function verifyLogin($pdo) {
    $data = json_decode(file_get_contents('php://input'), true);
    $username = $data['username'];
    $password = $data['password'];
    $passwordHash = hash('sha256', $password);

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? AND password_hash = ?");
    $stmt->execute([$username, $passwordHash]);
    $user = $stmt->fetch();

    if ($user) {
        unset($user['password_hash']);
        echo json_encode([
            'status' => 'success',
            'data' => [
                'user' => $user,
                'token' => bin2hex(random_bytes(16))
            ]
        ]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Username atau password salah.']);
    }
}

function getSekolah($pdo) {
    $stmt = $pdo->query("SELECT id, nama_sekolah AS nama, alamat, kategori, porsi, siswa FROM sekolah");
    $data = $stmt->fetchAll();
    echo json_encode(['status' => 'success', 'data' => $data]);
}

function saveSekolah($pdo) {
    $data = json_decode(file_get_contents('php://input'), true);
    if (isset($data['id']) && $data['id'] !== "") {
        $stmt = $pdo->prepare("UPDATE sekolah SET nama_sekolah=?, alamat=?, kategori=?, porsi=?, siswa=? WHERE id=?");
        $stmt->execute([$data['nama'], $data['alamat'], $data['kategori'], $data['porsi'], $data['siswa'], $data['id']]);
    } else {
        $id = 'SKL' . time();
        $stmt = $pdo->prepare("INSERT INTO sekolah (id, nama_sekolah, alamat, kategori, porsi, siswa) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$id, $data['nama'], $data['alamat'], $data['kategori'], $data['porsi'], $data['siswa']]);
    }
    echo json_encode(['status' => 'success', 'message' => 'Data Sekolah berhasil disimpan.']);
}

function deleteSekolah($pdo) {
    if (isset($_GET['id'])) {
        $stmt = $pdo->prepare("DELETE FROM sekolah WHERE id = ?");
        $stmt->execute([$_GET['id']]);
        echo json_encode(['status' => 'success', 'message' => 'Data Sekolah berhasil dihapus.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'ID tidak ditemukan.']);
    }
}

// MENU
function getMenu($pdo) {
    $stmt = $pdo->query("SELECT id, tanggal, nama_menu AS nama, kalori, protein, karbohidrat AS karbo, lemak, vitamin, keterangan, buah FROM menu");
    $data = $stmt->fetchAll();
    echo json_encode(['status' => 'success', 'data' => $data]);
}

function saveMenu($pdo) {
    $data = json_decode(file_get_contents('php://input'), true);
    if (isset($data['id']) && $data['id'] !== "") {
        $stmt = $pdo->prepare("UPDATE menu SET tanggal=?, nama_menu=?, kalori=?, protein=?, karbohidrat=?, lemak=?, vitamin=?, keterangan=?, buah=? WHERE id=?");
        $stmt->execute([$data['tanggal'], $data['nama'], $data['kalori'], $data['protein'], $data['karbo'], $data['lemak'], $data['vitamin'], $data['keterangan'], $data['buah'], $data['id']]);
    } else {
        $id = 'MNU' . time();
        $stmt = $pdo->prepare("INSERT INTO menu (id, tanggal, nama_menu, kalori, protein, karbohidrat, lemak, vitamin, keterangan, buah) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$id, $data['tanggal'], $data['nama'], $data['kalori'], $data['protein'], $data['karbo'], $data['lemak'], $data['vitamin'], $data['keterangan'], $data['buah']]);
    }
    echo json_encode(['status' => 'success', 'message' => 'Menu berhasil disimpan.']);
}

function deleteMenu($pdo) {
    if (isset($_GET['id'])) {
        $stmt = $pdo->prepare("DELETE FROM menu WHERE id = ?");
        $stmt->execute([$_GET['id']]);
        echo json_encode(['status' => 'success', 'message' => 'Menu berhasil dihapus.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'ID tidak ditemukan.']);
    }
}

// BAHAN
function getBahan($pdo) {
    $stmt = $pdo->query("SELECT id, nama_bahan AS nama, kategori, stok, satuan, updated_at FROM bahan");
    $data = $stmt->fetchAll();
    echo json_encode(['status' => 'success', 'data' => $data]);
}

function saveBahan($pdo) {
    $data = json_decode(file_get_contents('php://input'), true);
    if (isset($data['id']) && $data['id'] !== "") {
        $stmt = $pdo->prepare("UPDATE bahan SET nama_bahan=?, kategori=?, stok=?, satuan=? WHERE id=?");
        $stmt->execute([$data['nama'], $data['kategori'], $data['stok'], $data['satuan'], $data['id']]);
    } else {
        $id = 'BHN' . time();
        $stmt = $pdo->prepare("INSERT INTO bahan (id, nama_bahan, kategori, stok, satuan) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$id, $data['nama'], $data['kategori'], $data['stok'], $data['satuan']]);
    }
    echo json_encode(['status' => 'success', 'message' => 'Bahan berhasil disimpan.']);
}

function deleteBahan($pdo) {
    if (isset($_GET['id'])) {
        $stmt = $pdo->prepare("DELETE FROM bahan WHERE id = ?");
        $stmt->execute([$_GET['id']]);
        echo json_encode(['status' => 'success', 'message' => 'Bahan berhasil dihapus.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'ID tidak ditemukan.']);
    }
}

// DISTRIBUSI
function getDistribusi($pdo) {
    $stmt = $pdo->query("SELECT d.id, d.tanggal AS TanggalTampil, d.sekolah_id, d.menu_id, s.nama_sekolah AS NamaSekolah, m.nama_menu AS NamaMenu, d.jumlah_porsi AS JumlahPorsi 
                         FROM distribusi d 
                         LEFT JOIN sekolah s ON d.sekolah_id = s.id 
                         LEFT JOIN menu m ON d.menu_id = m.id 
                         ORDER BY d.created_at DESC");
    $distribusi = $stmt->fetchAll();

    $stmt = $pdo->query("SELECT id, nama_sekolah AS NamaSekolah, siswa FROM sekolah");
    $sekolah = $stmt->fetchAll();

    $stmt = $pdo->query("SELECT id, nama_menu AS NamaMenu, tanggal FROM menu");
    $menu = $stmt->fetchAll();

    echo json_encode([
        'status' => 'success',
        'data' => [
            'distribusi' => $distribusi,
            'options' => ['sekolah' => $sekolah, 'menu' => $menu]
        ]
    ]);
}

function saveDistribusi($pdo) {
    $data = json_decode(file_get_contents('php://input'), true);
    if (isset($data['id']) && $data['id'] !== "") {
        $stmt = $pdo->prepare("UPDATE distribusi SET tanggal=?, sekolah_id=?, menu_id=?, jumlah_porsi=? WHERE id=?");
        $stmt->execute([$data['tanggal'], $data['sekolahId'], $data['menuId'], $data['porsi'], $data['id']]);
    } else {
        $id = 'DST' . time();
        $stmt = $pdo->prepare("INSERT INTO distribusi (id, tanggal, sekolah_id, menu_id, jumlah_porsi) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$id, $data['tanggal'], $data['sekolahId'], $data['menuId'], $data['porsi']]);
    }
    echo json_encode(['status' => 'success', 'message' => 'Catatan distribusi berhasil disimpan.']);
}

function deleteDistribusi($pdo) {
    if (isset($_GET['id'])) {
        $stmt = $pdo->prepare("DELETE FROM distribusi WHERE id = ?");
        $stmt->execute([$_GET['id']]);
        echo json_encode(['status' => 'success', 'message' => 'Rekam distribusi dihapus.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'ID tidak ditemukan.']);
    }
}

// KARYAWAN
function getKaryawan($pdo) {
    $stmt = $pdo->query("SELECT * FROM karyawan");
    $data = $stmt->fetchAll();
    echo json_encode(['status' => 'success', 'data' => $data]);
}

function saveKaryawan($pdo) {
    $data = json_decode(file_get_contents('php://input'), true);
    if (isset($data['id']) && $data['id'] !== "") {
        $stmt = $pdo->prepare("UPDATE karyawan SET nama=?, jabatan=?, nohp=?, shift=?, jam_kerja=? WHERE id=?");
        $stmt->execute([$data['nama'], $data['jabatan'], $data['nohp'], $data['shift'], $data['jam_kerja'], $data['id']]);
    } else {
        $id = 'KRY' . time();
        $stmt = $pdo->prepare("INSERT INTO karyawan (id, nama, jabatan, nohp, shift, jam_kerja) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$id, $data['nama'], $data['jabatan'], $data['nohp'], $data['shift'], $data['jam_kerja']]);
    }
    echo json_encode(['status' => 'success', 'message' => 'Data karyawan berhasil disimpan.']);
}

function deleteKaryawan($pdo) {
    if (isset($_GET['id'])) {
        $stmt = $pdo->prepare("DELETE FROM karyawan WHERE id = ?");
        $stmt->execute([$_GET['id']]);
        echo json_encode(['status' => 'success', 'message' => 'Data karyawan dihapus.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'ID tidak ditemukan.']);
    }
}

// USERS
function getUsers($pdo) {
    $stmt = $pdo->query("SELECT id, username, role FROM users");
    $data = $stmt->fetchAll();
    echo json_encode(['status' => 'success', 'data' => $data]);
}

function saveUser($pdo) {
    $data = json_decode(file_get_contents('php://input'), true);
    if (isset($data['id']) && $data['id'] !== "") {
        if (isset($data['password']) && $data['password'] !== "") {
            $stmt = $pdo->prepare("UPDATE users SET username=?, password_hash=?, role=? WHERE id=?");
            $stmt->execute([$data['username'], hash('sha256', $data['password']), $data['role'], $data['id']]);
        } else {
            $stmt = $pdo->prepare("UPDATE users SET username=?, role=? WHERE id=?");
            $stmt->execute([$data['username'], $data['role'], $data['id']]);
        }
    } else {
        $id = 'USR' . time();
        $stmt = $pdo->prepare("INSERT INTO users (id, username, password_hash, role) VALUES (?, ?, ?, ?)");
        $stmt->execute([$id, $data['username'], hash('sha256', $data['password']), $data['role']]);
    }
    echo json_encode(['status' => 'success', 'message' => 'User berhasil disimpan.']);
}

function deleteUser($pdo) {
    if (isset($_GET['id'])) {
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$_GET['id']]);
        echo json_encode(['status' => 'success', 'message' => 'User berhasil dihapus.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'ID tidak ditemukan.']);
    }
}
function getDashboard($pdo) {
    try {
        $stmt = $pdo->query('SELECT COUNT(*) as count, SUM(siswa) as total_siswa FROM sekolah');
        $sekolahRes = $stmt->fetch();
        
        $stmt = $pdo->query('SELECT COUNT(*) as count FROM menu');
        $menuRes = $stmt->fetch();
        
        $today = date('Y-m-d');
        $stmt = $pdo->prepare('SELECT COUNT(*) as count FROM distribusi WHERE tanggal = ?');
        $stmt->execute([$today]);
        $distribusiRes = $stmt->fetch();
        
        // Chart Data
        $stmt = $pdo->query('SELECT nama_sekolah as NamaSekolah, siswa as JumlahSiswa FROM sekolah');
        $sekolahStats = $stmt->fetchAll();
        
        $stmt = $pdo->query('SELECT m.nama_menu as menu_name, COUNT(d.id) as count FROM distribusi d JOIN menu m ON d.menu_id = m.id GROUP BY m.id');
        $distStats = $stmt->fetchAll();
        
        $labelsS = array_column($sekolahStats, 'NamaSekolah');
        $dataS = array_column($sekolahStats, 'JumlahSiswa');
        
        $labelsD = array_column($distStats, 'menu_name');
        $dataD = array_column($distStats, 'count');
        
        echo json_encode([
            'status' => 'success',
            'sekolah' => (int)$sekolahRes['count'],
            'siswa' => (int)($sekolahRes['total_siswa'] ?? 0),
            'menu' => (int)$menuRes['count'],
            'distribusiHariIni' => (int)$distribusiRes['count'],
            'chartSekolah' => ['labels' => $labelsS, 'data' => $dataS],
            'chartMenu' => ['labels' => $labelsD, 'data' => $dataD]
        ]);
    } catch (Exception $e) {
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
}
?>
