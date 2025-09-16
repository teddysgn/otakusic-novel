<?php

use System\Libraries\Session;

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
.glow-behind {
  animation: softGlow 2s infinite ease-in-out;
}

</style>

<!--<div id="loader" class="fixed inset-0 flex items-center justify-center bg-[linear-gradient(to_right,_#79025d,_#000000,_#79025d)] z-[60]">-->
<!--    <div class="relative w-60 h-60 flex items-center justify-center">-->
      <!-- Glow đằng sau -->
<!--      <div class="absolute inset-0 rounded-full bg-pink-500 blur-2xl glow-behind z-0"></div>-->

      <!-- Logo -->
<!--      <img src="/public/uploads/logo/logo.png" alt="Logo" class="w-60 h-60 relative z-10" />-->
<!--    </div>-->
<!--</div>-->
<header class="header-container bg-opacity-90 shadow-lg sticky top-0 z-50 bg-dark/15">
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
                      <div class="face front">1</div>
                      <div class="face back">6</div>
                      <div class="face right">3</div>
                      <div class="face left">4</div>
                      <div class="face top">5</div>
                      <div class="face bottom">2</div>
                    </div>
                </div>
            </div>

            <nav class="hidden md:flex items-center space-x-6">
                <a href="<?php echo base_url(); ?>" class="text-theme-primary hover:text-primary transition font-medium">Trang chủ</a>

                <!-- Categories Dropdown -->
                <div class="dropdown">
                    <a href="#"
                        class="text-theme-primary hover:text-primary transition font-medium flex items-center">
                        Thể loại
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-1" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </a>
                    <div class="dropdown-content left-[-15rem] w-[45rem] h-[20rem] grid grid-cols-4 gap-2 overflow-y-auto overflow-x-auto chapter-dropdown">
                        <?php foreach ($data['categories'] as $category): ?>
                            <a href="<?php echo cat_url(htmlspecialchars($category['slug'])); ?>" class="dropdown-item hover:text-primary rounded-lg">
                                <span class="pl-2"><?php echo htmlspecialchars($category['name']) ?></span>
                            </a>
                        <?php endforeach; ?>

                    </div>
                </div>


                <a href="<?php echo base_url('about') ?>" class="text-theme-primary hover:text-primary transition font-medium">Giới thiệu</a>
                <a href="<?php echo base_url('otakufund') ?>" class="text-theme-primary hover:text-primary transition font-medium">OtakuFund</a>
            </nav>

            <div class="flex items-center space-x-2 relative">
                <!-- Search Icon and Input -->
                <form action="<?php echo base_url('tim-kiem'); ?>" method="GET">
                    <div class="search-container">
                        <div class="search-icon theme-toggle" id="search-toggle">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-theme-primary" fill="none"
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
                              class="top-2 right-2 bg-theme-secondary text-theme-primary px-4 py-2 !w-[250px] md:!w-[400px] rounded-full focus:outline-none ring-2 ring-primary"
                            />
                        
                            <div class="manga-tab-content absolute bg-black hidden shadow-lg rounded-lg mt-2 w-[250px] md:!w-[400px] overflow-y-auto"
                                 id="search-results">
                                <!-- Kết quả tìm kiếm -->
                            </div>
                        </div>

                        
                        
                    </div>
                </form>

                <?php $isLoggedIn = Session::get('user_id'); ?>
                <?php $userSession = Session::get('user'); ?>
                <div id="user-info-placeholder">
                   
                </div>


                <script>
                    fetch('<?php echo base_url('/api/users/info') ?>') // Route gọi controller ở trên
                        .then(res => res.json())
                          .then(data => {
                            document.getElementById('user-info-placeholder').innerHTML = data.html;
                        })
                </script>

                <script>
                    document.addEventListener("DOMContentLoaded", () => {
                        const toggleBtn = document.getElementById("user-menu-toggle");
                        const dropdown = document.getElementById("user-dropdown");

                        const isMobile = window.matchMedia("(max-width: 767px)").matches;

                        if (isMobile) {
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
                      fetch("<?= base_url('api/manga/random')?>")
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
                          alert("Đã xảy ra lỗi, vui lòng thử lại.");
                        });
                    }, 1000);
                  }
                </script>




                <!-- Mobile Menu Button -->
                <button id="mobile-menu-button" class="md:hidden text-theme-primary theme-toggle">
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

