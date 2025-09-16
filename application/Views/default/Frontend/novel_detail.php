<?php
    namespace System\Libraries;
?>
<!DOCTYPE html>
<html lang="en">

<?php
    Render::block('head', [
            'layout' => 'default', 
            'title' => $title,
            'schema' => [
                'description'   => 'Đọc truyện ' . $novel['name'] . ' tại Otakusic. ' .$novel['content'],
                'image'         => '/public/uploads/logo/logo.png',
                'url'           => novel_detail($novel['slug']),
                'type'          => 'article'
            ]
        ]);
?>

<style>
    @keyframes spin {
      to { transform: rotate(360deg); }
    }
    .animate-spin {
      animation: spin 1s linear infinite;
    }
</style>


<body class="min-h-screen chapter-dropdown inset-0 bg-[#1e1e1e] z-0">
    <?php Render::block('Api', ['layout' => 'view', 'slug' => $novel['slug'], 'chapter_id' => '']); ?>
    <!-- Header -->
    <?php
        Render::block('header', ['layout' => 'default']);
    ?>

    <div class="relative w-full h-max overflow-hidden">
        <div class="absolute inset-0 w-full h-full bg-cover bg-center blur-sm" style=" filter: brightness(0.4); background-image: url('<?php echo novel_image($novel['thumb_url'], $novel['slug']); ?>');"></div>
        <div class="absolute inset-0 banner-gradient"></div>

        <div class="relative z-10 container mx-auto flex justify-center md:justify-start items-center px-4 py-6 flex items-start h-full my-auto">
            <!-- novel Cover -->
            <div class="flex flex-col md:flex-row gap-6 md:gap-4 justify-center items-center">

                <div class="relative inline-block">
                    <!-- Larger blurred image (glow effect) -->
                    <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 scale-110 ">
                        <img
                            src="<?php echo novel_image($novel['thumb_url'], $novel['slug']); ?>" alt="<?php echo htmlspecialchars($novel['name']); ?>"
                            class="w-64 h-80 object-cover rounded-lg blur-md brightness-200 max-w-none" loading="lazy" draggable="false" oncontextmenu="return false;"
                        />
                    </div>

                    <!-- Smaller sharp image on top -->
                    <img
                       src="<?php echo novel_image($novel['thumb_url'], $novel['slug']); ?>" alt="<?php echo htmlspecialchars($novel['name']); ?>"
                        class="w-60 h-68 object-cover rounded-lg relative z-10" loading="lazy" draggable="false" oncontextmenu="return false;"
                    />
                </div>



            <!-- Title and Tags -->
            <div class="ml-4 md:ml-6 mb-auto min-w-96">
                <input id="id-novel" type="hidden" value="<?=$novel['id']; ?>">
                <h1 class="text-2xl md:text-3xl font-bold text-white max-w-[28rem] xl:max-w-[55rem] line-clamp-5"><?php echo htmlspecialchars($novel['name']); ?></h1>
                <h2 class="text-md md:text-lg font-bold text-white"><?php echo htmlspecialchars($novel['origin_name']) != '' ? '(' . htmlspecialchars($novel['origin_name']) . ')' : ''; ?></h2>
                
                <div class="flex items-center gap-1 text-yellow-400 text-xl my-2 cursor-pointer" onclick="scrollToRating()">
                  <!-- JavaScript sẽ render các sao tại đây -->
                  <div id="star-container" class="flex"></div>
                  <span class="text-sm text-white ml-2">(<?= number_format($countRating); ?> đánh giá)</span>
                </div>

                <!-- Tags -->
                <div class="flex flex-wrap gap-2 mt-3 xl:max-w-96">
                     <?php
                         $categories_novel = explode(', ', htmlspecialchars($novel['categories']));
                         $categories_slug  = explode(', ', htmlspecialchars($novel['slug_categories']));

                         $result = [];
                         foreach ($categories_slug as $i => $slug) {
                             $result[] = [
                                 'slug' => $slug,
                                 'name' => $categories_novel[$i],
                             ];
                         }
                     ?>

                    <?php foreach ($result as $category): ?>
                        <a href="<?php echo cat_url($category['slug']); ?>" class="bg-primary/50 text-white px-3 py-1 rounded-full text-sm hover:bg-primary/10 transition"><?php echo $category['name']; ?></a>
                    <?php endforeach; ?>
                </div>

                <div class="text-center flex items-center my-4 gap-2 ">
                    <div class="text-white text-xl font-bold" id="novel_view"><?php echo number_format(htmlspecialchars($novel['view_fake'])); ?></div>
                    <div class="text-white text-sm">Lượt xem</div>
                    <a href="<?= base_url('tim-kiem'); ?>?status=<?= $novel['finish']; ?>" class="<?= $novel['finish'] == 'ongoing' ? 'bg-red-600 hover:bg-red-300' : 'bg-green-600 hover:bg-green-300';?> text-white px-3 py-1 rounded-full text-sm  transition"><?php echo ucfirst($novel['finish']); ?></a>
                </div>


                <?php if(!empty($chapters['data'])): ?>
                    <div class="flex flex-row md:max-w-96 gap-2 md:gap-4 my-3">
                        <a href="<?php echo chapter_url('novel', $novel['slug'], $chapters[array_key_last($chapters)]['chapter_slug']) ?>" class="bg-primary hover:bg-blue-500 text-white text-center font-semibold py-2 px-4 md:px-8 rounded-full transition">Chương đầu</a>
                        <a href="<?php echo chapter_url('novel', $novel['slug'], $chapters[0]['chapter_slug']) ?>" class=" border-2 border-primary hover:bg-primary  text-white text-center font-semibold py-2 px-4 md:px-8 rounded-full transition ">Chương mới</a>
                    </div>
                <?php endif; ?>

            </div>
            </div>

        </div>
    </div>



    <!-- Description Section -->
    <div class="mx-auto px-8 py-8">
        <h2 class="text-xl font-semibold mb-2 text-primary">Thông tin truyện</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">
            <div>
                <p class="text-white mb-2"><span class="text-gray-400">Tác giả:</span>                                                                                             
                    <?php echo htmlspecialchars($novel['author']) == null ? 'Đang cập nhật' : htmlspecialchars($novel['author']); ?>
                </p>
                <p class="text-white mb-2"><span class="text-gray-400">Nhóm dịch:</span>                                                                                             
                    <?php if($novel['translator'] !== null): ?>
                        <a href="<?= base_url('dich-gia') . $novel['created_by']; ?>" class="underline">
                            <?= htmlspecialchars($novel['translator']); ?>
                        </a>
                    <?php else:?>
                        Đang cập nhật
                    <?php endif;?>
                </p>
                <p class="text-white mb-2"><span class="text-gray-400">Năm phát hành:</span>
                    <?php echo $novel['release_year'] == null ? 'Đang cập nhật' : htmlspecialchars($novel['release_year']); ?>
                </p>
            </div>
            <div>
                <p class="text-white mb-2"><span class="text-gray-400">Tổng chương:</span>                                                                                                  
                    <span id="total-chapter"></span>
                </p>
                <p class="text-white mb-2"><span class="text-gray-400">Cập nhật lần cuối:</span>                                                                                                            
                    <?php echo date('d/m/Y', strtotime($novel['updated_at'])); ?>
                </p>
            </div>
        </div>

        <div class="line-clamp-6 text-sm" id="description">
            <style>
                .desc-text, p {
                    color: white;
                }
            </style>
            <h2 class="text-xl font-semibold mb-2 text-primary">Giới thiệu</h2>
            <p class="text-white text-sm">
                <?php
                    $description = trim($novel['content']) ?? '';
                    
                    $description = preg_replace('/^(?:\s*<br\s*\/?>)+/i', '', $description); // đầu
                    $description = preg_replace('/(?:<br\s*\/?>\s*)+$/i', '', $description); // cuối
                    $description = preg_replace('/(?:\s*<br\s*\/?>\s*){3,}/i', '<br>', $description);
                    // Thêm <br> ngay sau </p>, trừ khi đã có <br> rồi
                    $description = preg_replace('/<\/p>\s*/i', '</p><br>', $description);
                    
                    // Nếu bị thừa <br> cuối thì xoá
                    $description = preg_replace('/(<br>\s*)+$/i', '', $description);

                ?>
                <?php echo nl2br($description); ?>
            </p>
        </div>
        <button id="toggle-description" class="text-blue-400 text-sm mt-1 mb-6 hover:underline hidden">Xem thêm</button>


        <script>
            document.addEventListener("DOMContentLoaded", function () {
              const desc = document.getElementById("description");
              const toggleBtn = document.getElementById("toggle-description");
            
              // Tính số dòng đang hiển thị
              const lineHeight = parseFloat(getComputedStyle(desc).lineHeight);
              const clampLines = 5;
            
              // Clone để đo chiều cao thật
              const clone = desc.cloneNode(true);
              clone.style.visibility = "hidden";
              clone.style.position = "absolute";
              clone.style.whiteSpace = "normal";
              clone.style.width = desc.offsetWidth + "px";
              clone.classList.remove("line-clamp-6");
              document.body.appendChild(clone);
            
              const fullLines = Math.round(clone.offsetHeight / lineHeight);
            
              if (fullLines > clampLines) {
                toggleBtn.classList.remove("hidden");
              }
            
              document.body.removeChild(clone);
            
              // Toggle expand
              let expanded = false;
              toggleBtn.addEventListener("click", function () {
                expanded = !expanded;
                desc.classList.toggle("line-clamp-6", !expanded);
                toggleBtn.textContent = expanded ? "Thu gọn" : "Xem thêm";
              });
            });
        </script>
        <!-- Action Buttons -->
        <?php 
            $novelId = $novel['id'];

            $isSaved = $novelId == $saved_ids;
        ?>

        <div class="flex flex-col md:flex-row gap-6 md:gap-10 mt-24 mb-12">
  <!-- Cột bên trái: Các nút -->
  <div class="w-full md:w-1/2 grid grid-cols-2 gap-4">
    <!-- Nút đánh giá -->
    <button onclick="scrollToElement('comment-section')" class="flex items-center justify-center py-3 bg-[#f7941d] text-white rounded-md hover:bg-orange-300 transition">
      <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8a9.77 9.77 0 01-4-.816L3 20l1.27-3.81A8.963 8.963 0 013 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
      </svg>
      <span>Bình luận</span>
    </button>

    <!-- Nút lưu -->
    <?php 
      $savedClass = $isSaved ? 'bg-purple-400' : 'bg-[#a864a8]'; 
      $savedLabel = $isSaved ? 'Đã lưu' : 'Lưu truyện'; 
    ?>
    <button id="bookmark-button" class="flex items-center justify-center py-3 <?= $savedClass ?> text-white rounded-md hover:bg-purple-400 transition">
      <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
      </svg>
      <span id="bookmark-label"><?= $savedLabel; ?></span>
    </button>

    <!-- Nút chia sẻ -->
    <div class="relative">
      <button onclick="toggleShareMenu()" class="flex items-center justify-center py-3 bg-bg-pink-400 text-white rounded-md hover:bg-[#e834d1] transition w-full h-full">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 12v7a2 2 0 002 2h12a2 2 0 002-2v-7M16 6l-4-4m0 0L8 6m4-4v16" />
        </svg>
        <span>Chia sẻ</span>
      </button>
      <?php $currentUrl = "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']; ?>
      <div id="share-menu" class="absolute z-20 hidden bg-gray-800 shadow-lg rounded-md mt-2 w-40 right-0">
        <a href="#" onclick="return handleShareClick('<?= $novel['slug'] ?>', '<?= $currentUrl ?>')" class="block px-4 py-2 hover:bg-gray-400 hover:text-primary text-sm text-gray-200">
            Facebook
        </a>
      </div>
    </div>

    <!-- Nút copy -->
    <button onclick="copyLink(); return false;" class="flex items-center justify-center bg-[#93c5fd] text-white rounded-md hover:bg-blue-400 py-3 transition">
      <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
        <rect x="8" y="8" width="12" height="12" rx="2" ry="2"/>
        <path d="M6 16H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/>
      </svg>
      <span>Copy link</span>
    </button>
  </div>

  <!-- Cột bên phải: Block rating -->
  <div class="w-full md:w-1/2 bg-white/15 rounded-md p-6 text-dark relative shadow-md mt-24 md:mt-0" id="rating">
    <!-- Bong bóng thoại -->
    <div class="absolute -top-12 left-4 bg-primary text-white text-sm sm:text-base font-semibold rounded-xl px-4 py-2 shadow-lg w-[85%] sm:w-[90%] z-20">
      Cho chúng mình biết cảm nhận của bạn về truyện này nhé!
    </div>

    <!-- Nhân vật -->
    <img src="https://hangtruyen.org/images/b-voterate.png" alt="Kakashi" class="w-20 sm:w-24 absolute -top-20 right-[-30px]" />

    <!-- Icon đánh giá -->
    <div class="flex justify-between space-x-2 sm:space-x-4 mt-10">
      <?php
        $ratings = [
          ['icon' => '😠', 'label' => 'Tệ', 'value' => 1],
          ['icon' => '😕', 'label' => 'Hơi tệ', 'value' => 2],
          ['icon' => '😐', 'label' => 'Bình thường', 'value' => 3],
          ['icon' => '😊', 'label' => 'Hay', 'value' => 4],
          ['icon' => '😍', 'label' => 'Tuyệt vời', 'value' => 5],
        ];

        foreach ($ratings as $rate) {
          echo '
          <div class="rating-item flex flex-col items-center cursor-pointer transform transition duration-200 hover:scale-125" data-rating="' . $rate['value'] . '">
            <div class="text-3xl sm:text-4xl">' . $rate['icon'] . '</div>
            <p class="hidden sm:block text-xs sm:text-sm text-center text-white mt-1">' . $rate['label'] . '</p>
          </div>';
        }
      ?>
    </div>
  </div>
