<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <meta name="robots" content="noindex, nofollow">
    <script src="https://cdn.tailwindcss.com"></script>
  <title>404 - Không tìm thấy trang</title>
  
  <style>
    body {
      margin: 0;
      padding: 0;
      font-family: Arial, sans-serif;
      background-color: black;
      color: #e834d1;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .container {
      text-align: center;
    }

    h1 {
      font-size: 6rem;
      margin: 0;
      color: #e834d1;
    }

    p {
      font-size: 1.2rem;
      margin: 10px 0;
    }

    a {
      display: inline-block;
      margin-top: 20px;
      padding: 10px 20px;
      background-color: #e834d1;
      color: white;
      text-decoration: none;
      border-radius: 4px;
      transition: background-color 0.3s;
    }

    a:hover {
      background-color: #ff85a9;
    }
  </style>
</head>
<body class="inset-0 bg-[linear-gradient(to_right,_#79025d,_#000000,_#79025d)] z-0">
  <div class="container">
    <h1 class="text-9xl font-bold">404</h1>
    <p class="text-xl">Ôi không! Trang bạn tìm kiếm không tồn tại.</p>
    <a href="<?= base_url()?>" class="text-white">Quay về trang chủ</a>
  </div>
</body>
</html>