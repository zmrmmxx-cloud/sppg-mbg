const mysql = require('mysql2/promise');

async function setup() {
  console.log('Attempting to connect to MySQL as root without password...');
  try {
    const connection = await mysql.createConnection({
      host: 'localhost',
      user: 'root',
      password: ''
    });

    console.log('Connected to MySQL successfully. Creating database and tables...');

    await connection.query('CREATE DATABASE IF NOT EXISTS sppg_db;');
    await connection.query('USE sppg_db;');
    
    // Disable FK checks to allow dropping interrelated tables 
    await connection.query('SET FOREIGN_KEY_CHECKS = 0;');
    
    // Drop dependent child tables first
    await connection.query('DROP TABLE IF EXISTS distribusi;');

    // Users Table
    await connection.query(`
      CREATE TABLE IF NOT EXISTS users (
        id VARCHAR(50) PRIMARY KEY,
        username VARCHAR(100) UNIQUE,
        password_hash VARCHAR(255),
        role VARCHAR(50),
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
      )
    `);

    // Insert Default admin mapping '1234' with SHA-256 hash
    // using the hash output from Apps Script "03ac674216f3e15c761ee1a5e255f067953623c8b388b4459e13f978d7c846f4"
    const defaultHash = '03ac674216f3e15c761ee1a5e255f067953623c8b388b4459e13f978d7c846f4';
    await connection.query(`
      INSERT IGNORE INTO users (id, username, password_hash, role) 
      VALUES ('U001', 'admin', '${defaultHash}', 'Admin'),
             ('U002', 'akuntan', '${defaultHash}', 'Akuntan')
    `);

    // Sekolah Table
    await connection.query(`
      CREATE TABLE IF NOT EXISTS sekolah (
        id VARCHAR(50) PRIMARY KEY,
        nama_sekolah VARCHAR(255),
        alamat TEXT,
        kategori VARCHAR(50),
        porsi VARCHAR(50) DEFAULT '',
        siswa INT DEFAULT 0,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
      )
    `);

    // Menu Table
    await connection.query('DROP TABLE IF EXISTS menu');
    await connection.query(`
      CREATE TABLE menu (
        id VARCHAR(50) PRIMARY KEY,
        tanggal VARCHAR(50),
        nama_menu VARCHAR(255),
        kalori DECIMAL(10,2),
        protein DECIMAL(10,2),
        karbohidrat DECIMAL(10,2),
        lemak DECIMAL(10,2),
        vitamin VARCHAR(255),
        keterangan TEXT,
        buah VARCHAR(255),
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
      )
    `);

    // Bahan Table
    await connection.query('DROP TABLE IF EXISTS bahan');
    await connection.query(`
      CREATE TABLE bahan (
        id VARCHAR(50) PRIMARY KEY,
        nama_bahan VARCHAR(255),
        kategori VARCHAR(50),
        stok DECIMAL(10,2),
        satuan VARCHAR(50),
        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
      )
    `);

    // Distribusi Table
    await connection.query(`
      CREATE TABLE distribusi (
        id VARCHAR(50) PRIMARY KEY,
        tanggal VARCHAR(50),
        sekolah_id VARCHAR(255),
        menu_id VARCHAR(255),
        jumlah_porsi INT,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
      )
    `);

    // Karyawan Table
    await connection.query(`
      CREATE TABLE IF NOT EXISTS karyawan (
        id VARCHAR(50) PRIMARY KEY,
        nama VARCHAR(255),
        jabatan VARCHAR(100),
        nohp VARCHAR(50),
        shift VARCHAR(50) DEFAULT 'Pagi',
        jam_kerja VARCHAR(50) DEFAULT '07:00 - 15:00',
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
      )
    `);

    // Config Table
    await connection.query(`
      CREATE TABLE IF NOT EXISTS config (
        program_name VARCHAR(255) PRIMARY KEY,
        alamat_program TEXT,
        kalori_minimal INT,
        protein_minimal INT,
        logo_url VARCHAR(255)
      )
    `);

    await connection.query(`
      INSERT IGNORE INTO config (program_name, alamat_program, kalori_minimal, protein_minimal, logo_url) 
      VALUES ('SPPG MUTIH KULON', 'Mutih Kulon, Kecamatan Wedung, Kabupaten Demak', 500, 15, 'https://i.ibb.co.com/8gDNvQZV/download-removebg-preview.png')
    `);

    // Seed Menu Makanan (Senin - Minggu)
    console.log('Seeding Menu data...');
    const menus = [
      { id: 'M1', tgl: '2026-03-16', nama: 'Nasi, Ayam Kecap, Sayur Bening', buah: 'Pisang Ambon', kalori: 580, protein: 22, karbo: 75, lemak: 14, vitamin: 'A, B6, C, Kalium', ket: 'Ayam Kecap tanpa MSG, Pisang Ambon ukuran sedang' },
      { id: 'M2', tgl: '2026-03-17', nama: 'Nasi, Ikan Asam Manis, Cah Brokoli', buah: 'Jeruk Manis', kalori: 610, protein: 24, karbo: 68, lemak: 12, vitamin: 'C, D, Omega 3, Serat', ket: 'Ikan Tenggiri fillet, Jeruk Manis Segar' },
      { id: 'M3', tgl: '2026-03-18', nama: 'Nasi, Telur Dadar Jamur, Sup Wortel Kentang', buah: 'Semangka', kalori: 540, protein: 18, karbo: 80, lemak: 16, vitamin: 'A, B-Kompleks, K', ket: 'Potongan semangka merah tanpa biji' },
      { id: 'M4', tgl: '2026-03-19', nama: 'Nasi, Bola Daging Sapi, Orek Tempe Manis', buah: 'Melon', kalori: 650, protein: 28, karbo: 70, lemak: 18, vitamin: 'Zat Besi, C, B12', ket: 'Daging sapi cincang asli, Melon segar manis' },
      { id: 'M5', tgl: '2026-03-20', nama: 'Nasi Kuning, Ayam Goreng Lengkuas, Timun Tomat', buah: 'Apel Fuji', kalori: 600, protein: 20, karbo: 85, lemak: 15, vitamin: 'A, C, Serat Tinggi', ket: 'Nasi kuning rempah sehat, potongan Apel Fuji' },
      { id: 'M6', tgl: '2026-03-21', nama: 'Bubur Kacang Hijau Roti, Susu Kedelai', buah: 'Pepaya', kalori: 480, protein: 16, karbo: 65, lemak: 10, vitamin: 'B1, B2, Kalsium, E', ket: 'Susu kedelai tawar manis alami, Pepaya matang' },
      { id: 'M7', tgl: '2026-03-22', nama: 'Nasi, Lele Goreng, Sayur Lodeh Tahu', buah: 'Salak', kalori: 620, protein: 26, karbo: 72, lemak: 17, vitamin: 'B1, Kalsium', ket: 'Lele segar, sayur lodeh tidak terlalu pedas' }
    ];

    for (const m of menus) {
      await connection.query(`
        INSERT INTO menu (id, tanggal, nama_menu, kalori, protein, karbohidrat, lemak, vitamin, keterangan, buah) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
      `, [m.id, m.tgl, m.nama, m.kalori, m.protein, m.karbo, m.lemak, m.vitamin, m.ket, m.buah]);
    }

    // Seed Bahan (Basah & Kering)
    console.log('Seeding Bahan data...');
    const bahans = [
      { id: 'B1', nama: 'Beras Premium', kategori: 'Bahan Kering', stok: 150, satuan: 'Kg' },
      { id: 'B2', nama: 'Daging Ayam', kategori: 'Bahan Basah', stok: 45, satuan: 'Kg' },
      { id: 'B3', nama: 'Telur Ayam Ras', kategori: 'Bahan Basah', stok: 30, satuan: 'Kg' },
      { id: 'B4', nama: 'Ikan Lele Filet', kategori: 'Bahan Basah', stok: 8, satuan: 'Kg' },
      { id: 'B5', nama: 'Minyak Goreng', kategori: 'Bahan Kering', stok: 60, satuan: 'Liter' },
      { id: 'B6', nama: 'Kecap Manis', kategori: 'Bahan Kering', stok: 12, satuan: 'Botol' },
      { id: 'B7', nama: 'Bawang Merah', kategori: 'Bahan Basah', stok: 15, satuan: 'Kg' },
      { id: 'B8', nama: 'Wortel Bersih', kategori: 'Bahan Basah', stok: 5, satuan: 'Kg' },
      { id: 'B9', nama: 'Kacang Hijau', kategori: 'Bahan Kering', stok: 20, satuan: 'Kg' },
      { id: 'B10', nama: 'Garam Dapur', kategori: 'Bahan Kering', stok: 10, satuan: 'Kg' },
      { id: 'B11', nama: 'Tomat Segar', kategori: 'Bahan Basah', stok: 12, satuan: 'Kg' },
      { id: 'B12', nama: 'Gula Pasir', kategori: 'Bahan Kering', stok: 25, satuan: 'Kg' }
    ];

    for (const b of bahans) {
      await connection.query(`
        INSERT INTO bahan (id, nama_bahan, kategori, stok, satuan) 
        VALUES (?, ?, ?, ?, ?)
      `, [b.id, b.nama, b.kategori, b.stok, b.satuan]);
    }

    // Re-enable FK checks
    await connection.query('SET FOREIGN_KEY_CHECKS = 1;');
    console.log('Database and all tables created and seeded successfully.');
    await connection.end();
  } catch (error) {
    console.error('Failed to setup database:', error);
  }
}

setup();
