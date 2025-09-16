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
            Render::block('sidebar', ['layout' => 'default', 'active' => 'auction']);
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
                    <h1 class="text-2xl font-bold text-gray-100">Quản lý đấu giá</h1>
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
                                <input name="q" value="<?= htmlspecialchars($keysearch); ?>" type="text" class="pl-10 pr-4 py-2 bg-secondary-light border border-gray-700 rounded-md w-full focus-ring text-gray-200" placeholder="Tìm kiếm báo cáo...">
                            </div>
                            <div class="flex flex-col sm:flex-row space-y-2 sm:space-y-0 sm:space-x-2 w-full md:w-auto">
                                 <select name="status" onchange="this.form.submit()" class="px-4 py-2 bg-secondary-light border border-gray-700 rounded-md focus-ring text-gray-200">
                                    <option value="">Trạng thái</option>
                                    <option value="active"  <?= ($status ?? '') === 'active'  ? 'selected' : '' ?>>Đang diễn ra</option>
                                    <option value="ended"  <?= ($status ?? '') === 'ended'  ? 'selected' : '' ?>>Đã kết thúc</option>
                                </select>
                            </div>
                        </div>
                    </form>
                    
                    <div class="p-4 border-b border-gray-700 flex flex-col md:flex-row md:items-center md:justify-between space-y-4 md:space-y-0">
                        <button class="flex items-center justify-center px-4 py-2 bg-primary hover:bg-primary-dark text-white rounded-md transition-colors duration-200" id="auction-btn">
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
                                        Hình ảnh
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Tên khung
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Chủ khung
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Giá sàn
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Bắt đầu
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Kết thúc
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Trạng thái
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Thao tác
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-secondary divide-y divide-gray-700">
                                <!-- Manga Item 1 -->
                                <?php foreach($auctions['data'] as $auction): ?>
                                <tr class="hover:bg-secondary-light">
                                    <td class="px-6 py-4">
                                        <img src="/public/uploads/frame/<?= $auction['frame']['picture']; ?>" alt="<?= htmlspecialchars($auction['frame']['name']); ?>" class="w-32 object-cover rounded">
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm font-medium text-gray-200"><?= htmlspecialchars($auction['frame']['name']); ?></div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm text-gray-300"><?= htmlspecialchars($auction['owner']['username']); ?></div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm text-gray-300"><?= number_format(htmlspecialchars($auction['starting_price'])); ?></div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm text-gray-300"><?= htmlspecialchars(date("H:i:s d.m.Y", strtotime($auction['start_time']))); ?></div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm text-gray-300"><?= htmlspecialchars(date("H:i:s d.m.Y", strtotime($auction['end_time']))); ?></div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <?php
                                            $class = $auction['status'] == 'active' ? 'bg-green-100 text-green-500' : 'bg-yellow-100 text-yellow-500';
                                        ?>
                                        <span data-id="<?= $auction['status']?>-<?= $auction['id']?>" class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full cursor-pointer status-toggle <?= $class; ?>">
                                            <?= ucfirst(htmlspecialchars($auction['status'])); ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-lg font-medium">
                                        <div class="flex space-x-2">
                                            <button class="view-btn text-blue-500 hover:text-blue-300" data-id="<?= htmlspecialchars($auction['id']); ?>" title="View">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="delete-btn text-red-500 hover:text-red-300" data-id="<?= htmlspecialchars($auction['id']); ?>" title="Delete">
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
                            if ($auctions['is_next'] || $paged > 1) {
                                Render::block(
                                    'pagination',
                                    [
                                        'layout'        => 'backend',
                                        'data'          => [
                                            'paged'     => $paged,
                                            'is_next'   => $auctions['is_next'],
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
        
        <!--Bidders Modal -->
        <div id="bidders-modal" class="fixed inset-0 z-50 hidden bg-black bg-opacity-50 flex items-center justify-center">
            <div class="bg-secondary shadow-xl rounded-lg w-full max-w-[80%] p-6">
                <h2 class="text-xl font-bold text-white mb-4">Người tham gia đấu giá</h2>
                <table class="w-full text-sm text-left text-white">
                    <thead class="text-gray-300">
                        <tr>
                            <th class="px-4 py-2 text-primary">#</th>
                            <th class="px-4 py-2 text-primary">Tên</th>
                            <th class="px-4 py-2 text-primary">Giá (xu bạc)</th>
                            <th class="px-4 py-2 text-primary">Thời gian</th>
                        </tr>
                    </thead>
                    <tbody id="bidders-table-body"></tbody>
                </table>
                <div class="mt-4 text-right">
                    <button class="bg-red-600 px-4 py-2 rounded text-white hover:bg-red-700" onclick="closeBiddersModal()">Đóng</button>
                </div>
            </div>
        </div>
        
        <!--Add Auction Modal -->
        <div id="auction-modal" class="fixed inset-0 bg-black bg-opacity-70 z-50 flex items-center justify-center hidden">
            <div class="bg-dark rounded-lg max-w-xl w-full p-6 shadow-xl">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-xl font-bold text-white">Tạo phiên đấu giá</h3>
                    <button class="close-modal text-gray-400 hover:text-gray-200">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            
                <form method="POST" id="auction-form">
                    <div class="space-y-4">
                        <!-- Chọn Frame -->
                        <div>
                            <label class="block text-white text-sm font-medium mb-2">
                                Chọn Frame <span class="text-red-500">*</span>
                            </label>
                            <div class="grid grid-cols-2 lg:grid-cols-3 gap-3">
                            <?php foreach ($frames['data'] as $frame): ?>
                                <?php if($frame['type'] == 'purchased' || $frame['type'] == 'season'): ?>
                                    <?php
                                        $frameName = $frame['name'] ?? 'Không tên';
                                        $imagePath = '/public/uploads/frame/' . $frame['picture']; // hoặc $frame['image_url']
                                        
                                        switch ($frame['type']) {
                                            case 'purchased':
                                                $label = 'Mua';
                                                $badgeClass = 'bg-purple-600';
                                                break;
                                        
                                            case 'season':
                                                $label = 'Sự kiện';
                                                $badgeClass = 'bg-blue-600';
                                                break;
                                        
                                            default:
                                                $label = 'Mặc định';
                                                $badgeClass = 'bg-gray-500';
                                                break;
                                        }
                                    ?>
                                    
                                    
                                    <div class="relative cursor-pointer frame-auction"
                                        data-frame="<?= htmlspecialchars($frame['frame_key'] ?? 'unknown') ?>"
                                        data-type="<?= $frame['type'] ?>">
                                    
                                        <!-- Badge hiển thị loại khung -->
                                        <div class="absolute top-1 left-1 <?= $badgeClass; ?> text-white text-[10px] px-2 py-1 rounded-full z-10 whitespace-nowrap">
                                            <?= $label ?>
                                        </div>
                                    
                                        <div class="w-full aspect-square rounded-full overflow-hidden border-2">
                                            <img src="<?= $imagePath ?>" alt="<?= $frameName ?>" class="w-full h-full object-cover">
                                        </div>
                                        <p class="text-sm text-white text-center mt-2 mb-2"><?= $frameName ?></p>
                                    
                                        <div class="absolute top-1 right-1 bg-green-500 rounded-full w-4 h-4 border-2 border-dark-300 z-10 frame-active-dot <?php echo $isActive ? '' : 'hidden'; ?>"></div>
                                    </div>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                        </div>
            
                        <!-- Giá khởi điểm -->
                        <div>
                            <label class="block text-white text-sm font-medium mb-2">
                                Giá khởi điểm <span class="text-red-500">*</span>
                            </label>
                            <input type="number" name="starting_price" required min="1"
                                   class="p-3 mt-1 focus:ring-primary focus:border-primary block w-full shadow-sm sm:text-sm border-gray-700 bg-secondary-light text-gray-200 rounded-md"
                                   placeholder="VD: 500">
                        </div>
                    </div>
            
                    <div class="flex justify-end space-x-3 mt-6">
                        <button type="button"
                                class="close-modal px-4 py-2 border border-dark-100 rounded-md text-white hover:bg-dark-200 transition">
                            Hủy
                        </button>
                        <input type="hidden" name="frame_id" id="selected-frame-id-auction">
                        <button type="submit"
                                class="px-4 py-2 bg-primary text-white rounded-md hover:bg-secondary transition">
                            Tạo phiên đấu giá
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
                <div class="inline-block align-bottom bg-secondary rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                    <div class="bg-secondary px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                                <i class="fas fa-exclamation-triangle text-red-600"></i>
                            </div>
                            <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                                <h3 class="text-lg leading-6 font-medium text-gray-200" id="modal-title">
                                    Xóa đấu giá
                                </h3>
                                <div class="mt-2">
                                    <p class="text-sm text-gray-400">
                                        Bạn có chắc chắn muốn xóa phiên đấu giá này không?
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
        <div id="success-toast" style="z-index: 1000;" class="fixed top-4 right-4 bg-green-900 text-green-100 px-6 py-3 rounded-md shadow-lg flex items-center space-x-2 transform translate-y-20 opacity-0 pointer-events-none transition-all duration-500">
            <i id="toast-icon" class="fas fa-check-circle text-green-300"></i>
            <span id="toast-message">Chapter saved successfully!</span>
            <button class="ml-4 hover:text-white focus:outline-none" id="close-toast">
                <i id="toast-close-icon" class="fas fa-times text-green-300"></i>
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
      
        <!-- Status -->
        <script>
            $(document).on('click', '.status-toggle', function () {
                const span = $(this);
                const dataId = span.data('id'); // ví dụ: "approved-123"
                const [currentStatus, id] = dataId.split('-');

                // Gửi AJAX để đổi trạng thái
                $.ajax({
                    url: '<?= admin_url("auction/status/") ?>' + dataId, // Thay bằng URL phù hợp trong hệ thống bạn
                    method: 'GET',
                    success: function (response) {
                        if (response.success) {
                            const newStatus = response.status;
                            const newClass = newStatus == 'active'
                                ? 'bg-green-100 text-green-500'
                                : 'bg-yellow-100 text-yellow-500';

                            // Cập nhật text, class, data-id
                            span
                                .removeClass('bg-green-100 text-green-500 bg-yellow-100 text-yellow-500')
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
        
        <!--Infformation-->
        <script>
            document.querySelectorAll('.view-btn').forEach(item => {
                item.addEventListener('click', () => {
                    const auctionId = item.dataset.id;

                    fetch('<?= base_url("/api/auction/bidders") ?>', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                        body: `auction_id=${encodeURIComponent(auctionId)}`
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.status === 'success') {
                            const tbody = document.getElementById('bidders-table-body');
                            tbody.innerHTML = '';
                            data.bidders.forEach((bidder, index) => {
                                tbody.innerHTML += `
                                    <tr class="border-t border-gray-700">
                                        <td class="px-4 py-2">${index + 1}</td>
                                        <td class="px-4 py-2">${bidder.username}</td>
                                        <td class="px-4 py-2 text-yellow-400">${new Intl.NumberFormat().format(bidder.amount)}</td>
                                        <td class="px-4 py-2">${bidder.date}</td>
                                    </tr>`;
                            });
                            document.getElementById('bidders-modal').classList.remove('hidden');
                        } else {
                            showToast("Không thể tải danh sách.", "error");
                        }
                    })
                    .catch(() => alert('Lỗi khi gửi yêu cầu.'));
                });
            });
            
            const bidderModal = document.getElementById('bidders-modal')
            
            function closeBiddersModal() {
                document.getElementById('bidders-modal').classList.add('hidden');
            }
            
            bidderModal.addEventListener('click', (e) => {
                if (e.target === bidderModal) {
                    bidderModal.classList.add('hidden');
                }
            });
        </script>
        
        
        <script>
            document.addEventListener("DOMContentLoaded", function () {
                const auctionBtn = document.getElementById('auction-btn');
                const auctionModal = document.getElementById('auction-modal');
                const closeModalButtons = document.querySelectorAll('.close-modal');
                
                auctionBtn.addEventListener('click', () => {
                    auctionModal.classList.remove('hidden');
                });
                
                auctionModal.addEventListener('click', (e) => {
                    if (e.target === auctionModal) {
                        auctionModal.classList.add('hidden');
                    }
                });
                
                // Close modals when clicking the close button
                closeModalButtons.forEach(button => {
                    button.addEventListener('click', () => {
                        auctionModal.classList.add('hidden');
                    });
                });
                
                const frameOptions = document.querySelectorAll(".frame-auction");
                const hiddenInput = document.getElementById("selected-frame-id-auction");
            
                frameOptions.forEach(option => {
                    option.addEventListener("click", () => {
                        // Bỏ active tất cả frame
                        frameOptions.forEach(opt => {
                            opt.classList.remove("active");
            
                            const imgWrapper = opt.querySelector("div.w-full");
                            if (imgWrapper) {
                                imgWrapper.classList.remove("border-primary");
                                imgWrapper.classList.add("border-dark-100");
                            }
            
                            const activeDot = opt.querySelector(".frame-active-dot");
                            if (activeDot) {
                                activeDot.classList.add("hidden");
                            }
                        });
            
                        // Kích hoạt frame được chọn
                        option.classList.add("active");
            
                        const selectedWrapper = option.querySelector("div.w-full");
                        if (selectedWrapper) {
                            selectedWrapper.classList.remove("border-dark-100");
                            selectedWrapper.classList.add("border-primary");
                        }
            
                        const selectedDot = option.querySelector(".frame-active-dot");
                        if (selectedDot) {
                            selectedDot.classList.remove("hidden");
                        }
            
                        // Gán ID frame được chọn vào input hidden
                        const selectedId = option.getAttribute("data-frame");
                        hiddenInput.value = selectedId;
                    });
                });
            });
            
            
            const auctionForm = document.getElementById('auction-form');
            auctionForm.addEventListener('submit', (e) => {
                e.preventDefault();
        
                const formData = new FormData(auctionForm);
        
                fetch('<?= base_url('api/users/auction')?>', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json()) // giả định response là JSON
                .then(data => {
                    if (data.status == 'success') {
                        showToast("Tạo phiên đấu giá thành công!", "success");
                        // Reset form nếu muốn:
                        auctionForm.reset();
                        document.getElementById("selected-frame-id-auction").value = '';
                        // Đóng modal nếu cần
                        document.getElementById("auction-modal").classList.add("hidden");
                    } else {
                        showToast("Có lỗi xảy ra!", "error");
                    }
                })
                .catch(error => {
                    showToast("Có lỗi xảy ra khi gửi yêu cầu.", "error");
                });
            });
            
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
        </script>
    </body>
</html>