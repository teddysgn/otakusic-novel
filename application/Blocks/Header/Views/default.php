<?php
    use System\Libraries\Session;
    
    $logged = Session::get('user');
    $designer = false;
    if(!empty($logged)){
        $designer = Session::get('user')['role'] == 'designer' ? true : false;
    }
    
    $homeLabel          = 'Trang chủ';
    $categoriesLabel    = 'Thể loại';
    $aboutLabel         = 'Giới thiệu';
    $translatorLabel    = 'Dịch giả';
    $contactLabel       = 'Liên hệ';
    $accountLabel       = 'Tài khoản';
    $historyLabel       = 'Lịch sử';
    $savedLabel         = 'Đã lưu';
    $LogoutLabel        = 'Đăng xuất';
    
    if($designer){
        $homeLabel          = 'Home';
        $categoriesLabel    = 'Categories';
        $aboutLabel         = 'About';
        $translatorLabel    = 'Translator';
        $contactLabel       = 'Contact';
        $accountLabel       = 'Account';
        $historyLabel       = 'History';
        $savedLabel         = 'Saved';
        $LogoutLabel        = 'Logout';
    }
    
    
    ?>
<style>
    @media (min-width: 768px) {
    #user-menu-container:hover #user-dropdown {
    display: block !important;
    opacity: 1 !important;
    pointer-events: auto !important;
    }
    }
</style>
<style>
    .scene {
        width: 40px;
        height: 40px;
        perspective: 300px;
    }
    .cube {
        width: 100%;
        height: 100%;
        position: relative;
        transform-style: preserve-3d;
        transition: transform 0.4s ease-in-out;
    }
    .face {
        position: absolute;
        width: 40px;
        height: 40px;
        background: #e834d1;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 0.875rem; /* Giảm chút cho cân đối */
        font-weight: bold;
        color: white;
        border-radius: 8px;
        box-shadow: 0 0 4px rgba(0, 0, 0, 0.15);
    }
    /* Mỗi mặt dịch ra 20px = 40px / 2 */
    .front  { transform: rotateY(  0deg) translateZ(20px); }
    .back   { transform: rotateY(180deg) translateZ(20px); }
    .right  { transform: rotateY( 90deg) translateZ(20px); }
    .left   { transform: rotateY(-90deg) translateZ(20px); }
    .top    { transform: rotateX( 90deg) translateZ(20px); }
    .bottom { transform: rotateX(-90deg) translateZ(20px); }
    @keyframes softGlow {
        0%, 100% {
            opacity: 0.6;
            box-shadow: 0 0 30px 10px #e834d1;
        }
        50% {
            opacity: 1;
            box-shadow: 0 0 60px 25px #e834d1;
        }
    }
    /*.glow-behind {*/
    /*    animation: softGlow 2s infinite ease-in-out;*/
    /*}*/
    
    /*.marquee-track {*/
    /*    display: inline-flex;*/
    /*    white-space: nowrap;*/
    /*    animation: marqueeLoop 15s linear infinite;*/
    /*}*/
    
    /*.marquee-track span {*/
    /*    margin: 0 2rem;*/
    /*}*/
    
    /*@keyframes marqueeLoop {*/
    /*    0% {*/
    /*        transform: translateX(0);*/
    /*    }*/
    /*    100% {*/
    /*        transform: translateX( -50% );*/
    /*    }*/
    /*}*/


