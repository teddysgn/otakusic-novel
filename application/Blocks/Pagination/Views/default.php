<div class="flex justify-center mt-8">
    <div class="flex space-x-2">
        <?php
        // Lấy trang hiện tại, mặc định là 1 nếu không có
        $currentPage = isset($data['paged']) ? (int)$data['paged'] : 1;
        $slug = rtrim($data['slug'], '/'); // Đảm bảo không có '/' ở cuối
        $isNext = isset($data['is_next']) && $data['is_next'] == 1;

        // Tính toán trang bắt đầu và kết thúc
        $startPage = max(1, $currentPage - 2); // Hiển thị tối đa 2 trang trước
        $endPage = $isNext ? $currentPage + 1 : $currentPage; // Hiển thị chỉ 1 trang sau

        // Hàm xây dựng URL với các tham số $_GET và đường dẫn '/paged/{page}/'
        function build_pagination_url($slug, $page)
        {
            // Lấy tất cả các tham số hiện có từ $_GET
            $query_params = $_GET;

            // Loại bỏ tham số 'paged' nếu có để tránh trùng lặp
            unset($query_params['paged']);

            // Xây dựng chuỗi truy vấn từ các tham số còn lại
            $query_string = http_build_query($query_params);

            // Xây dựng URL phân trang với đường dẫn '/paged/{page}/'
            $url = rtrim($slug, '/') . '/paged/' . $page . '/';

            // Thêm chuỗi truy vấn nếu có
            if (!empty($query_string)) {
                $url .= '?' . $query_string;
            }

            return $url;
        }
        ?>
        <?php if ($currentPage > 1): ?>
            <a href="<?= htmlspecialchars(build_pagination_url($slug, $currentPage - 1)); ?>"
                class="pagination-btn bg-gray-400 hover:bg-primary text-white px-4 py-2 rounded-md transition">
                Prev
            </a>
        <?php endif; ?>

        <!-- Hiển thị trang đầu nếu cần -->
        <?php if ($startPage > 1): ?>
        <a href="<?= htmlspecialchars(build_pagination_url($slug, 1)); ?>"
            class="pagination-btn bg-gray-400 hover:bg-primary text-white px-4 py-2 rounded-md transition">
            1
        </a>
        <?php if ($startPage > 2): ?>
        <span class="pagination-btn bg-gray-400 hover:bg-primary text-white px-4 py-2 rounded-md transition">...</span>
        <?php endif; ?>
        <?php endif; ?>

        <!-- Hiển thị các trang ở giữa -->
        <?php for ($i = $startPage; $i <= $endPage; $i++): ?>
        <?php if ($i == $currentPage): ?>
        <span class="pagination-btn bg-primary text-white px-4 py-2 rounded-md transition active">
            <?= $i; ?>
        </span>
        <?php else: ?>
        <a href="<?= htmlspecialchars(build_pagination_url($slug, $i)); ?>"
            class="pagination-btn bg-gray-400 hover:bg-primary text-white px-4 py-2 rounded-md transition">
            <?= $i; ?>
        </a>
        <?php endif; ?>
        <?php endfor; ?>

        <!-- Hiển thị nút "Next" -->
        <?php if ($isNext): ?>
            <a href="<?= htmlspecialchars(build_pagination_url($slug, $currentPage + 1)); ?>"
                class="pagination-btn bg-gray-400 hover:bg-primary text-white px-4 py-2 rounded-md transition">
                Next
            </a>
        <?php endif; ?>
    </div>
</div>