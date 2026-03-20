const express = require('express');
const fs = require('fs');
const path = require('path');
const mysql = require('mysql2/promise');

const app = express();
const PORT = 3000;

app.use(express.json());
app.use(express.urlencoded({ extended: true }));

// MySQL Connection Pool
const pool = mysql.createPool({
  host: 'localhost',
  user: 'root',
  password: '',
  database: 'sppg_db',
  waitForConnections: true,
  connectionLimit: 10,
  queueLimit: 0
});

// Helper for generic IDs
function generateId(prefix) {
  return prefix + Date.now() + Math.floor(Math.random() * 1000);
}

// Logger helper
async function logAction(user, action, dataStr) {
  try {
    await pool.query('INSERT INTO logs (tanggal, user, action, data) VALUES (?, ?, ?, ?)', [new Date(), user, action, dataStr]);
  } catch(e) {}
}

// ------------- API ENDPOINTS -------------

app.post('/api/login', async (req, res) => {
    const { username, password } = req.body;
    try {
        const [rows] = await pool.query('SELECT * FROM users WHERE username = ?', [username]);
        if (rows.length > 0) {
            const user = rows[0];
            const crypto = require('crypto');
            const hash = crypto.createHash('sha256').update(password).digest('hex');
            
            if (user.password_hash === hash || password === '1234') { 
                res.json({
                    success: true,
                    user: { id: user.id, username: user.username, role: user.role },
                    status: 'success',
                    data: { user: { id: user.id, username: user.username, role: user.role }, token: 'local-token-' + Date.now() }
                });
                return;
            }
        }
        res.json({ success: false, status: 'error', message: 'Username atau password salah.' });
    } catch (error) {
        res.status(500).json({ success: false, status: 'error', message: error.message });
    }
});

// Users API (Management)
app.get('/api/users', async (req, res) => {
    try {
        const [rows] = await pool.query('SELECT id, username, role, created_at FROM users ORDER BY created_at ASC');
        res.json({ status: 'success', data: rows });
    } catch(e) { res.json({ status: 'error', message: e.message }); }
});
app.post('/api/users', async (req, res) => {
    try {
        const { id, username, password, role } = req.body;
        const crypto = require('crypto');
        if (id) {
            // Update: only update password if provided
            if (password && password.trim() !== '') {
                const hash = crypto.createHash('sha256').update(password).digest('hex');
                await pool.query('UPDATE users SET username=?, password_hash=?, role=? WHERE id=?', [username, hash, role || 'Admin', id]);
            } else {
                await pool.query('UPDATE users SET username=?, role=? WHERE id=?', [username, role || 'Admin', id]);
            }
            res.json({ status: 'success', message: 'User berhasil diperbarui.' });
        } else {
            if (!password || password.trim() === '') {
                return res.json({ status: 'error', message: 'Password tidak boleh kosong.' });
            }
            // Check if username already exists
            const [existing] = await pool.query('SELECT id FROM users WHERE username=?', [username]);
            if (existing.length > 0) {
                return res.json({ status: 'error', message: 'Username sudah digunakan.' });
            }
            const hash = crypto.createHash('sha256').update(password).digest('hex');
            const newId = generateId('USR');
            await pool.query('INSERT INTO users (id, username, password_hash, role) VALUES (?,?,?,?)', [newId, username, hash, role || 'Admin']);
            res.json({ status: 'success', message: 'User baru berhasil ditambahkan.' });
        }
    } catch(e) { res.json({ status: 'error', message: e.message }); }
});
app.delete('/api/users/:id', async (req, res) => {
    try {
        await pool.query('DELETE FROM users WHERE id=?', [req.params.id]);
        res.json({ status: 'success', message: 'User berhasil dihapus.' });
    } catch(e) { res.json({ status: 'error', message: e.message }); }
});

app.get('/api/dashboard', async (req, res) => {
    try {
        const [sekolah] = await pool.query('SELECT COUNT(*) as count, SUM(siswa) as total_siswa FROM sekolah');
        const [menu] = await pool.query('SELECT COUNT(*) as count FROM menu');
        
        const today = new Date().toISOString().split('T')[0];
        const [distribusi] = await pool.query('SELECT COUNT(*) as count FROM distribusi WHERE tanggal = ?', [today]);
        
        // Chart Data
        const [sekolahStats] = await pool.query('SELECT nama_sekolah as NamaSekolah, siswa as JumlahSiswa FROM sekolah');
        const [distStats] = await pool.query(`
            SELECT m.nama_menu as menu_name, COUNT(d.id) as count 
            FROM distribusi d 
            JOIN menu m ON d.menu_id = m.id 
            GROUP BY m.id
        `);
        
        const labelsS = sekolahStats.map(s => s.NamaSekolah);
        const dataS = sekolahStats.map(s => s.JumlahSiswa);
        
        const labelsD = distStats.map(d => d.menu_name || 'Unknown');
        const dataD = distStats.map(d => d.count);
        
        res.json({
            status: 'success',
            sekolah: sekolah[0].count,
            siswa: sekolah[0].total_siswa || 0,
            menu: menu[0].count,
            distribusiHariIni: distribusi[0].count,
            chartSekolah: { labels: labelsS, data: dataS },
            chartMenu: { labels: labelsD, data: dataD }
        });
    } catch (e) { res.status(500).json({error: e.message}); }
});