</style>
<!--<div id="loader" class="fixed inset-0 flex items-center justify-center bg-[linear-gradient(to_right,_#79025d,_#000000,_#79025d)] z-[60]">-->
<!--    <div class="relative w-60 h-60 flex items-center justify-center">-->
<!-- Glow đằng sau -->
<!--      <div class="absolute inset-0 rounded-full bg-blue-500 blur-2xl glow-behind z-0"></div>-->
<!-- Logo -->
<!--      <img src="/public/uploads/logo/logo.png" alt="Logo" class="w-60 h-60 relative z-10" />-->
<!--    </div>-->
<!--</div>-->
<!--<div id="top-marquee" -->
<!--     class="fixed top-0 left-0 w-full bg-gradient-to-r from-blue-600 via-orange-500 to-blue-600 text-white py-2 font-bold text-sm overflow-hidden cursor-pointer z-[100]">-->
<!--    <div class="marquee-track">-->
<!--        <span>Chúc mừng các bạn nhận khung nha</span>-->
<!--        <span>Chúc mừng các bạn nhận khung nha</span>-->
<!--        <span>Chúc mừng các bạn nhận khung nha</span>-->
<!--        <span>Chúc mừng các bạn nhận khung nha</span>-->
<!--        <span>Chúc mừng các bạn nhận khung nha</span>-->
<!--        <span>Chúc mừng các bạn nhận khung nha</span>-->
<!--        <span>Chúc mừng các bạn nhận khung nha</span>-->
<!--        <span>Chúc mừng các bạn nhận khung nha</span>-->
<!--    </div>-->
<!--</div>-->


<div class="flex justify-center mt-2">
    <div id="alert-box" class="flex items-center justify-between bg-blue-100 border border-blue-400 text-blue-500 px-4 py-3 rounded-lg shadow-md w-full m-4 transition duration-500 ease-in-out" role="alert">
        <div class="flex gap-2 items-center">
            <span class="text-xl mr-3"><i class="fa-solid fa-circle-info"></i></span>
            <div>
                <span class="flex-1">Otakusic đang tìm kiếm các nhóm dịch PLN hoặc CLN đăng lên web!!!</span><br>
                <span class="flex-1"><strong>Đăng ký: </strong> Tạo tài khoản và gửi thông tin nhóm dịch hoặc liên hệ tại <u><a href="https://www.facebook.com/groups/otakusicgiacmowibu/">Fanpage Facebook</a></u></span>
            </div>
        </div>
        <button type="button" class="ml-4 text-primary text-4xl font-bold hover:text-blue-400 focus:outline-none" onclick="closeAlert()" aria-label="Close">
        &times;
        </button>
    </div>
