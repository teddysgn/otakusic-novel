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
            Render::block('sidebar', ['layout' => 'default', 'active' => 'notification']);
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
                    <h1 class="text-2xl font-bold text-gray-100">Thông báo Chương mới cập nhật hôm nay</h1>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6 mb-8">
                    <a href="<?= admin_url('notification/novel'); ?>">
                        <div class="stats-card bg-secondary-dark rounded-2xl shadow-sm border border-primary p-6 hover:bg-blue-500 transition-all">
                            <div class="flex items-center justify-center">
                                <div>
                                    <p class="text-sm font-medium text-gray-100">Truyện mới</p>
                                </div>
                            </div>
                        </div>
                    </a>
                    <a href="<?= admin_url('notification/chapter'); ?>">
                        <div class="stats-card bg-primary text-white rounded-2xl shadow-sm border border-primary p-6 hover:bg-blue-500 transition-all">
                            <div class="flex items-center justify-center">
                                <div>
                                    <p class="text-sm font-medium text-gray-100">Chương mới</p>
                                </div>
                            </div>
                        </div>
                    </a>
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
                        </div>
                    </form>
                    <!-- Table -->
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-700">
                            <thead class="bg-secondary-light">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Hình
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                       Tên truyện
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Chương
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Trạng thái
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        View
                                    </th>
                                </tr>
                            </thead>
                            <?php foreach($novels['data'] as $novel): ?>
                                <?php
                                    // Đếm số chapter của novel
                                    $chapterCount = 0;
                                    foreach ($chapters['data'] as $chapter) {
                                        if ($novel['slug'] == $chapter['novel_slug']) {
                                            $chapterCount++;
                                        }
                                    }
                                ?>
                                <?php if($chapterCount > 0): ?>
                                    <?php $first = true; ?>
                                    <?php foreach($chapters['data'] as $chapter): ?>
                                        <?php if($novel['slug'] == $chapter['novel_slug']): ?>
                                            <tr>
                                                <?php if($first): ?>
                                                    <td rowspan="<?= $chapterCount ?>" class="px-6 py-4 align-top">
                                                        <a href="<?= novel_form($novel['id']); ?>">
                                                            <img src="<?= novel_image($novel['thumb_url'], $novel['slug']);?>" alt="<?= htmlspecialchars($novel['name']); ?>" class="w-32 object-cover rounded">
                                                        </a>
                                                    </td>
                                                    <?php $first = false; ?>
                                                <?php endif; ?>
                            
                                                <td class="px-6 py-4">
                                                    <a href="<?= novel_form($novel['id']); ?>">
                                                        <div class="text-sm font-medium text-gray-200"><?= htmlspecialchars($novel['name']); ?></div>
                                                    </a>
                                                </td>
                                                <td class="px-6 py-4">
                                                    <div class="text-sm text-gray-300"><?= htmlspecialchars($chapter['chapter_name']); ?></div>
                                                </td>
                                                <td class="px-6 py-4">
                                                    <?php
                                                        $class = $chapter['status'] == 'active' ? 'bg-green-100 text-green-500' : 'bg-red-100 text-red-500';
                                                    ?>
                                                    <span data-id="<?= $chapter['status']?>-<?= $chapter['id']?>" class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full cursor-pointer status-toggle <?= $class; ?>">
                                                        <?= ucfirst(htmlspecialchars($chapter['status'])); ?>
                                                    </span>
                                                </td>
                                                <td class="px-6 py-4 text-sm text-gray-300">
                                                    <?= htmlspecialchars(number_format($chapter['view'])); ?>
                                                </td>
                                            </tr>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            <?php endforeach; ?>

                        </table>
                    </div>
                    <div class="bg-secondary px-4 py-3 flex items-center justify-between border-t border-gray-200 sm:px-6">
                        <?php
                            if ($novels['is_next'] || $paged > 1) {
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
        
        <!-- Status -->
        <script>
            $(document).on('click', '.status-toggle', function () {
                const span = $(this);
                const dataId = span.data('id'); // ví dụ: "approved-123"
                const [currentStatus, id] = dataId.split('-');

                // Gửi AJAX để đổi trạng thái
                $.ajax({
                    url: '<?= admin_url("chapter/status/") ?>' + dataId, // Thay bằng URL phù hợp trong hệ thống bạn
                    method: 'GET',
                    success: function (response) {
                        if (response.success) {
                            const newStatus = response.status;
                            const newClass = newStatus === 'active'
                                ? 'bg-green-100 text-green-500'
                                : 'bg-red-100 text-red-500';

                            // Cập nhật text, class, data-id
                            span
                                .removeClass('bg-green-100 text-green-500 bg-red-100 text-red-500')
                                .addClass(newClass)
                                .text(newStatus.charAt(0).toUpperCase() + newStatus.slice(1))
                                .data('id', `${newStatus}-${id}`);

                            iziToast.success({
                                title: 'Thành công',
                                message: 'Trạng thái đã được cập nhật!',
                                position: 'topRight'
                            });
                        } else {
                            iziToast.error({
                                title: 'Lỗi',
                                message: 'Phản hồi không hợp lệ.',
                                position: 'topRight'
                            });
                        }
                    },
                    error: function () {
                        alert('Đổi trạng thái thất bại.');
                    }
                });
            });
        </script>
    </body>
</html>