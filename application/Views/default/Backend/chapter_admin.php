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
            Render::block('sidebar', ['layout' => 'default', 'active' => 'manga']);
            ?>
        <!-- Main Content -->
        <div id="main-content" class="transition-all duration-300 ease-in-out md:ml-64 ml-0">
            <!-- Header -->
            <?php
                Render::block('header', [
                    'layout' => 'backend', 
                    'totalMangas' => $totalMangas, 
                    'updatedToday' => $updatedToday,
                    'updatedWeek' => $updatedWeek,
                    'updatedMonth' => $updatedMonth,
                    ]
                );
            ?>
            <!-- Main Content Area -->
            <main class="p-4 sm:p-6 overflow-x-hidden">
                <div class="mb-6">
                    <h1 class="text-2xl font-bold text-gray-100">Quản lý chương</h1>
                    <p class="text-gray-400">Truyện này có tổng cộng <span class="text-primary font-bold"><?= number_format($totalChapters); ?></span> chương </p>
                </div>
                <!-- Thông tin truyện  -->
                <table class="min-w-full divide-y divide-gray-700">
                    <thead class="bg-secondary-light">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Hình
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                <div class="flex items-center cursor-pointer">
                                    Tên truyện
                                </div>
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                <div class="flex items-center cursor-pointer">
                                    Chapter
                                </div>
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Thể loại
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                <div class="flex items-center cursor-pointer">
                                    View
                                </div>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-secondary divide-y divide-gray-700">
                        <!-- Manga Item 1 -->
                        <tr class="bg-secondary-light">
                            <td class="px-6 py-4 ">
                                <img src="<?= manga_image($manga['thumb_url'], $manga['slug']);?>" alt="<?= htmlspecialchars($manga['name']); ?>" class="w-32 object-cover rounded">
                            </td>
                            <td class="px-6 py-4 ">
                                <div class="text-sm font-medium text-gray-200"><?= htmlspecialchars($manga['name']); ?></div>
                            </td>
                            <td class="px-6 py-4 ">
                                <div class="text-sm font-medium text-gray-200"><?= htmlspecialchars($manga['latest_chapter']); ?></div>
                            </td>
                            <td class="px-6 py-4 ">
                                <?php $cates = explode(', ', htmlspecialchars($manga['categories'])); ?>
                                <?php foreach($cates as $category) :?>
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-purple-100 text-primary">
                                <?= htmlspecialchars($category); ?>
                                </span>
                                <?php endforeach; ?>
                            </td>
                            <td class="px-6 py-4  text-sm text-gray-300">
                                <?= htmlspecialchars(number_format($manga['view_count'])); ?>
                            </td>
                        </tr>
                    </tbody>
                </table>
                <!-- Chapter Management -->
                <div class="bg-secondary rounded-lg shadow-md overflow-hidden">
                    <form action="<?= $slug ?>" method="GET">
                        <!-- Table Controls -->
                        <div class="p-4 border-b border-gray-700 flex flex-col md:flex-row md:items-center md:justify-between space-y-4 md:space-y-0">
                            <div class="relative w-full md:w-64">
                                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                    <i class="fas fa-search text-gray-400"></i>
                                </div>
                                <input name="q" value="<?= htmlspecialchars($keysearch); ?>" type="text" class="pl-10 pr-4 py-2 bg-secondary-light border border-gray-700 rounded-md w-full focus-ring text-gray-200" placeholder="Tìm kiếm chương...">
                            </div>
                            <div class="flex flex-col sm:flex-row space-y-2 sm:space-y-0 sm:space-x-2 w-full md:w-auto">
                                <select name="sort" onchange="this.form.submit()" class="px-4 py-2 bg-secondary-light border border-gray-700 rounded-md focus-ring text-gray-200">
                                    <option value="">Sắp xếp</option>
                                    <option value="chapter_title ASC"  <?= ($_GET['sort'] ?? '') === 'chapter_title ASC'  ? 'selected' : '' ?>>Tên Chapter A–Z</option>
                                    <option value="chapter_name ASC"  <?= ($_GET['sort'] ?? '') === 'chapter_name ASC'  ? 'selected' : '' ?>>Chapter A-Z</option>
                                    <option value="chapter_name DESC"  <?= ($_GET['sort'] ?? '') === 'chapter_name DESC'  ? 'selected' : '' ?>>Chapter Z-A (Mặc định)</option>
                                    <option value="updated_at DESC" <?= ($_GET['sort'] ?? '') === 'updated_at DESC' ? 'selected' : '' ?>>Mới cập nhật</option>
                                </select>
                            </div>
                        </div>
                    </form>
                    <div class="p-4 border-b border-gray-700 flex flex-col md:flex-row md:items-center md:justify-between space-y-4 md:space-y-0">
                        <button class="flex items-center justify-center px-4 py-2 bg-primary hover:bg-primary-dark text-white rounded-md transition-colors duration-200" id="add-manga-button">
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
                                        Chapter
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        <div class="flex items-center cursor-pointer">
                                            Tên Chapter
                                        </div>
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        <div class="flex items-center cursor-pointer">
                                            Ngày cập nhật
                                        </div>
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        <div class="flex items-center cursor-pointer">
                                            Link truyện
                                        </div>
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Thao tác
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-secondary divide-y divide-gray-700">
                                <!-- Manga Item 1 -->
                                <?php foreach($chapters['data'] as $chapter): ?>
                                <tr class="hover:bg-secondary-light">
                                    <td class="px-6 py-4 ">
                                        <div class="text-sm font-medium text-gray-200"><?= htmlspecialchars($chapter['chapter_name']); ?></div>
                                    </td>
                                    <td class="px-6 py-4 ">
                                        <div class="text-sm font-medium text-gray-200"><?= htmlspecialchars($chapter['chapter_title']); ?></div>
                                    </td>
                                    <td class="px-6 py-4  text-sm text-gray-300">
                                        <?= htmlspecialchars(date('H:i:s d/m/Y', strtotime($chapter['updated_at']))); ?>
                                    </td>
                                    <td class="px-6 py-4  text-sm text-gray-300">
                                        <a href="<?= chapter_url('manga', $manga['slug'], $chapter['chapter_slug'])?>">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-xl bg-purple-100 text-primary">
                                        Đọc
                                        </span>
                                        </a>
                                    </td>
                                    <td class="px-6 py-4  text-lg font-medium">
                                        <div class="flex space-x-2">
                                            <button class="edit-btn text-yellow-500 hover:text-yellow-300" data-id="<?= htmlspecialchars($chapter['id']); ?>" title="Edit">
                                            <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="delete-btn text-red-500 hover:text-red-300" data-id="<?= htmlspecialchars($chapter['id']); ?>" title="Delete">
                                            <i class="fas fa-trash"></i>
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
                            if ($chapters['is_next'] || $paged > 1) {
                                Render::block(
                                    'pagination',
                                    [
                                        'layout'        => 'backend',
                                        'data'          => [
                                            'paged'     => $paged,
                                            'is_next'   => $chapters['is_next'],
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
        <!-- Add Manga Modal -->
        <div class="fixed inset-0 z-50 overflow-y-auto hidden" id="add-manga-modal">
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
                                    Thêm chương mới
                                </h3>
                                <div class="mt-4">
                                    <form id="add-manga-form" action="<?= admin_url('chapter/add'); ?>" method="POST" enctype="multipart/form-data">
                                        <!-- Chapter number -->
                                        <div class="mb-4">
                                            <label for="chapter-name" class="block text-sm font-medium text-white text-start">
                                            Chương số
                                            </label>
                                            <input type="text" id="chapter-name" name="chapter_name" class="mt-1 block w-full p-2 bg-secondary-light border border-gray-700 rounded-md text-gray-200">
                                        </div>
                                        <!-- Chapter title -->
                                        <div class="mb-4">
                                            <label for="chapter-title" class="block text-sm font-medium text-white text-start">
                                            Tên chương
                                            </label>
                                            <input type="text" id="chapter-title" name="chapter_title" class="mt-1 block w-full p-2 bg-secondary-light border border-gray-700 rounded-md text-gray-200">
                                        </div>
                                        <!-- File input -->
                                        <div class="mb-4">
                                            <label for="manga-api" class="block text-sm font-medium text-white text-start">
                                            API
                                            </label>
                                            <input type="url" id="manga-api" name="api_url" class="mt-1 block w-full p-2 bg-secondary-light border border-gray-700 rounded-md text-gray-200">
                                        </div>
                                        <!-- Existing images preview -->
                                        <div id="existing-images-preview"
                                            class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-6 gap-2 mb-4"></div>
                                        <!-- New images preview -->
                                        <div id="images-preview"
                                            class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-6 gap-2 mb-4"></div>
                                        <!-- Hidden fields -->
                                        <input type="hidden" name="manga_slug" value="<?= $manga['slug']; ?>">
                                        <input type="hidden" name="manga_id"   value="<?= $manga['id']; ?>">
                                        <!-- Đầu vào để track những existing images cần xóa -->
                                        <div id="to-delete-inputs"></div>
                                        <!-- Footer buttons -->
                                        <div class="flex justify-end space-x-2 mt-6">
                                            <button type="button"
                                                id="close-modal"
                                                class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-500">
                                            Hủy
                                            </button>
                                            <button type="submit"
                                                class="px-4 py-2 bg-primary text-white rounded-md hover:bg-primary-dark">
                                            Lưu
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
        <!-- Delete Confirmation Modal -->
        <div class="fixed inset-0 z-50 overflow-y-auto hidden" id="delete-modal">
            <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 transition-opacity" aria-hidden="true">
                    <div class="absolute inset-0 bg-gray-900 opacity-75"></div>
                </div>
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                <div class="inline-block align-bottom bg-secondary rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                    <div class="bg-secondary px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                                <i class="fas fa-exclamation-triangle text-red-1000"></i>
                            </div>
                            <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                                <h3 class="text-lg leading-6 font-medium text-gray-200" id="modal-title">
                                    Xóa Chapter
                                </h3>
                                <div class="mt-2">
                                    <p class="text-sm text-gray-400">
                                        Bạn có chắc chắn muốn xóa Chapter này không?
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-secondary-light px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                        <button type="button" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-1000 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:ml-3 sm:w-auto sm:text-sm" id="submit-delete-modal">
                        Xóa
                        </button>
                        <button type="button" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-700 shadow-sm px-4 py-2 bg-secondary text-base font-medium text-gray-300 hover:bg-secondary-light focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm" id="close-delete-modal">
                        Hủy
                        </button>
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
        <!-- Thêm -->
        <script>
            $(document).ready(function() {
                $('#add-manga-form').on('submit', function(e) {
                e.preventDefault(); // ngăn form submit mặc định
                
                var $form = $(this);
                var url   = $form.attr('action');           // lấy URL từ action
                var data  = new FormData(this);             // FormData để kèm file
            
                
                $.ajax({
                    url: url,
                    type: 'POST',
                    data: data,
                    contentType: false,       // cần cho FormData
                    processData: false,       // cần cho FormData
                    dataType: 'json',         // giả sử server trả về JSON
                    success: function(res) {
                        if (res.success) {
                        iziToast.success({
                            title: 'Thành công',
                            message: res.message || 'Đã lưu manga thành công.',
                            position: 'topRight'
                        });
                        // Ví dụ: reset form hoặc đóng modal
                        // $form[0].reset();
                        
                        $('#cover-preview').hide();
                        $('#add-manga-modal').addClass('hidden');
                        } else {
                        iziToast.error({
                            title: 'Lỗi',
                            message: res.message || 'Xảy ra lỗi khi lưu.',
                            position: 'topRight'
                        });
                        }
                    },
                    error: function(xhr, status, error) {
                        // Nếu server trả về JSON chứa message
                        var msg = 'Có lỗi xảy ra. Vui lòng thử lại.';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                        msg = xhr.responseJSON.message;
                        }
                        iziToast.error({
                        title: 'Lỗi',
                        message: msg,
                        position: 'topRight'
                        });
                    }
                    });
                });
            });
        </script>
        <!-- Sửa -->
        <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
        <script>
            document.addEventListener("DOMContentLoaded", function () {
                const MAX_FILES = 100;
                let mode = 'add';
                let currentMangaSlug = '', currentChapterSlug = '';
                
                const $modal = $('#add-manga-modal');
                const $form = $('#add-manga-form');
                const $chapterApi = $('#manga-api');
                const $chapterName = $('#chapter-name');
                const $chapterTitle = $('#chapter-title');
                
                
                function resetAll() {
                  mode = 'add';
                  existingFiles = [];
                  filesToDelete = [];
                  selectedFiles = [];
                  currentMangaSlug = '';
                  currentChapterSlug = '';
                  $form[0].reset();
                  $form.attr('action', '<?= admin_url("chapter/add_api") ?>');
                }
                
                // Sự kiện từ các nút
                $(document).on('click', '.edit-btn', function () {
                  resetAll();
                  mode = 'edit';
                  const chapterId = $(this).data('id');
                  $modal.removeClass('hidden');
                
                  $.getJSON(`<?= admin_url('chapter/get/') ?>${chapterId}`, data => {
                    $form.attr('action', `<?= admin_url('chapter/edit_api/') ?>${chapterId}`);
                    $chapterName.val(data.chapter_name);
                    $chapterTitle.val(data.chapter_title);
                    $chapterApi.val(data.api_url);
                    currentMangaSlug = data.manga_slug;
                    currentChapterSlug = data.chapter_slug;
                    $form.find('[name="manga_slug"]').val(currentMangaSlug);
                    $form.find('[name="chapter_slug"]').val(currentChapterSlug);
                
                    try {
                      existingFiles = JSON.parse(data.api_url || '[]');
                    } catch {
                      existingFiles = [];
                    }
                
                    updateExistingPreview();
                  }).fail(() => {
                    iziToast.error({ title: 'Lỗi', message: 'Không thể tải dữ liệu.', position: 'topRight' });
                  });
                });
                
                $('#close-modal').on('click', () => $modal.addClass('hidden'));
                
                $(document).on('keydown', function (e) {
                  if (e.key === 'Escape') {
                    $modal.addClass('hidden');
                  }
                });
                
                $modal.on('click', function (e) {
                  const $target = $(e.target);
                  if (
                    !$target.closest('#add-manga-form').length &&
                    !$target.closest('.delete-btn').length
                  ) {
                    $modal.addClass('hidden');
                  }
                });
                
                
                $('#add-manga-button').on('click', function () {
                    resetAll();
                    $modal.removeClass('hidden');
                });
            });
        </script>
        <!-- Xóa -->
        <script>
            $(function(){
                let selectedId = null;
            
                // 1) Click nút Xóa → show modal, lưu ID
                $('.delete-btn').on('click', function(){
                    selectedId = $(this).data('id');
                    $('#delete-modal').removeClass('hidden');
                });
            
                // 2) Đóng modal
                $('#close-delete-modal').on('click', function(){
                    $('#delete-modal').addClass('hidden');
                    selectedId = null;
                });
            
                // 3) Confirm Xóa → AJAX
                $('#submit-delete-modal').on('click', function(){
                    if (!selectedId) return;
            
                    $.ajax({
                    url: '<?= admin_url("chapter/delete/") ?>' + selectedId,  // URL API
                    type: 'GET',       // hoặc 'POST' / 'DELETE' tùy API của bạn
                    dataType: 'json',
                    success: function(res){
                        if (res.success) {
                        // 1) đóng modal
                        $('#delete-modal').addClass('hidden');
                        // 2) remove dòng <tr> chứa nút vừa xóa
                        $('.delete-btn[data-id="'+selectedId+'"]')
                            .closest('tr')
                            .remove();
                        selectedId = null;
                        iziToast.success({
                            title: 'Thành công',
                            message: res.message || 'Đã lưu manga thành công.',
                            position: 'topRight'
                        });
                        } else {
                            iziToast.error({
                                title: 'Lỗi',
                                message: res.message || 'Xảy ra lỗi khi lưu.',
                                position: 'topRight'
                            });
                        }
                    },
                    error: function(xhr, status){
                        console.error(status, xhr.responseText);
                        alert('Lỗi kết nối đến server.');
                    }
                    });
                });
            });
        </script>
    </body>
</html>