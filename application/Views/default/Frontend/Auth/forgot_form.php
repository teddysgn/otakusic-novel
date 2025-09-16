<?php
use System\Libraries\Session;
if (Session::has_flash('error')){
    $error = Session::flash('error') ?? '';
}
if (Session::has_flash('success')){
    $success = Session::flash('success') ?? '';
}


?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Quên mật khẩu | Otakusic</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
  <!-- Nội dung ở đây -->



<div class="min-h-screen flex items-center justify-center bg-gray-100 px-4">
  <div class="w-full max-w-lg bg-white rounded-2xl shadow-lg p-8 space-y-6">
    <!-- Tiêu đề -->
    <div class="text-center">
      <h2 class="text-2xl font-bold text-gray-900">Cấp lại mật khẩu/Xác thực tài khoản</h2>
    </div>
    
    <?php if (!empty($error)): ?>
       <div class="flex justify-center">
          <div class="flex items-center bg-red-100 border border-red-400 text-red-800 px-4 py-3 rounded-lg shadow-md w-full my-4" role="alert">
            <span class="text-xl mr-3">⚠️</span>
            <span class="flex-1"> <?= $error; ?> </span>
            <button type="button" class="ml-4 text-red-600 hover:text-red-800 focus:outline-none" onclick="this.parentElement.remove()" aria-label="Close">
              &times;
            </button>
          </div>
        </div>
    <?php endif; ?>
    
    <?php if (!empty($success)): ?>
       <div class="flex justify-center">
          <div class="flex items-center bg-green-100 border border-green-400 text-green-800 px-4 py-3 rounded-lg shadow-md w-full my-4" role="alert">
            <span class="flex-1"> <?= $success; ?> </span>
            <button type="button" class="ml-4 text-green-600 hover:text-green-800 focus:outline-none" onclick="this.parentElement.remove()" aria-label="Close">
              &times;
            </button>
          </div>
        </div>
    <?php endif; ?>

    <!-- Form nhập mã xác thực -->
    <form action="<?php echo base_url('send-forgot'); ?>" method="POST" class="space-y-5">
      <!-- CSRF Token -->
      <input type="hidden" name="csrf_token" value="<?= $csrf_token; ?>"> 

      <div>
        <label for="activation_code" class="block mb-2 text-sm font-medium text-gray-700">Nhập email/username của bạn</label>
        <input
          type="text"
          name="email"
          id="email"
          placeholder="Nhập email/username của bạn"
          required
          class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition"
        />
      </div>

      <button
        type="submit"
        class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2.5 rounded-lg shadow transition"
      >
        Gửi yêu cầu
      </button>
    </form>
  </div>
</div>
</body>
</html>
