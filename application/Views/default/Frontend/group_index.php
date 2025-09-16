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
            'description'   => 'Web truyện tranh top 1 Việt Nam: tải siêu nhanh – không quảng cáo – không tính phí! Otakusic: nơi Otaku đọc, sáng tạo & kiếm tiền từ đam mê!',
            'image'         => '/public/uploads/logo/logo.png',
            'url'           => base_url('group'),
            'type'          => 'website'
        ]
    ]);
?>

<body class="bg-[#1e1e1e] text-white">
    <!-- Header -->
    
    <?php
        Render::block('header', ['layout' => 'default']);
    ?>

    <!-- Main Content -->
    <div class="mx-auto px-8 py-8 inset-0 bg-[#1e1e1e] z-0">
        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Left Column - Profile Info -->
            <div class="w-full lg:w-1/3">
                <!-- Profile Card -->
                <div class="bg-dark/15 rounded-lg shadow-xl p-6 mb-6">
                    <div class="flex flex-col items-center">
                        <!-- User Info -->
                        <h1 class="text-2xl font-bold mb-1 text-primary">Danh sách bang hội</h1>
                        <p class="mb-2 text-white">Hệ thống Bang Hội là một tính năng cộng đồng đặc sắc, cho phép người chơi lập hoặc tham gia một nhóm để cùng chinh phục các thử thách.</p>
                        <p class="mb-2 text-white">Khi gia nhập Bang Hội, bạn có thể tham gia các hoạt động độc quyền như thực hiện các nhiệm vụ, cùng nhau nhận thường, Đua xếp hạng và nhận kinh nghiệm.</p>
                        <p class="mb-2 text-white">Tính năng này không chỉ thúc đẩy tinh thần đồng đội mà còn tạo nên một cộng đồng gắn kết, nơi người chơi cùng nhau phát triển và xưng bá trong thế giới manga.</p>
                        <p class="mb-2 text-white">Đọc càng nhiều, điểm càng tăng! Xếp hạng càng cao, nhận thưởng càng khủng!</p>
                    </div>
                    <div class="bg-dark rounded-lg shadow-xl mt-4">
                        <button id="create-group" class="w-full bg-primary text-white py-3 rounded-lg font-semibold hover:bg-blue-500 transition flex items-center justify-center">
                            Tạo bang hội
                        </button>
                    </div>
                </div>
            </div>
            
            

            <!-- Right Column - Tabs and Content -->
            <div class="w-full lg:w-2/3">
                <form id="search-form" action="<?= base_url('group')?>" method="GET" class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                  <!-- Input search -->
                  <input
                    type="text"
                    name="q"
                    value="<?= $keysearch; ?>"
                    placeholder="Tìm Bang hội..."
                    class="w-full px-4 py-2 rounded-md bg-white text-dark placeholder-gray-400 border border-gray-700 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-opacity-50 transition"
                  />
            
                  <!-- Dropdown + Button chung 1 hàng trên md, stacked trên sm -->
                  <button type="submit" class="w-full px-6 py-2 bg-primary text-white rounded-md hover:bg-primary/90 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-opacity-50 transition">
                      Tìm kiếm
                    </button>
                </form>
                <table class="min-w-full divide-y divide-white overflow-y-auto rounded-md">
                    <thead class="bg-blue-500-light">
                        <tr>
                            <th scope="col" class="px-3 py-2 text-left text-xs font-medium text-primary uppercase tracking-wider">
                                STT
                            </th>
                            <th scope="col" class="px-3 py-2 text-left text-xs font-medium text-primary uppercase tracking-wider">
                                <div class="flex items-center cursor-pointer">
                                    Thông tin
                                </div>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white/15 divide-y divide-white rounded-md">
                        <?php if(!empty($groups['data'])): ?>
                            <!-- Manga Item 1 -->
                            <?php $count = 1 ?>
                            <?php foreach($groups['data'] as $group): ?>
                                <tr class="bg-blue-500-light">
                                    <td class="px-3 py-2 text-dark">
                                        #<?= $count; ?>
                                    </td>
                                    <td class="info-group px-3 py-2 flex items-center gap-4 group hover:bg-dark-100 transition cursor-pointer" data-group-id="<?= htmlspecialchars($group['id']) ?>">
                                        <img id="user-avatar"
                                            src="/public/uploads/group/<?= htmlspecialchars($group['avatar']) ?>"
                                            alt="<?= htmlspecialchars($group['name']) ?>"
                                            class="w-16 h-16 rounded-full object-cover z-20" />
                                        <div class="text-sm font-medium text-gray-600 group-hover:text-primary transition-colors duration-200">
                                            <p class="mb-2 group-hover:text-primary"><?= htmlspecialchars($group['name']); ?></p>
                                            <span class="group-hover:text-primary">
                                                <i class="fas fa-users mr-2"></i> <?= htmlspecialchars($group['count']); ?> /100
                                            </span>
                                        </div>
                                    </td>
                                    <td class="px-3 py-2">
                                        <button data-group-id="<?= htmlspecialchars($group['id']) ?>" class="info-group bg-primary hover:bg-blue-500 p-2 rounded-md text-sm">Dzô</button>
                                    </td>
                                </tr>
                                <?php $count++; ?>
                            <?php endforeach;?>
                        <?php else: ?>
                            <tr>
                                <td colspan="2">
                                    <div class="flex items-center space-x-2 border-l-4 border-blue-500 bg-blue-50 p-4 rounded-md">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <p class="text-blue-700 font-medium">Không tìm thấy kết quả phù hợp</p>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <?php
    Render::block('footer', ['layout' => 'default']);
    ?>

    <!-- Toast thông báo -->
    <div id="success-toast" style="z-index: 1000;" class="fixed top-4 right-4 bg-green-900 text-green-100 px-3 py-2 rounded-md shadow-lg flex items-center space-x-2 transform translate-y-20 opacity-0 pointer-events-none transition-all duration-500">
        <i id="toast-icon" class="fas fa-check-circle text-green-300"></i>
        <span id="toast-message">Chapter saved successfully!</span>
        <button class="ml-4 hover:text-white focus:outline-none" id="close-toast">
            <i id="toast-close-icon" class="fas fa-times text-green-300"></i>
        </button>
    </div>

    <!--Create Groip Modal -->
    <div id="create-modal" enctype="multipart/form-data" class="avatar-form fixed inset-0 bg-black bg-opacity-70 z-50 flex items-center justify-center hidden">
        <div class="bg-dark rounded-lg max-w-lg w-full max-h-[90vh] overflow-y-auto p-6 shadow-xl">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-2xl font-bold text-white">Tạo mới bang hội</h3>
                <button class="close-modal text-gray-400 hover:text-gray-200">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form id="create-form" enctype="multipart/form-data">
                <div class="mb-4">
                    <div>
                        <label class="block text-white text-sm font-medium mb-2 mt-4" for="name">
                            Tên bang hội <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="name" name="name" required class="w-full px-3 py-2 bg-dark text-white border border-dark-100 rounded-md focus:outline-none focus:ring-2 focus:ring-primary text-gray-200" placeholder="Nhập tên bang hội">
                    </div>
                    <div>
                        <label class="block text-white text-sm font-medium mb-2 mt-4" for="description">
                            Giới thiệu <span class="text-red-500">*</span>
                        </label>
                        <textarea id="description" rows="5" name="description" class="w-full px-3 py-2 bg-dark text-white border border-dark-100 rounded-md focus:outline-none focus:ring-2 focus:ring-primary text-gray-200" placeholder="Nhập giới thiệu"></textarea>
                    </div>
                    <?php
                        $framePath = '/public/uploads/group/';
                        $frameDir  = $_SERVER['DOCUMENT_ROOT'] . $framePath;
                        $frames    = glob($frameDir . '*.webp');
                    ?>
    
                    <div>
                        <label class="block text-white text-sm font-medium mb-2 mt-4">
                            Avartar <span class="text-red-500">*</span>
                        </label>
                        <div class="grid grid-cols-2 lg:grid-cols-3 gap-3 mt-4">
                            <?php foreach ($frames as $index => $frameFile): ?>
                                <?php
                                    $fileName = basename($frameFile);
                                    $frameNumber = $fileName;
                                ?>
                                <div class="relative cursor-pointer frame-option group border-2 border-transparent rounded-full transition"
                                     data-frame="<?php echo $frameNumber ?>">
                                    <div class="w-full aspect-square rounded-full overflow-hidden">
                                        <img src="<?php echo $framePath . $fileName ?>"
                                             alt="Frame<?php echo $frameNumber ?>"
                                             class="w-full h-full object-cover">
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="mt-4">
                        <i class="text-sm text-primary mb-2">Sau khi tạo Bang hội, bạn sẽ trở thành chủ bang và có mọi quyền lực trong bang của mình.</i> <br>
                        <i class="text-sm text-primary mb-2">Nếu bạn không hoạt động trong vòng 10 ngày, quyền hạng chủ bang hội sẽ được chuyển lại cho người có đóng góp cao nhất.</i>
                    </div>
                    <div class="flex items-start mt-4">
                        <div class="flex items-center h-5">
                            <input id="group-terms" type="checkbox" class="w-4 h-4 bg-dark-200 border-dark-100 rounded focus:ring-primary focus:ring-2">
                        </div>
                        <label for="group-terms" class="ml-2 text-sm text-white">
                            Đồng ý Bạn đã đọc kỹ các nội dung trên
                        </label>
                    </div>
                </div>
                
                <div class="flex justify-end space-x-3">
                    <button type="button" class="close-modal px-4 py-2 border border-dark-100 rounded-md text-white hover:bg-dark-200 transition">
                        Hủy
                    </button>
                    <input type="hidden" name="avatar" id="avatar" value="">
                    <button type="submit" class="px-4 py-2 bg-primary text-white rounded-md hover:bg-blue-500 transition">
                        Lưu thay đổi
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <!--Information Groip Modal -->
    <div id="info-modal" enctype="multipart/form-data" class="avatar-form fixed inset-0 bg-black bg-opacity-70 z-50 flex items-center justify-center hidden">
        <div class="bg-dark rounded-lg max-w-lg w-full max-h-[90vh] overflow-y-auto p-6 shadow-xl">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-2xl font-bold text-white">Thông tin bang hội</h3>
                <button class="close-modal text-gray-400 hover:text-gray-200">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form id="info-form" enctype="multipart/form-data">
                <div class="mb-4">
                    <div class="flex items-center justify-center">
                        <div class="w-40 h-40 aspect-square rounded-full overflow-hidden text-center">
                            <img src="/public/uploads/group/es.webp" id="group-avatar" alt="" class="w-full h-full object-cover">
                        </div>
                    </div>

                    <h2 class="text-2xl font-bold my-3 text-white text-center" id="group-name"></h2>
                    <h3 class="text-lg my-3 text-white text-center" id="group-description"></h3>
                    <div class="grid grid-cols-2 gap-y-1 text-sm text-gray-200">
                      <div class="font-semibold">Thành viên:</div>
                      <div id="group-member"></div>
                      <div class="font-semibold">Cống hiến</div>
                      <div id="group-contribute"></div>
                      <div class="font-semibold">Ngày tạo</div>
                      <div id="group-created"></div>
                    </div>
                </div>
                <input type="hidden" name="group_id" id="group-id" value="">
                
                <div class="flex justify-end space-x-3">
                    <button type="button" class="close-modal px-4 py-2 border border-dark-100 rounded-md text-white hover:bg-dark-200 transition">
                        Thoát
                    </button>
                    <input type="hidden" name="avatar" id="avatar" value="">
                    <button type="submit" class="px-4 py-2 bg-primary text-white rounded-md hover:bg-blue-500 transition">
                        Dzôôôôôôôôôôô
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Delete Confirmation Modal -->
    <div class="fixed inset-0 z-50 overflow-y-auto hidden" id="delete-modal">
        <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 transition-opacity" aria-hidden="true">
                <div class="absolute inset-0 bg-gray-900 opacity-75"></div>
            </div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div class="inline-block align-bottom bg-dark rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                <div class="bg-dark px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                            <i class="fas fa-exclamation-triangle text-red-600"></i>
                        </div>
                        <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                            <h3 class="text-lg leading-6 font-medium text-gray-200" id="modal-title">
                                Xóa yêu cầu
                            </h3>
                            <div class="mt-2">
                                <p class="text-sm text-gray-400">
                                    Bạn có chắc chắn muốn yêu cầu này không?
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-blue-500-light px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button type="button" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:ml-3 sm:w-auto sm:text-sm" id="submit-delete-modal">
                    Xóa
                    </button>
                    <button type="button" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-700 shadow-sm px-4 py-2 bg-dark border text-base font-medium text-gray-300 hover:bg-blue-500-light focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm" id="close-delete-modal">
                    Hủy
                    </button>
                </div>
            </div>
        </div>
    </div>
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


        // Mở modal yêu cầu nâng cấp VIP và dịch truyện
        const createBtn = document.getElementById('create-group');
        const createModal = document.getElementById('create-modal');
        const infoBtn = document.querySelectorAll('.info-group');
        const infoModal = document.getElementById('info-modal');
        const closeModalButtons = document.querySelectorAll('.close-modal');
        // Open VIP request modal
        createBtn.addEventListener('click', () => {
            createModal.classList.remove('hidden');
        });
        
        infoBtn.forEach(button => {
            button.addEventListener('click', () => {
                
                const groupId = button.dataset.groupId;
        
                // Gọi AJAX để lấy thông tin group
                fetch(`/api/group/info?id=${groupId}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.status === 'success') {
                            // Đổ dữ liệu vào các phần tử có id tương ứng
                            document.getElementById('group-id').value = data.group.id;
                            document.getElementById('group-name').textContent = data.group.name;
                            document.getElementById('group-member').textContent = data.group.member_count + "/100";
                            document.getElementById('group-description').textContent = data.group.description;
                            document.getElementById('group-contribute').textContent = Number(data.group.contribute).toLocaleString('en-US');
                            document.getElementById('group-avatar').src = data.group.avatar_url;
                            document.getElementById('group-created').textContent = data.group.created_at;
        
                            // Mở popup/modal
                            infoModal.classList.remove('hidden');
                        } else {
                            showToast(data.message || 'Không lấy được dữ liệu nhóm', 'error');
                        }
                    })
                    .catch(() => {
                        showToast('Có lỗi xảy ra khi tải thông tin nhóm', 'error');
                    });
                infoModal.classList.remove('hidden');
            });
        });


        // Close modals when clicking the close button
        closeModalButtons.forEach(button => {
            button.addEventListener('click', () => {
                createModal.classList.add('hidden');
                infoModal.classList.add('hidden');
            });
        });

        // Close modals when clicking outside
        createModal.addEventListener('click', (e) => {
            if (e.target === createModal) {
                createModal.classList.add('hidden');
            }
        });
        
        // Close modals when clicking outside
        infoModal.addEventListener('click', (e) => {
            if (e.target === infoModal) {
                infoModal.classList.add('hidden');
            }
        });
        // Form submission handling
        const createForm = document.getElementById('create-form');
        const infoForm = document.getElementById('info-form');
        // Form submission handling
        createForm.addEventListener('submit', (e) => {
            e.preventDefault();

            const agreed = document.getElementById('group-terms').checked;

            if (!agreed) {
                showToast("Bạn cần đồng ý đã đọc các nội dung trên", "error");
                return;
            }
            
            const formData = new FormData(createForm);

            fetch('<?= base_url('/api/group/create') ?>', {
                method: 'POST',
                body: formData, // Gửi toàn bộ input trong form
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    showToast(data.message, "success");
                    createBtn.classList.add('hidden');
                    createModal.classList.add('hidden');
                    
                    setTimeout(() => {
                        window.location.href = "<?= base_url('/group/info') ?>";
                    }, 1500);
                } else {
                    showToast(data.message, "error");
                }
            })
            .catch(err => {
                showToast("Kết nối server thất bại!", "error");
            });
        });
        
        // Form submission handling
        infoForm.addEventListener('submit', (e) => {
            e.preventDefault();

            const formData = new FormData(infoForm);

            fetch('<?= base_url('/api/group/join') ?>', {
                method: 'POST',
                body: formData, // Gửi toàn bộ input trong form
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    showToast(data.message, "success");
                    infoModal.classList.add('hidden');
                } else {
                    showToast(data.message, "error");
                }
            })
            .catch(err => {
                showToast("Kết nối server thất bại!", "error");
            });
        });
    </script>
    <script>
        $(function(){
            let selectedId = null;
            let type = null;
        
            // 1) Click nút Xóa → show modal, lưu ID
            $('.delete-btn').on('click', function(){
                selectedId = $(this).data('id');
                type = $(this).data('type');
                $('#delete-modal').removeClass('hidden');
            });
        
            // 2) Đóng modal
            $('#close-delete-modal').on('click', function(){
                $('#delete-modal').addClass('hidden');
                selectedId = null;
            });
        });
    </script>
        
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const frameOptions = document.querySelectorAll('.frame-option');
            const avatarInput = document.getElementById('avatar');
    
            frameOptions.forEach(function (option) {
                option.addEventListener('click', function () {
                    // Xóa hiệu ứng chọn khỏi tất cả ảnh
                    frameOptions.forEach(el => el.classList.remove('ring-4', 'ring-primary'));
    
                    // Thêm hiệu ứng vào ảnh đang chọn
                    option.classList.add('ring-4', 'ring-primary');
    
                    // Cập nhật input ẩn
                    const selectedFrame = option.getAttribute('data-frame');
                    avatarInput.value = selectedFrame;
                });
            });
        });
    </script>



</body>

</html>