</div>
        <!-- Chapter List Section -->
        <div>
            <h2 class="text-xl font-semibold mb-2 text-primary">Danh sách chương</h2>
            <!-- Scrollable Chapter List -->
            
           <div class="mb-4">
                <div class="relative w-full md:w-1/2">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                        <i class="fas fa-search"></i>
                    </span>
                    <input type="text" id="chapter-search"
                           placeholder="Tìm kiếm chương theo số hoặc tên..."
                           class="w-full text-dark pl-10 pr-4 py-2 border border-primary rounded-md shadow-sm transition" />
                </div>
            </div>
            
            <div id="chapter-list-loader" class="flex justify-center items-center py-8 hidden border bg-dark/20">
                <svg class="animate-spin h-8 w-8 text-primary" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
                </svg>
            </div>

            <div id="chapter-list" class="chapter-list h-96 overflow-y-auto chapter-dropdown mb-4"></div>
        </div>

        
        <div id="comment-section">
            <?php
                Render::block('Comment', [
                        'layout' => 'default', 
                        'novel_slug' => $novel['slug']
                    ]
                );
            ?>
        </div>
        


        <div class="mt-12">
        <?php
            $placeholders = implode(', ', array_fill(0, count($categories_slug), '?'));

            $whereParts = [];
            $params     = [];

            foreach ($categories_slug as $cat) {
                $whereParts[] = "FIND_IN_SET(?, REPLACE(slug_categories, ' ', '')) > 0";
                $params[]     = $cat;
            }

            $whereClause = implode(' OR ', $whereParts);
            $where       = " slug <> '" . $novel['slug'] . "' AND (" . $whereClause . ")";
            $where       .= " AND status = ? AND (latest_chapter > ? OR latest_chapter != NULL)";
            $params[]   = 'active';
            $params[]   = 0;
            Render::block(
                'list',
                [
                    'layout'          => 'list-grid',
                    'fields'          => 'id, name, slug, thumb_url, latest_chapter, view_count, view_fake, slug_categories, status, created_role, updated_at, categories',
                    'where'           => $where,
                    'params'          => $params,
                    'orderby'         => 'rand()',
                    'limit'           => 32,
                    'title'           => 'Có thể bạn sẽ thích',
                    'show_read_more'  => true,
                    'show_pagination' => false,
                    'link'            => cat_url($categories_slug[0]),
                    'show_list'       => false,
                ]
            );
        ?>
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

    
    <div id="translation-request-modal" class="hidden fixed inset-0 bg-black bg-opacity-70 z-50 flex items-center justify-center p-4">
            <!-- Modal Content: make it scrollable if too tall -->
            <div class="bg-dark rounded-lg w-full max-w-xl max-h-full overflow-y-auto p-6 shadow-xl">
                <!-- Modal nội dung -->
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-xl font-bold text-primary">Yêu cầu dịch truyện</h3>
                    <button class="close-modal text-gray-400 hover:text-gray-200">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <form id="translation-request-form">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-white text-sm font-medium mb-2" for="novel-title">
                                Tên truyện <span class="text-red-500">*</span>
                            </label>
                            <input type="text" id="novel-title" name="title" required class="w-full px-3 py-2 bg-[#1e1e1e] text-white border border-white rounded-md focus:outline-none focus:ring-2 focus:ring-primary" placeholder="Nhập tên truyện">
                        </div>
                        <div>
                            <label class="block text-white text-sm font-medium mb-2" for="novel-picture">
                                Ảnh bìa <span class="text-red-500">*</span>
                            </label>
                            <input type="file" id="novel-picture" required name="picture" class="w-full px-3 py-2 bg-[#1e1e1e] text-white border border-white rounded-md focus:outline-none focus:ring-2 focus:ring-primary">
                        </div>
                        <div id="novel-preview" class="w-48 mx-auto overflow-hidden mb-4">
                            <img id="novel-img" src="/public/uploads/trans/default.png" alt="novel Preview" class="w-full h-full object-cover">
                        </div>
                        <div>
                            <label class="block text-white text-sm font-medium mb-2" for="novel-url">
                                Đường link <span class="text-red-500">*</span>
                            </label>
                            <input type="url" id="novel-url" required name="link" class="w-full px-3 py-2 bg-[#1e1e1e] text-white border border-white rounded-md focus:outline-none focus:ring-2 focus:ring-primary" placeholder="https://otakusic.com/ten-truyen">
                        </div>
                        <div>
                            <label class="block text-white text-sm font-medium mb-2" for="translation-reason">
                                Ghi chú
                            </label>
                            <textarea id="translation-reason" name="note" required rows="3" class="w-full px-3 py-2 bg-[#1e1e1e] text-white border border-white rounded-md focus:outline-none focus:ring-2 focus:ring-primary"></textarea>
                        </div>
                    </div>
                    <div class="flex justify-end space-x-3 mt-6">
                        <button type="button" class="close-modal px-4 py-2 border border-white-100 rounded-md text-white hover:bg-white hover:text-white transition">
                            Hủy
                        </button>
                        <button type="submit" class="px-4 py-2 bg-primary text-white rounded-md hover:bg-blue-500 transition">
                            Gửi yêu cầu
                        </button>
                    </div>
                </form>
            </div>
        </div>

    <button id="request-translation-btn" class="fixed flex justify-center left-4 bottom-28 px-4 py-2 w-12 bg-primary hover:bg-blue-400 text-white rounded flex items-center gap-2 z-30">
        <i class="fas fa-language"></i>
    </button>

    <!-- Footer -->
    <?php Render::block('footer', ['layout' => 'default']); ?>

    <!-- JavaScript -->
    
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
        
        document.addEventListener('DOMContentLoaded', () => {
            const input = document.getElementById('id-novel');
            if (!input) return;
        
            const novelId    = input.value.trim();
            const cookieName = 'otakusic_novel_history';
            const maxItems   = 1000;
            if (!novelId) return;
        
            // ✅ Hàm fetch có retry
            function fetchWithRetry(url, options = {}, retries = 5, delay = 1000) {
                return fetch(url, options).then(response => {
                    if (!response.ok) {
                        if (retries > 0) {
                            return new Promise(resolve => setTimeout(resolve, delay))
                                .then(() => fetchWithRetry(url, options, retries - 1, delay));
                        }
                        throw new Error(response.statusText);
                    }
                    return response.json();
                }).catch(error => {
                    if (retries > 0) {
                        return new Promise(resolve => setTimeout(resolve, delay))
                            .then(() => fetchWithRetry(url, options, retries - 1, delay));
                    }
                    throw error;
                });
            }
        
            // ✅ Gọi API có retry tối đa 5 lần
            fetchWithRetry('/api/novel/content/history/' + <?= $novel['id']; ?>, {}, 5, 1000)
                .then(data => {
                    console.log("API response:", data);
                })
                .catch(error => {
                    console.error("Fetch thất bại sau 5 lần:", error);
                });
        });
    </script>

    <!--Hiển thị truyện đã lưu -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const button = document.getElementById('bookmark-button');
            const input  = document.getElementById('id-novel');
            const label  = document.getElementById('bookmark-label');
            if (!button || !input) return;
        
            const novelId    = input.value.trim();
            const cookieName = 'otakusic_novel_saved';
            const maxItems   = 1000;
        
            // ✅ Hàm fetch có retry
            function fetchWithRetry(url, options = {}, retries = 5, delay = 1000) {
                return fetch(url, options).then(response => {
                    if (!response.ok) {
                        if (retries > 0) {
                            return new Promise(resolve => setTimeout(resolve, delay))
                                .then(() => fetchWithRetry(url, options, retries - 1, delay));
                        }
                        throw new Error(response.statusText);
                    }
                    return response.json();
                }).catch(error => {
                    if (retries > 0) {
                        return new Promise(resolve => setTimeout(resolve, delay))
                            .then(() => fetchWithRetry(url, options, retries - 1, delay));
                    }
                    throw error;
                });
            }
        
            // ✅ Kiểm tra ban đầu khi load page
            function checkInitialBookmark() {
                let saved = <?= (!empty($saved_ids) ? $saved_ids['novel_id'] : 0) == $novel['id'] ? 'true' : 'false'; ?>;
        
                if (saved) {
                    button.classList.remove('bg-[#a864a8]');
                    button.classList.add('bg-purple-400');
                    label.textContent = 'Đã lưu';
                } else {
                    button.classList.remove('bg-purple-400');
                    button.classList.add('bg-[#a864a8]');
                    label.textContent = 'Lưu truyện';
                }
            }
        
            function toggleBookmark() {
                let saved = <?= (!empty($saved_ids) ? $saved_ids['novel_id'] : 0) == $novel['id'] ? 'true' : 'false'; ?>;
        
                if (saved) {
                    button.classList.remove('bg-purple-400');
                    button.classList.add('bg-dark/15');
                    label.textContent = 'Lưu truyện';
                    showToast("Bỏ lưu truyện thành công", "success");
                } else {
                    button.classList.remove('bg-dark/15');
                    button.classList.add('bg-purple-400');
                    label.textContent = 'Đã lưu';
                    showToast("Lưu truyện thành công", "success");
                }
        
                // ✅ Gọi API có retry tối đa 5 lần
                fetchWithRetry('/api/novel/content/saved/' + <?= $novel['id']; ?>, {}, 5, 1000)
                    .then(data => {
                        console.log("API response:", data);
                    })
                    .catch(error => {
                        console.error("Fetch thất bại sau 5 lần:", error);
                        showToast("Có lỗi khi lưu truyện!", "error");
                    });
            }
        
            checkInitialBookmark();
            button.addEventListener('click', toggleBookmark);
        });
    </script>

    <!--Scroll tới phần tử dựa vào ID -->
    <script>
        function scrollToElement(targetId, offset = 100) {
            const el = document.getElementById(targetId);
            if (!el) return;

            const top = el.getBoundingClientRect().top + window.pageYOffset - offset;

            window.scrollTo({
                top: top,
                behavior: 'smooth'
            });
        }
    </script>
    
    <!--Share Menu button-->
    <script>
        function toggleShareMenu() {
            const menu = document.getElementById('share-menu');
            menu.classList.toggle('hidden');
        
            // Đóng menu nếu click ngoài vùng
            document.addEventListener('click', function handler(e) {
                if (!menu.contains(e.target) && !e.target.closest('button[onclick="toggleShareMenu()"]')) {
                    menu.classList.add('hidden');
                    document.removeEventListener('click', handler);
                }
            });
        }
        
        function copyLink() {
            const url = window.location.href;
            navigator.clipboard.writeText(url).then(() => {
                showToast("Copy liên kết thành công", "success");
            });
        }
        
        function handleShareClick(slug, url) {
            // Mở tab trước, lưu lại reference
            const newTab = window.open('about:blank', '_blank');
        
            // Gửi API
            fetch('/api/users/share?slug=' + slug, {
                method: 'GET',
                headers: {'Content-Type': 'application/json'},
            })
            .then(response => response.json())
            .then(data => {
                if (data.tasks) {
                    data.tasks.forEach(task => {
                        showToast("Nhiệm vụ hoàn thành: " + task.name, "success");
                    });
                }
                // Chuyển tab mới sang trang share
                newTab.location = 'https://www.facebook.com/sharer/sharer.php?u=' + encodeURIComponent(url);
            })
            .catch(() => {
                newTab.location = 'https://www.facebook.com/sharer/sharer.php?u=' + encodeURIComponent(url);
            });
        
            return false;
        }


    </script>
    
    <!--Handle rating-->
    <script>
        document.querySelectorAll('.rating-item').forEach(item => {
          item.addEventListener('click', function () {
            const rating = this.getAttribute('data-rating');
        
            fetch('/api/novel/rating', {
              method: 'POST',
              headers: {
                'Content-Type': 'application/json',
              },
              body: JSON.stringify({ 
                rating: rating, 
                novel_slug: "<?= $novel['slug'] ?>" 
              }),
            })
            .then(response => response.json())
            .then(data => {
              if (data.status === 'success') {
                // Làm mờ tất cả icon
                document.querySelectorAll('.rating-item').forEach(icon => {
                  icon.classList.add('opacity-50');
                  icon.style.pointerEvents = 'none';
                });
        
                // Làm nổi bật icon được chọn
                this.classList.remove('opacity-50');
                this.classList.add('scale-125');
        
                showToast(data.message, "success");
              } else {
                showToast("Có lỗi xảy ra!!!", "error");
              }
            })
            .catch(error => {
              showToast("Có lỗi xảy ra!!!", "error");
            });
          });
        });

    </script>
        
    <!--Hiển thị số sao rating -->
    <script>
      const rating = <?= $avgRating; ?>; // trung bình
      const maxStars = 5;
      const container = document.getElementById("star-container");
    
      for (let i = 1; i <= maxStars; i++) {
        if (rating >= i) {
          container.innerHTML += '<i class="fas fa-star"></i>'; // sao đầy
        } else if (rating >= i - 0.5) {
          container.innerHTML += '<i class="fas fa-star-half-alt"></i>'; // sao nửa (hoặc dùng SVG)
        } else {
          container.innerHTML += '<i class="far fa-star"></i>'; // sao rỗng
        }
      }
    </script>

    <!--Scroll to Rating -->
    <script>
      function scrollToRating() {
        const target = document.getElementById("rating");
        if (!target) return;
    
        const offset = 200; // khoảng cách muốn trừ
        const bodyTop = document.body.getBoundingClientRect().top;
        const elementTop = target.getBoundingClientRect().top;
        const scrollTop = window.pageYOffset;
        const targetPosition = elementTop - bodyTop;
    
        window.scrollTo({
          top: targetPosition - offset,
          behavior: "smooth",
        });
      }
    </script>
    
    <!--Helper Format date cho user note -->
    <script>
    function formatDateTime(datetimeStr) {
        if (!datetimeStr) return '';
        const [datePart, timePart] = datetimeStr.split(' ');
        const [year, month, day] = datePart.split('-');
        const [hour, minute] = timePart.split(':');
        return `${hour}:${minute} ${day}/${month}/${year}`;
    }

    document.addEventListener('DOMContentLoaded', function() {
        const chapterTotal = document.getElementById('total-chapter'); 
        const chapterListDiv = document.getElementById('chapter-list'); 
        const chapterListLoader = document.getElementById('chapter-list-loader');

        const chapterMaxRetries = 3;
        let chapterRetryCount = 0;

        function fetchChapters() {
            chapterListLoader.classList.remove('hidden');
            chapterListDiv.innerHTML = '';

            fetch('/api/novel/chapter?novel_slug=<?php echo $novel['slug']; ?>')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        chapterTotal.textContent = data.chapters.length;
                        let html = '<div class="bg-blue-900/10 grid grid-cols-2 md:grid-cols-2 lg:grid-cols-4 gap-4 rounded-md">';

                        data.chapters.forEach(chapter => {
                            if (chapter.status === 'inactive') {
                                const time = formatDateTime(chapter.public_at);
                                html += `
                                    <div class="rounded-md p-4 hover:bg-dark/10 transition group cursor-pointer opacity-50 flex items-center gap-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6 1a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <div>
                                            <h3 class="font-medium text-blue-500">Chương ${chapter.chapter_name} <br><span class="text-sm">(Sẽ mở lúc ${time})</span></h3>
                                            ${chapter.chapter_title ? `<p class="text-dark text-sm mt-1">${chapter.chapter_title}</p>` : ''}
                                        </div>
                                    </div>
                                `;
                            } else if (chapter.is_locked) {
                                html += `
                                    <div class="rounded-md p-4 hover:bg-dark/10 transition group cursor-pointer opacity-50 flex items-center gap-2" data-toggle="auth-popup">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c1.657 0 3-1.343 3-3V5a3 3 0 00-6 0v3c0 1.657 1.343 3 3 3z" />
                                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 11h14v10H5V11z" />
                                        </svg>
                                        <div>
                                            <h3 class="font-medium text-primary">Chương ${chapter.chapter_name} </br><span class="text-primary">(Đăng nhập để đọc)</span></h3>
                                            ${chapter.chapter_title ? `<p class="text-dark text-sm mt-1">${chapter.chapter_title}</p>` : ''}
                                            <p class="text-gray-500 text-xs mt-1">${chapter.updated_at ? formatDateTime(chapter.updated_at) : ''} </p>
                                        </div>
                                    </div>
                                `;
                            } else {
                                const isRead = chapter.is_read || localStorage.getItem(`read_<?php echo $novel['slug']; ?>_${chapter.chapter_slug}`) === '1';
                                const readClass = isRead ? 'text-gray-400' : 'text-primary';
                                const hoverClass = isRead ? 'group-hover:text-primary' : 'group-hover:text-primary';
                                const readLabel = isRead ? '<span class="text-xs ml-1 text-[#02bff3]">(Đã đọc)</span>' : '';

                                html += `
                                    <a href="/doc-truyen/<?php echo $novel['slug']; ?>/chuong-${chapter.chapter_slug}" title="Chương ${chapter.chapter_name}">
                                        <div class="rounded-md p-4 hover:bg-white hover:border hover:border-primary transition group cursor-pointer">
                                            <h3 class="font-medium ${readClass} ${hoverClass} transition">
                                                Chương ${chapter.chapter_name} ${readLabel}
                                            </h3>
                                            ${chapter.chapter_title ? `<p class="text-sm mt-1 ${readClass} ${hoverClass} transition">${chapter.chapter_title}</p>` : ''}
                                            <p class="text-xs mt-1 ${readClass} ${hoverClass} transition">
                                                ${chapter.updated_at ? formatDateTime(chapter.updated_at) : ''}
                                            </p>
                                        </div>
                                    </a>
                                `;
                            }
                        });

                        html += '</div>';
                        chapterListDiv.innerHTML = html;

                        document.querySelectorAll('[data-toggle="auth-popup"]').forEach(el => {
                            el.addEventListener('click', function() {
                                document.getElementById('auth-popup').classList.remove('hidden');
                            });
                        });
                    } else {
                        chapterListDiv.innerHTML = '<p class="text-red-500">Hiện tại chưa có chương nào</p>';
                    }
                })
                .catch(err => {
                    console.error('Chapter fetch error:', err);
                    if (chapterRetryCount < chapterMaxRetries) {
                        chapterRetryCount++;
                        console.warn(`Thử lại lần ${chapterRetryCount}...`);
                        setTimeout(fetchChapters, 1000); // Thử lại sau 1 giây
                    } else {
                        chapterListDiv.innerHTML = '<p class="text-red-500">Có lỗi xảy ra khi tải chương.</p>';
                    }
                })
                .finally(() => {
                    chapterListLoader.classList.add('hidden');
                });
        }

        fetchChapters();
    });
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
    
    <!--Show Chapter List -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const chapterTotal = document.getElementById('total-chapter');
            const chapterListDiv = document.getElementById('chapter-list');
            const chapterListLoader = document.getElementById('chapter-list-loader');
            const searchInput = document.getElementById('chapter-search');
        
            const chapterMaxRetries = 3;
            let chapterRetryCount = 0;
            let allChapters = [];
        
            function formatDateTime(dateStr) {
                const date = new Date(dateStr);
                return date.toLocaleString('vi-VN'); // hoặc format tùy ý
            }
        
            function renderChapters(chapters) {
                chapterTotal.textContent = chapters.length;
        
                let html = '<div class="bg-blue-900/10 grid grid-cols-2 md:grid-cols-2 lg:grid-cols-4 gap-4 rounded-md">';
        
                chapters.forEach(chapter => {
                    if (chapter.status === 'inactive') {
                        const time = formatDateTime(chapter.public_at);
                        html += `
                            <div class="rounded-md p-4 hover:bg-dark/10 transition group cursor-pointer opacity-50 flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6 1a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <div>
                                    <h3 class="font-medium text-blue-500">Chương ${chapter.chapter_name} <br><span class="text-sm">(Sẽ mở lúc ${time})</span></h3>
                                    ${chapter.chapter_title ? `<p class="text-dark text-sm mt-1">${chapter.chapter_title}</p>` : ''}
                                </div>
                            </div>
                        `;
                    } else if (chapter.is_locked) {
                        html += `
                            <div class="rounded-md p-4 hover:bg-dark/10 transition group cursor-pointer opacity-50 flex items-center gap-2" data-toggle="auth-popup">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c1.657 0 3-1.343 3-3V5a3 3 0 00-6 0v3c0 1.657 1.343 3 3 3z" />
                                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 11h14v10H5V11z" />
                                </svg>
                                <div>
                                    <h3 class="font-medium text-primary">Chương ${chapter.chapter_name} </br><span class="text-primary">(Đăng nhập để đọc)</span></h3>
                                    ${chapter.chapter_title ? `<p class="text-dark text-sm mt-1">${chapter.chapter_title}</p>` : ''}
                                    <p class="text-gray-500 text-xs mt-1">${chapter.updated_at ? formatDateTime(chapter.updated_at) : ''}</p>
                                </div>
                            </div>
                        `;
                    } else {
                        const isRead = chapter.is_read || localStorage.getItem(`read_<?php echo $novel['slug']; ?>_${chapter.chapter_slug}`) === '1';
                        const readClass = isRead ? 'text-gray-400' : 'text-primary';
                        const hoverClass = 'group-hover:text-primary';
                        const readLabel = isRead ? '<span class="text-xs ml-1 text-[#02bff3]">(Đã đọc)</span>' : '';
        
                        html += `
                            <a href="/doc-truyen/<?php echo $novel['slug']; ?>/chuong-${chapter.chapter_slug}" title="Chương ${chapter.chapter_name}">
                                <div class="rounded-md p-4 hover:bg-white hover:border hover:border-primary transition group cursor-pointer">
                                    <h3 class="font-medium ${readClass} ${hoverClass} transition">
                                        Chương ${chapter.chapter_name} ${readLabel}
                                    </h3>
                                    ${chapter.chapter_title ? `<p class="text-sm mt-1 ${readClass} ${hoverClass} transition">${chapter.chapter_title}</p>` : ''}
                                    <p class="text-xs mt-1 ${readClass} ${hoverClass} transition">
                                        ${chapter.updated_at ? formatDateTime(chapter.updated_at) : ''}
                                    </p>
                                </div>
                            </a>
                        `;
                    }
                });
        
                html += '</div>';
                chapterListDiv.innerHTML = html;
        
                document.querySelectorAll('[data-toggle="auth-popup"]').forEach(el => {
                    el.addEventListener('click', function () {
                        document.getElementById('auth-popup').classList.remove('hidden');
                    });
                });
            }
        
            function fetchChapters() {
                chapterListLoader.classList.remove('hidden');
                chapterListDiv.innerHTML = '';
        
                fetch('/api/novel/chapter?novel_slug=<?php echo $novel['slug']; ?>')
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            allChapters = data.chapters;
                            renderChapters(allChapters);
                        } else {
                            chapterListDiv.innerHTML = '<p class="text-red-500">Hiện tại chưa có chương nào</p>';
                        }
                    })
                    .catch(err => {
                        console.error('Chapter fetch error:', err);
                        if (chapterRetryCount < chapterMaxRetries) {
                            chapterRetryCount++;
                            console.warn(`Thử lại lần ${chapterRetryCount}...`);
                            setTimeout(fetchChapters, 1000);
                        } else {
                            chapterListDiv.innerHTML = '<p class="text-red-500">Có lỗi xảy ra khi tải chương.</p>';
                        }
                    })
                    .finally(() => {
                        chapterListLoader.classList.add('hidden');
                    });
            }
        
            // 🔍 Tìm kiếm chương
            searchInput.addEventListener('input', function (e) {
                const keyword = e.target.value.trim().toLowerCase();
        
                if (!keyword) {
                    renderChapters(allChapters);
                    return;
                }
        
                const filtered = allChapters.filter(chap => {
                    const chapterName = (chap.chapter_name || '').toString().toLowerCase();
                    const chapterTitle = (chap.chapter_title || '').toLowerCase();
                    return chapterName.includes(keyword) || chapterTitle.includes(keyword);
                });
        
                renderChapters(filtered);
            });
        
            fetchChapters();
        });

    </script>
    
    <!--Show Modal Request dịch truyện-->
    <script>
        const requestTranslationBtn = document.getElementById('request-translation-btn');
        const translationRequestModal = document.getElementById('translation-request-modal');
        const closeModalButtons = document.querySelectorAll('.close-modal');
        const fileInput = document.getElementById('novel-picture');
        const previewImg = document.getElementById('novel-img');
        const translationRequestForm = document.getElementById('translation-request-form');
    
        if (fileInput && previewImg) {
            fileInput.addEventListener('change', function () {
                const file = this.files[0];
                if (!file) return;
    
                const reader = new FileReader();
                reader.onload = function (e) {
                    previewImg.src = e.target.result;
                };
                reader.readAsDataURL(file);
            });
        }
    
        // Open Translation request modal with login check
        requestTranslationBtn.addEventListener('click', () => {
            // Check login via AJAX before opening modal
            fetch('/api/users/getId')
                .then(response => response.json())
                .then(data => {
                    if (!data.id) {
                        showToast("Vui lòng đăng nhập để sử dụng tính năng này!!", "error");
                        document.getElementById('auth-popup').classList.remove('hidden');
                    } else {
                        translationRequestModal.classList.remove('hidden');
                    }
                })
                .catch(err => {
                    showToast("Lỗi kiểm tra đăng nhập", "error");
                });
        });
    
        // Close modals
        closeModalButtons.forEach(button => {
            button.addEventListener('click', () => {
                translationRequestModal.classList.add('hidden');
            });
        });
    
        translationRequestForm.addEventListener('submit', (e) => {
            e.preventDefault();
    
            const novelTitle = document.getElementById('novel-title').value;
            const translationReason = document.getElementById('translation-reason').value;
    
            if (!novelTitle || !translationReason) {
                showToast("Vui lòng nhập đầy đủ thông tin!!", "error");
                return;
            }
    
            const formData = new FormData(translationRequestForm);
    
            fetch('<?php echo base_url('/api/users/transrequest') ?>', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    showToast("Yêu cầu dịch truyện đã được gửi!", "success");
                    translationRequestModal.classList.add('hidden');
                    translationRequestForm.reset();
                    document.getElementById('novel-img').src = '/public/uploads/novel/default';
                } else {
                    showToast("Gửi yêu cầu thất bại!", "error");
                }
            })
            .catch(err => {
                showToast("Lỗi kết nối đến server", "error");
            });
        });
    </script>

    <!--Lấy view của truyện -->
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const novelId = "<?= $novel['id']?>";
            const maxRetries = 3;
        
            function fetchnovelView(retryCount = 0) {
                fetch(`/api/novel/getView?id=${novelId}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            document.getElementById('novel_view').textContent = data.view;
                        } else {
                            console.error(data.message);
                            if (retryCount < maxRetries) {
                                setTimeout(() => fetchnovelView(retryCount + 1), 1000); // chờ 1s rồi thử lại
                            } else {
                                document.getElementById('novel_view').textContent = 'N/A';
                            }
                        }
                    })
                    .catch(error => {
                        console.error('Fetch error:', error);
                        if (retryCount < maxRetries) {
                            setTimeout(() => fetchnovelView(retryCount + 1), 1000); // thử lại sau 1s
                        } else {
                            document.getElementById('novel_view').textContent = 'Error';
                        }
                    });
            }
        
            fetchnovelView();
        });
    </script>





</body>

</html>