</div>
<header class="header-container bg-opacity-90 shadow-lg sticky top-0 z-40 bg-white/15">
    <div class="mx-auto px-4">
        <div class="flex justify-between items-center h-16">
            <div class="flex items-center gap-4" id="logo-header">
                <a href="<?php echo base_url(); ?>" class="flex items-center">
                    <div class="text-primary font-bold text-2xl">
                        <img src="/public/uploads/logo/logo.png" class="w-20" draggable='false' oncontextmenu='return false;'>
                    </div>
                </a>
                <div class="scene cursor-pointer" onclick="rollDice()">
                    <div class="cube" id="dice">
                        <!--<div class="face front"><img src="https://cdn-icons-png.flaticon.com/128/10826/10826863.png" alt="1"></div>-->
                        <div class="face front">1</div>
                        <div class="face back">6</div>
                        <div class="face right">3</div>
                        <div class="face left">4</div>
                        <div class="face top">5</div>
                        <div class="face bottom">2</div>
                    </div>
                </div>
            </div>
            <nav class="hidden xl:flex items-center space-x-6">
                <a href="<?php echo base_url(); ?>" class="text-white hover:text-primary transition font-medium"><?= $homeLabel; ?></a>
                <!-- Categories Dropdown -->
                <div class="dropdown">
                    <a href="#"
                        class="text-white hover:text-primary transition font-medium flex items-center">
                        <?= $categoriesLabel; ?>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-1" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </a>
                    <div class="dropdown-content left-[-15rem] w-[45rem] h-[20rem] grid grid-cols-4 gap-2 overflow-y-auto overflow-x-auto chapter-dropdown bg-dark">
                        <?php foreach ($data['categories'] as $category): ?>
                        <a href="<?php echo cat_url(htmlspecialchars($category['slug'])); ?>" class="text-white dropdown-item hover:text-white hover:bg-blue-400 rounded-lg">
                            <span class="pl-2"><?php echo htmlspecialchars($category['name']) ?></span>
                        </a>
                        <?php endforeach; ?>
                    </div>
                </div>
                <a href="<?php echo base_url('about') ?>" class="text-white hover:text-primary transition font-medium"><?= $aboutLabel; ?></a>
                <a href="<?php echo base_url('otakufund') ?>" class="text-white hover:text-primary transition font-medium">OtakuFund</a>
                <a href="<?php echo base_url('dich-gia') ?>" class="text-white hover:text-primary transition font-medium"><?= $translatorLabel; ?></a>
                <a href="<?php echo base_url('dac-quyen-hoi-vien') ?>" class="text-white hover:text-primary transition font-medium">Đặc quyền</a>
                <a href="<?php echo base_url('auction') ?>" class="text-white hover:text-primary transition font-medium">Đấu giá</a>
            </nav>
            <div class="flex items-center space-x-2 relative">
                <!-- Search Icon and Input -->
                <form action="<?php echo base_url('tim-kiem'); ?>" method="GET">
                    <div class="search-container">
                        <div class="search-icon theme-toggle" id="search-toggle">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                        <div id="search-wrapper"
                            class="absolute top-0 right-12 opacity-0 pointer-events-none translate-x-[20px] transition-all duration-300 ease-in-out z-50">
                            <input
                                type="text"
                                id="search-input"
                                name="q"
                                placeholder="Tìm kiếm truyện..."
                                class="top-2 right-2 bg-white text-dark px-4 py-2 !w-[250px] md:!w-[400px] rounded-full focus:outline-none ring-2 ring-primary"
                                />
                            <div class="novel-tab-content absolute bg-black hidden shadow-lg rounded-lg mt-2 w-[250px] md:!w-[400px] overflow-y-auto"
                                id="search-results">
                                <!-- Kết quả tìm kiếm -->
                            </div>
                        </div>
                    </div>
                </form>
                <?php $isLoggedIn = Session::get('user_id'); ?>
                <?php $userSession = Session::get('user'); ?>
                <div class="p-2 pl-0 m-0 relative" id="box-noti">
                    <a href="javascript:void(0)" class="btn-noti">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path d="M12 10.5195C11.59 10.5195 11.25 10.1795 11.25 9.76945V6.43945C11.25 6.02945 11.59 5.68945 12 5.68945C12.41 5.68945 12.75 6.02945 12.75 6.43945V9.76945C12.75 10.1895 12.41 10.5195 12 10.5195Z" fill="#ffffff"></path>
                            <path d="M12.0208 20.3502C9.44084 20.3502 6.87084 19.9402 4.42084 19.1202C3.51084 18.8202 2.82084 18.1702 2.52084 17.3502C2.22084 16.5302 2.32084 15.5902 2.81084 14.7702L4.08084 12.6502C4.36084 12.1802 4.61084 11.3002 4.61084 10.7502V8.65023C4.61084 4.56023 7.93084 1.24023 12.0208 1.24023C16.1108 1.24023 19.4308 4.56023 19.4308 8.65023V10.7502C19.4308 11.2902 19.6808 12.1802 19.9608 12.6502L21.2308 14.7702C21.7008 15.5502 21.7808 16.4802 21.4708 17.3302C21.1608 18.1802 20.4808 18.8302 19.6208 19.1202C17.1708 19.9502 14.6008 20.3502 12.0208 20.3502ZM12.0208 2.75023C8.76084 2.75023 6.11084 5.40023 6.11084 8.66023V10.7602C6.11084 11.5702 5.79084 12.7402 5.37084 13.4302L4.10084 15.5602C3.84084 15.9902 3.78084 16.4502 3.93084 16.8502C4.08084 17.2502 4.42084 17.5502 4.90084 17.7102C9.50084 19.2402 14.5608 19.2402 19.1608 17.7102C19.5908 17.5702 19.9208 17.2502 20.0708 16.8302C20.2308 16.4102 20.1808 15.9502 19.9508 15.5602L18.6808 13.4402C18.2608 12.7502 17.9408 11.5802 17.9408 10.7702V8.67023C17.9308 5.40023 15.2808 2.75023 12.0208 2.75023Z" fill="#ffffff"></path>
                            <path d="M11.9999 22.9003C10.9299 22.9003 9.87992 22.4603 9.11992 21.7003C8.35992 20.9403 7.91992 19.8903 7.91992 18.8203H9.41992C9.41992 19.5003 9.69992 20.1603 10.1799 20.6403C10.6599 21.1203 11.3199 21.4003 11.9999 21.4003C13.4199 21.4003 14.5799 20.2403 14.5799 18.8203H16.0799C16.0799 21.0703 14.2499 22.9003 11.9999 22.9003Z" fill="#ffffff"></path>
                        </svg>
                        
                        <span id="notiBadge" class="absolute top-1 right-1 w-3 h-3 bg-red-500 rounded-full hidden animate-pulse"></span>
                    </a>
                    
                    <div id="notificationModal" class="absolute top-full mt-2 left-1/2 -translate-x-1/2 w-80 bg-[#1e1e1e] border border-gray-300 rounded-lg shadow-lg p-4 z-50 hidden">
                        <div class="flex justify-between items-center mb-3">
                            <h2 class="text-base font-semibold text-white">Thông báo</h2>
                            <button id="closeModalNotification" class="text-gray-200 hover:text-white text-lg">&times;</button>
                        </div>
                
                        <!-- Nội dung thông báo -->
                        <div id="notificationList" class="space-y-4 max-h-96 overflow-y-auto">
                            <!-- Danh sách thông báo sẽ được đổ vào đây -->
                        </div>
                    </div>
                </div>
                <div id="user-info-placeholder">
                </div>
                <script>
                    function fetchUserInfoWithRetry(retries) {
                        fetch('/api/users/info')
                            .then(res => {
                                if (!res.ok) throw new Error("Lỗi response");
                                return res.json();
                            })
                            .then(data => {
                                if (data.html) {
                                    document.getElementById('user-info-placeholder').innerHTML = data.html;
                                }
                            })
                            .catch(err => {
                                console.error("Lỗi khi tải thông tin người dùng:", err);
                                if (retries > 0) {
                                    setTimeout(() => fetchUserInfoWithRetry(retries - 1), 1000); // Thử lại sau 1s
                                }
                            });
                    }
                    
                    document.addEventListener('DOMContentLoaded', () => {
                        fetchUserInfoWithRetry(3); // Gọi API với tối đa 3 lần thử
                    });
                </script>
                <script>
                    function closeAlert() {
                      const alert = document.getElementById('alert-box');
                      alert.classList.add('opacity-0', 'scale-90');
                      setTimeout(() => alert.remove(), 500); // khớp duration 500ms
                    }
                </script>
                <script>
                    document.addEventListener("DOMContentLoaded", () => {
                        const toggleBtn = document.getElementById("user-menu-toggle");
                        const dropdown = document.getElementById("user-dropdown");
                    
                        const isMobile = window.matchMedia("(max-width: 767px)").matches;
                    
                        if (isMobile && toggleBtn && dropdown) {
                            toggleBtn.addEventListener("click", (e) => {
                                e.stopPropagation();
                                dropdown.classList.toggle("hidden");
                            });
                    
                            document.addEventListener("click", () => {
                                dropdown.classList.add("hidden");
                            });
                    
                            dropdown.addEventListener("click", (e) => {
                                e.stopPropagation();
                            });
                        }
                    });
                    
                </script>
                <script>
                    function rollDice() {
                      const dice = document.getElementById("dice");
                    
                      // Hiệu ứng quay nhanh ban đầu
                      let interval = setInterval(() => {
                        const randX = Math.floor(Math.random() * 360);
                        const randY = Math.floor(Math.random() * 360);
                        dice.style.transition = "transform 0.15s linear";
                        dice.style.transform = `rotateX(${randX}deg) rotateY(${randY}deg)`;
                      }, 100);
                    
                      // Sau 1 giây, dừng quay và gọi AJAX
                      setTimeout(() => {
                        clearInterval(interval);
                    
                        // Gọi AJAX đến PHP để lấy phần tử ngẫu nhiên
                        fetch("/api/novel/random")
                          .then(response => response.json())
                          .then(data => {
                            const slug = data.slug;
                    
                            // Chọn ngẫu nhiên số xúc xắc để hiển thị mặt đúng
                            const roll = Math.floor(Math.random() * 6) + 1;
                    
                            let x = 0, y = 0;
                            switch (roll) {
                              case 1: x = 0; y = 0; break;
                              case 2: x = 90; y = 0; break;
                              case 3: x = 0; y = -90; break;
                              case 4: x = 0; y = 90; break;
                              case 5: x = -90; y = 0; break;
                              case 6: x = 180; y = 0; break;
                            }
                    
                            const finalX = x + 720;
                            const finalY = y + 720;
                    
                            // Quay xúc xắc về mặt cuối cùng
                            dice.style.transition = "transform 1s ease-out";
                            dice.style.transform = `rotateX(${finalX}deg) rotateY(${finalY}deg)`;
                    
                            // Đợi xúc xắc quay xong rồi chuyển trang (~1.2s)
                            setTimeout(() => {
                              window.location.href = `<?= base_url() ?>/chi-tiet/${encodeURIComponent(slug)}`;
                            }, 1200);
                          })
                          .catch(error => {
                            console.error("Lỗi khi gọi AJAX:", error);
                          });
                      }, 1000);
                    }
                    document.addEventListener("DOMContentLoaded", () => {
                    const mobileMenu = document.getElementById("mobile-menu");
                    const openBtn = document.getElementById("mobile-menu-button");
                    const closeBtn = document.getElementById("mobile-menu-close");
                
                    // mở menu
                    openBtn.addEventListener("click", () => {
                        mobileMenu.classList.remove("translate-x-full", "opacity-0");
                        mobileMenu.classList.add("translate-x-0", "opacity-100");
                    });
                
                    // đóng menu
                    closeBtn.addEventListener("click", () => {
                        mobileMenu.classList.remove("translate-x-0", "opacity-100");
                        mobileMenu.classList.add("translate-x-full", "opacity-0");
                    });
                });

                </script>
                
                <!--Lấy thông báo mới -->
                <script>
                    function fetchNotificationWithRetry(retries = 3) {
                        fetch('/api/users/newNotification')
                            .then(response => response.json())
                            .then(data => {
                                const badge = document.getElementById('notiBadge');
                                if (!badge) return;
                    
                                // Nếu data là mảng và có ít nhất 1 phần tử → hiển thị chấm đỏ
                                if (Array.isArray(data) && data.length > 0) {
                                    badge.classList.remove('hidden');
                                } else {
                                    badge.classList.add('hidden');
                                }
                            })
                            .catch(error => {
                                console.error('Lỗi khi lấy thông báo mới:', error);
                                if (retries > 0) {
                                    setTimeout(() => fetchUserInfoWithRetry(retries - 1), 1000);
                                }
                            });
                    }
                    
                    document.addEventListener('DOMContentLoaded', () => {
                        fetchNotificationWithRetry(3);
                    });
                </script>
                
                <!--Hiển thị thông báo -->
                <script>
                    const notiBtn = document.querySelector('.btn-noti');
                    const boxNoti = document.getElementById('box-noti');
                    const modal = document.getElementById('notificationModal');
                    const closeModalNotification = document.getElementById('closeModalNotification');
                    const notificationList = document.getElementById('notificationList');
                
                    let hasFetchedNotifications = false;
                
                    notiBtn.addEventListener('click', async (e) => {
                        e.stopPropagation();
                        document.getElementById('notiBadge').classList.add('hidden');
                        modal.classList.toggle('hidden');
                
                        if (!hasFetchedNotifications && !modal.classList.contains('hidden')) {
                            try {
                                const response = await fetch('/api/users/notification');
                                const data = await response.json();
                
                                notificationList.innerHTML = '';
                
                                if (data.length === 0) {
                                    notificationList.innerHTML = '<p class="text-sm text-gray-200">Không có thông báo nào.</p>';
                                } else {
                                    data.forEach(noti => {
                                        const notiItem = document.createElement('div');
                                        notiItem.className = 'border-b pb-2 mb-2';
                                    
                                        // Thêm class font-bold nếu chưa đọc
                                        const messageFontClass = noti.is_read === 0 ? 'font-bold' : 'font-normal';
                                    
                                        if (noti.type === 'new_chapter') {
                                            notiItem.innerHTML = `
                                                <a href="/chi-tiet/${noti.novel_slug}" class="flex items-start gap-3">
                                                    <img src="/public/uploads/novel/${noti.novel_slug}/${noti.novel_thumb}" alt="${noti.novel_name}" class="w-16 h-20 object-cover rounded" />
                                                    <div class="flex-1">
                                                        <p class="text-sm text-gray-300 ${messageFontClass}">${noti.message}</p>
                                                        <p class="text-[11px] text-gray-600 mt-1">${timeAgo(noti.created_at)}</p>
                                                    </div>
                                                </a>
                                            `;
                                        } else if (noti.type === 'comment' || noti.type === 'reply') {
                                            const messageFontClass = noti.is_read === 0 ? 'font-bold' : '';
                                            const commentLink = noti.chapter_slug !== null
                                                ? `/doc-truyen/${noti.novel_slug}/chuong-${noti.chapter_slug}`
                                                : `/chi-tiet/${noti.novel_slug}`;
                                        
                                            notiItem.innerHTML = `
                                                <a href="${commentLink}" class="flex items-start gap-3">
                                                    <img src="/public/uploads/home/comment.png" alt="Bình luận" class="w-16 h-20 object-contain rounded" />
                                                    <div class="flex-1">
                                                        <p class="text-sm text-gray-300 ${messageFontClass}">${noti.message}</p>
                                                        <p class="text-[11px] text-gray-600 mt-1">${timeAgo(noti.created_at)}</p>
                                                    </div>
                                                </a>
                                            `;
                                        } else if (noti.type === 'notification' || noti.type === 'register') {
                                            notiItem.innerHTML = `
                                                <div class="flex items-start gap-3">
                                                    <img src="/public/uploads/logo/logo.png" alt="Thông báo hệ thống" class="w-16 h-16 object-contain rounded" />
                                                    <div class="flex-1">
                                                        <p class="text-sm text-gray-300 ${messageFontClass}">${noti.message}</p>
                                                        <p class="text-[11px] text-gray-600 mt-1">${timeAgo(noti.created_at)}</p>
                                                    </div>
                                                </div>
                                            `;
                                        } else {
                                            notiItem.innerHTML = `
                                                <div>
                                                    <p class="text-sm text-gray-300 ${messageFontClass}">${noti.message}</p>
                                                    <p class="text-[11px] text-gray-600 mt-1">${timeAgo(noti.created_at)}</p>
                                                </div>
                                            `;
                                        }
                                    
                                        notificationList.appendChild(notiItem);
                                    });
                                }
                
                                hasFetchedNotifications = true;
                            } catch (error) {
                                console.error('Lỗi khi tải thông báo:', error);
                                notificationList.innerHTML = '<p class="text-sm text-red-500">Lỗi khi tải thông báo.</p>';
                            }
                        }
                    });
                
                    window.addEventListener('click', (e) => {
                        if (!boxNoti.contains(e.target)) {
                            modal.classList.add('hidden');
                        }
                    });
                
                    closeModalNotification.addEventListener('click', () => {
                        modal.classList.add('hidden');
                    });
                
                    window.addEventListener('click', (e) => {
                        if (e.target === modal) {
                            modal.classList.add('hidden');
                        }
                    });
                
                    // ➕ Hàm tính thời gian tương đối từ thời điểm được tạo
                    function timeAgo(dateString) {
                        const now = new Date();
                        const then = new Date(dateString);
                        const diffMs = now - then;
                
                        const seconds = Math.floor(diffMs / 1000);
                        const minutes = Math.floor(seconds / 60);
                        const hours = Math.floor(minutes / 60);
                        const days = Math.floor(hours / 24);
                
                        if (seconds < 60) return 'Vừa xong';
                        if (minutes < 60) return `${minutes} phút trước`;
                        if (hours < 24) return `${hours} giờ trước`;
                        if (days < 7) return `${days} ngày trước`;
                
                        // Nếu quá 1 tuần, hiển thị ngày/tháng
                        return then.toLocaleDateString('vi-VN', {
                            day: '2-digit',
                            month: '2-digit',
                            year: 'numeric',
                        });
                    }
                </script>
                
                
                <!-- Mobile Menu Button -->
                <button id="mobile-menu-button" class="xl:hidden text-white theme-toggle">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>
    </div>
