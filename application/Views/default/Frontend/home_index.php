<?php
    namespace System\Libraries;
    ?>
<!DOCTYPE html>
<html lang="en">
    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <?php
        Render::block('head', [
                'layout' => 'default', 
                'title' => $title,
                'schema' => [
                    'description'   => 'Web truyện chữ top 1 Việt Nam: tải siêu nhanh – không quảng cáo – không tính phí! Otakusic: nơi Otaku đọc, sáng tạo & kiếm tiền từ đam mê!',
                    'image'         => '/public/uploads/logo/logo.png',
                    'url'           => base_url(),
                    'type'          => 'website'
                ]
            ]);
        ?>
    <body class="chapter-dropdown inset-0 bg-[#1e1e1e] z-0">
        <div class="overlay"></div>
        <!-- Header -->
        <?php
            Render::block('header', ['layout' => 'default']);
        ?>
        <div class="w-full px-4 pt-4">
            <button id="openSharePopup" class="bg-primary text-white hover:bg-blue-500 transition p-4 rounded-lg flex items-center justify-center" title="Đăng bài">
            Up trạng thái <i class="fa-solid fa-comment-dots ml-2"></i>
            </button>
        </div>
        <div class="swiper myNotesSwiper w-full px-4 pb-4">
            <div class="swiper-wrapper mb-4" id="swiper-note">
                <!-- Slides sẽ được load qua AJAX -->
            </div>
        </div>
        <div class="swiper-pagination mt-2"></div>
        <script>
            document.addEventListener("DOMContentLoaded", function () {
                fetch('/api/users/getId')
                    .then(response => response.json())
                    .then(data => {
                        if (!data.id) {
                            document.getElementById('openSharePopup').style.display = 'none';
                        }
                    })
                    .catch(error => {
                        console.error("Lỗi khi gọi API:", error);
                        document.getElementById('openSharePopup').style.display = 'none';
                    });
            });
            
        </script>
        <style>
            .line-clamp-3 {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
            }
        </style>
        <script>
            let swiperNote; // global swiper
            let currentUserId = null;
            let currentUserData = null;
            
            fetch('/api/users/getId') // URL tùy router của Teddy
                .then(res => res.json())
                .then(data => {
                    currentUserId = data.id;
                    currentUserData = data.user;
                })
                .catch(err => {
                    console.error('Lỗi lấy user ID:', err);
                });
            
            
            function escapeHtml(text) {
                return $('<div>').text(text).html();
            }
            
            function parseLocalDate(mysqlDateStr) {
                var t = mysqlDateStr.split(/[- :]/);
                return new Date(t[0], t[1] - 1, t[2], t[3], t[4], t[5]);
            }
            
            function timeAgo(mysqlDateStr) {
                var createdTime = parseLocalDate(mysqlDateStr);
                var now = new Date();
                var diff = Math.floor((now - createdTime) / 1000); // seconds
            
                if (diff < 60) return "Vừa xong";
                var minutes = Math.floor(diff / 60);
                if (minutes < 60) return `${minutes} phút trước`;
                var hours = Math.floor(diff / 3600);
                if (hours < 24) return `${hours} giờ trước`;
                var days = Math.floor(diff / 86400);
                return `${days} ngày trước`;
            }
            
            function attachLikeNoteEvents() {
                $('.like-note').off('click').on('click', function () {
                    const $btn = $(this);
                    const noteId = $btn.data('id');
                    const isLiked = $btn.data('liked');
            
                    $.ajax({
                        url: '/api/users/toggleLike/' + noteId,
                        method: 'POST',
                        success: function (res) {
                            if (res.status === 'success') {
                                const newLiked = res.liked; // true hoặc false
                                const likeCount = res.likeCount; // tổng số like mới
            
                                $btn.data('liked', newLiked ? 1 : 0);
                                $btn.find('i').removeClass('fa-solid fa-regular').addClass(newLiked ? 'fa-solid' : 'fa-regular');
                                $btn.find('.like-count').text(likeCount);
                            } else {
                                showToast(res.message || "Không thể cập nhật trạng thái like", "error");
                            }
                        },
                        error: function () {
                            showToast("Lỗi kết nối server.", "error");
                        }
                    });
                });
            }
            
            
            // Load note
            function loadNotes() {
                $.ajax({
                    url: '/api/users/listNotes',
                    method: 'GET',
                    success: function(res) {
                        if (res.status === 'success' && res.data.length > 0) {
                            let slidesHtml = '';
                            res.data.forEach(note => {
                                let timeStr = timeAgo(note.created_at);
            
                               slidesHtml += `
                                  <div class="swiper-slide flex flex-col w-40 h-80 note-container relative">
                                    <div class="flex flex-col items-center mt-auto ">
                                
                                      <!-- Ghi chú -->
                                      <div class="note-box relative max-w-[150px] mb-1">
                                        <div class="bg-white border border-black rounded-2xl px-4 py-2 text-center shadow text-dark note-content-container transition-all duration-300">
                                          <div class="note-content line-clamp-3">
                                            ${escapeHtml(note.note)}
                                          </div>
                                          <button class="see-more-btn text-xs text-primary mt-1 hidden">Xem thêm</button>
                                        </div>
                                        <!-- Xoá nếu là chủ note -->
                                          ${note.user_id == currentUserId ? `
                                            <div class="delete-note absolute -right-6 -top-2 transform -translate-x-1/2 w-6 h-6 p-2 bg-red-500 flex items-center justify-center rounded-full shadow-lg cursor-pointer" data-id="${note.id}">
                                              <i class="fa-solid fa-xmark text-sm"></i>
                                            </div>
                                          ` : ''}
                                          ${note.pin == 1 ? `
                                            <div class="absolute left-2 -top-4 transform -translate-x-1/2 w-10 h-10 p-2 flex items-center justify-center rounded-full">
                                              <i class="fa-solid fa-thumbtack text-primary -rotate-45"></i>
                                            </div>
                                          ` : ''}
                                      </div>
                                
                                      <!-- Avatar + Frame -->
                                      <div class="relative w-20 h-20 mb-1 flex items-center justify-center">
                                        ${note.frame ? `
                                          <!-- Khung ở trên (z-20) -->
                                          <img src="/public/uploads/frame/${escapeHtml(note.frame)}"
                                               alt="frame"
                                               class="absolute inset-0 w-full h-full object-contain z-20 pointer-events-none" />
                                        ` : ''}
                                
                                        <!-- Avatar ở dưới (z-10) -->
                                        <img src="/public/uploads/user/${escapeHtml(note.avatar)}"
                                             alt="${escapeHtml(note.fullname)}"
                                             class="w-14 h-14 ${note.shape === 'circle' ? 'rounded-full' : ''} object-cover z-10" />
                                      </div>
                                
                                      <!-- Tên + Thời gian -->
                                      <span class="font-semibold text-white line-clamp-1">${escapeHtml(note.fullname)}</span>
                                      <span class="text-xs text-gray-200">${timeStr}</span>
                                
                                      <!-- Like -->
                                      <div class="like-note mt-1 flex items-center justify-center gap-1 cursor-pointer text-red-500" data-id="${note.id}" data-liked="${note.liked ? 1 : 0}">
                                        <i class="fa-heart ${note.liked ? 'fa-solid' : 'fa-regular'}"></i>
                                        <span class="like-count text-sm ${note.liked ? 'text-red-500' : 'text-white'}">${note.like}</span>
                                      </div>
                                        
                                      
                                    </div>
                                    
                                
                                  </div>`;
            
                            });
            
                            $('#swiper-note').html(slidesHtml);
            
                            if (swiperNote) swiperNote.destroy(true, true);
                            swiperNote = new Swiper('.myNotesSwiper', {
                                slidesPerView: 2.2,
                                spaceBetween: 10,
                                breakpoints: {
                                    768: { slidesPerView: 4 },
                                    1024: { slidesPerView: 8 }
                                }
                            });
            
                            // Gắn lại sự kiện xóa
                            attachDeleteNoteEvents();
            
                            // Kiểm tra xem có cần hiển thị "Xem thêm"
                            setTimeout(() => {
                                $('.note-content').each(function () {
                                    const $note = $(this);
                                    const originalHeight = this.scrollHeight;
                                    const lineHeight = parseFloat($note.css('line-height')) || 20;
                                    const maxHeight = lineHeight * 3;
            
                                    if (originalHeight > maxHeight) {
                                        $note.siblings('.see-more-btn').removeClass('hidden');
                                    }
                                });
            
                                $('.see-more-btn').off('click').on('click', function () {
                                    const $btn = $(this);
                                    const $content = $btn.siblings('.note-content');
            
                                    if ($content.hasClass('line-clamp-3')) {
                                        $content.removeClass('line-clamp-3');
                                        $btn.text('Thu gọn');
                                    } else {
                                        $content.addClass('line-clamp-3');
                                        $btn.text('Xem thêm');
                                    }
                                });
                            }, 0);
                            
                            attachLikeNoteEvents();
                        }
                    },
                });
            }
            
            function attachDeleteNoteEvents() {
                let selectedId = null;
            
                $('.delete-note').on('click', function () {
                    selectedId = $(this).data('id');
                    $('#delete-note-modal').removeClass('hidden');
                });
            
                $('#close-delete-note-modal').on('click', function () {
                    $('#delete-note-modal').addClass('hidden');
                    selectedId = null;
                });
            
                $('#submit-delete-note-modal').on('click', function () {
                    if (!selectedId) return;
            
                    $.ajax({
                        url: '/api/users/deleteNote/' + selectedId,
                        type: 'GET',
                        dataType: 'json',
                        success: function (res) {
                            if (res.status == 'success') {
                                $('#delete-note-modal').addClass('hidden');
                                $('.delete-note[data-id="' + selectedId + '"]').closest('.note-container').remove();
                                selectedId = null;
                                showToast(res.message || "Xóa trạng thái thành công!", "success");
                            } else {
                                showToast(res.message || "Có lỗi xảy ra!", "error");
                            }
                        },
                        error: function () {
                            showToast("Lỗi kết nối server.", "error");
                        }
                    });
                });
            }
            
            $(document).ready(function () {
                loadNotes();
            });
        </script>
        <!-- Hero Slider -->
        <?php
            Render::block(
                'hero',
                [
                    'layout' => 'default',
                    'fields' => 'id, name, slug, thumb_url, latest_chapter, view_count, view_fake, updated_at, status, created_role, slug_categories, categories, content, finish',
                    'where' => "status = ? AND (latest_chapter > ? OR latest_chapter != NULL)",
                    'params' => ['active', 0],
                    'orderby' => 'view_fake DESC',
                    'limit' => 4,
                    'title' => 'Top 30 thịnh hành',
                    'show_pagination' => false,
                    'show_list' => false,
                ]
            );
            ?>
        <div id="popupOverlay" class="fixed inset-0 bg-black bg-opacity-60 flex items-center justify-center z-50 hidden z-[1000]">
            <!-- Nội dung popup sẽ được JS thêm vào -->
        </div>
        
        <div id="auth-popup" class="fixed inset-0 bg-black/50 flex items-center justify-center hidden z-[999]">
            <div class="bg-[#1e1e1e] rounded-lg w-full max-w-[90%] lg:max-w-lg p-6 relative">
                <button onclick="document.getElementById('auth-popup').classList.add('hidden')" class="absolute top-2 text-lg right-2 text-gray-500 hover:text-gray-800">&times;</button>
                
                <div class="flex mb-4">
                    <button id="tab-login"
                        class="flex-1 p-2 border-b-2 border-primary text-primary font-semibold transition-colors hover:text-primary hover:border-primary">
                        Đăng nhập
                    </button>
                    <button id="tab-register"
                        class="flex-1 p-2 border-b-2 border-transparent text-white hover:border-primary hover:text-primary transition-colors">
                        Đăng ký
                    </button>
                </div>
                
                <div id="content-login">
                    <form class"auth-popup" id="login-form" action="/api/auth/login" method="POST" autocomplete="off">
                        <div class="form-group mb-3">
                            <label for="register-username" class="text-white">Username</label>
                            <input type="text" id="login-username" name="username" placeholder="Nhập username" value="">
                            <span class="error">Username phải có từ 6 - 30 ký tự</span>
                        </div>
                        <div class="form-group mb-3">
                            <label for="login-password" class="text-white">Password</label>
                            <input type="password" id="login-password" name="password" placeholder="Nhập password">
                            <span class="error">Password phải có ít nhất 6 ký tự</span>
                        </div>
                       
                        <button type="submit" class="submit-btn bg-primary hover:bg-blue-500 text-white text-center font-bold py-3 px-6 rounded-full transition flex-1">Đăng nhập</button>
                        
                    </form>
                </div>
                
                <div id="content-register" class="hidden">
                    <form class"auth-popup" id="register-form" action="/api/auth/register" method="POST">
                        <div class="form-group mb-3">
                            <label for="register-username" class="text-white">Username</label>
                            <input type="text" id="register-username" name="username" placeholder="Nhập username" value="">
                            <span class="error">Username phải có từ 6 - 30 ký tự</span>
                        </div>
                        <div class="form-group mb-3">
                            <label for="register-email">Email</label>
                            <input type="email" id="register-email" name="email" placeholder="Nhập email" value="">
                            <span class="error">Email phải có từ 6 - 30 ký tự</span>
                        </div>
                        <div class="form-group mb-3">
                            <label>Giới tính</label>
                            <div class="grid grid-cols-3 gap-4">
                                <label class="text-white"><input type="radio" name="gender" value="male"> Nam</label>
                                <label class="text-white"><input type="radio" name="gender" value="female"> Nữ</label>
                            </div>
                            <span class="error">Vui lòng chọn giới tính</span>
                        </div>
                        <div class="form-group mb-3">
                            <label for="register-password">Password</label>
                            <input type="password" id="register-password" name="password" placeholder="Nhập password">
                            <span class="error">Password phải có ít nhất 6 ký tự</span>
                        </div>
                        <div class="form-group mb-3">
                            <label for="register-confirm" class="text-white">Nhập lại Password</label>
                            <input type="password" id="register-confirm" name="confirm" placeholder="Nhập lại password">
                            <span class="error">Nhập lại password không khớp</span>
                        </div>
                        <div class="form-group mb-3">
                            <label for="register-fullname" class="text-white">Mã giới thiệu (Nếu có)</label>
                            <input type="text" id="user_key" name="user_key" placeholder="Nhập mã giới thiệu" value="">
                            <span class="error"></span>
                        </div>
                        <button type="submit" class="submit-btn bg-primary hover:bg-blue-500 text-white text-center font-bold py-3 px-6 rounded-full transition flex-1">Tạo tài khoản</button>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Popup ẩn sẵn -->
        <div id="activationPopup" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-10">
            <div class="bg-[#1e1e1e] rounded-xl shadow-lg w-96 p-6">
                <h2 class="text-xl font-bold mb-4 text-primary">Kích hoạt tài khoản</h2>
                <p class="mb-3 text-gray-300">Nhập mã xác thực được gửi về email của bạn</p>
            
                <input type="text" id="activationCode" class="border rounded w-full p-2 mb-3 text-white bg-dark" placeholder="Mã xác thực">
        
                <div class="flex justify-between">
                    <button id="sendActivation" class="bg-primary text-white px-4 py-2 rounded">Xác thực</button>
                    <button id="resendActivation" class="bg-gray-200 px-4 py-2 rounded text-dark">Gửi lại mã</button>
                </div>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="mx-auto px-4 py-8">
            <div class="flex flex-col xl:flex-row gap-8 main-content">
                <!-- Left Side (70%) - Genre Sections -->
                <div class="w-full order-2 md:order-1">
                    <?php
                        Render::block(
                            'rank',
                            [
                                'layout' => 'default',
                                'fields' => 'id, name, slug, thumb_url, latest_chapter, view_count, view_fake, updated_at, status, created_role, slug_categories, categories',
                                'where' => "status = ? AND (latest_chapter > ? OR latest_chapter != NULL)",
                                'params' => ['active', 0],
                                'orderby' => 'view_fake DESC',
                                'limit' => 30,
                                'title' => 'Top 30 thịnh hành',
                                'show_pagination' => false,
                                'show_list' => false,
                            ]
                        );
                        ?>
                    <?php
                        Render::block(
                            'rank',
                            [
                                'layout' => 'layout_1',
                                'fields' => 'id, name, slug, thumb_url, latest_chapter, view_count, view_fake, updated_at, status, created_role, slug_categories, categories, featured',
                                'where' => "status = ? AND (latest_chapter > ? OR latest_chapter != NULL)",
                                'params' => ['active', 0],
                                'orderby' => 'updated_at DESC',
                                'limit' => 30,
                                'title' => 'Top truyện mới',
                                'show_pagination' => false,
                                'show_list' => false,
                            ]
                        );
                        ?>
                    <section class="mb-12">
                        <?php
                            Render::block(
                                'list',
                                [
                                    'layout' => 'list-grid',
                                    'fields' => 'id, name, slug, thumb_url, latest_chapter, view_count, view_fake, updated_at, status, created_role, type',
                                    'where' => "status = ? AND (latest_chapter > ? OR latest_chapter != NULL)",
                                    'params' => ['active', 0],
                                    'orderby' => 'updated_at DESC',
                                    'limit' => 32,
                                    'title' => 'Cập nhật gần đây',
                                    'show_read_more' => true,
                                    'link' => base_url('tim-kiem') . '?q=&sort=updated',
                                    'show_pagination' => false,
                                    'show_list' => false,
                                ]
                            );
                            ?>
                    </section>
                    <?php
                        $categoryLists = [
                            'comedy' => 'Hài hước',
                            'co-dai' => 'Cổ đại',
                            'action' => 'Hành động',
                            'horror' => 'Kinh dị'
                        ];
                        
                        foreach ($categoryLists as $key => $slider) {
                            $swiperkey = str_replace("-", "", $key);
                            Render::block(
                                'rank',
                                [
                                    'layout' => 'layout_2',
                                    'fields' => 'id, name, slug, thumb_url, latest_chapter, view_count, view_fake, updated_at, status, created_role, slug_categories, categories, featured',
                                    'where' => "slug_categories LIKE ? AND status = ? AND (latest_chapter > ? OR latest_chapter != NULL)",
                                    'params' => ['%' . $key . '%', 'active', 0],
                                    'key'   => $swiperkey,
                                    'orderby' => 'view_fake DESC',
                                    'limit' => 20,
                                    'title' => $slider,
                                    'link' => cat_url($key),
                        
                                ]
                            );
                        }
                        ?>
                </div>
            </div>
            <!-- Recently Updated Manga (Full Width) -->
            <section class="mb-12">
                <div class="grid grid-cols-12 gap-4 p-6">
                    <!-- Cột hình ảnh: chiếm 5/12 -->
                    <div class="col-span-12 md:col-span-4">
                        <img src="/public/uploads/home/otakufund.png" alt="Otakusic Otakufund" class="w-full h-auto rounded-xl">
                    </div>
                    <!-- Cột văn bản: chiếm 7/12 -->
                    <div class="col-span-12 md:col-span-8 flex flex-col justify-center">
                        <h2 class="text-3xl font-bold mb-4 text-primary">Otakufund</h2>
                        <p class="text-gray-200 mb-4">
                            Là chương trình đặc biệt dành cho các độc giả trung thành – nơi bạn không chỉ đọc truyện mà còn có thể kiếm thu nhập từ chính niềm đam mê của mình.
                        </p>
                        <a href="<?= base_url('otakufund'); ?>" class="border-4 border-primary bg-primary text-white w-fit px-6 py-2 rounded-lg hover:bg-transparent hover:text-primary transition">
                        Xem thêm <i class="fa-solid fa-circle-right ml-2"></i>
                        </a>
                    </div>
                    <!-- Text: trên mobile sẽ ở sau, desktop ở trước -->
                    <div class="col-span-12 md:col-span-8 order-2 md:order-1 flex flex-col justify-center">
                        <h2 class="text-3xl font-bold mb-4 text-primary">Hội viên Otaku</h2>
                        <p class="text-gray-200 mb-4">
                            Bạn đã mệt mỏi vì chờ từng chap mới mỗi tuần? <br>
                            Bạn muốn đọc sớm, đọc trước, đọc không quảng cáo?<br>
                            Hội viên của chúng tôi được quyền truy cập trước các chap mới, đọc truyện độc quyền, và nhận ưu đãi đặc biệt mỗi tháng.
                        </p>
                        <a href="<?= base_url('register'); ?>" class="border-4 border-primary bg-primary text-white w-fit px-6 py-2 rounded-lg hover:bg-transparent hover:text-primary transition">
                        Đăng ký ngay <i class="fa-solid fa-circle-user ml-2"></i>
                        </a>
                    </div>
                    <!-- Hình ảnh: trên mobile sẽ ở trước, desktop ở sau -->
                    <div class="col-span-12 md:col-span-4 order-1 md:order-2">
                        <img src="/public/uploads/home/member.png" alt="Otakusic Member" class="w-full h-auto rounded-xl">
                    </div>
                </div>
            </section>
        </div>
        
        <!-- Toast thông báo -->
        <div id="success-toast" style="z-index: 1000;" class="fixed top-4 right-4 bg-green-900 text-green-100 px-6 py-3 rounded-md shadow-lg flex items-center space-x-2 transform translate-y-20 opacity-0 pointer-events-none transition-all duration-500">
            <i id="toast-icon" class="fas fa-check-circle text-green-300"></i>
            <span id="toast-message">Chapter saved successfully!</span>
            <button class="ml-4 hover:text-white focus:outline-none" id="close-toast">
            <i id="toast-close-icon" class="fas fa-times text-green-300"></i>
            </button>
        </div>
        
        <!--Share Popup -->
        <div id="sharePopup" class="fixed inset-0 bg-gray-400 bg-opacity-50 flex items-center justify-center hidden z-50">
            <div class="bg-white text-dark rounded-2xl shadow-lg p-6 w-[80%] md:w-[60%] lg:w-[50%] relative border border-primary">
                <h2 class="text-center text-lg font-semibold mb-4">Đăng trạng thái mới</h2>
                <div class="flex flex-col items-center">
                    <!-- Speech bubble -->
                    <div class="bg-gray-400 rounded-2xl px-4 py-2 mb-2 relative max-w-[80%]">
                        <input id="noteContent" type="text" maxlength="50"
                            class="bg-transparent outline-none w-full text-center placeholder-gray-100 text-white"
                            placeholder="Bạn đang nghĩ gì..." name="note">
                        <!-- small triangle -->
                        <div class="absolute left-1/2 -bottom-2 transform -translate-x-1/2 w-0 h-0 border-l-8 border-r-8 border-t-8 border-l-transparent border-r-transparent border-t-gray-400"></div>
                    </div>
                    <!-- Avatar -->
                    <img id="img-popup" src="" alt="Avatar" class="w-32 h-32 rounded-full mb-1">
                    <!-- Character count -->
                    <div id="charCount" class="text-sm text-dark">0/50</div>
                </div>
                <!-- Note about 24h -->
                <p class="text-sm text-dark mt-4 text-center">Nội dung sẽ tự động xóa sau 24h.</p>
                <!-- Buttons -->
                <div class="flex justify-between mt-6">
                    <button id="closeSharePopup" class="px-4 py-2 rounded-md bg-red-600 hover:bg-red-500 text-white">Cancel</button>
                    <button id="shareNoteBtn" class="px-4 py-2 rounded-md bg-primary hover:bg-blue-500 text-white">Share</button>
                </div>
            </div>
        </div>
        
        <!-- Delete Confirmation Note Modal -->
        <div class="fixed inset-0 z-50 overflow-y-auto hidden" id="delete-note-modal">
            <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 transition-opacity" aria-hidden="true">
                    <div class="absolute inset-0 bg-gray-900 opacity-75"></div>
                </div>
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                <div class="inline-block align-bottom bg-dark rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                                <i class="fas fa-exclamation-triangle text-red-600"></i>
                            </div>
                            <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                                <h3 class="text-lg leading-6 font-medium text-dark" id="note-modal-title">
                                    Xóa trạng thái
                                </h3>
                                <div class="mt-2">
                                    <p class="text-sm text-dark">
                                        Bạn có chắc chắn muốn xóa trạng thái này không?
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                        <button type="button" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:ml-3 sm:w-auto sm:text-sm" id="submit-delete-note-modal">
                        Xóa
                        </button>
                        <button type="button" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-700 shadow-sm px-4 py-2 bg-white border text-base font-medium text-dark hover:bg-blue-500-light focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm" id="close-delete-note-modal">
                        Hủy
                        </button>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Footer -->
        <?php
            Render::block('footer', ['layout' => 'default']);
        ?>
    </body>
    
    <!--Hiển thị thông báo-->
    <script>
        //thông báo toast
        function showToast(message, type = 'success') {
            const existingToasts = document.querySelectorAll('.toast-notification');
            const toastCount = existingToasts.length;
        
            const topOffset = 16 + (toastCount * 56);
        
            const toast = document.createElement('div');
            toast.className = `toast-notification fixed right-4 bg-green-900 text-green-100 px-6 py-3 rounded-md shadow-lg flex items-center space-x-2 opacity-0 transition-opacity duration-500`;
            toast.style.top = `${topOffset}px`;
            toast.style.zIndex = 1000;
        
            const icon = document.createElement('i');
            icon.classList.add('fas');
        
            const closeIcon = document.createElement('i');
            closeIcon.classList.add('fas', 'fa-times');
        
            // Xử lý theo type
            if (type === 'error') {
                toast.classList.remove('bg-green-900', 'text-green-100');
                toast.classList.add('bg-red-900', 'text-red-100');
                icon.classList.add('fa-times-circle', 'text-red-300');
                closeIcon.classList.add('text-red-300');
            } else if (type === 'info') {
                toast.classList.remove('bg-green-900', 'text-green-100');
                toast.classList.add('bg-blue-500', 'text-blue-100');
                icon.classList.add('fa-info-circle', 'text-blue-300');
                closeIcon.classList.add('text-blue-300');
            } else {
                icon.classList.add('fa-check-circle', 'text-green-300');
                closeIcon.classList.add('text-green-300');
            }
        
            const messageSpan = document.createElement('span');
            messageSpan.innerHTML = message;
        
            const closeBtn = document.createElement('button');
            closeBtn.className = 'ml-4 hover:text-white focus:outline-none';
            closeBtn.appendChild(closeIcon);
            closeBtn.addEventListener('click', () => removeToast(toast));
        
            toast.appendChild(icon);
            toast.appendChild(messageSpan);
            toast.appendChild(closeBtn);
        
            document.body.appendChild(toast);
        
            setTimeout(() => {
                toast.classList.remove('opacity-0');
                toast.classList.add('opacity-100');
            }, 10);
        
            setTimeout(() => removeToast(toast), 5000);
        }
        
        function removeToast(toast) {
            toast.classList.remove('opacity-100');
            toast.classList.add('opacity-0');
            setTimeout(() => toast.remove(), 500);
        }
    </script>
    
    <!--Xử lý hiển thị banner truyện/auth/after register-->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
          fetch('/api/users/getId')
            .then(res => res.json())
            .then(data => {
              const isLoggedIn = data.id && data.user;
        
              if (isLoggedIn) {
                const user = data.user;
                const lastOnline = user.last_online;
                const isRewarded = parseInt(user.is_reward) === 1;
        
                // Hiển thị popup banner truyện
                fetch('<?= base_url('api/novel/banner'); ?>')
                  .then(response => response.json())
                  .then(data => {
                    showPopupBanner(data);
                  })
                  .catch(error => console.error('Lỗi khi tải banner:', error));
        
                // Kiểm tra nếu đủ điều kiện nhận thưởng
                const targetDate = new Date('2025-08-02');
                const last = new Date(lastOnline);
                
                // So sánh bằng ngày (không tính giờ phút)
                if (lastOnline && last.toISOString().slice(0, 10) === targetDate.toISOString().slice(0, 10) && !isRewarded) {
                  fetch('/api/users/rewardUpdateBonus', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ user_id: user.id })
                  })
                  .then(res => res.json())
                  .then(res => {
                    if (res.success) {
                      showUpdateSuccessPopup();
                    }
                  })
                  .catch(err => console.error('Lỗi khi thưởng xu:', err));
                }
              } else {
                showGuestBanner(); // Hiển thị banner mời đăng ký
              }
            })
            .catch(error => console.error('Lỗi khi kiểm tra login:', error));
        });
        
        // Popup banner truyện
        function showPopupBanner(data) {
          const popupOverlay = document.getElementById('popupOverlay');
          popupOverlay.innerHTML = `
            <div id="popupBanner" class="p-5 rounded-xl aspect-[2/3] w-[80%] lg:w-1/3 cursor-pointer transition-transform duration-300 flex items-center justify-center relative">
              <a href="/chi-tiet/${data.slug}" class="relative w-full">
                <button id="closePopup" class="absolute -top-8 -right-8 text-white bg-primary bg-opacity-50 hover:bg-opacity-80 rounded-full w-8 h-8 flex items-center justify-center text-lg z-10">
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>
                <img src="/public/uploads/manga/${data.slug}/${data.thumb_url}" alt="${data.name}" class="w-full rounded-lg">
              </a>
            </div>
          `;
          popupOverlay.classList.remove('hidden');
        
          popupOverlay.addEventListener('click', function(e) {
            if (e.target === this) {
              popupOverlay.style.display = 'none';
            }
          });
        
          document.getElementById('closePopup').addEventListener('click', function(e) {
            e.stopPropagation();
            e.preventDefault();
            popupOverlay.style.display = 'none';
          });
        }
        
        // Banner mời đăng ký
        function showGuestBanner() {
          const overlay = document.createElement('div');
          overlay.id = 'guestBannerOverlay';
          overlay.className = 'fixed inset-0 bg-black/50 z-[1000] flex items-center justify-center';
        
          const guestBanner = document.createElement('div');
          guestBanner.className = 'bg-white rounded-xl shadow-lg p-6 max-w-lg w-full z-[1001] relative';
        
          guestBanner.innerHTML = `
            <img src="/public/uploads/home/register.jpg" alt="Banner" class="w-full rounded-lg mb-4">
            <div class="text-center">
              <p class="text-lg font-semibold text-primary">Tham gia cộng đồng Otakusic ngay!</p>
              <p class="text-sm text-gray-600 mt-2">Đăng ký tài khoản để lưu lịch sử đọc, nhận thông báo chương mới và các phần quà chất lượng khác.</p>
            </div>
            <div class="flex justify-center mt-4 gap-4">
              <button id="guestSignupBtn" class="bg-primary text-white px-4 py-2 rounded-lg text-sm hover:bg-blue-500">Đăng ký</button>
              <button id="guestCloseBtn" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm hover:bg-gray-300">Để sau</button>
            </div>
          `;
        
          overlay.appendChild(guestBanner);
          document.body.appendChild(overlay);
        
          document.getElementById('guestSignupBtn').addEventListener('click', function () {
            const authPopup = document.getElementById('auth-popup');
            if (authPopup) authPopup.classList.remove('hidden');
            overlay.remove();
          });
        
          document.getElementById('guestCloseBtn').addEventListener('click', function () {
            overlay.remove();
          });
        }
        
        function showWelcomeBanner() { // Tạo overlay nền mờ 
            const overlay = document.createElement('div'); 
            overlay.id = 'welcomeBannerOverlay'; 
            overlay.className = 'fixed inset-0 bg-black/50 z-[1000] flex items-center justify-center'; 
            
            // Tạo banner popup 
            const banner = document.createElement('div'); 
            banner.className = 'bg-white rounded-xl shadow-xl overflow-hidden max-w-md w-full animate-fade-in z-[1001] relative'; 
            banner.innerHTML = `<img src="/public/uploads/home/welcome.jpg" alt="Chào mừng" class="w-full h-auto object-cover"> 
                                <div class="px-6 py-5 text-center"> 
                                    <p class="text-lg font-semibold text-primary mb-2">Chúc mừng bạn đã thành 1 phần của Otakusic!</p> 
                                    <div class="flex justify-center gap-3 mt-4"> 
                                        <button id="welcomeLoginBtn" class="bg-primary text-white px-4 py-2 rounded-md text-sm hover:bg-blue-500 transition">Đăng nhập</button> 
                                        <button id="welcomeCloseBtn" class="bg-gray-300 text-gray-800 px-4 py-2 rounded-md text-sm hover:bg-gray-400 transition">Đóng</button> 
                                    </div> 
                                </div>`; 
            overlay.appendChild(banner); document.body.appendChild(overlay); 
        
            // Đăng nhập: mở popup auth 
            document.getElementById('welcomeLoginBtn').addEventListener('click', () => { 
                const authPopup = document.getElementById('auth-popup'); 
                if (authPopup) authPopup.classList.remove('hidden'); 
                const tabLoginAfter = document.getElementById('tab-login'); 
                const tabRegisterAfter = document.getElementById('tab-register'); 
                const contentLoginAfter = document.getElementById('content-login'); 
                const contentRegisterAfter = document.getElementById('content-register'); 
                activateTab(tabLoginAfter, contentLoginAfter, tabRegisterAfter, contentRegisterAfter); overlay.remove(); }); 
            // Đóng popup 
            document.getElementById('welcomeCloseBtn').addEventListener('click', () => { overlay.remove(); }); 
            
            // Tự động ẩn sau 5 giây nếu không bấm 
            // setTimeout(() => { if (document.body.contains(overlay)) overlay.remove(); }, 5000); 
        }
        
        // Popup thông báo cập nhật + tặng xu
        function showUpdateSuccessPopup() {
          const overlay = document.createElement('div');
          overlay.className = 'fixed inset-0 bg-black/50 z-[1000] flex items-center justify-center';
        
          const popup = document.createElement('div');
          popup.className = 'bg-white rounded-xl shadow-xl max-w-md w-full p-6 relative text-center animate-fade-in';
        
          popup.innerHTML = `
            <h2 class="text-xl font-bold text-primary mb-3">Hệ thống đã cập nhật thành công!</h2>
            <p class="text-gray-700 mb-4">Cảm ơn bạn đã đồng hành cùng Otakusic.<br>Bạn được nhận <span class="text-primary font-semibold">250 xu bạc</span></p>
            <button id="updateCloseBtn" class="bg-primary text-white px-4 py-2 rounded hover:bg-blue-500 transition">Đóng</button>
          `;
        
          overlay.appendChild(popup);
          document.body.appendChild(overlay);
        
          document.getElementById('updateCloseBtn').addEventListener('click', () => {
            overlay.remove();
          });
        }
    </script>
    
    <!--Chuyển đổi tab Login/Register -->
    <script>
        const tabLogin = document.getElementById('tab-login');
        const tabRegister = document.getElementById('tab-register');
        const contentLogin = document.getElementById('content-login');
        const contentRegister = document.getElementById('content-register');
    
        function activateTab(tab, content, otherTab, otherContent) {
            content.classList.remove('hidden');
            otherContent.classList.add('hidden');
            
            tab.classList.add('border-primary', 'text-primary');
            tab.classList.remove('border-transparent', 'text-white');
    
            otherTab.classList.remove('border-primary', 'text-primary');
            otherTab.classList.add('border-transparent', 'text-white');
        }
    
        tabLogin.addEventListener('click', () => {
            activateTab(tabLogin, contentLogin, tabRegister, contentRegister);
        });
    
        tabRegister.addEventListener('click', () => {
            activateTab(tabRegister, contentRegister, tabLogin, contentLogin);
        });
    </script>
    
    <!--Handle form Login/Register -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const loginForm = document.getElementById('login-form');
            const registerForm = document.getElementById('register-form');
        
            function isValidVietnamesePhone(phone) {
                phone = phone.replace(/[\s\.\-]/g, '');
                const regex = /^(0|\+84)(3[2-9]|5[6|8|9]|7[0|6-9]|8[1-9]|9[0-9])[0-9]{7}$/;
                return regex.test(phone);
            }
        
            // Xử lý login submit
            loginForm.addEventListener('submit', function(e) {
                e.preventDefault();
                let isValid = true;
        
                const username = document.getElementById('login-username');
                const password = document.getElementById('login-password');
        
                if (username.value.length < 6 || username.value.length > 30) {
                    username.parentElement.classList.add('error');
                    isValid = false;
                } else {
                    username.parentElement.classList.remove('error');
                }
        
                if (password.value.length < 6 || password.value.length > 20) {
                    password.parentElement.classList.add('error');
                    isValid = false;
                } else {
                    password.parentElement.classList.remove('error');
                }
        
                if (isValid) {
                    const formData = new FormData(loginForm);
                    fetch(loginForm.action, {
                        method: 'POST',
                        body: formData
                    })
                    .then(res => res.json())
                    .then(data => {
                        if(data.success) {
                            showToast('Đăng nhập thành công!');
                            
                            setTimeout(() => {
                                location.reload();
                            }, 2000);
                        } else {
                            showErrors(loginForm, data.errors);
                        }
                    })
                    .catch(() => {
                        alert('Có lỗi xảy ra khi đăng nhập.');
                    });
                }
            });
        
            // Xử lý register submit
            registerForm.addEventListener('submit', function(e) {
                e.preventDefault();
                let isValid = true;
        
                const username = document.getElementById('register-username');
                const email = document.getElementById('register-email');
                const password = document.getElementById('register-password');
                const confirm = document.getElementById('register-confirm');
        
                if (username.value.length < 6 || username.value.length > 30) {
                    username.parentElement.classList.add('error');
                    isValid = false;
                } else {
                    username.parentElement.classList.remove('error');
                }
                
                if (email.value.length < 6 || email.value.length > 30) {
                    email.parentElement.classList.add('error');
                    isValid = false;
                } else {
                    email.parentElement.classList.remove('error');
                }
        
                if (password.value.length < 6 || password.value.length > 20) {
                    password.parentElement.classList.add('error');
                    isValid = false;
                } else {
                    password.parentElement.classList.remove('error');
                }
        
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
                    const formData = new FormData(registerForm);
                    fetch(registerForm.action, {
                        method: 'POST',
                        body: formData
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success && data.type === "activation") {
                            showToast('Đăng ký thành công! Vui lòng kích hoạt tài khoản');
                            document.getElementById('auth-popup').classList.add('hidden');
                            // Hiển thị popup nhập mã
                            showActivationPopup(data);
                        } else if (!data.success) {
                            showErrors(registerForm, data.errors);
                        }
                    })
                    .catch(() => {
                        alert('Có lỗi xảy ra khi đăng ký.');
                    });
                }
            });
        
            function showErrors(form, errors) {
                form.querySelectorAll('.error span').forEach(el => el.style.display = 'none');
                for (const key in errors) {
                    const input = form.querySelector(`[name="${key}"]`);
                    if (input) {
                        const errorSpan = input.parentElement.querySelector('.error');
                        if (errorSpan) {
                            errorSpan.textContent = errors[key];
                            errorSpan.style.display = 'block';
                            input.parentElement.classList.add('error');
                        }
                    }
                }
            }
            
            function showActivationPopup(data) {
                console.log(data);
                const popupActivation = document.getElementById("activationPopup");
                popupActivation.classList.remove("hidden");
            
                const sendBtn = document.getElementById("sendActivation");
                const resendBtn = document.getElementById("resendActivation");
            
                sendBtn.onclick = function() {
                    const code = document.getElementById("activationCode").value;
                    fetch("/api/auth/activation/" + data.user_id, {
                        method: "POST",
                        headers: { "Content-Type": "application/json" },
                        body: JSON.stringify({
                            activation_code: code,
                            user_key: data.user_key,
                            csrf_token: data.csrf_token,
                            user_id: data.user_id
                        })
                    })
                    .then(res => res.json())
                    .then(res => {
                        if (res.success) {
                            showToast(res.message || "Kích hoạt thành công!");
                            
                            popupActivation.classList.add("hidden");
                            
                            const tabAfterLogin = document.getElementById('tab-login');
                            const tabAfterRegister = document.getElementById('tab-register');
                            const contentAfterLogin = document.getElementById('content-login');
                            const contentAfterRegister = document.getElementById('content-register');
                        
                            showWelcomeBanner();
                        } else {
                            showToast(res.message || "Mã không hợp lệ", 'error');
                        }
                    });
                };
            
                resendBtn.onclick = function() {
                    fetch("/api/auth/activation/" + data.user_id, {
                        method: "POST",
                        headers: { "Content-Type": "application/json" },
                        body: JSON.stringify({
                            activation_resend: 1,
                            csrf_token: data.csrf_token,
                            csrf_token: data.csrf_token,
                            user_id: data.user_id
                        })
                    })
                    .then(res => res.json())
                    .then(res => {
                        showToast(res.message || "Đã gửi lại mã!");
                    });
                };
            }

        });
    </script>
    
    <!--Handle Share Popup-->
    <script>
        $(document).ready(function() {
            $('#openSharePopup').click(function() {
                fetch('/api/users/getId')
                    .then(response => response.json())
                    .then(data => {
                        $('#img-popup').attr('src', '/public/uploads/user/' + data.user.avatar);
                    })
                $('#sharePopup').removeClass('hidden');
            });
        
            $('#closeSharePopup').click(function() {
                $('#sharePopup').addClass('hidden');
            });
            
            // Khi click ra ngoài popup
            $('#sharePopup').click(function(e) {
              if (e.target.id === 'sharePopup') {
                $('#sharePopup').addClass('hidden');
              }
            });
        
            $('#shareNoteBtn').click(function() {
                let content = $('#noteContent').val().trim();
                if (content === "") {
                    showToast("Vui lòng nhập nội dung.", "error");
                    return;
                }
        
                $.ajax({
                    url: '/api/users/note',
                    method: 'POST',
                    data: { content: content },
                    success: function(data) {
                        if(data.status == 'success'){
                            showToast(data.message || "Đã đăng trạng thái thành công.", "success");
                            
                            $('#noteContent').val('');
                            $('#charCount').text('0/50');
                            $('#sharePopup').addClass('hidden');
                            
                            // Tạo HTML slide mới
                            let newSlide = `
                              <div class="swiper-slide flex flex-col w-40 h-48 note-container">
                                <div class="flex flex-col items-center mt-auto relative">
                                  
                                  <!-- Nội dung ghi chú -->
                                  <div class="bg-white border border-black rounded-2xl px-4 py-2 text-center max-w-[150px] shadow mb-1 text-dark line-clamp-3">
                                    ${escapeHtml(data.note)}
                                  </div>
                            
                                  <!-- Avatar + Frame -->
                                  <div class="relative w-20 h-20 mb-1 flex items-center justify-center">
                                    ${data.frame ? `
                                      <!-- Frame ở trên -->
                                      <img src="/public/uploads/frame/${escapeHtml(data.frame)}"
                                           alt="frame"
                                           class="absolute inset-0 w-full h-full object-contain z-20 pointer-events-none" />
                                    ` : ''}
                            
                                    <!-- Avatar ở dưới -->
                                    <img src="/public/uploads/user/${escapeHtml(data.avatar)}"
                                         alt="avatar"
                                         class="w-14 h-14 ${data.shape === 'circle' ? 'rounded-full' : ''} object-cover z-10" />
                                  </div>
                            
                                  <!-- Tên và thời gian -->
                                  <span class="font-semibold text-white">${escapeHtml(data.fullname)}</span>
                                  <span class="text-xs text-gray-200">Vừa xong</span>
                            
                                  <!-- Nút xoá -->
                                  <div class="delete-note absolute right-0 -top-2 transform -translate-x-1/2 w-6 h-6 p-2 bg-red-500 flex items-center justify-center rounded-full shadow-lg cursor-pointer" data-id="${data.id}">
                                    <i class="fa-solid fa-xmark text-sm"></i>
                                  </div>
                            
                                </div>
                              </div>`;
        
                            // Prepend vào swiper-wrapper
                            $('.swiper-wrapper').prepend(newSlide);
                            attachDeleteNoteEvents();
                    
                            // Cập nhật swiper
                            swiper.prependSlide(newSlide);
                            swiper.update();
                        } else {
                            showToast(data.message, "error");
                        }
                    },
                    error: function() {
                        showToast("Có lỗi xảy ra. Vui lòng thử lại.", "error");
                    }
                });
            });
        });
        
        document.addEventListener('DOMContentLoaded', function() {
            const noteInput = document.getElementById('noteContent');
            const charCount = document.getElementById('charCount');
        
            noteInput.addEventListener('input', function() {
                charCount.textContent = noteInput.value.length + "/50";
            });
        });
        
        function escapeHtml(text) {
          return $('<div>').text(text).html();
        }
    </script>
</html>