<!-- Mobile Menu -->
<div class="mobile-menu md:hidden" id="mobile-menu">
    <div class="mobile-menu-header header-container mx-auto px-4">
        <img src="/public/uploads/logo/logo.png" class="w-20" draggable='false' oncontextmenu='return false;'>
        <div class="mobile-menu-close" id="mobile-menu-close">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-theme-primary" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </div>
    </div>
    <div class="mobile-menu-content">
        <div class="mobile-menu-item">
            <a href="<?php echo base_url(); ?>" class="text-theme-primary hover:text-primary transition font-medium">Trang chủ</a>
        </div>
        <div class="mobile-menu-item">
            <div class="mobile-menu-toggle" id="categories-toggle">
                <span class="text-theme-primary hover:text-primary transition font-medium">Thể loại</span>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-theme-primary" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </div>
            <div class="mobile-submenu hidden max-h-96 overflow-y-auto custom-scrollbar" id="categories-submenu">
                <div class="grid grid-cols-3 md:grid-cols-4 gap-4">
                    <?php foreach ($data['categories'] as $category): ?>
                        <div class="mobile-submenu-item">
                            <a href="<?php echo cat_url(htmlspecialchars($category['slug'])); ?>"
                                class="text-theme-secondary hover:text-primary transition"><?php echo htmlspecialchars($category['name']) ?></a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <div class="mobile-menu-item">
            <a href="<?php echo base_url('about') ?>"
                class="text-theme-primary hover:text-primary transition font-medium">Giới thiệu</a>
        </div>
        <div class="mobile-menu-item">
            <a href="<?php echo base_url('contact') ?>"
                class="text-theme-primary hover:text-primary transition font-medium">Liên hệ</a>
        </div>
        <div class="mobile-menu-item">
            <a href="<?= base_url('user/profile') ?>?type=history"
                class="text-theme-primary hover:text-primary transition font-medium">Lịch sử</a>
        </div>
        <div class="mobile-menu-item">
            <a href="<?= base_url('user/profile') ?>?type=saved"
                class="text-theme-primary hover:text-primary transition font-medium">Đã lưu</a>
        </div>
        <div class="mobile-menu-item">
            <a href="<?= base_url('otakufund') ?>"
                class="text-theme-primary hover:text-primary transition font-medium">OtakuFund</a>
        </div>
        <div class="mt-6">
            <form action="<?= base_url('tim-kiem'); ?>" method="GET" class="grid grid-cols-[1fr_auto] gap-2">
                <!-- Ô nhập -->
                <div class="relative">
                    <input
                        type="text"
                        name="q"
                        placeholder="Tìm kiếm truyện..."
                        class="w-full h-full bg-white text-gray-800 placeholder-gray-400 border border-gray-300 rounded-full py-3 px-5 pr-12 shadow-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition"
                    >
                    <!-- Icon tìm kiếm -->
                    <button
                        type="submit"
                        class="absolute right-3 top-1/2 transform -translate-y-1/2 text-primary hover:text-primary-dark transition"
                        title="Tìm kiếm"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </button>
                </div>
        
                <!-- Nút submit chữ -->
                <button
                    type="submit"
                    class="h-full bg-primary text-white px-6 py-3 rounded-full hover:bg-primary-dark transition"
                >
                    Tìm kiếm
                </button>
            </form>
        </div>


    </div>
</div>

<!-- Toast thông báo -->
<div id="success-toast" style="z-index: 1000;" class="fixed top-4 right-4 bg-green-900 text-green-100 px-6 py-3 rounded-md shadow-lg flex items-center space-x-2 transform translate-y-20 opacity-0 pointer-events-none transition-all duration-500">
    <i id="toast-icon" class="fas fa-check-circle text-green-300"></i>
    <span id="toast-message">Chapter saved successfully!</span>
    <button class="ml-4 hover:text-white focus:outline-none" id="close-toast">
        <i id="toast-close-icon" class="fas fa-times text-green-300"></i>
    </button>
</div>