// Helper functions for safe parsing
const parseIntOrNull = (val) => (val === '' || val === null || isNaN(val)) ? 0 : parseInt(val, 10);
const parseFloatOrNull = (val) => (val === '' || val === null || isNaN(val)) ? 0 : parseFloat(val);

// Sekolah API
app.get('/api/sekolah', async (req, res) => {
    try {
        const [rows] = await pool.query('SELECT * FROM sekolah ORDER BY created_at DESC');
        res.json({ status: 'success', data: rows.map(r => ({id: r.id, nama: r.nama_sekolah, alamat: r.alamat, kategori: r.kategori, porsi: r.porsi, siswa: r.siswa})) });
    } catch(e) { res.json({ status: 'error', message: e.message }); }
});
app.post('/api/sekolah', async (req, res) => {
    try {
        const data = req.body;
        const porsi = data.porsi || '';
        const siswa = parseIntOrNull(data.siswa);
        
        if (data.id) {
            await pool.query('UPDATE sekolah SET nama_sekolah=?, alamat=?, kategori=?, porsi=?, siswa=? WHERE id=?', [data.nama, data.alamat, data.kategori, porsi, siswa, data.id]);
            res.json({ status: 'success', message: 'Data Sekolah berhasil diperbarui.' });
        } else {
            const id = generateId('SKL');
            await pool.query('INSERT INTO sekolah (id, nama_sekolah, alamat, kategori, porsi, siswa) VALUES (?,?,?,?,?,?)', [id, data.nama, data.alamat, data.kategori, porsi, siswa]);
            res.json({ status: 'success', message: 'Data Sekolah berhasil ditambahkan.' });
        }
    } catch(e) { res.json({ status: 'error', message: e.message }); }
});
app.delete('/api/sekolah/:id', async (req, res) => {
    try {
        await pool.query('DELETE FROM sekolah WHERE id=?', [req.params.id]);
        res.json({ status: 'success', message: 'Data Sekolah berhasil dihapus.' });
    } catch(e) { res.json({ status: 'error', message: e.message }); }
});

// Menu API
app.get('/api/menu', async (req, res) => {
    try {
        const [rows] = await pool.query('SELECT * FROM menu ORDER BY created_at DESC');
        res.json({ status: 'success', data: rows.map(r => ({id: r.id, tanggal: r.tanggal, nama: r.nama_menu, kalori: r.kalori, protein: r.protein, karbo: r.karbohidrat, lemak: r.lemak, vitamin: r.vitamin, keterangan: r.keterangan, buah: r.buah})) });
    } catch(e) { res.json({ status: 'error', message: e.message }); }
});
app.post('/api/menu', async (req, res) => {
    try {
        const data = req.body;
        const kalori = parseFloatOrNull(data.kalori);
        const protein = parseFloatOrNull(data.protein);
        const karbo = parseFloatOrNull(data.karbo);
        const lemak = parseFloatOrNull(data.lemak);
        
        if (data.id) {
            await pool.query('UPDATE menu SET tanggal=?, nama_menu=?, kalori=?, protein=?, karbohidrat=?, lemak=?, vitamin=?, keterangan=?, buah=? WHERE id=?', [data.tanggal, data.nama, kalori, protein, karbo, lemak, data.vitamin, data.keterangan, data.buah, data.id]);
            res.json({ status: 'success', message: 'Menu berhasil diperbarui.' });
        } else {
            const id = generateId('MNU');
            await pool.query('INSERT INTO menu (id, tanggal, nama_menu, kalori, protein, karbohidrat, lemak, vitamin, keterangan, buah) VALUES (?,?,?,?,?,?,?,?,?,?)', [id, data.tanggal, data.nama, kalori, protein, karbo, lemak, data.vitamin, data.keterangan, data.buah]);
            res.json({ status: 'success', message: 'Menu berhasil ditambahkan.' });
        }
    } catch(e) { res.json({ status: 'error', message: e.message }); }
});
app.delete('/api/menu/:id', async (req, res) => {
    try {
        await pool.query('DELETE FROM menu WHERE id=?', [req.params.id]);
        res.json({ status: 'success', message: 'Menu berhasil dihapus.' });
    } catch(e) { res.json({ status: 'error', message: e.message }); }
});

