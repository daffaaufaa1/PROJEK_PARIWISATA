<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login FATOURIS</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: linear-gradient(to right, #2c77c0, #4da3ff);
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }

    .container {
      display: flex;
      width: 900px;
      background: white;
      border-radius: 15px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.2);
      overflow: hidden;
    }

    /* Bagian kiri */
    .left {
      background: linear-gradient(to bottom, #1e4d7b, #2c77c0);
      color: white;
      padding: 50px;
      width: 50%;
    }

    .left h1 {
      font-size: 36px;
      margin-bottom: 10px;
    }

    .left h2 {
      font-weight: normal;
      margin-bottom: 20px;
    }

    .left ul {
      list-style: none;
      padding: 0;
      line-height: 1.8;
    }

    .left li::before {
      content: "✔ ";
      color: #aee1ff;
    }

    /* Bagian kanan (form login) */
    .right {
      width: 50%;
      padding: 50px;
    }

    h2 {
      margin-bottom: 30px;
      text-align: center;
      color: #333;
    }

    label {
      display: block;
      margin-bottom: 5px;
      font-weight: bold;
    }

    input[type="text"], input[type="password"] {
      width: 100%;
      padding: 10px;
      margin-bottom: 20px;
      border: 1px solid #ccc;
      border-radius: 8px;
      box-sizing: border-box;
    }

    button {
      width: 100%;
      background-color: #3498db;
      color: white;
      border: none;
      padding: 10px;
      border-radius: 8px;
      cursor: pointer;
      font-size: 16px;
    }

    button:hover {
      background-color: #1f6fb2;
    }

    .footer {
      text-align: center;
      margin-top: 20px;
    }

    .footer a {
      color: #3498db;
      text-decoration: none;
      font-weight: bold;
    }

    .footer a:hover {
      text-decoration: underline;
    }

    .error, .success {
      text-align: center;
      font-weight: bold;
      margin-bottom: 20px;
    }

    .error {
      color: red;
    }

    .success {
      color: green;
    }

  </style>
</head>
<body>

  <div class="container">
    <!-- Bagian kiri -->
    <div class="left">
      <h1>FATOURIS</h1>
      <h2>DESTINASY</h2>
      <p>Selamat datang di FATOURIS WEB pariwisata</p>
      <ul>
        <li>Booking tiket wisata mudah dan cepat</li>
        <li>Destinasi wisata dalam dan luar negeri</li>
        <li>Layanan untuk wisatawan internasional</li>
        <li>Harga terjangkau dengan fasilitas lengkap</li>
      </ul>
    </div>

    <!-- Bagian kanan (Form login) -->
    <div class="right">
      <h2>Masuk ke Akun Anda</h2>

      <form action="proses_login.php" method="POST">
        <label for="username">Nama Pengguna</label>
        <input type="text" id="username" name="username" placeholder="Masukkan nama pengguna" required>

        <label for="password">Kata Sandi</label>
        <input type="password" id="password" name="password" placeholder="Masukkan kata sandi" required>

        <button type="submit">Masuk</button>
      </form>

      <div class="footer">
        <p>Belum punya akun? <a href="daftar.php">Daftar di sini</a></p>
      </div>
    </div>
  </div>

</body>
</html>
