<?php
    namespace System\Libraries;
    ?>
<!DOCTYPE html>
<html lang="en">
    <?php
        Render::block('head', ['layout' => 'backend', 'title' => $title]);
        ?>
    <body class="bg-secondary-dark font-sans">
        <!-- Sidebar -->
        <?php
            Render::block('sidebar', ['layout' => 'default', 'active' => 'novel']);
            ?>
        <!-- Main Content -->
        <div id="main-content" class="transition-all duration-300 ease-in-out md:ml-64 ml-0">
            <!-- Header -->
            <?php
                Render::block('header', [
                    'layout' => 'backend', 
                    ]
                );
            ?>
            <!-- Main Content Area -->
            <main class="p-4 sm:p-6 overflow-x-hidden">
                <div class="mb-6">
                    <h1 class="text-2xl font-bold text-gray-100">Quản lý truyện</h1>
                </div>
                <!-- novel Management -->
                <div class="bg-secondary rounded-lg shadow-md overflow-hidden">
                    <form action="<?= $slug ?>" method="GET">
                        <!-- Table Controls -->
                        <div class="p-4 border-b border-gray-700 flex flex-col md:flex-row md:items-center md:justify-between space-y-4 md:space-y-0">
                            <div class="relative w-full md:w-64">
                                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                    <i class="fas fa-search text-gray-400"></i>
                                </div>
                                <input name="q" value="<?= htmlspecialchars($keysearch); ?>" type="text" class="pl-10 pr-4 py-2 bg-secondary-light border border-gray-700 rounded-md w-full focus-ring text-gray-200" placeholder="Tìm kiếm truyện...">
                                
                            </div>
                            <div class="flex flex-col sm:flex-row space-y-2 sm:space-y-0 sm:space-x-2 w-full md:w-auto">
                                <select name="finish" onchange="this.form.submit()" class="px-4 py-2 bg-secondary-light border border-gray-700 rounded-md focus-ring text-gray-200">
                                    <option value="">Hoàn thành</option>
                                    <option value="completed"  <?= ($_GET['finish'] ?? '') === 'completed'  ? 'selected' : '' ?>>Completed</option>
                                    <option value="ongoing"  <?= ($_GET['finish'] ?? '') === 'ongoing'  ? 'selected' : '' ?>>Ongoing</option>
                                </select>
                                <select name="type" onchange="this.form.submit()" class="px-4 py-2 bg-secondary-light border border-gray-700 rounded-md focus-ring text-gray-200">
                                    <option value="">Loại truyện</option>
                                    <option value="crawl"  <?= ($_GET['type'] ?? '') === 'crawl'  ? 'selected' : '' ?>>Có sẵn</option>
                                    <option value="self"  <?= ($_GET['type'] ?? '') === 'self'  ? 'selected' : '' ?>>Của bạn</option>
                                </select>
                                <select name="sort" onchange="this.form.submit()" class="px-4 py-2 bg-secondary-light border border-gray-700 rounded-md focus-ring text-gray-200">
                                    <option value="">Sắp xếp</option>
                                    <option value="name ASC"  <?= ($_GET['sort'] ?? '') === 'name ASC'  ? 'selected' : '' ?>>Tên A–Z</option>
                                    <option value="view_count DESC"  <?= ($_GET['sort'] ?? '') === 'view_count DESC'  ? 'selected' : '' ?>>View</option>
                                    <option value="updated_at DESC" <?= ($_GET['sort'] ?? '') === 'updated_at DESC' ? 'selected' : '' ?>>Mới cập nhật</option>
                                </select>
                            </div>
                        </div>
                    </form>
                    <div class="p-4 border-b border-gray-700 flex flex-col md:flex-row md:items-center md:justify-between space-y-4 md:space-y-0">
                        <button class="flex items-center justify-center px-4 py-2 bg-primary hover:bg-primary-dark text-white rounded-md transition-colors duration-200" id="add-novel-button">
                            <i class="fas fa-plus mr-2"></i>
                        <span>Thêm mới</span>
                        </button>
                    </div>
                    <!-- Table -->
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-700">
                            <thead class="bg-secondary-light">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Hình
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                       Tên
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Tác giả
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Chương
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Trạng thái
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Thể loại
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        View
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Thao tác
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-secondary divide-y divide-gray-700">
                                <!-- novel Item 1 -->
                                <?php foreach($novels['data'] as $novel): ?>
                                <tr class="hover:bg-secondary-light">
                                    <td class="px-6 py-4">
                                        <?php if($user['role'] == 'creator'): ?>
                                            <a href="<?= manga_form($novel['id']); ?>">
                                                <img src="<?= novel_image($novel['thumb_url'], $novel['slug']);?>" alt="<?= htmlspecialchars($novel['name']); ?>" class="w-32 object-cover rounded">
                                            </a>
                                        <?php else:?>
                                            <a href="<?= manga_form($novel['id']); ?>">
                                                <img src="<?= novel_image($novel['thumb_url'], $novel['slug']);?>" alt="<?= htmlspecialchars($novel['name']); ?>" class="w-32 object-cover rounded">
                                            </a>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-6 py-4">
                                        <a href="<?= manga_form($novel['id']); ?>">
                                            <div class="text-sm font-medium text-gray-200"><?= htmlspecialchars($novel['name']); ?></div>
                                        </a>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm text-gray-300"><?= htmlspecialchars($novel['author']); ?></div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm text-gray-300"><?= htmlspecialchars($novel['latest_chapter']); ?></div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <?php
                                            $class = $novel['status'] == 'active' ? 'bg-green-100 text-green-500' : 'bg-red-100 text-red-500';
                                        ?>
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full cursor-pointer status-toggle <?= $class; ?>">
                                            <?= ucfirst(htmlspecialchars($novel['status'])); ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <?php $cates = explode(', ', htmlspecialchars($novel['categories'])); ?>
                                        <?php foreach($cates as $category) :?>
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-purple-100 text-primary">
                                        <?= htmlspecialchars($category); ?>
                                        </span>
                                        <?php endforeach; ?>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-300">
                                        <?= htmlspecialchars(number_format($novel['view_count'])); ?>
                                    </td>
                                    <td class="px-6 py-4 text-lg font-medium">
                                        <div class="flex space-x-2">
                                            <button class="edit-btn text-yellow-500 hover:text-yellow-300" data-id="<?= htmlspecialchars($novel['slug']); ?>" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="bg-secondary px-4 py-3 flex items-center justify-between border-t border-gray-200 sm:px-6">
                        <?php
                            if ($novels['is_next']) {
                                Render::block(
                                    'pagination',
                                    [
                                        'layout'        => 'backend',
                                        'data'          => [
                                            'paged'     => $paged,
                                            'is_next'   => $novels['is_next'],
                                            'slug'      => $slug
                                        ]
                                    ]
                                );
                            }
                            ?>
                    </div>
                </div>
            </main>
        </div>
        <!-- Add novel Modal -->
        <div class="fixed inset-0 z-50 overflow-y-auto hidden" id="add-novel-modal">
            <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 transition-opacity" aria-hidden="true">
                    <div class="absolute inset-0 bg-gray-900 opacity-75"></div>
                </div>
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                <div class="inline-block align-bottom bg-secondary rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                    <div class="bg-secondary px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                                <h3 class="text-lg leading-6 font-medium text-gray-200" id="modal-title">
                                    Thêm truyện mới
                                </h3>
                                <div class="mt-4">
                                    <form id="add-novel-form" action="<?= admin_url('novel/add'); ?>" method="POST" enctype="multipart/form-data">
                                        <div class="mb-4">
                                            <label for="novel-title" class="block text-sm font-medium text-gray-300 text-start">Tên truyện</label>
                                            <input type="text" id="novel-title" name="name" class="p-2 mt-1 focus:ring-primary focus:border-primary block w-full shadow-sm sm:text-sm border-gray-700 bg-secondary-light text-gray-200 rounded-md">
                                        </div>
                                        <div class="mb-4">
                                            <label for="novel-title" class="block text-sm font-medium text-gray-300 text-start">Tên nguyên bản</label>
                                            <input type="text" id="novel-origin" name="origin_name" class="p-2 mt-1 focus:ring-primary focus:border-primary block w-full shadow-sm sm:text-sm border-gray-700 bg-secondary-light text-gray-200 rounded-md">
                                        </div>
                                        <div class="mb-4">
                                            <label for="novel-author" class="block text-sm font-medium text-gray-300 text-start">Tác giả</label>
                                            <input type="text" id="novel-author" name="author" class="p-2 mt-1 focus:ring-primary focus:border-primary block w-full shadow-sm sm:text-sm border-gray-700 bg-secondary-light text-gray-200 rounded-md">
                                        </div>
                                        <div class="mb-4">
                                            <label for="novel-translator" class="block text-sm font-medium text-gray-300 text-start">Nhóm dịch</label>
                                            <select id="novel-translator" name="translator" class="p-2 mt-1 block w-full py-2 px-3 border border-gray-700 bg-secondary-light text-gray-200 rounded-md shadow-sm focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
                                                <option value="">Mặc định</option>
                                                <?php foreach($translators['data'] as $translator): ?>
                                                    <option value="<?= $translator['fullname']; ?>"><?= $translator['fullname']; ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="mb-4">
                                            <label for="novel-description" class="block text-sm font-medium text-gray-300 text-start">Mô tả</label>
                                            <textarea id="novel-description" name="content" rows="10" class="p-2 mt-1 focus:ring-primary focus:border-primary block w-full shadow-sm sm:text-sm border-gray-700 bg-secondary-light text-gray-200 rounded-md"></textarea>
                                        </div>
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                            <div class="mb-4">
                                                <label for="novel-cover" class="block text-sm font-medium text-gray-300 text-start">Ảnh bìa</label>
                                                <input type="file" id="novel-cover" name="picture" class="mt-1 block w-full text-sm text-gray-300 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-primary file:text-white hover:file:bg-primary-dark">
                                                <input type="hidden" name="hidden_picture" id="hidden_picture" value="">
                                                <img id="cover-preview" src="" alt="Preview ảnh bìa" style="display:none; max-width:200px; margin-top:10px; border:1px solid #444;"/>
                                            </div>
                                            <div class="mb-4">
                                                <label for="novel-latest_chapter" class="block text-sm font-medium text-gray-300 text-start">Chương cuối</label>
                                                <input type="text" name="latest_chapter" id="novel-latest_chapter" class="p-2 mt-1 focus:ring-primary focus:border-primary block w-full shadow-sm sm:text-sm border-gray-700 bg-secondary-light text-gray-200 rounded-md">
                                                
                                                <label for="novel-updated_at" class="block text-sm font-medium text-gray-300 mt-2 text-start">Chỉnh sửa lần cuối</label>
                                                <input type="text" readonly="" id="novel-updated_at" class="p-2 mt-1 focus:ring-primary focus:border-primary block w-full shadow-sm sm:text-sm border-gray-700 bg-secondary-light text-gray-200 rounded-md">
                                                    <label for="novel-release-year" class="block text-sm font-medium text-gray-300 text-start">Năm phát hành</label>
                                                    <input type="number" id="novel-release-year" name="release_year" min="1900" max="<?= date("Y", time())?>" class="p-2 mt-1 focus:ring-primary focus:border-primary block w-full shadow-sm sm:text-sm border-gray-700 bg-secondary-light text-gray-200 rounded-md">
                                               
                                            </div>
                                        </div>
                                        <div class="mb-4">
                                            <label for="novel-categories" class="block text-sm font-medium text-gray-300 text-start">Thể loại</label>
                                            <div class="grid grid-cols-2 gap-2">
                                                <?php foreach($categories as $category): ?>
                                                    <label class="flex items-center space-x-2 text-sm text-white">
                                                    <input type="checkbox" name="categories[]" value="<?= htmlspecialchars($category['slug']); ?> - <?= htmlspecialchars($category['name']); ?>" class="form-checkbox text-primary bg-secondary-light border-gray-700 rounded">
                                                    <span><?= htmlspecialchars($category['name']); ?></span>
                                                    </label>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                        <div class="bg-secondary-light px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                                            <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-primary text-base font-medium text-white hover:bg-primary-dark focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary sm:ml-3 sm:w-auto sm:text-sm">
                                            Lưu
                                            </button>
                                            <button type="button" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-700 shadow-sm px-4 py-2 bg-secondary text-base font-medium text-gray-300 hover:bg-secondary-light focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm" id="close-modal">
                                            Hủy
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
       
        <!-- Success Toast -->
        <div class="fixed bottom-4 right-4 z-50 bg-green-900 text-green-100 px-6 py-3 rounded-md shadow-lg flex items-center space-x-2 transform translate-y-20 opacity-0 transition-all duration-500" id="success-toast">
            <i class="fas fa-check-circle text-green-300"></i>
            <span id="toast-message">Chapter saved successfully!</span>
            <button class="ml-4 text-green-300 hover:text-white focus:outline-none" id="close-toast">
            <i class="fas fa-times"></i>
            </button>
        </div>
        <script>
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.getElementById('main-content');
            const toggleSidebarBtn = document.getElementById('toggle-sidebar');
            const closeSidebarBtn = document.getElementById('close-sidebar');
            
            let sidebarOpen = window.innerWidth >= 768;
            
            function updateSidebar() {
                if (sidebarOpen) {
                    sidebar.classList.remove('-translate-x-full');
                    if (window.innerWidth >= 768) {
                        mainContent.classList.add('md:ml-64');
                    }
                } else {
                    sidebar.classList.add('-translate-x-full');
                    if (window.innerWidth >= 768) {
                        mainContent.classList.remove('md:ml-64');
                    }
                }
            }
            
            function toggleSidebar() {
                sidebarOpen = !sidebarOpen;
                updateSidebar();
            }
            
            // On load
            document.addEventListener('DOMContentLoaded', () => {
                updateSidebar();
            });
            
            // Toggle sidebar
            toggleSidebarBtn?.addEventListener('click', toggleSidebar);
            closeSidebarBtn?.addEventListener('click', () => {
                sidebarOpen = false;
                updateSidebar();
            });
            
            // Responsive resize
            window.addEventListener('resize', () => {
                if (window.innerWidth >= 768) {
                    sidebarOpen = true;
                } else {
                    sidebarOpen = false;
                }
                updateSidebar();
            });
            
            //Add modal
            const modal = document.getElementById('add-novel-modal');
            
            document.getElementById('add-novel-button').addEventListener('click', function() {
                modal.classList.remove('hidden');
                $('#add-novel-form')[0].reset();
                $('#cover-preview').addClass('hidden');
            });
            
            document.getElementById('add-novel-button').addEventListener('click', function() {
                modal.classList.remove('hidden');
            });
            
            document.getElementById('close-modal').addEventListener('click', function() {
                modal.classList.add('hidden');
            });
            
            // Close modal when clicking outside
            modal.addEventListener('click', function(event) {
                if (event.target === modal) {
                    modal.classList.add('hidden');
                }
            });
            
            ///
            
            // Handle window resize
            window.addEventListener('resize', function() {
                if (window.innerWidth >= 768 && !sidebarOpen) {
                    // Keep sidebar closed on desktop if user closed it
                    sidebar.classList.add('-translate-x-full', 'w-0');
                    sidebar.classList.remove('w-64');
                    mainContent.classList.add('ml-0');
                    mainContent.classList.remove('md:ml-64');
                }
            });
        </script>
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <!-- 1. Include iziToast CSS & JS -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/izitoast/1.4.0/css/iziToast.min.css"/>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/izitoast/1.4.0/js/iziToast.min.js"></script>
        <script>
            $(document).ready(function() {
                $('#add-novel-form').on('submit', function(e) {
                e.preventDefault(); // ngăn form submit mặc định
                
                var $form = $(this);
                var url   = $form.attr('action');           // lấy URL từ action
                var data  = new FormData(this);             // FormData để kèm file
                
                $.ajax({
                  url: url,
                  type: 'POST',
                  data: data,
                  contentType: false,
                  processData: false,
                  success: function(responseText) {
                    try {
                      const res = typeof responseText === 'object' ? responseText : JSON.parse(responseText);
                      
                      if (res.success) {
                        iziToast.success({ title: 'Thành công', message: res.message || 'Đã lưu novel thành công.', position: 'topRight' });
                        $('#cover-preview').hide();
                        $('#add-novel-modal').addClass('hidden');
                        setTimeout(function() {
                            location.reload();
                        }, 1000); // đợi 1 giây cho toast hiển thị rồi mới reload
                      } else {
                        iziToast.error({ title: 'Lỗi', message: res.message || 'Xảy ra lỗi khi lưu.', position: 'topRight' });
                      }
                    } catch (e) {
                      iziToast.error({ title: 'Lỗi', message: 'Phản hồi không hợp lệ từ server.', position: 'topRight' });
                    }
                  },
                  error: function(xhr) {
                    let msg = 'Có lỗi xảy ra. Vui lòng thử lại.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                      msg = xhr.responseJSON.message;
                    }
                    iziToast.error({ title: 'Lỗi', message: msg, position: 'topRight' });
                  }
                });

                });
            });
        </script>

        <!-- Sửa -->
        <script>
            $(function() {
                const modal = $('#add-novel-modal');
                const form  = $('#add-novel-form');
                
                $('.edit-btn').on('click', function() {
                modal.removeClass('hidden');
                const novelId = $(this).data('id'); 
                $.ajax({
                    url: `<?= admin_url('novel/get/') ?>${novelId}`,  // ví dụ: /admin/novel/get/42
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        // 1. Set lại action của form nếu cần
                        form.attr('action', `<?= admin_url('novel/edit/') ?>` + data.novel.id);
                
                        const novel = data.novel;
                        // 2. Đổ dữ liệu vào form
                        $('#novel-title').val(novel.name);
                        $('#novel-origin').val(novel.origin_name);
                        $('#novel-author').val(novel.author);
                        $('#novel-translator').val(novel.translator);
                        $('#novel-description').val(novel.content);
                        $('#novel-latest_chapter').val(novel.latest_chapter);
                        $('#novel-release-year').val(novel.release_year);
                        $('#novel-updated_at').val(novel.updated_at);
                        $('#hidden_picture').val(novel.thumb_url);
                
                        // reset tất cả options trước rồi select lại
                        var selectedSlugs = novel.slug_categories
                        .split(',')
                        .map(function(s){ return s.trim(); });
                
                        // 2. Lặp qua từng option, tách slug trước dấu " - " và so sánh
                        document.querySelectorAll('input[name="categories[]"]').forEach(function (checkbox) {
                            const fullVal = checkbox.value; // "dam-my - Đam Mỹ"
                            const slug = fullVal.split(' - ')[0].trim();

                            checkbox.checked = selectedSlugs.includes(slug);
                        });
                
                        var imgUrl = '<?= base_url("public/uploads/novel/") ?>' + novel.slug +  '/' + novel.thumb_url;
                
                        // 2. Gán src và show ảnh
                        $('#cover-preview')
                            .attr('src', imgUrl)
                            .show();
                
                        // 3. Mở modal
                        modal.removeClass('hidden');
                    },
                    error: function(xhr) {
                        const msg = xhr.responseJSON && xhr.responseJSON.error
                                ? xhr.responseJSON.error
                                : 'Không thể tải dữ liệu.';
                        iziToast.error({
                        title: 'Lỗi',
                        message: msg,
                        position: 'topRight'
                        });
                    }
                    });
                });
                
                // Đóng khi bấm nút đóng
                $('#close-modal').on('click', function() {
                    modal.addClass('hidden');
                });

                // Đóng khi bấm phím ESC
                $(document).on('keydown', function(e) {
                    if (e.key === 'Escape') {
                        modal.addClass('hidden');
                    }
                });

                // Đóng khi click ra ngoài nội dung modal
                modal.on('click', function(e) {
                    // Nếu click ngoài #add-novel-form thì ẩn modal
                    if (!$(e.target).closest('#add-novel-form').length) {
                        modal.addClass('hidden');
                    }
                });

            });
                
                $(document).ready(function(){
                    $('#novel-cover').on('change', function(){
                        const file = this.files[0];
                        if (!file) {
                        $('#cover-preview').hide();
                        return;
                        }
                        // Cách 1: dùng URL.createObjectURL
                        const url = URL.createObjectURL(file);
                        $('#cover-preview')
                        .attr('src', url)
                        .show();
                    });
                });
        </script>

    </body>
</html>