const mysql = require('mysql2/promise');
async function check() {
  const pool = mysql.createPool({
    host: 'localhost',
    user: 'root',
    password: '',
    database: 'sppg_db'
  });
  try {
    const [tables] = await pool.query('SHOW TABLES');
    console.log('Tables:', tables);
    for (let t of tables) {
      const tableName = Object.values(t)[0];
      const [cols] = await pool.query(`DESCRIBE ${tableName}`);
      console.log(`Columns for ${tableName}:`, cols);
    }
  } catch (e) {
    console.error('DB Check Error:', e.message);
  } finally {
    process.exit();
  }
}
check();
