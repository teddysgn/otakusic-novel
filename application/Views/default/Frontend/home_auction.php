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
            'url'           => base_url('auction'),
            'type'          => 'website'
        ]
    ]);
?>

<body class="chapter-dropdown inset-0 bg-[#1e1e1e] z-0">
    <?php
        Render::block('header', ['layout' => 'default']);
    ?>

    <div class="mx-auto px-8 py-8">
        <h1 class="text-2xl font-bold text-white">Các phiên đấu giá</h1>
        <div class="flex justify-between items-center my-6">
            <form method="GET" id="filter-form">
                <select name="status" id="auction-status"
                        class="bg-primary border text-white border border-black rounded px-4 py-2"
                        onchange="document.getElementById('filter-form').submit();">
                    <option class="text-black bg-white" value="">-- Tất cả trạng thái --</option>
                    <option class="text-black bg-white" value="active" <?= $status === 'active' ? 'selected' : '' ?>>Đang diễn ra</option>
                    <option class="text-black bg-white" value="ended" <?= $status === 'ended' ? 'selected' : '' ?>>Đã kết thúc</option>
                </select>
            </form>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-6 gap-6">
            <?php if (!empty($auctions)): ?>
                <?php foreach ($auctions as $auction): ?>
                    <?php
                    $imagePath = '/public/uploads/frame/' . $auction['picture'];
                    $isEnded = strtotime($auction['end_time']) < time();
                    $statusLabel = $isEnded ? 'Đã kết thúc' : 'Đang diễn ra';
                    $statusColor = $isEnded ? 'bg-red-600' : 'bg-green-600';
                    ?>
                    <div class="bg-dark-200 rounded-xl p-4 shadow hover:shadow-lg transition cursor-pointer auction-item"
                         data-auction-id="<?= $auction['id'] ?>" <?= $isEnded ? '' : 'data-clickable="true"' ?>>
                        <div class="relative">
                            <img src="<?= $imagePath ?>" alt="<?= $auction['name'] ?>" class="w-full object-cover rounded-md mb-4">
                            <span class="absolute top-2 left-2 px-3 py-1 text-xs rounded-full text-white <?= $statusColor ?>">
                                <?= $statusLabel ?>
                            </span>
                        </div>
                        <h2 class="text-primary font-semibold text-lg"><?= $auction['name'] ?></h2>
                        <p class="text-gray-400 text-sm mt-1">Giá khởi điểm: <span class="text-primary font-medium"><?= number_format($auction['starting_price']) ?> xu</span></p>
                        <p class="text-gray-400 text-sm">Cao nhất: <span class="text-yellow-400 font-medium"><?= number_format($auction['highest_bid']) ?> xu</span></p>
                        <p class="text-gray-400 text-sm">Kết thúc: <?= date('d/m/Y H:i', strtotime($auction['end_time'])) ?></p>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
        </div>
        <div class="flex items-center space-x-2 border-l-4 border-blue-500 bg-blue-50 p-4 rounded-md">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <p class="text-blue-700 font-medium">Hiện tại chưa có phiên đấu giá nào</p>
        </div>
        <?php endif; ?>
    </div>

    <input type="hidden" id="current-auction-id">

    <!-- Modal danh sách đấu giá -->
    <div id="bidders-modal" class="fixed inset-0 z-50 hidden bg-black bg-opacity-50 flex items-center justify-center">
        <div class="bg-dark rounded-lg w-full max-w-[90%] md:max-w-lg p-6">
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
                <button id="join-auction-btn" class="bg-primary hover:bg-primary-dark text-white font-semibold py-2 px-4 rounded mr-4">Tham gia</button>
            </div>
        </div>
    </div>

    <!-- Modal đặt giá -->
    <div id="auction-bid-modal" class="fixed inset-0 z-50 hidden bg-black bg-opacity-50 flex items-center justify-center">
        <div class="bg-dark rounded-lg w-full max-w-[90%] md:max-w-lg p-6">
            <h2 class="text-xl font-bold text-white mb-4">Tham gia đấu giá</h2>
            <form id="auction-bid-form">
                <div class="mb-4">
                    <label for="bid-amount" class="block text-white mb-2">Nhập giá (xu bạc):</label>
                    <input type="number" id="bid-amount" name="bid_amount" min="1" required
                           class="w-full px-4 py-2 rounded bg-dark text-white border border-dark-500 focus:outline-none focus:ring-2 focus:ring-primary">
                </div>
                <div class="mt-6 text-right">
                    <button type="button" class="bg-red-600 hover:bg-red-700 text-white font-semibold py-2 px-4 rounded" onclick="closeAuctionBidModal()">Đóng</button>
                    <button type="submit" class="bg-primary hover:bg-primary-dark text-white font-semibold py-2 px-4 rounded mr-3">Đặt giá</button>
                </div>
            </form>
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

    <?php Render::block('footer', ['layout' => 'default']); ?>

    <script>
        //thông báo toast
        function showToast(message, type = 'success') {
            const toast = document.getElementById('success-toast');
            const toastMessage = document.getElementById('toast-message');
            const toastIcon = document.getElementById('toast-icon');
            const closeIcon = document.getElementById('toast-close-icon');

            if (!toast || !toastMessage || !toastIcon || !closeIcon) return;

            toastMessage.innerHTML = message;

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
        
        document.querySelectorAll('.auction-item[data-clickable="true"]').forEach(item => {
            item.addEventListener('click', () => {
                const auctionId = item.dataset.auctionId;
                document.getElementById('current-auction-id').value = auctionId;

                fetch('/api/auction/bidders', {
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
                        showToast(data.message, "error");
                    }
                })
                .catch(() => alert('Lỗi khi gửi yêu cầu.'));
            });
        });

        document.getElementById('join-auction-btn').addEventListener('click', () => {
            document.getElementById('auction-bid-modal').classList.remove('hidden');
        });

        function closeBiddersModal() {
            document.getElementById('bidders-modal').classList.add('hidden');
        }

        function closeAuctionBidModal() {
            document.getElementById('auction-bid-modal').classList.add('hidden');
        }

        document.getElementById('auction-bid-form').addEventListener('submit', function (e) {
            e.preventDefault();
            const form = e.target;
            const formData = new FormData(form);
            const auctionId = document.getElementById('current-auction-id').value;
            formData.append('auction_id', auctionId);

            fetch('<?= base_url('api/auction/join') ?>', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    showToast('Đặt giá thành công!', 'success');
                    form.reset();
                    // Thêm dòng mới vào bảng
                    closeAuctionBidModal();
                    closeBiddersModal();
                } else {
                    showToast(data.message || 'Có lỗi xảy ra.', 'error');
                }
            })
            .catch(() => showToast('Không thể kết nối đến máy chủ.', 'error'));
        });
    </script>
</body>
</html>