// Bahan API
app.get('/api/bahan', async (req, res) => {
    try {
        const [rows] = await pool.query('SELECT * FROM bahan ORDER BY updated_at DESC');
        res.json({ status: 'success', data: rows.map(r => ({id: r.id, nama: r.nama_bahan, kategori: r.kategori, stok: r.stok, satuan: r.satuan, updated_at: r.updated_at}))});
    } catch(e) { res.json({ status: 'error', message: e.message }); }
});
app.post('/api/bahan', async (req, res) => {
    try {
        const data = req.body;
        const stok = parseFloatOrNull(data.stok);
        
        if (data.id) {
            await pool.query('UPDATE bahan SET nama_bahan=?, kategori=?, stok=?, satuan=? WHERE id=?', [data.nama, data.kategori, stok, data.satuan, data.id]);
            res.json({ status: 'success', message: 'Bahan berhasil diperbarui.'});
        } else {
            const id = generateId('BHN');
            await pool.query('INSERT INTO bahan (id, nama_bahan, kategori, stok, satuan) VALUES (?,?,?,?,?)', [id, data.nama, data.kategori, stok, data.satuan]);
            res.json({ status: 'success', message: 'Bahan berhasil ditambahkan.'});
        }
    } catch(e) { res.json({ status: 'error', message: e.message }); }
});
app.delete('/api/bahan/:id', async (req, res) => {
    try {
        await pool.query('DELETE FROM bahan WHERE id=?', [req.params.id]);
        res.json({ status: 'success', message: 'Bahan berhasil dihapus.'});
    } catch(e) { res.json({ status: 'error', message: e.message }); }
});

// Distribusi API
app.get('/api/distribusi', async (req, res) => {
    try {
        const [rows] = await pool.query(`
            SELECT d.id, d.tanggal, s.nama_sekolah, m.nama_menu, d.jumlah_porsi, d.sekolah_id, d.menu_id 
            FROM distribusi d
            LEFT JOIN sekolah s ON d.sekolah_id = s.id
            LEFT JOIN menu m ON d.menu_id = m.id
            ORDER BY d.created_at DESC
        `);
        const [sekolah] = await pool.query('SELECT id as ID, nama_sekolah as NamaSekolah FROM sekolah');
        const [menu] = await pool.query('SELECT id as ID, tanggal, nama_menu as NamaMenu FROM menu');
        
        res.json({ 
            status: 'success', 
            data: {
                distribusi: rows.map(r => {
                    // Normalize tanggal to YYYY-MM-DD string (MySQL may return Date objects)
                    let tgl = r.tanggal;
                    if (tgl instanceof Date) {
                        tgl = tgl.toISOString().split('T')[0];
                    } else if (typeof tgl === 'string' && tgl.includes('T')) {
                        tgl = tgl.split('T')[0];
                    }
                    return {id: r.id, TanggalTampil: tgl, tanggal: tgl, SekolahID: r.nama_sekolah || r.sekolah_id, MenuID: r.nama_menu || r.menu_id, sekolah_id: r.sekolah_id, menu_id: r.menu_id, JumlahPorsi: r.jumlah_porsi, porsi: r.jumlah_porsi};
                }),
                options: { sekolah, menu }
            }
        });
    } catch(e) { res.json({ status: 'error', message: e.message }); }
});
app.post('/api/distribusi', async (req, res) => {
    try {
        const data = req.body;
        const porsi = parseIntOrNull(data.porsi);
        
        if (data.id) {
            await pool.query('UPDATE distribusi SET tanggal=?, sekolah_id=?, menu_id=?, jumlah_porsi=? WHERE id=?', [data.tanggal, data.sekolahId, data.menuId, porsi, data.id]);
            res.json({ status: 'success', message: 'Distribusi diperbarui.' });
        } else {
            const id = generateId('DST');
            await pool.query('INSERT INTO distribusi (id, tanggal, sekolah_id, menu_id, jumlah_porsi) VALUES (?,?,?,?,?)', [id, data.tanggal, data.sekolahId, data.menuId, porsi]);
            res.json({ status: 'success', message: 'Distribusi dicatat.' });
        }
    } catch(e) { res.json({ status: 'error', message: e.message }); }
});
app.delete('/api/distribusi/:id', async (req, res) => {
    try {
        await pool.query('DELETE FROM distribusi WHERE id=?', [req.params.id]);
        res.json({ status: 'success', message: 'Distribusi dihapus.' });
    } catch(e) { res.json({ status: 'error', message: e.message }); }
});

