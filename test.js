async function test() {
  const headers = { 'Content-Type': 'application/json' };
  
  // Test adding Bahan with empty stock
  const addBahan = await fetch('http://localhost:3000/api/bahan', {
      method: 'POST',
      headers,
      body: JSON.stringify({ nama: 'Garam', kategori: 'Bumbu', satuan: 'kg', stok: '' })
  });
  console.log('Add Bahan:', await addBahan.json());

  // Test updating Bahan
  const getBahan = await fetch('http://localhost:3000/api/bahan').then(r => r.json());
  const newBahan = getBahan.data.find(s => s.nama === 'Garam');
  
  if (newBahan) {
      const updateBahan = await fetch('http://localhost:3000/api/bahan', {
          method: 'POST',
          headers,
          body: JSON.stringify({ id: newBahan.id, nama: 'Garam Halus', kategori: 'Bumbu', satuan: 'kg', stok: '' })
      });
      console.log('Update Bahan:', await updateBahan.json());
      
      const delBahan = await fetch('http://localhost:3000/api/bahan/' + newBahan.id, { method: 'DELETE' });
      console.log('Delete Bahan:', await delBahan.json());
  }

  // Test adding Menu with empty values
  const addMenu = await fetch('http://localhost:3000/api/menu', {
      method: 'POST',
      headers,
      body: JSON.stringify({ tanggal: '2023-11-11', nama: 'Test Menu', kalori: '', protein: '', karbo: '', lemak: '', vitamin: '', keterangan: '', buah: '' })
  });
  console.log('Add Menu:', await addMenu.json());
}
test();
