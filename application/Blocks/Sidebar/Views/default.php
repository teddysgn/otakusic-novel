<?php
    
use System\Libraries\Session;
?>
<style>
/* Chuông rung */
@keyframes bell-ring {
  0% { transform: rotate(0); }
  10% { transform: rotate(15deg); }
  20% { transform: rotate(-10deg); }
  30% { transform: rotate(7deg); }
  40% { transform: rotate(-5deg); }
  50% { transform: rotate(3deg); }
  60% { transform: rotate(-2deg); }
  70% { transform: rotate(1deg); }
  80% { transform: rotate(0deg); }
  100% { transform: rotate(0); }
}

.animate-bell {
  animation: bell-ring 1s ease-in-out infinite;
  transform-origin: top center;
}

/* Chấm đỏ breathing */
@keyframes pulse-dot {
  0%, 100% {
    transform: scale(1);
    opacity: 1;
  }
  50% {
    transform: scale(1.4);
    opacity: 0.7;
  }
}

.animate-pulse-dot {
  animation: pulse-dot 1.5s infinite;
}
</style>

<aside id="sidebar" class="fixed inset-y-0 left-0 z-40 bg-secondary w-64 transform transition-transform duration-300 ease-in-out">
    <!-- Sidebar Header -->
   <div class="flex items-center justify-center relative h-20 px-4">
       <div class="flex items-center justify-center">
            <img src="/public/uploads/logo/logo.png" class="w-28" draggable="false" oncontextmenu="return false;">
        </div>
        <button class="absolute right-4 text-white focus:outline-none" id="close-sidebar">
            <i class="fas fa-times"></i>
        </button>
    </div>

    
    <!-- Sidebar Menu -->
    <nav class="mt-5 px-2 overflow-y-auto h-[calc(100%-4rem)]">
        <div class="space-y-1">
            <?php if($user['role'] == 'admin' || $user['role'] == 'creator' ): ?>
                <a href="<?= admin_url('dashboard'); ?>" class="flex items-center px-4 py-3 group rounded-md <?= $props['active'] == 'dashboard' ? 'text-dark bg-primary' : 'text-gray-300 hover:bg-secondary-light hover:text-white  transition-colors duration-200';?>">
                    <i class="fa-solid fa-chart-simple mr-3"></i>
                    <span>Thống kê</span>
                </a>
            <?php endif; ?>
            <?php if($user['role'] == 'creator' ): ?>
                <a href="<?= admin_url('crawl/notification'); ?>" class="flex items-center px-4 py-3 group rounded-md <?= $props['active'] == 'crawl' ? 'text-dark bg-primary' : 'text-gray-300 hover:bg-secondary-light hover:text-white  transition-colors duration-200';?>">
                    <i class="fa-solid fa-code mr-3"></i></i>
                    <span>Notification</span>
                </a>
            <?php endif; ?>
            <a href="<?= admin_url('novel'); ?>" class="flex items-center px-4 py-3 group rounded-md <?= $props['active'] == 'novel' ? 'text-dark bg-primary' : 'text-gray-300 hover:bg-secondary-light hover:text-white  transition-colors duration-200';?>">
                <i class="fas fa-book-open mr-3"></i>
                <span>Truyện</span>
            </a>
            <?php if($user['role'] == 'admin' || $user['role'] == 'creator' ): ?>
                <a href="<?= admin_url('notification/novel'); ?>" class="flex items-center px-4 py-3 group rounded-md <?= $props['active'] == 'notification' ? 'text-dark bg-primary' : 'text-gray-300 hover:bg-secondary-light hover:text-white  transition-colors duration-200';?>">
                    <i class="fa-solid fa-bell mr-3"></i>
                    <span>Thông báo</span>
                </a>
                <a href="<?= admin_url('user'); ?>" class="flex items-center px-4 py-3 group rounded-md <?= $props['active'] == 'user' ? 'text-dark bg-primary' : 'text-gray-300 hover:bg-secondary-light hover:text-white  transition-colors duration-200';?>">
                    <i class="fas fa-user mr-3"></i>
                    <span>Người dùng</span>
                </a>
                
                <a href="<?= admin_url('group'); ?>" class="flex items-center px-4 py-3 group rounded-md <?= $props['active'] == 'group' ? 'text-dark bg-primary' : 'text-gray-300 hover:bg-secondary-light hover:text-white  transition-colors duration-200';?>">
                    <i class="fas fa-users mr-3"></i>
                    <span>Bang hội</span>
                </a>
                
                <a href="<?= admin_url('report'); ?>" class="flex items-center justify-between px-4 py-3 group rounded-md <?= $props['active'] == 'report' ? 'text-dark bg-primary' : 'text-gray-300 hover:bg-secondary-light hover:text-white transition-colors duration-200'; ?>">
                    <!-- Bên trái: icon + text -->
                    <div class="flex items-center space-x-3">
                        <i class="fa-solid fa-flag"></i>
                        <span>Báo cáo</span>
                    </div>
                </a>
                
                <a href="<?= admin_url('level'); ?>" class="flex items-center justify-between px-4 py-3 group rounded-md <?= $props['active'] == 'level' ? 'text-dark bg-primary' : 'text-gray-300 hover:bg-secondary-light hover:text-white transition-colors duration-200'; ?>">
                    
                    <!-- Bên trái: icon + text -->
                    <div class="flex items-center space-x-3">
                        <i class="fa-solid fa-layer-group"></i>
                        <span>Level</span>
                    </div>
                </a>
                
                <a href="<?= admin_url('card'); ?>" class="flex items-center justify-between px-4 py-3 group rounded-md <?= $props['active'] == 'card' ? 'text-dark bg-primary' : 'text-gray-300 hover:bg-secondary-light hover:text-white transition-colors duration-200'; ?>">
                    <!-- Bên trái: icon + text -->
                    <div class="flex items-center space-x-3">
                        <i class="fa-solid fa-barcode"></i>
                        <span>Thẻ bài</span>
                    </div>
                </a>
                
                <a href="<?= admin_url('history'); ?>" class="flex items-center justify-between px-4 py-3 group rounded-md <?= $props['active'] == 'history' ? 'text-dark bg-primary' : 'text-gray-300 hover:bg-secondary-light hover:text-white transition-colors duration-200'; ?>">
                    <!-- Bên trái: icon + text -->
                    <div class="flex items-center space-x-3">
                        <i class="fa-solid fa-clock-rotate-left"></i>
                        <span>Lịch sử nhận thẻ</span>
                    </div>
                </a>
                
                <a href="<?= admin_url('vip'); ?>"
                   id="vip-link" class="flex items-center justify-between px-4 py-3 group rounded-md <?= $props['active'] == 'vip' ? 'text-dark bg-primary' : 'text-gray-300 hover:bg-secondary-light hover:text-white transition-colors duration-200'; ?>">
                    
                    <!-- Bên trái: icon + text -->
                    <div class="flex items-center space-x-3">
                        <i class="fas fa-gem"></i>
                        <span>Yêu cầu nâng VIP</span>
                    </div>
    
                    <!-- Bên phải: chuông thông báo -->
                    <div class="relative">
                        <i class="fas fa-bell text-white text-base"></i>
                        <span id="vip-badge" class="badge absolute -top-1 -right-1 w-2.5 h-2.5 bg-red-500 rounded-full hidden ring-2 ring-white"></span>
                    </div>
                </a>

                <a href="<?= admin_url('translator'); ?>"
                   id="translator-link" class="flex items-center justify-between px-4 py-3 group rounded-md <?= $props['active'] == 'translator' ? 'text-dark bg-primary' : 'text-gray-300 hover:bg-secondary-light hover:text-white transition-colors duration-200'; ?>">
                    
                    <!-- Bên trái: icon + text -->
                    <div class="flex items-center space-x-3">
                        <i class="fa-solid fa-link"></i>
                        <span>Yêu cầu dịch giả</span>
                    </div>
    
                    <!-- Bên phải: chuông thông báo -->
                    <div class="relative">
                        <i class="fas fa-bell text-white text-base"></i>
                        <span id="translator-badge" class="badge absolute -top-1 -right-1 w-2.5 h-2.5 bg-red-500 rounded-full hidden ring-2 ring-white"></span>
                    </div>
                </a>
                
                <a href="<?= admin_url('translate'); ?>"
                     id="trans-link" class="flex items-center justify-between px-4 py-3 group rounded-md <?= $props['active'] == 'translate' ? 'text-dark bg-primary' : 'text-gray-300 hover:bg-secondary-light hover:text-white transition-colors duration-200'; ?>">
                    
                    <!-- Bên trái: icon + text -->
                    <div class="flex items-center space-x-3">
                        <i class="fas fa-language"></i>
                        <span>Yêu cầu dịch truyện</span>
                    </div>
    
                    <!-- Bên phải: chuông thông báo -->
                    <div class="relative">
                        <i class="fas fa-bell text-white text-base"></i>
                        <span id="translate-badge" class="badge absolute -top-1 -right-1 w-2.5 h-2.5 bg-red-500 rounded-full hidden ring-2 ring-white"></span>
                    </div>
                </a>
                
                <a href="<?= admin_url('frame'); ?>" class="flex items-center px-4 py-3 group rounded-md <?= $props['active'] == 'frame' ? 'text-dark bg-primary' : 'text-gray-300 hover:bg-secondary-light hover:text-white  transition-colors duration-200';?>">
                    <i class="fas fa-image mr-3"></i>
                    <span>Khung hình</span>
                </a>
                
                <a href="<?= admin_url('auction'); ?>" class="flex items-center px-4 py-3 group rounded-md <?= $props['active'] == 'auction' ? 'text-dark bg-primary' : 'text-gray-300 hover:bg-secondary-light hover:text-white  transition-colors duration-200';?>">
                    <i class="fas fa-gavel mr-3"></i>
                    <span>Đấu giá</span>
                </a>
                
                <a href="<?= admin_url('task'); ?>" class="flex items-center px-4 py-3 group rounded-md <?= $props['active'] == 'task' ? 'text-dark bg-primary' : 'text-gray-300 hover:bg-secondary-light hover:text-white  transition-colors duration-200';?>">
                    <i class="fas fa-list-check mr-3"></i>
                    <span>Nhiệm vụ</span>
                </a>
    
                <a href="<?= admin_url('comments'); ?>" class="flex items-center px-4 py-3 group rounded-md <?= $props['active'] == 'comments' ? 'text-dark bg-primary' : 'text-gray-300 hover:bg-secondary-light hover:text-white  transition-colors duration-200';?>">
                    <i class="fas fa-comments mr-3"></i>
                    <span>Bình luận</span>
                </a>
                
                <a href="<?= admin_url('receive'); ?>" class="flex items-center px-4 py-3 group rounded-md <?= $props['active'] == 'receive' ? 'text-dark bg-primary' : 'text-gray-300 hover:bg-secondary-light hover:text-white  transition-colors duration-200';?>">
                    <i class="fa-solid fa-coins mr-3"></i>
                    <span>Chuyển tiền</span>
                </a>
                
                <a href="<?= admin_url('dashboard/options'); ?>" class="flex items-center px-4 py-3 group rounded-md <?= $props['active'] == 'caching' ? 'text-dark bg-primary' : 'text-gray-300 hover:bg-secondary-light hover:text-white  transition-colors duration-200';?>">
                    <i class="fas fa-trash mr-3"></i>
                    <span>Caching</span>
                </a>
            <?php endif; ?>
             <a href="<?= base_url('logout'); ?>" class="flex items-center px-4 py-3 group rounded-md text-gray-300 hover:bg-secondary-light hover:text-white  transition-colors duration-200">
                <i class="fa-solid fa-arrow-right-from-bracket mr-3 rotate-180"></i>
                <span>Đăng xuất</span>
            </a>
        </div>
    </nav>