<script>
    $(document).ready(function() {
        // Bắt sự kiện khi người dùng nhập vào input
        $('#search-input').on('input', function() {
            var searchQuery = $(this).val();  // Lấy giá trị từ input
    
            // Nếu input không rỗng
            if (searchQuery.length > 0) {  // Cần ít nhất 1 ký tự để thực hiện tìm kiếm
    // Trước khi gửi request, hiển thị thông báo "Đang tìm kiếm..."
    document.getElementById('search-results').classList.remove('hidden');

    // Sử dụng fetch để gửi request
    fetch('<?= base_url('api/manga/search/')?>?q=' + encodeURIComponent(searchQuery), {
        method: 'GET'
    })
    .then(response => {
        if (!response.ok) {
            // Nếu có lỗi trong request (status khác 2xx), ném lỗi
            throw new Error('Có lỗi xảy ra trong quá trình tìm kiếm.');
        }
        return response.json();  // Chuyển dữ liệu nhận được thành JSON
    })
    .then(data => {
        if (data.data && Array.isArray(data.data) && data.data.length > 0) {
            document.getElementById('search-results').classList.add('h-[450px]', 'md:h-[600px]');
            const mangas = data.data;
            let output = '';

            // Duyệt qua dữ liệu manga và tạo HTML
            mangas.forEach(manga => {
                output += `
                    <a href="/chi-tiet/${manga.slug}" class="flex items-center gap-3 hover:bg-dark/50 p-2 rounded transition" title="${manga.name}">
                        <img loading="lazy" src="/public/uploads/manga/${manga.slug}/${manga.thumb_url}" alt="${manga.name}" class="w-16 h-20 object-cover rounded shrink-0">
                        <div>
                            <h3 class="font-semibold text-white line-clamp-2">${manga.name}</h3>
                            <p class="text-sm text-gray-400 line-clamp-2">${manga.categories}</p>
                            <div class="flex items-center mt-1">
                                <span class="text-primary"><i class="fa-solid fa-eye"></i></span>
                                <span class="text-xs text-gray-400 ml-2">${manga.view_count.toLocaleString()}</span>
                            </div>
                        </div>
                    </a>`;
            });

            // Chèn kết quả tìm kiếm vào #search-results
            document.getElementById('search-results').innerHTML = output;
        } else {
            document.getElementById('search-results').classList.remove('h-[450px]', 'md:h-[600px]');
            document.getElementById('search-results').classList.add('h-fit');
            document.getElementById('search-results').innerHTML = `<div class="overflow-hidden rounded-xl bg-pink-100 p-6 text-pink-600 shadow-md ">
                                                                    <div class="flex flex-col items-start justify-between gap-4 md:flex-row md:items-center">
                                                                        <div class="flex items-center">
                                                                            <div class="mr-4 flex h-10 w-10 items-center justify-center rounded-full bg-white/20 backdrop-blur-sm">
                                                                                <svg
                                                                                    xmlns="http://www.w3.org/2000/svg"
                                                                                    width="24"
                                                                                    height="24"
                                                                                    viewBox="0 0 24 24"
                                                                                    fill="none"
                                                                                    stroke="currentColor"
                                                                                    stroke-width="2"
                                                                                    stroke-linecap="round"
                                                                                    stroke-linejoin="round"
                                                                                    class="lucide lucide-search h-4 w-4">
                                                                                    <circle cx="11" cy="11" r="8"></circle>
                                                                                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                                                                </svg>
                                                                            </div>
                                                                            <div>
                                                                                <p class="mt-1 max-w-2xl font-semibold">Không tìm thấy kết quả phù hợp</p>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>`;
        }
    })
    .catch(error => {
        console.log('Có lỗi xảy ra: ' + error);
        document.getElementById('search-results').innerHTML = 'Đã có lỗi xảy ra. Vui lòng thử lại.';
    });
} else {
    // Nếu input rỗng hoặc ít hơn 1 ký tự, xóa kết quả
    document.getElementById('search-results').innerHTML = '';
    document.getElementById('search-results').classList.add('hidden');  // Ẩn lại kết quả tìm kiếm khi input rỗng
}

        });
    });


</script>

<script>
    //thông báo toast
    function showToast(message, type = 'success') {
        const toast = document.getElementById('success-toast');
        const toastMessage = document.getElementById('toast-message');
        const toastIcon = document.getElementById('toast-icon');
        const closeIcon = document.getElementById('toast-close-icon');

        if (!toast || !toastMessage || !toastIcon || !closeIcon) return;

        toastMessage.textContent = message;

        toast.classList.remove('bg-green-900', 'text-green-100', 'bg-red-900', 'text-red-100');
        toastIcon.className = '';
        closeIcon.className = 'fas fa-times';

        if (type === 'error') {
            toast.classList.add('bg-red-900', 'text-red-100');
            toastIcon.classList.add('fas', 'fa-times-circle', 'text-red-300');
            closeIcon.classList.add('text-red-300');
        } else {
            toast.classList.add('bg-green-900', 'text-green-100');
            toastIcon.classList.add('fas', 'fa-check-circle', 'text-green-300');
            closeIcon.classList.add('text-green-300');
        }

        toast.classList.remove("translate-y-20", "opacity-0", "pointer-events-none");
        toast.classList.add("translate-y-0", "opacity-100");

        setTimeout(() => {
            toast.classList.remove("translate-y-0", "opacity-100");
            toast.classList.add("translate-y-20", "opacity-0", "pointer-events-none");
        }, 5000);
    }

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
    
    fetch("<?= base_url('api/users/notification/'); ?>")
      .then(res => res.json())
      .then(data => {
          console.log(data);
        if (Array.isArray(data) && data.length > 0) {
          data.forEach(item => {
            showToast(item.message, "success");
          });
        }
      })
      .catch(err => {
        console.error("Lỗi khi lấy thông báo:", err);
      });
</script>
<script>
    window.addEventListener('load', () => {
      setTimeout(() => {
        document.getElementById('loader').classList.add('hidden');
      }, 1000); // giả lập tải trong 1 giây
    });
</script>