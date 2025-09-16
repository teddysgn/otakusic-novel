<?php

namespace System\Libraries;

if (Session::has_flash('error')){
    $error = Session::flash('error');
}

if (Session::has_flash('success')){
    $success = Session::flash('success');
}

if (Session::has_flash('errors')){
    $errors = Session::flash('error');
}
?>
<!DOCTYPE html>
<html lang="en">

<?php
Render::block('head', ['layout' => 'default', 'title' => $title]);
?>
<body class="inset-0 bg-[#1e1e1e] z-0">
     <!-- Header -->
    <?php
    Render::block('header', ['layout' => 'default']);
    ?>


    <!-- Main Content -->
    <main>
        <div class="auth-container flex flex-col-reverse md:flex-row">
            <!-- Left Side - Image -->
            <div class="auth-image bg-[linear-gradient(to_top_left,_#000000,_#8ec5fc)]">
                <div class="auth-image-content">
                    <div class="flex justify-center">
                        <img src="/public/uploads/logo/logo.png" class="w-1/2">
                    </div>
                    <h2 style="font-size: 2rem" class="font-bold mt-3">Chào mừng đến với Otakusic</h2>
                    <p>Hello mấy bà nội mê truyện tranh, mê trai 2D, mê gái anime, mê drama hơn mê người yêu cũ! Chào mừng đến với Otakusic – vũ trụ song song dành cho những con dân sống bằng niềm tin, thở bằng chap mới và khóc ròng mỗi khi truyện drop vô lý!</p>
                    <p>Tụi mình ở đây không bán muối, nhưng đảm bảo có đủ muối cho mấy màn plot twist 'quay xe' khét lẹt. Từ manga kinh điển đến manhwa sến lụa, từ hint đam mập mờ tới những cú ‘ăn hành’ ngập mặt – chỉ cần bạn có lòng, tụi mình có truyện. Đọc là cười, khóc, tức, rồi lại cười. Đúng chuẩn vòng lặp cảm xúc của dân ghiền truyện.</p>
                    <p>Vậy nên... còn chờ gì nữa? Vào đọc lẹ lẹ đi mấy bà! Otakusic chào đón bạn – nơi chỉ cần bạn chịu lướt, tụi mình lo phần xàm 😎</p>
                </div>
            </div>

            <!-- Right Side - Forms -->
            <div class="auth-forms">
                <div class="auth-tabs">
                    <div class="auth-tab active text-white" data-tab="login">Đăng nhập</div>
                    <div class="auth-tab text-white" data-tab="register">Đăng ký</div>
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
                    
                    <?php if (!empty($errors)): ?>
                        <?php foreach ($errors as $error_input): ?>
                            <div class="flex justify-center">
                              <div class="flex items-center bg-red-100 border border-red-400 text-red-800 px-4 py-3 rounded-lg shadow-md w-full my-4" role="alert">
                                <span class="flex-1"> <?= $error_input[0]; ?> </span>
                                <button type="button" class="ml-4 text-red-600 hover:text-red-800 focus:outline-none" onclick="this.parentElement.remove()" aria-label="Close">
                                  &times;
                                </button>
                              </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>

                <div class="form-container">
                    <!-- Login Form -->
                    <form class="auth-form active" id="login-form" action="<?= base_url('login'); ?>" method="POST" autocomplete="off">
                        <div class="form-group">
                            <label for="register-username">Username</label>
                            <input type="text" id="login-username" name="username" placeholder="Nhập username" value="<?= $input['username'] ?? ''; ?>">
                            <span class="error">Username phải có từ 6 - 30 ký tự</span>
                        </div>
                        <div class="form-group">
                            <div class="flex justify-between items-center">
                                <label for="login-password" class="text-sm font-medium text-gray-700">
                                  Password
                                </label>
                                <a href="/forgot-password" class="text-sm text-primary hover:underline">
                                  Xác thực/Quên mật khẩu?
                                </a>
                            </div>
                            <input type="password" id="login-password" name="password" placeholder="Nhập password">
                            <span class="error">Password phải có ít nhất 6 ký tự</span>
                        </div>
                        <input type="hidden" name="csrf_token" value="<?= $csrf_token; ?>">
                       
                        <button type="submit" class="submit-btn bg-primary hover:bg-blue-500 text-white text-center font-bold py-3 px-6 rounded-full transition flex-1">Đăng nhập</button>
                        <div class="switch-form text-white">
                            <p>Bạn chưa có tài khoản? <a class="switch-link " data-tab="register">Đăng ký ngay</a></p>
                        </div>
                    </form>

                    <!-- Register Form -->
                    <form class="auth-form" id="register-form" action="<?= base_url('register'); ?>" method="POST">
                        <div class="form-group">
                            <label for="register-username">Username</label>
                            <input type="text" id="register-username" name="username" placeholder="Nhập username" value="<?= $input['username'] ?? ''; ?>">
                            <span class="error">Username phải có từ 6 - 30 ký tự</span>
                        </div>
                        <div class="form-group">
                            <label for="register-email">Email</label>
                            <input type="email" id="register-email" name="email" placeholder="Nhập email" value="<?= $input['email'] ?? ''; ?>">
                            <span class="error">Email phải có từ 6 - 30 ký tự</span>
                        </div>
                        <div class="form-group">
                            <label>Giới tính</label>
                            <div class="grid grid-cols-3 gap-4">
                                <label><input type="radio" name="gender" value="male"> Nam</label>
                                <label><input type="radio" name="gender" value="female"> Nữ</label>
                            </div>
                            <span class="error">Vui lòng chọn giới tính</span>
                        </div>
                        <div class="form-group">
                            <label for="register-password">Password</label>
                            <input type="password" id="register-password" name="password" placeholder="Nhập password">
                            <span class="error">Password phải có ít nhất 6 ký tự</span>
                        </div>
                        <div class="form-group">
                            <label for="register-confirm">Nhập lại Password</label>
                            <input type="password" id="register-confirm" name="confirm" placeholder="Nhập lại password">
                            <span class="error">Nhập lại password không khớp</span>
                        </div>
                        <div class="form-group">
                            <label for="register-fullname">Mã giới thiệu (Nếu có)</label>
                            <input type="text" id="user_key" name="user_key" placeholder="Nhập mã giới thiệu" value="<?= $input['user_key'] ?? ''; ?>">
                        </div>
                        <input type="hidden" name="csrf_token" value="<?= $csrf_token; ?>">
                        <button type="submit" class="submit-btn bg-primary hover:bg-blue-500 text-white text-center font-bold py-3 px-6 rounded-full transition flex-1">Tạo tài khoản</button>
                        <div class="switch-form text-white">
                            <p>Bạn đã có tài khoản? <a class="switch-link" data-tab="login">Đăng nhập</a></p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>

     <!-- Footer -->
    <?php
    Render::block('footer', ['layout' => 'default']);
    ?>
    

    <script>
        // Tab switching functionality
        document.addEventListener('DOMContentLoaded', function() {
            const tabs = document.querySelectorAll('.auth-tab');
            const forms = document.querySelectorAll('.auth-form');
            const switchLinks = document.querySelectorAll('.switch-link');
            
            function switchTab(tabId) {
                // Remove active class from all tabs and forms
                tabs.forEach(tab => tab.classList.remove('active'));
                forms.forEach(form => form.classList.remove('active'));
                
                // Add active class to selected tab and form
                document.querySelector(`.auth-tab[data-tab="${tabId}"]`).classList.add('active');
                document.getElementById(`${tabId}-form`).classList.add('active');
            }
            
            function isValidVietnamesePhone(phone) {
                phone = phone.replace(/[\s\.\-]/g, '');
                const regex = /^(0|\+84)(3[2-9]|5[6|8|9]|7[0|6-9]|8[1-9]|9[0-9])[0-9]{7}$/;
                return regex.test(phone);
            }

            
            // Tab click event
            tabs.forEach(tab => {
                tab.addEventListener('click', function() {
                    const tabId = this.getAttribute('data-tab');
                    switchTab(tabId);
                });
            });
            
            // Switch link click event
            switchLinks.forEach(link => {
                link.addEventListener('click', function() {
                    const tabId = this.getAttribute('data-tab');
                    switchTab(tabId);
                });
            });
            
            // Form validation
            const loginForm = document.getElementById('login-form');
            const registerForm = document.getElementById('register-form');
            
            loginForm.addEventListener('submit', function(e) {
                e.preventDefault();
                let isValid = true;
                
                // Validate username
                const username = document.getElementById('login-username');
                if (username.value.length < 6 || username.value.length > 30) {
                    username.parentElement.classList.add('error');
                    isValid = false;
                } else {
                    username.parentElement.classList.remove('error');
                }
                
                // Validate password
                const password = document.getElementById('login-password');
                if (password.value.length < 6 || password.value.length > 20) {
                    password.parentElement.classList.add('error');
                    isValid = false;
                } else {
                    password.parentElement.classList.remove('error');
                }
                
                if (isValid) {
                    loginForm.submit();
                }
            });
            
            registerForm.addEventListener('submit', function(e) {
                e.preventDefault();
                let isValid = true;
                
                // Validate username
                const username = document.getElementById('register-username');
                if (username.value.length < 6 || username.value.length > 30) {
                    username.parentElement.classList.add('error');
                    isValid = false;
                } else {
                    username.parentElement.classList.remove('error');
                }
                
                // Validate email
                const email = document.getElementById('register-email');
                if (email.value.length < 6 || email.value.length > 30) {
                    email.parentElement.classList.add('error');
                    isValid = false;
                } else {
                    email.parentElement.classList.remove('error');
                }
                
                // Validate password
                const password = document.getElementById('register-password');
                if (password.value.length < 6 || password.value.length > 20) {
                    password.parentElement.classList.add('error');
                    isValid = false;
                } else {
                    password.parentElement.classList.remove('error');
                }
                
                // Validate confirm password
                const confirm = document.getElementById('register-confirm');
                if (confirm.value !== password.value) {
                    confirm.parentElement.classList.add('error');
                    isValid = false;
                } else {
                    confirm.parentElement.classList.remove('error');
                }
                
                // ✅ Validate gender radio (phải chọn 1)
                const genderRadios = document.querySelectorAll('input[name="gender"]');
                const genderGroup = document.querySelector('input[name="gender"]').parentElement.parentElement;
                
                const selectedGender = document.querySelector('input[name="gender"]:checked');
                if (!selectedGender) {
                    genderGroup.parentElement.classList.add('error');
                    isValid = false;
                } else {
                    genderGroup.classList.remove('error');
                }


                
                if (isValid) {
                    registerForm.submit();
                }
            });
        });
    </script>
</body>
</html>
