<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kontak - Kopi Kita Cafe</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header>
    <h1>Kopi Kita Cafe</h1>
    <nav>
      <a href="index.php">Beranda</a>
      <a href="menu.php">Menu</a>
      <a href="kontak.php">Kontak</a>
    </nav>
  </header>

  <section class="contact">
    <h2>Hubungi Kami</h2>
    <p>Alamat: Jl. Kopi No. 7, Medan</p>
    <p>Telp: 0812-3456-7890</p>
    <p>Email: info@kopikitacafe.com</p>

    <form>
      <label>Nama:</label><br>
      <input type="text" name="nama" required><br><br>

      <label>Pesan:</label><br>
      <textarea name="pesan" required></textarea><br><br>

      <button type="submit">Kirim</button>
    </form>
  </section>

  <footer>
    <p>© 2025 Kopi Kita Cafe</p>
  </footer>
</body>
</html>