</header>

<div class="mobile-menu xl:hidden transform translate-x-full overflow-y-auto" id="mobile-menu">
    <div class="mobile-menu-header header-container mx-auto px-4 flex items-center justify-between">
        <img src="/public/uploads/logo/logo.png" class="w-20" draggable="false" oncontextmenu="return false;">
        <div class="mobile-menu-close" id="mobile-menu-close">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M6 18L18 6M6 6l12 12" />
            </svg>
        </div>
    </div>

    <!-- User Info -->
    <div class="text-white rounded-xl p-4 mt-3">
        
        <!-- Menu account -->
        <div class="grid grid-cols-2 gap-3 mt-3 text-center">
            <a href="<?= base_url('user/profile') ?>" class="bg-primary py-3 rounded-lg"><i class="fa-solid fa-user"></i> Tài khoản</a>
            <a href="<?= base_url('user/profile') ?>?type=saved" class="bg-primary py-3 rounded-lg"><i class="fa-solid fa-heart"></i> Yêu thích</a>
            <a href="<?= base_url('user/profile') ?>?type=history" class="bg-primary py-3 rounded-lg"><i class="fa-solid fa-history"></i> Lịch sử</a>
            <a href="<?= base_url('user/profile') ?>?type=notification" class="bg-primary py-3 rounded-lg"><i class="fa-solid fa-bell"></i> Thông báo</a>
            <a href="<?= base_url('logout') ?>" class="col-span-2 bg-red-500 py-2 rounded-lg"><i class="fa-solid fa-arrow-right-from-bracket rotate-180"></i> Đăng xuất</a>
        </div>
    </div>

    <!-- Navigation -->
    <div class="text-white mt-4 rounded-xl p-4 space-y-3">
        <div class="mobile-menu-item">
            <div class="mobile-menu-toggle" id="categories-toggle">
                <span class="text-white hover:text-primary transition font-medium"><?= $categoriesLabel; ?></span>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-white" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </div>
            <div class="mobile-submenu hidden max-h-96 overflow-y-auto custom-scrollbar pt-3" id="categories-submenu">
                <div class="grid grid-cols-3 md:grid-cols-4 gap-4">
                    <?php foreach ($data['categories'] as $category): ?>
                    <div class="mobile-submenu-item">
                        <a href="<?php echo cat_url(htmlspecialchars($category['slug'])); ?>"
                            class="text-white hover:text-primary transition"><?php echo htmlspecialchars($category['name']) ?></a>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <div class="grid grid-cols-2 gap-3 mt-3">
            <div class="mobile-menu-item text-white"><a href="<?= base_url('dich-gia') ?>" class="block">Dịch giả</a></div>
            <div class="mobile-menu-item text-white"><a href="<?= base_url('dac-quyen-hoi-vien') ?>" class="block">Đặc quyền</a></div>
            <div class="mobile-menu-item text-white"><a href="<?= base_url('otakufund') ?>" class="block">Otakufund</a></div>
            <div class="mobile-menu-item text-white"><a href="<?= base_url('auction') ?>" class="block">Đấu giá</a></div>
            <div class="mobile-menu-item text-white"><a href="<?= base_url('about') ?>" class="block">Giới thiệu</a></div>
            <div class="mobile-menu-item text-white"><a href="<?= base_url('contact') ?>" class="block">Liên hệ</a></div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function () {
        $('#search-input').on('input', function () {
            const query = $(this).val();
            const searchResults = document.getElementById('search-results');
    
            if (query.length > 0) {
                searchResults.classList.remove('hidden');
                fetchSearchWithRetry(query, 3); // Gọi API với tối đa 3 lần thử
            } else {
                searchResults.innerHTML = '';
                searchResults.classList.add('hidden');
            }
        });
    
        function fetchSearchWithRetry(query, retries) {
            fetch('/api/novel/search?q=' + encodeURIComponent(query), { method: 'GET' })
                .then(res => {
                    if (!res.ok) throw new Error("Response lỗi");
                    return res.json();
                })
                .then(data => {
                    const searchResults = document.getElementById('search-results');
                    if (data.data && Array.isArray(data.data) && data.data.length > 0) {
                        searchResults.classList.add('h-[450px]', 'md:h-[600px]');
                        let output = '';
                        data.data.forEach(novel => {
                            output += `
                                <a href="/chi-tiet/${novel.slug}" class="flex items-center gap-3 hover:bg-dark/50 p-2 rounded transition" title="${novel.name}">
                                    <img loading="lazy" src="/public/uploads/novel/${novel.slug}/${novel.thumb_url}" alt="${novel.name}" class="w-16 h-20 object-cover rounded shrink-0">
                                    <div>
                                        <h3 class="font-semibold text-white line-clamp-2">${novel.name}</h3>
                                        <p class="text-sm text-gray-400 line-clamp-2">${novel.categories}</p>
                                        <div class="flex items-center mt-1">
                                            <span class="text-primary"><i class="fa-solid fa-eye"></i></span>
                                            <span class="text-xs text-gray-400 ml-2">${novel.view_fake.toLocaleString()}</span>
                                        </div>
                                    </div>
                                </a>`;
                        });
                        searchResults.innerHTML = output;
                    } else {
                        searchResults.classList.remove('h-[450px]', 'md:h-[600px]');
                        searchResults.classList.add('h-fit');
                        searchResults.innerHTML = `<div class="overflow-hidden rounded-xl bg-blue-100 p-6 text-blue-600 shadow-md">
                                                        <div class="flex items-start gap-4">
                                                            <div class="h-10 w-10 flex justify-center items-center rounded-full bg-white/20">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" stroke="currentColor" fill="none" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                                                            </div>
                                                            <p class="font-semibold">Không tìm thấy kết quả phù hợp</p>
                                                        </div>
                                                    </div>`;
                    }
                })
                .catch(error => {
                    console.error("Lỗi tìm kiếm:", error);
                    if (retries > 0) {
                        setTimeout(() => fetchSearchWithRetry(query, retries - 1), 1000);
                    } else {
                        document.getElementById('search-results').innerHTML = 'Đã có lỗi xảy ra. Vui lòng thử lại.';
                    }
                });
        }
    });
</script>
<script>
    window.addEventListener('load', () => {
        setTimeout(() => {
            const loader = document.getElementById('loader');
            if (loader) {
                loader.classList.add('hidden');
            }
        }, 1000);
    });
</script>