</aside>

    <!-- Âm thanh thông báo -->
    <audio id="notification-sound" src="/public/uploads/notifications/bell.mp3" preload="auto"></audio>
    <script>
        document.getElementById('vip-link').addEventListener('click', function (e) {
            e.preventDefault(); // Chặn hành vi mặc định
    
            const link = this.href; // Lấy URL trước, vì this sẽ mất nếu dùng arrow function
    
            // Gọi API đánh dấu đã đọc
            fetch('/api/users/markvipread', { method: 'POST' })
                .finally(() => {
                    window.location.href = link;
                });
        });
        
        document.getElementById('trans-link').addEventListener('click', function (e) {
            e.preventDefault(); // Chặn hành vi mặc định
    
            const link = this.href; // Lấy URL trước, vì this sẽ mất nếu dùng arrow function
    
            // Gọi API đánh dấu đã đọc
            fetch('/api/users/marktransread', { method: 'POST' })
                .finally(() => {
                    window.location.href = link;
                });
        });
        
        document.getElementById('translator-link').addEventListener('click', function (e) {
            e.preventDefault(); // Chặn hành vi mặc định
    
            const link = this.href; // Lấy URL trước, vì this sẽ mất nếu dùng arrow function
    
            // Gọi API đánh dấu đã đọc
            fetch('/api/users/marktranslatorread', { method: 'POST' })
                .finally(() => {
                    window.location.href = link;
                });
        });
    </script>


    <script>
        const badge = document.getElementById('vip-badge');
        const sound = document.getElementById('notification-sound');
        
        function checkVipNotification() {
            fetch('/api/users/checknew')
                .then(res => res.json())
                .then(data => {
                    if (data.has_new) {
                        badge.classList.remove('hidden');
                        badge.classList.add('animate-pulse-dot');
        
                        // Reset và phát âm thanh mỗi lần có thông báo
                        sound.pause();
                        sound.currentTime = 0;
                        sound.play().catch(err => {
                            console.warn('Không phát được âm thanh:', err);
                        });
                    }
                })
                .catch(err => console.error("Lỗi khi check yêu cầu dịch truyện:", err));
        }
        
        // ✅ Gọi ngay sau khi load
        checkVipNotification();
        
        // ✅ Gọi lại mỗi 10s
        setInterval(checkVipNotification, 300000);

     ///////////dich
        const translate = document.getElementById('translate-badge');
        
        function checkTransNotification() {
            fetch('/api/users/checkNewTranslate')
                .then(res => res.json())
                .then(data => {
                    if (data.has_new) {
                        translate.classList.remove('hidden');
                        translate.classList.add('animate-pulse-dot');
        
                        // Reset và phát âm thanh mỗi lần có thông báo
                        sound.pause();
                        sound.currentTime = 0;
                        sound.play().catch(err => {
                            console.warn('Không phát được âm thanh:', err);
                        });
                    }
                })
                .catch(err => console.error("Lỗi khi check yêu cầu dịch truyện:", err));
        }
        
        // ✅ Gọi ngay sau khi load
        checkTransNotification();
        
        // ✅ Gọi lại mỗi 10s
        setInterval(checkTransNotification, 300000);
        
        const translator = document.getElementById('translator-badge');
        
        function checkTranslatorNotification() {
            fetch('/api/users/checkNewTranslator')
                .then(res => res.json())
                .then(data => {
                    if (data.has_new) {
                        translator.classList.remove('hidden');
                        translator.classList.add('animate-pulse-dot');
        
                        // Reset và phát âm thanh mỗi lần có thông báo
                        sound.pause();
                        sound.currentTime = 0;
                        sound.play().catch(err => {
                            console.warn('Không phát được âm thanh:', err);
                        });
                    }
                })
                .catch(err => console.error("Lỗi khi check yêu cầu dịch truyện:", err));
        }
        
        // ✅ Gọi ngay sau khi load
        checkTranslatorNotification();
        
        // ✅ Gọi lại mỗi 10s
        setInterval(checkTranslatorNotification, 300000);
    </script>