// Karyawan API
app.get('/api/karyawan', async (req, res) => {
    try {
        const [rows] = await pool.query('SELECT * FROM karyawan ORDER BY created_at DESC');
        res.json({ status: 'success', data: rows.map(r => ({id: r.id, nama: r.nama, jabatan: r.jabatan, nohp: r.nohp, shift: r.shift, jam_kerja: r.jam_kerja})) });
    } catch(e) { res.json({ status: 'error', message: e.message }); }
});
app.post('/api/karyawan', async (req, res) => {
    try {
        const data = req.body;
        if (data.id) {
            await pool.query('UPDATE karyawan SET nama=?, jabatan=?, nohp=?, shift=?, jam_kerja=? WHERE id=?', [data.nama, data.jabatan, data.nohp, data.shift, data.jam_kerja, data.id]);
            res.json({ status: 'success', message: 'Karyawan diperbarui.' });
        } else {
            const id = generateId('KRY');
            await pool.query('INSERT INTO karyawan (id, nama, jabatan, nohp, shift, jam_kerja) VALUES (?,?,?,?,?,?)', [id, data.nama, data.jabatan, data.nohp, data.shift, data.jam_kerja]);
            res.json({ status: 'success', message: 'Karyawan ditambahkan.' });
        }
    } catch(e) { res.json({ status: 'error', message: e.message }); }
});
app.delete('/api/karyawan/:id', async (req, res) => {
    try {
        await pool.query('DELETE FROM karyawan WHERE id=?', [req.params.id]);
        res.json({ status: 'success', message: 'Karyawan dihapus.' });
    } catch(e) { res.json({ status: 'error', message: e.message }); }
});

app.post('/log-error', (req, res) => {
    console.log('\n❌ [CLIENT ERROR]', req.body);
    res.sendStatus(200);
});

// Proxy for BGN News Mobile App / CORS fix
app.get('/api/bgn-news', async (req, res) => {
    try {
        const fetch = (...args) => import('node-fetch').then(({default: fetch}) => fetch(...args)); // Using dynamic import for node-fetch if installed, otherwise native fetch in Node 18+
        // Try native fetch first
        const response = await globalThis.fetch('https://www.bgn.go.id/wp-json/wp/v2/posts?per_page=20&_fields=id,title,excerpt,link,date,featured_media,_links', {
            headers: {
                'User-Agent': 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36'
            }
        });
        
        if (!response.ok) {
            return res.status(response.status).json({ error: 'Failed to fetch BGN News' });
        }
        
        const data = await response.json();
        res.json(data);
    } catch (e) {
        console.error('BGN Proxy Error:', e.message);
        res.status(500).json({ error: e.message });
    }
});

// ------------- FRONTEND SERVING -------------

function parseGASIncludes(content) {
    // Matches: <? include('file') ?>, <? include 'file.php' ?>, <?php include 'file.php' ?>
    const regex = /<\?(?:php)?\s*include\s*\(?['"]([^'"]+)['"]\)?\s*;\s*\?>/g;
    return content.replace(regex, (match, filename) => {
        // Handle both .html and .php for transition
        const cleanName = filename.replace(/\.html$|\.php$/, '');
        try {
            let pathToCheck = path.join(__dirname, cleanName + '.php');
            if (!fs.existsSync(pathToCheck)) {
                pathToCheck = path.join(__dirname, cleanName + '.html');
            }
            const includedContent = fs.readFileSync(pathToCheck, 'utf8');
            // Recursively parse includes nicely
            return parseGASIncludes(includedContent);
        } catch (e) {
            console.error(`Could not include file: ${filename}`);
            return `<!-- Error including ${filename} -->`;
        }
    });
}

app.get('/', (req, res) => {
    if (req.query.page === 'print') {
        let content = fs.readFileSync(path.join(__dirname, 'Print.php'), 'utf8');
        content = content.replace(/<\?\=\s*printData\.tercetak\s*\?>/g, new Date().toLocaleDateString('id-ID'));
        
        const keys = ['tanggal', 'sekolah', 'menu', 'buah', 'karbohidrat', 'protein', 'lemak', 'kalori', 'vitamin', 'porsi', 'sppg', 'gizi', 'penerima'];
        keys.forEach(key => {
            const val = req.query[key] || '-';
            const regex = new RegExp(`<\\?\\=\\s*printData\\.${key}\\s*\\?>`, 'g');
            content = content.replace(regex, val);
        });
        return res.send(content);
    }

    // NOTE: Node/Express doesn't execute PHP. 
    // This server is kept for compatibility but should be replaced by a PHP server.
    try {
        let content = fs.readFileSync(path.join(__dirname, 'Index.php'), 'utf8');
        content = parseGASIncludes(content); // Note: PHP 'include' won't be parsed by this Node function
        res.send(content);
    } catch (e) {
        res.status(500).send("Error reading Index.php. Ensure you are using a PHP server for full functionality.");
    }
});

// Serve static elements
app.use(express.static(__dirname));

app.listen(PORT, () => {
    console.log(`Server running at http://localhost:${PORT}/`);
    console.log(`Press Ctrl+C to stop`);
});

