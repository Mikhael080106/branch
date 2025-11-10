<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dashboard</title>
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background-color: #f3f6f9;
      color: #333;
    }
    header {
      background-color: #2193b0;
      color: white;
      padding: 1rem 2rem;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    .sidebar {
      width: 200px;
      background-color: #2f4f4f;
      color: white;
      height: 100vh;
      position: fixed;
      top: 0;
      left: 0;
      padding-top: 60px;
    }
    .sidebar a {
      display: block;
      color: white;
      padding: 15px;
      text-decoration: none;
    }
    .sidebar a:hover {
      background-color: #4f6f6f;
    }
    .content {
      margin-left: 220px;
      padding: 2rem;
    }
    .card {
      background: white;
      padding: 1rem;
      border-radius: 10px;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
      margin-bottom: 1.5rem;
    }
    .card h3 {
      margin: 0;
      color: #2193b0;
    }
  </style>
</head>
<body>
  <header>
    <h1>Dashboard</h1>
    <div>
      <span>Halo, Admin</span> |
      <a href="login.php" style="color: white; text-decoration: underline;">Logout</a>
    </div>
  </header>

  <div class="sidebar">
    <a href="#">🏠 Home</a>
    <a href="#">📦 Produk</a>
    <a href="#">👤 Pengguna</a>
    <a href="#">⚙️ Pengaturan</a>
  </div>

  <div class="content">
    <div class="card">
      <h3>Statistik</h3>
      <p>Total Pengguna: 102</p>
      <p>Total Produk: 56</p>
    </div>

    <div class="card">
      <h3>Aktivitas Terbaru</h3>
      <ul>
        <li>Admin menambahkan produk baru</li>
        <li>Pengguna baru mendaftar</li>
        <li>Update sistem dashboard</li>
      </ul>
    </div>
  </div>
</body>
</html>
