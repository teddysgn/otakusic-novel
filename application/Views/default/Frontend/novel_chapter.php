<?php
namespace System\Libraries;
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <?php
    Render::block('head', [
        'layout' => 'default',
        'title' => $title,
        'schema' => [
            'description' => 'Đọc truyện ' . $details['name'] . ' Chương ' . $currentChapter['chapter_name'] . ' tại Otakusic. ' . $details['content'],
            'image' => '/public/uploads/logo/logo.png',
            'url'   => chapter_url('novel', $details['slug'], $currentChapter['chapter_slug']),
            'type'  => 'article'
        ]
    ]);
    ?>
    <style>
        .chapter-dropdown { 
            max-height: 300px; 
            overflow-y: auto; 
        }
        
        .bg-color-selected { 
            outline: 2px solid #ff4d8d; 
            outline-offset: 2px; 
        }
        
        .bottom-bar {
            transition: transform 0.3s ease;
        }
        
        .bottom-bar.hidden-bar {
            transform: translateY(100%);
        }
    </style>
</head>
<body class="inset-0 bg-[#1e1e1e] text-white">

    <!-- Header -->
    <?php Render::block('header', ['layout' => 'default']); ?>


    <!-- Reading Content -->
    <div class="container mx-auto p-6 text-white bg-[#1e1e1e]" id="reader-container">
        <div class="max-w-4xl mx-auto flex flex-col items-center justify-center">
            <div class="text-center mb-6">
                <a href="<?= novel_detail($details['slug']); ?>">
                    <h1 class="text-xl font-bold hover:text-blue-500 text-primary" title="<?= htmlspecialchars($details['name']); ?>">
                        <?= htmlspecialchars($details['name']); ?>
                    </h1>
                </a>
                <?php if ($currentChapter || !$error): ?>
                    <h2 class="text-md" id="chapter-title-top">
                        <?= $currentChapter['chapter_title'] ? htmlspecialchars($currentChapter['chapter_title']) : 'Chương ' . htmlspecialchars($currentChapter['chapter_name']); ?>
                    </h2>
                <?php else: ?>
                    <div class="h-[300px] my-6">
                        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTipwqJ-oePsXeIKkwAkblLZr4qYyn5RZzCSA&s" width="100%">
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Nội dung chương -->
        <div id="chapterContent" class="prose max-w-3xl mx-auto leading-relaxed">
            <?= $currentChapter['content']; ?>
        </div>
    </div>
    
    <!-- Comment -->
    <div id="comment-section" class="mx-auto p-8">
        <?php
        Render::block('Comment', [
            'layout'       => 'default',
            'novel_slug'   => $details['slug'],
            'chapter_slug' => $currentChapter['chapter_slug']
        ]);
        ?>
    </div>
    
    <?php Render::block('footer', ['layout' => 'default']); ?>
     
    
    
    <div id="bottom-bar" class="fixed bottom-0 left-0 right-0 bg-gray-600 z-40 bottom-bar">
    <!-- Bottom Navigation -->
    <div class="mx-auto px-8 py-2">
        <!-- Toggle Button for Bottom Bar -->
        <div class="absolute bottom-20 right-4 z-[60]">
            <button id="toggle-bottom-bar" class="bg-primary hover:bg-blue-500 text-white p-3 rounded-full shadow-lg" title="Cài đặt">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
            </button>
        </div>
        <?php
            $prevChapter = [];
            $nextChapter = [];
            
            usort($chapters, function ($a, $b) {
                return (float)$a['chapter_name'] <=> (float)$b['chapter_name'];
            });
            
            foreach ($chapters as $index => $chapter) {
                if ($chapter['chapter_slug'] == $currentChapter['chapter_slug'] || $chapter['chapter_slug'] == 'chuong-' .  $currentChapter['chapter_slug']) {
                    $prevIndex = $index - 1;
                    $nextIndex = $index + 1;
            
                    if ($prevIndex >= 0 && isset($chapters[$prevIndex])) {
                        $prevChapter = $chapters[$prevIndex];
                    }
                    
                    if ($nextIndex < count($chapters) && isset($chapters[$nextIndex])) {
                        $nextChapter = $chapters[$nextIndex];
                    }
                    
                    break;
                }
            }
            
        ?>
        <div class="flex justify-between items-center">
            <?php if ($prevChapter): ?>
                <a href="<?= chapter_url('novel', $details['slug'], $prevChapter['chapter_slug'])?>" title="Chương trước"
                    class="bg-white text-primary hover:bg-primary hover:text-white px-4 py-2 rounded-full transition flex items-center gap-1">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                </a>
            <?php endif; ?>
            <div class="relative">
                <button id="settings-btn" class="bg-white text-primary hover:bg-primary hover:text-white  px-3 py-2 rounded-full" title="Cài đặt">
                    <i class="fa-solid fa-gear"></i>
                </button>
            
                <!-- Modal -->
                <div id="settings-modal" class="hidden absolute bottom-full mb-2 left-0 w-64 bg-gray-400 text-white rounded-lg shadow-lg p-4 z-50">
                    <div class="flex justify-between items-center mb-3">
                        <span class="font-bold">Cài đặt</span>
                        <button id="close-settings" class="text-white">&times;</button>
                    </div>
            
                    <!-- Màu nền -->
                    <div class="mb-3">
                        <label for="bg-color" class="text-sm block mb-1">Màu nền</label>
                        <input type="color" id="bg-color" class="w-full h-10 cursor-pointer rounded border border-gray-300">
                    </div>
            
                    <!-- Kích thước chữ -->
                    <div class="mb-3">
                        <label for="font-size" class="text-sm block mb-1">Kích thước chữ</label>
                        <select id="font-size" class="w-full p-2 rounded text-black"></select>
                    </div>
                </div>
            </div>

            <!-- Báo cáo   -->
            <button id="report-btn" class="text-primary bg-white hover:bg-primary hover:text-white px-3 py-2 rounded-full transition" title="Báo cáo">
            <i class="fa-solid fa-flag"></i>
            </button>
            <a href="<?= base_url(); ?>" class="bg-white text-primary rounded-full px-3 py-2 hover:bg-primary hover:text-white transition" title="Trang chủ">
                <i class="fa-solid fa-house"></i>
            </a>
            <div class="relative">
                <button id="chapter-select-btn" class="flex items-center gap-2 hover:text-white text-primary px-4 py-2 rounded-lg transition" title="Danh sách chương">
                    <span>Chương</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div id="chapter-dropdown" class="hidden absolute bottom-full mb-2 -left-24 w-60 bg-dark rounded-lg shadow-lg z-[60]">
                    <div class="p-2">
                        <input type="text" placeholder="Tìm kiếm..." id="chapterSearch" class="w-full bg-darkgray text-white px-3 py-2 rounded-md focus:outline-none focus:ring-2 focus:ring-primary mb-2">
                        <div id="chapter-list" class="space-y-1 max-h-96 overflow-y-auto chapter-dropdown">
                            <div class="text-center text-gray-400 py-2">Đang tải...</div>
                        </div>
                    </div>
                </div>
            </div>
            <?php if ($nextChapter): ?>
                <a href="<?= chapter_url('novel', $details['slug'], $nextChapter['chapter_slug'])?>" title="Chương sau"
                    class="bg-primary hover:bg-white hover:text-primary text-white px-4 py-2 rounded-full transition flex items-center gap-1">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </a>
            <?php endif; ?>
        </div>
    </div>
    
    <div id="report-modal" class="fixed inset-0 bg-black bg-opacity-70 z-[60] flex items-center justify-center hidden">
        <div class="bg-dark rounded-lg max-w-md w-full p-6 shadow-xl" id="modalContent">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold text-white">Báo lỗi</h3>
                <button class="close-modal text-gray-400 hover:text-gray-200">
                <i class="fas fa-times"></i>
                </button>
            </div>
            <form id="report-form">
                <div class="space-y-4">
                    <div>
                        <label class="block text-white text-sm font-medium mb-2" for="report-reason">
                        Lý do truyện đang bị lỗi
                        </label>
                        <select id="report-reason" name="type" class="w-full px-3 py-2 bg-dark-200 border border-dark-100 rounded-md focus:outline-none focus:ring-2 focus:ring-primary text-gray-200 dark-select">
                            <option value="picture">Hình lỗi, không thấy hình</option>
                            <option value="duplicate">Chapter bị trùng</option>
                            <option value="translation">Chapter chưa dịch</option>
                            <option value="adult">Truyện 18+</option>
                            <option value="another">Lỗi khác</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-white text-sm font-medium mb-2" for="fullname">
                        Mô tả lỗi
                        </label>
                        <textarea name="content" rows="5" class="bg-dark w-full px-3 py-2 border border-dark-100 rounded-md focus:outline-none focus:ring-2 focus:ring-primary text-white"></textarea>
                    </div>
                </div>
                <div class="flex justify-end space-x-3 mt-6">
                    <button type="button" class="close-modal px-4 py-2 border border-dark-100 rounded-md text-white hover:bg-dark-200 transition">
                    Hủy
                    </button>
                    <button type="submit" class="px-4 py-2 bg-primary text-white rounded-md hover:bg-secondary transition">
                    Gửi yêu cầu
                    </button>
                </div>
            </form>
        </div>
    </div>
    <!-- Toast thông báo -->
    <div id="success-toast" style="z-index: 1000;"
        class="fixed top-4 right-4 bg-green-900 text-green-100 px-6 py-3 rounded-md shadow-lg flex items-center space-x-2
        transform translate-y-20 opacity-0 pointer-events-none transition-all duration-500">
        <i id="toast-icon" class="fas fa-check-circle text-green-300"></i>
        <span id="toast-message">Nội dung thông báo</span>
        <button class="ml-4 hover:text-white focus:outline-none" id="close-toast">
        <i id="toast-close-icon" class="fas fa-times text-green-300"></i>
        </button>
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
    
    
    <div id="activationPopup" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden">
        <div class="bg-[#1e1e1e] rounded-xl shadow-lg w-96 p-6">
            <h2 class="text-xl font-bold mb-4 text-primary">Kích hoạt tài khoản</h2>
            <p class="mb-3 text-gray-300">Nhập mã xác thực được gửi về email của bạn</p>
        
            <input type="text" id="activationCode" class="border rounded w-full p-2 mb-3 text-white bg-dark" placeholder="Mã xác thực">
    
            <div class="flex justify-between">
                <button id="sendActivation" class="bg-primary text-white px-4 py-2 rounded">Gửi</button>
                <button id="resendActivation" class="bg-gray-200 px-4 py-2 rounded text-dark">Gửi lại mã</button>
            </div>
        </div>
    </div>
    
    <!-- Thông báo toast -->
    <script>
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
    
    
    <!--Load Chương -->
    <script>
        const chapterSelectBtn = document.getElementById('chapter-select-btn');
        const chapterDropdown = document.getElementById('chapter-dropdown');
        const chapterSearch = document.getElementById('chapterSearch');
        const chapterList = document.getElementById('chapter-list');
    
        let chaptersData = [];
        const currentSlug = '<?= $currentChapter['chapter_slug'] ?? '' ?>';
    
        // Toggle dropdown
        chapterSelectBtn.addEventListener('click', () => {
            chapterDropdown.classList.toggle('hidden');
    
            if (!chapterDropdown.classList.contains('hidden') && chaptersData.length === 0) {
                loadChapters();
            }
        });
    
        // Đóng khi click ngoài
        document.addEventListener('click', (e) => {
            if (!chapterSelectBtn.contains(e.target) && !chapterDropdown.contains(e.target)) {
                chapterDropdown.classList.add('hidden');
            }
        });
    
        // Load chapter qua AJAX
        function loadChapters(retryCount = 0, maxRetries = 3) {
            const novelSlug = '<?= $details['slug'] ?>';
            chapterList.innerHTML = '<div class="text-center text-gray-400 py-2">Đang tải...</div>';
        
            fetch(`/api/novel/chapter?novel_slug=${novelSlug}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.chapters.length > 0) {
                        chaptersData = data.chapters;
                        renderChapterList('');
                    } else {
                        chapterList.innerHTML = '<div class="text-center text-gray-400 py-2">Không có chương nào.</div>';
                    }
                })
                .catch(() => {
                    if (retryCount < maxRetries) {
                        // Gọi lại sau 1 giây
                        setTimeout(() => loadChapters(retryCount + 1, maxRetries), 1000);
                    } else {
                        chapterList.innerHTML = '<div class="text-center text-red-400 py-2">Tải thất bại!</div>';
                    }
                });
        }

        
        function formatDateTime(datetimeStr) {
            // datetimeStr: "2025-07-06 11:55:02"
            if (!datetimeStr) return '';
        
            const [datePart, timePart] = datetimeStr.split(' ');
            const [year, month, day] = datePart.split('-');
            const [hour, minute] = timePart.split(':');
        
            return `${hour}:${minute} ${day}/${month}/${year}`;
        }
        
    
        // Render list
        function renderChapterList(filter) {
            chapterList.innerHTML = '';
    
            let count = 0;
            chaptersData.forEach(chapter => {
                
                let classChapter = chapter.chapter_slug == '<?= $currentChapter['chapter_slug']; ?>' ? 'text-primary' : 'text-white';
                let classCreated = chapter.chapter_slug == '<?= $currentChapter['chapter_slug']; ?>' ? 'text-primary' : 'text-gray-400';
                const text = `Chương ${chapter.chapter_name}` + (chapter.chapter_title ? `: ${chapter.chapter_title}` : '');
                if (text.toLowerCase().includes(filter.toLowerCase())) {
                    count++;
                    
                    let html = '';
                    let classes = "block px-3 py-2 rounded-md transition";
    
                    if (chapter.chapter_slug === currentSlug) {
                        classes += " bg-primary/30";
                    }
    
                    if (chapter.status === 'inactive') {
                        // Trường hợp chương chưa công khai, hiển thị thời gian mở
                        const time = formatDateTime(chapter.public_at);
                        html += `
                            <div class="rounded-md p-4 hover:bg-white/10 transition group cursor-pointer opacity-50 flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-yellow-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6 1a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <div>
                                    <h3 class="font-medium text-yellow-400">Chương ${chapter.chapter_name} <br><span class="text-sm">(Sẽ mở lúc ${time})</span></h3>
                                    ${chapter.chapter_title ? `<p class="text-gray-400 text-sm mt-1">${chapter.chapter_title}</p>` : ''}
                                </div>
                            </div>
                        `;
                    } else if (chapter.is_locked) {
                        // Trường hợp chương đã công khai nhưng bị khóa (phải đăng nhập)
                        html += `
                            <div class="rounded-md p-4 hover:bg-white/10 transition group cursor-pointer opacity-50 flex items-center gap-2" data-toggle="auth-popup">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c1.657 0 3-1.343 3-3V5a3 3 0 00-6 0v3c0 1.657 1.343 3 3 3z" />
                                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 11h14v10H5V11z" />
                                </svg>
                                <div>
                                    <h3 class="font-medium text-gray-400">Chương ${chapter.chapter_name} </br><span class="text-primary">(Đăng nhập để đọc)</span></h3>
                                    ${chapter.chapter_title ? `<p class="text-gray-400 text-sm mt-1">${chapter.chapter_title}</p>` : ''}
                                    <p class="text-gray-500 text-xs mt-1">${chapter.updated_at ? formatDateTime(chapter.updated_at) : ''}
                                    </p>
                                </div>
                            </div>
                        `;
                    } else {
                        // Trường hợp tự do đọc
                        const isRead = chapter.is_read || localStorage.getItem(`read_<?php echo $details['slug']; ?>_${chapter.chapter_slug}`) === '1';
                        const readClass = isRead ? 'text-gray-400' : 'text-primary';
                        const hoverClass = isRead ? 'group-hover:text-primary' : 'group-hover:text-primary';
                        const readLabel = isRead ? '<span class="text-xs ml-1 text-[#02bff3]">(Đã đọc)</span>' : '';
                        html += `
                            <a href="/doc-truyen/<?php echo $details['slug']; ?>/chuong-${chapter.chapter_slug}" title="Chương ${chapter.chapter_name}">
                                <div class="rounded-md p-4 hover:bg-white hover:border hover:border-primary transition group cursor-pointer ${classChapter}">
                                    <h3 class="font-medium group-hover:text-primary transition">
                                        Chương ${chapter.chapter_name} ${readLabel}
                                    </h3>
                                    ${chapter.chapter_title ? `<p class="text-gray-200 group-hover:text-primary transition text-sm mt-1">${chapter.chapter_title}</p>` : ''}
                                    <p class="${classCreated} group-hover:text-primary transition text-xs mt-1">
                                        ${chapter.updated_at ? formatDateTime(chapter.updated_at) : ''}
                                    </p>
                                </div>
                            </a>
                        `;

                    }
    
                    chapterList.innerHTML += html;
                    
                }
            });
    
            if (count === 0) {
                chapterList.innerHTML = '<div class="text-center text-gray-400 py-2">Không tìm thấy chương.</div>';
            }
        }
    
        // Tìm kiếm realtime
        chapterSearch.addEventListener('input', (e) => {
            renderChapterList(e.target.value);
        });
    </script>
    
    <script>
        document.addEventListener('click', function(e) {
            const target = e.target.closest('[data-toggle="auth-popup"]');
            if (target) {
                const chapterSlug = target.getAttribute('data-chapter-slug');
                // Mở modal
                const modal = document.getElementById('auth-popup');
                modal.classList.remove('hidden');
        
                // Gọi API load nội dung chương
                fetch(`/api/chapter?slug=${chapterSlug}`)
                    .then(res => res.json())
                    .then(data => {
                        modal.querySelector('.modal-content').innerHTML = data.content;
                    });
            }
        });
    </script>
        
    <!--Đánh dấu chương đã đọc -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const novelSlug = '<?php echo $details['slug']; ?>';
            const chapterSlug = '<?php echo $currentChapter['chapter_slug']; ?>';
            const GetIDmaxRetries = 3;
    
            async function markChapterAsRead(retryCount = 0) {
                try {
                    const res = await fetch('/api/users/getId');
                    const data = await res.json();
    
                    if (data.id) {
                        // Người dùng đã đăng nhập => gửi API đánh dấu đã đọc
                        await fetch('/api/users/readChapter', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({ novel_slug: novelSlug, chapter_slug: chapterSlug })
                        });
                    }
                } catch (err) {
                    if (retryCount < GetIDmaxRetries) {
                        console.warn(`Thử lại lần ${retryCount + 1} sau lỗi:`, err);
                        setTimeout(() => markChapterAsRead(retryCount + 1), 1000); // Thử lại sau 1 giây
                    } else {
                        console.error('Lỗi kiểm tra đăng nhập sau nhiều lần thử:', err);
                    }
                }
            }
    
            markChapterAsRead();
        });
    </script>
    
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
                        if (data.success) {
                            // Trường hợp cần kích hoạt
                            showToast("Đăng ký thành công! Vui lòng kiểm tra email để kích hoạt.");
                            document.getElementById("auth-popup").classList.add("hidden");
                            showActivationPopup(data); 
                        } else {
                            // Trường hợp lỗi thật sự
                            showErrors(registerForm, data.errors || {});
                        }
                    })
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
                const popup = document.getElementById("activationPopup");
                popup.classList.remove("hidden");
            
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
                            
                            popup.classList.add("hidden");
                            
                            const tabAfterLogin = document.getElementById('tab-login');
                            const tabAfterRegister = document.getElementById('tab-register');
                            const contentAfterLogin = document.getElementById('content-login');
                            const contentAfterRegister = document.getElementById('content-register');
                        
                            function activateTab(tab, content, otherTab, otherContent) {
                                content.classList.remove('hidden');
                                otherContent.classList.add('hidden');
                                
                                tab.classList.add('border-primary', 'text-primary');
                                tab.classList.remove('border-transparent', 'text-white');
                        
                                otherTab.classList.remove('border-primary', 'text-primary');
                                otherTab.classList.add('border-transparent', 'text-white');
                            }
                            document.getElementById('auth-popup').classList.remove('hidden');
                            activateTab(tabAfterLogin, contentAfterLogin, tabAfterRegister, contentAfterRegister);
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
    
    <!--Toggle bottom bar -->
    <script>
        const toggleBottomBarBtn = document.getElementById('toggle-bottom-bar');
        const bottomBar = document.getElementById('bottom-bar');

        toggleBottomBarBtn.addEventListener('click', () => {
            bottomBar.classList.toggle('hidden-bar');

            // Change icon based on state
            const svg = toggleBottomBarBtn.querySelector('svg');
            if (bottomBar.classList.contains('hidden-bar')) {
                svg.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />';
            } else {
                svg.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />';
            }
        });
    </script>
    
    <!--Tùy chỉnh Option -->
    <script>
        const settingsBtn = document.getElementById('settings-btn');
        const settingsModal = document.getElementById('settings-modal');
        const closeSettings = document.getElementById('close-settings');
        const readerContainer = document.getElementById('reader-container');
    
        const bgInput = document.getElementById('bg-color');
        const sizeSelect = document.getElementById('font-size');
    
        // --- Sinh option font-size từ 12 đến 50 ---
        for (let i = 12; i <= 50; i++) {
            const opt = document.createElement("option");
            opt.value = i;
            opt.textContent = i + "px";
            if (i === 16) opt.selected = true; // mặc định 16px
            sizeSelect.appendChild(opt);
        }
    
        // --- Toggle modal ---
        settingsBtn.addEventListener('click', () => {
            settingsModal.classList.toggle('hidden');
        });
        closeSettings.addEventListener('click', () => {
            settingsModal.classList.add('hidden');
        });
    
        // --- Click ra ngoài để đóng modal ---
        document.addEventListener('click', (e) => {
            if (!settingsModal.contains(e.target) && !settingsBtn.contains(e.target)) {
                settingsModal.classList.add('hidden');
            }
        });
    
        // --- Áp dụng tùy chọn đã lưu ---
        window.addEventListener('DOMContentLoaded', () => {
            const savedBg = localStorage.getItem('readerBg');
            const savedSize = localStorage.getItem('readerSize');
    
            if (savedBg) {
                readerContainer.style.backgroundColor = savedBg;
                readerContainer.style.color = getContrastColor(savedBg);
                bgInput.value = savedBg;
            }
    
            if (savedSize) {
                readerContainer.style.fontSize = savedSize + 'px';
                sizeSelect.value = savedSize;
            }
        });
    
        // --- Xử lý chọn màu nền ---
        bgInput.addEventListener('input', () => {
            const color = bgInput.value;
            readerContainer.style.backgroundColor = color;
            readerContainer.style.color = getContrastColor(color);
            localStorage.setItem('readerBg', color);
        });
    
        // --- Xử lý chọn kích thước ---
        sizeSelect.addEventListener('change', () => {
            const size = sizeSelect.value;
            readerContainer.style.fontSize = size + 'px';
            localStorage.setItem('readerSize', size);
        });
    
        // --- Hàm tính màu chữ tương phản (đen/trắng) ---
        function getContrastColor(hex) {
            const c = hex.substring(1);
            const rgb = parseInt(c, 16);
            const r = (rgb >> 16) & 0xff;
            const g = (rgb >> 8) & 0xff;
            const b = (rgb >> 0) & 0xff;
            const brightness = (r * 299 + g * 587 + b * 114) / 1000;
            return brightness < 128 ? '#f3f4f6' : '#111827';
        }
    </script>
    
    <!--Report Modal -->
    <script>
        const reportBtn = document.getElementById('report-btn');
        const reportModal = document.getElementById('report-modal');
        const closeModalButtons = document.querySelectorAll('.close-modal');
        
        // Open VIP request modal
        reportBtn.addEventListener('click', () => {
            reportModal.classList.remove('hidden');
        });
        
        closeModalButtons.forEach(button => {
            button.addEventListener('click', () => {
                reportModal.classList.add('hidden');
            });
        });
        
        reportModal.addEventListener('click', function (e) {
          if (!document.getElementById('modalContent').contains(e.target)) {
            reportModal.classList.add('hidden');
          }
        });
        
        document.addEventListener('keydown', function (e) {
          if (e.key === 'Escape') {
            reportModal.classList.add('hidden');
          }
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const form = document.getElementById('report-form');
            const modal = document.getElementById('report-modal');
            const modalContent = document.getElementById('modalContent');
            const reasonSelect = document.getElementById('report-reason');
            const textarea = form.querySelector('textarea[name="content"]');
            const closeModalButtons = document.querySelectorAll('.close-modal');
        
            
        
                // Nút đóng toast
            document.addEventListener("DOMContentLoaded", () => {
                    const toast = document.getElementById("success-toast");
                    const closeToast = document.getElementById("close-toast");
        
                    if (closeToast && toast) {
                        closeToast.addEventListener("click", () => {
                            toast.classList.remove("translate-y-0", "opacity-100");
                            toast.classList.add("translate-y-20", "opacity-0", "pointer-events-none");
                        });
                    }
                });
        
          form.addEventListener('submit', function (e) {
            e.preventDefault();
        
            const reason = reasonSelect.value;
            const description = textarea.value.trim();
        
            if (!reason || reason === '0') {
              showToast('Vui lòng chọn lý do báo lỗi.', 'error');
              reasonSelect.focus();
              return;
            }
        
        
            // Submit qua AJAX
            fetch('<?= base_url('api/novel/report')?>?reason=' + reason + '&description=' + description + '&slug=<?= $details['slug']; ?>&chapter=<?= $currentChapter['chapter_slug']; ?>', {
              method: 'GET'
            })
            .then(res => res.json())
            .then(data => {
              if (data.success) {
                showToast('Báo lỗi đã được gửi thành công!');
                form.reset();
                modal.classList.add('hidden');
              } else {
                showToast(data.message || 'Có lỗi xảy ra khi gửi báo lỗi.', 'error');
              }
            })
            .catch(() => {
              showToast('Không thể kết nối máy chủ. Vui lòng thử lại.', 'error');
            });
          });
        
          closeModalButtons.forEach(button => {
            button.addEventListener('click', () => {
              modal.classList.add('hidden');
            });
          });
        
          document.addEventListener('keydown', e => {
            if (e.key === 'Escape') {
              modal.classList.add('hidden');
            }
          });
        
          modal.addEventListener('click', e => {
            if (!modalContent.contains(e.target)) {
              modal.classList.add('hidden');
            }
          });
        });
    </script>

</body>
</html>
