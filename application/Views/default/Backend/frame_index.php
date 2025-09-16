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
            Render::block('sidebar', ['layout' => 'default', 'active' => 'frame']);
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
                    <h1 class="text-2xl font-bold text-gray-100">Quản lý khung hình</h1>
                </div>
                <!-- Manga Management -->
                <div class="bg-secondary rounded-lg shadow-md overflow-hidden">
                    <form action="<?= $slug ?>" method="GET">
                        <!-- Table Controls -->
                        <div class="p-4 border-b border-gray-700 flex flex-col md:flex-row md:items-center md:justify-between space-y-4 md:space-y-0">
                            <div class="relative w-full md:w-64">
                                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                    <i class="fas fa-search text-gray-400"></i>
                                </div>
                                <input name="q" value="<?= htmlspecialchars($keysearch); ?>" type="text" class="pl-10 pr-4 py-2 bg-secondary-light border border-gray-700 rounded-md w-full focus-ring text-gray-200" placeholder="Tìm kiếm người dùng...">
                            </div>
                            <div class="flex flex-col sm:flex-row space-y-2 sm:space-y-0 sm:space-x-2 w-full md:w-auto">
                                <select name="type" onchange="this.form.submit()" class="px-4 py-2 bg-secondary-light border border-gray-700 rounded-md focus-ring text-gray-200">
                                    <option value="">Loại khung</option>
                                    <option value="free"  <?= ($_GET['type'] ?? '') === 'free'  ? 'selected' : '' ?>>Free</option>
                                    <option value="vip"  <?= ($_GET['type'] ?? '') === 'vip'  ? 'selected' : '' ?>>VIP</option>
                                    <option value="season"  <?= ($_GET['type'] ?? '') === 'season'  ? 'selected' : '' ?>>Mùa</option>
                                    <option value="purchased"  <?= ($_GET['type'] ?? '') === 'purchased'  ? 'selected' : '' ?>>Mua</option>
                                    <option value="level" <?= ($_GET['type'] ?? '') === 'level' ? 'selected' : '' ?>>Level</option>
                                    <option value="event" <?= ($_GET['type'] ?? '') === 'event' ? 'selected' : '' ?>>Event</option>
                                </select>
                                <select name="sort" onchange="this.form.submit()" class="px-4 py-2 bg-secondary-light border border-gray-700 rounded-md focus-ring text-gray-200">
                                    <option value="">Sắp xếp</option>
                                    <option value="name ASC"  <?= ($_GET['sort'] ?? '') === 'name ASC'  ? 'selected' : '' ?>>Tên A–Z</option>
                                    <option value="name DESC"  <?= ($_GET['sort'] ?? '') === 'name DESC'  ? 'selected' : '' ?>>Tên Z-A</option>
                                </select>
                                <select name="shape" onchange="this.form.submit()" class="px-4 py-2 bg-secondary-light border border-gray-700 rounded-md focus-ring text-gray-200">
                                    <option value="">Dạng khung</option>
                                    <option value="circle"  <?= ($_GET['sort'] ?? '') === 'circle'  ? 'selected' : '' ?>>Tròn</option>
                                    <option value="square"  <?= ($_GET['sort'] ?? '') === 'square'  ? 'selected' : '' ?>>Vuông</option>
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
                                        Hình
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Tên
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Loại
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Dạng
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Yêu cầu
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Giá
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Trạng thái
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Ngày tạo
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Thao tác
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-secondary divide-y divide-gray-700">
                                <!-- Manga Item 1 -->
                                <?php foreach($frames['data'] as $frame): ?>
                                <tr class="hover:bg-secondary-light">
                                    <td class="px-6 py-4">
                                        <img src="/public/uploads/frame/<?= $frame['picture']; ?>" alt="<?= htmlspecialchars($frame['name']); ?>" class="w-32 object-cover rounded">
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm font-medium text-gray-200"><?= htmlspecialchars($frame['name']); ?></div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <?php
                                            switch ($frame['type']) {
                                                case 'vip':
                                                    $type = 'VIP';
                                                    break;
                                                case 'purchased':
                                                    $type = 'Mua';
                                                    break;
                                                case 'level':
                                                    $type = 'Level';
                                                    break;
                                                case 'season':
                                                    $type = 'Mùa';
                                                    break;
                                                case 'season':
                                                    $type = 'Mùa';
                                                    break;
                                                case 'event':
                                                    $type = 'Event';
                                                    break;
                                                default:
                                                    $type = 'Free';
                                                    break;
                                            }
                                        
                                        ?>
                                        <div class="text-sm text-gray-300"><?= htmlspecialchars(ucfirst($type)); ?></div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <?php
                                            switch ($frame['shape']) {
                                                case 'circle':
                                                    $shape = 'Tròn';
                                                    break;
                                                case 'square':
                                                    $shape = 'Vuông';
                                                    break;
                                                default:
                                                    $shape = 'Tròn';
                                                    break;
                                            }
                                        
                                        ?>
                                        <div class="text-sm text-gray-300"><?= htmlspecialchars(ucfirst($shape)); ?></div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <?php if($frame['required_level'] != null): ?>
                                            <div class="text-sm text-gray-300"> LV<?= htmlspecialchars($frame['required_level']); ?></div>
                                        <?php else: ?>
                                            <?php if($frame['required_vip'] != null): ?>
                                                <div class="text-sm text-gray-300"> VIP<?= htmlspecialchars($frame['required_vip']); ?></div>
                                            <?php else: ?>
                                                <div class="text-sm text-gray-300"></div>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm text-gray-300"><?= ($frame['price'] ?? 0) <= 0 ? '' : number_format(htmlspecialchars($frame['price'] ?? 0)); ?></div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <?php
                                            $class = $frame['status'] == 'active' ? 'bg-green-100 text-green-500' : 'bg-red-100 text-red-500';
                                        ?>
                                        <span data-id="<?= $frame['status']?>-<?= $frame['id']?>" class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full cursor-pointer status-toggle <?= $class; ?>">
                                            <?= ucfirst(htmlspecialchars($frame['status'])); ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-300">
                                        <?= htmlspecialchars(date('H:i:s d/m/Y', strtotime($frame['created_at']))); ?>
                                    </td>
                                    <td class="px-6 py-4 text-lg font-medium">
                                        <div class="flex space-x-2">
                                            <button class="edit-btn text-yellow-500 hover:text-yellow-300" data-id="<?= htmlspecialchars($frame['id']); ?>" title="Edit">
                                            <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="delete-btn text-red-500 hover:text-red-300" data-id="<?= htmlspecialchars($frame['id']); ?>" title="Delete">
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
                            if ($frames['is_next'] || $paged > 1) {
                                Render::block(
                                    'pagination',
                                    [
                                        'layout'        => 'backend',
                                        'data'          => [
                                            'paged'     => $paged,
                                            'is_next'   => $frames['is_next'],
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
                                    Thông tin khung hình
                                </h3>
                                <div class="mt-4">
                                    <form id="add-manga-form" action="<?= admin_url('frame/add'); ?>" method="POST" enctype="multipart/form-data">
                                        <div class="mb-4">
                                            <label for="name" class="block text-sm font-medium text-gray-300">Tên khung</label>
                                            <input type="text" id="name" name="name" class="p-2 mt-1 focus:ring-primary focus:border-primary block w-full shadow-sm sm:text-sm border-gray-700 bg-secondary-light text-gray-200 rounded-md">
                                        </div>
                                        
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                            <div class="mb-4">
                                                <label for="picture" class="block text-sm font-medium text-gray-300">Hình ảnh</label>
                                                <input type="file" id="picture" name="picture" class="mt-1 block w-full text-sm text-gray-300 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-primary file:text-white hover:file:bg-primary-dark">
                                                <input type="hidden" name="hidden_picture" id="hidden_picture" value="">
                                                <img id="cover-preview" src="" alt="Preview avatar" style="display:none; max-width:200px; margin-top:10px;"/>
                                            </div>
                                            <div class="mb-4">
                                                <label for="status" class="block text-sm font-medium text-gray-300">Trạng thái</label>
                                                <select id="status" name="status" class="p-2 mt-1 block w-full py-2 px-3 border border-gray-700 bg-secondary-light text-gray-200 rounded-md shadow-sm focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
                                                    <option value="active">Active</option>
                                                    <option value="inactive">Inactive</option>
                                                </select>
                                            </div>
                                            <div class="mb-4">
                                                <label for="type" class="block text-sm font-medium text-gray-300">Loại khung</label>
                                                <select id="type" name="type" class="p-2 mt-1 block w-full py-2 px-3 border border-gray-700 bg-secondary-light text-gray-200 rounded-md shadow-sm focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
                                                    <option value="free">Free</option>
                                                    <option value="vip">Vip</option>
                                                    <option value="season">Mùa</option>
                                                    <option value="purchased">Mua</option>
                                                    <option value="level">Level</option>
                                                    <option value="event">Event</option>
                                                </select>
                                            </div>
                                            <div class="mb-4">
                                                <label for="shape" class="block text-sm font-medium text-gray-300">Dạng khung</label>
                                                <select id="shape" name="shape" class="p-2 mt-1 block w-full py-2 px-3 border border-gray-700 bg-secondary-light text-gray-200 rounded-md shadow-sm focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
                                                    <option value="circle">Tròn</option>
                                                    <option value="square">Vuông</option>
                                                </select>
                                            </div>
                                            <div class="mb-4">
                                                <label for="price" class="block text-sm font-medium text-gray-300">Giá</label>
                                                <input type="number" id="price" name="price" class="p-2 mt-1 focus:ring-primary focus:border-primary block w-full shadow-sm sm:text-sm border-gray-700 bg-secondary-light text-gray-200 rounded-md">
                                            </div>
                                            <div class="mb-4">
                                                <label for="required_vip" class="block text-sm font-medium text-gray-300">Yêu cầu VIP</label>
                                                <input type="number" id="required_vip" name="required_vip" class="p-2 mt-1 focus:ring-primary focus:border-primary block w-full shadow-sm sm:text-sm border-gray-700 bg-secondary-light text-gray-200 rounded-md">
                                            </div>
                                            <div class="mb-4">
                                                <label for="required_level" class="block text-sm font-medium text-gray-300">Yêu cầu Level</label>
                                                <input type="number" id="required_level" name="required_level" class="p-2 mt-1 focus:ring-primary focus:border-primary block w-full shadow-sm sm:text-sm border-gray-700 bg-secondary-light text-gray-200 rounded-md">
                                            </div>
                                            
                                            <div class="mb-4">
                                                <label for="created_at" class="block text-sm font-medium text-gray-300">Ngày tạo</label>
                                                <input type="text" disabled="true" id="created_at" name="required_vip" class="p-2 mt-1 focus:ring-primary focus:border-primary block w-full shadow-sm sm:text-sm border-gray-700 bg-secondary-light text-gray-200 rounded-md">
                                            </div>
                                            <div class="mb-4">
                                                <label for="updated_at" class="block text-sm font-medium text-gray-300">Chỉnh sửa lần cuối</label>
                                                <input type="text" disabled="true" id="updated_at" name="updated_at" class="p-2 mt-1 focus:ring-primary focus:border-primary block w-full shadow-sm sm:text-sm border-gray-700 bg-secondary-light text-gray-200 rounded-md">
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
                                <i class="fas fa-exclamation-triangle text-red-600"></i>
                            </div>
                            <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                                <h3 class="text-lg leading-6 font-medium text-gray-200" id="modal-title">
                                    Xóa khung hình
                                </h3>
                                <div class="mt-2">
                                    <p class="text-sm text-gray-400">
                                        Bạn có chắc chắn muốn xóa khung hình này không?
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-secondary-light px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                        <button type="button" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:ml-3 sm:w-auto sm:text-sm" id="submit-delete-modal">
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
            
            //Add modal
            const modal = document.getElementById('add-manga-modal');
            
            document.getElementById('add-manga-button').addEventListener('click', function() {
                modal.classList.remove('hidden');
                $('#add-manga-form')[0].reset();
                $('#cover-preview').addClass('hidden');
            });
            
            document.getElementById('add-manga-button').addEventListener('click', function() {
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
                $('#add-manga-form').on('submit', function(e) {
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
                        iziToast.success({ title: 'Thành công', message: res.message || 'Đã lưu khung hình thành công.', position: 'topRight' });
                        $('#cover-preview').hide();
                        $('#add-manga-modal').addClass('hidden');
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

          <script>
            $(document).on('click', '.status-toggle', function () {
                const span = $(this);
                const dataId = span.data('id'); // ví dụ: "approved-123"
                const [currentStatus, id] = dataId.split('-');

                // Gửi AJAX để đổi trạng thái
                $.ajax({
                    url: '<?= admin_url("frame/status/") ?>' + dataId, // Thay bằng URL phù hợp trong hệ thống bạn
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

        <!-- Sửa -->
        <script>
            $(function() {
                const modal = $('#add-manga-modal');
                const form  = $('#add-manga-form');
                
                $('.edit-btn').on('click', function() {
                modal.removeClass('hidden');
                const mangaId = $(this).data('id');
                $.ajax({
                    url: `<?= admin_url('frame/get/') ?>${mangaId}`,  // ví dụ: /admin/manga/get/42
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        // 1. Set lại action của form nếu cần
                        form.attr('action', `<?= admin_url('frame/edit/') ?>` + data.frame.id);
                
                        const frame = data.frame;
                        // 2. Đổ dữ liệu vào form
                        $('#name').val(frame.name);
                        $('#price').val(frame.price);
                        $('#created_at').val(frame.created_at);
                        $('#updated_at').val(frame.updated_at);
                        $('#status').val(frame.status);
                        $('#type').val(frame.type);
                        $('#shape').val(frame.shape);
                        $('#required_vip').val(frame.required_vip);
                        $('#required_level').val(frame.required_level);
                        $('#hidden_picture').val(frame.picture);
                
                        var imgUrl = '<?= base_url("/public/uploads/frame/") ?>' + frame.picture;
                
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
                    // Nếu click ngoài #add-manga-form thì ẩn modal
                    if (!$(e.target).closest('#add-manga-form').length) {
                        modal.addClass('hidden');
                    }
                });

                });
                
                $(document).ready(function(){
                $('#picture').on('change', function(){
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
                    url: '<?= admin_url("frame/delete/") ?>' + selectedId,  // URL API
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
                            message: res.message || 'Đã lưu người dùng thành công.',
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