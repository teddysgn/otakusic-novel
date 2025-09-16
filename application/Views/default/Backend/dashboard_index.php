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
            Render::block('sidebar', ['layout' => 'default', 'active' => 'dashboard']);
            ?>
        <!-- Main Content -->
        <div id="main-content" class="transition-all duration-300 ease-in-out md:ml-64 ml-0">
            <!-- Header -->
            <?php
                Render::block('header', [
                    'layout' => 'backend'
                    ]
                );
                ?>
            <!-- Main Content Area -->
            <main class="p-4 sm:p-6 overflow-x-hidden">
                
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-8">
                    <!-- Thống kê thiết bị truy cập hôm nay -->
                    <div class="flex items-center justify-center h-[350px]">
                        <canvas id="accessChartToday" width="300" height="300"></canvas>
                    </div>
                  
                    <!-- Thống kê thiết bị truy cập tháng này -->
                    <div class="flex items-center justify-center h-[350px]">
                        <canvas id="accessChartThisMonth" width="300" height="300"></canvas>
                    </div>
                
                    <!-- Thống kê thiết bị truy cập tháng trước -->
                    <div class="flex items-center justify-center h-[350px]">
                        <canvas id="accessChartLastMonth" width="300" height="300"></canvas>
                    </div>
                  
                    <div class="flex items-center justify-center h-[350px]">
                      <canvas id="userGenderChart" width="300" height="300"></canvas>
                    </div>
                    <div class="flex items-center justify-center h-[350px]">
                      <canvas id="userGenderThisMonthChart" width="300" height="300"></canvas>
                    </div>
                </div>
                <!--Tháng này -->
                <div class="mb-6">
                    <h1 class="text-2xl font-bold text-gray-100">Tháng này</h1>
                    <div class="py-4 flex flex-col md:flex-row md:items-center md:justify-between space-y-4 md:space-y-0">
                        <a href="<?= admin_url('dashboard/add'); ?>">
                        <button class="flex items-center justify-center px-4 py-2 bg-primary hover:bg-primary-dark text-dark hover:text-white rounded-md transition-colors duration-200" id="add-manga-button">
                        <i class="fas fa-pen mr-2"></i>
                        <span>Cập nhật</span>
                        </button>
                        </a>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6 mb-8">
                    <div class="stats-card bg-secondary-dark rounded-2xl shadow-sm border border-primary p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-100">Lượt đọc</p>
                                <p class="text-xl font-bold text-gray-100" id="totalViews"><?= number_format($dashboard['view'] ?? 0); ?></p>
                            </div>
                            <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center">
                                <i class="fas fa-eye text-primary text-md"></i>
                            </div>
                        </div>
                        <div class="mt-4 flex flex-wrap items-center gap-1 text-sm md:text-base">
                            <?php
                                $lastMonth = $lastDashboard['view'] ?? 0;
                                $thisMonth = $dashboard['view'] ?? 0;
                                
                                $growth = $lastMonth > 0 ? (($thisMonth - $lastMonth) / $lastMonth) * 100 : $thisMonth * 100;
                                $class = $growth >= 0 ? 'text-green-600' : 'text-red-600';
                                ?>
                            <span class="<?= $class; ?> font-medium"><?= number_format(round($growth, 2)); ?>% (<?= number_format($thisMonth - $lastMonth)?>)</span>
                            <span class="text-gray-500 ml-1">so với tháng trước</span>
                        </div>
                    </div>
                    <div class="stats-card bg-secondary-dark rounded-2xl shadow-sm border border-primary p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-100">Tổng truyện</p>
                                <p class="text-xl font-bold text-gray-100"><?= number_format($dashboard['manga'] ?? 0); ?></p>
                            </div>
                            <a href="<?= admin_url('manga'); ?>">
                                <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center">
                                    <i class="fas fa-book-open text-primary text-md"></i>
                                </div>
                            </a>
                        </div>
                        <div class="mt-4 flex flex-wrap items-center gap-1 text-sm md:text-base">
                            <?php
                                $lastMonth = $lastDashboard['manga'] ?? 0;
                                $thisMonth = $dashboard['manga'] ?? 0;
                                
                                $growth = $lastMonth > 0 ? (($thisMonth - $lastMonth) / $lastMonth) * 100 : $thisMonth * 100;
                                $class = $growth >= 0 ? 'text-green-600' : 'text-red-600';
                                ?>
                            <span class="<?= $class; ?> font-medium"><?= number_format(round($growth, 2)); ?>%</span>
                            <span class="text-gray-500 ml-1">so với tháng trước</span>
                        </div>
                    </div>
                    <div class="stats-card bg-secondary-dark rounded-2xl shadow-sm border border-primary p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-100">Tổng chương</p>
                                <p class="text-xl font-bold text-gray-100"><?= number_format($dashboard['chapter'] ?? 0); ?></p>
                            </div>
                            <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center">
                                <i class="fas fa-layer-group text-primary text-md"></i>
                            </div>
                        </div>
                        <div class="mt-4 flex flex-wrap items-center gap-1 text-sm md:text-base">
                            <?php
                                $lastMonth = $lastDashboard['chapter'] ?? 0;
                                $thisMonth = $dashboard['chapter'] ?? 0;
                                
                                $growth = $lastMonth > 0 ? (($thisMonth - $lastMonth) / $lastMonth) * 100 : $thisMonth * 100;
                                $class = $growth >= 0 ? 'text-green-600' : 'text-red-600';
                                ?>
                            <span class="<?= $class; ?> font-medium"><?= number_format(round($growth, 2)); ?>%</span>
                            <span class="text-gray-500 ml-1">so với tháng trước</span>
                        </div>
                    </div>
                    <div class="stats-card bg-secondary-dark rounded-2xl shadow-sm border border-primary p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-100">Người dùng</p>
                                <p class="text-xl font-bold text-gray-100"><?= number_format($dashboard['user'] ?? 0); ?></p>
                            </div>
                            <a href="<?= admin_url('user'); ?>">
                                <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center">
                                    <i class="fas fa-users text-primary text-md"></i>
                                </div>
                            </a>
                        </div>
                        <div class="mt-4 flex flex-wrap items-center gap-1 text-sm md:text-base">
                            <?php
                                $lastMonth = $lastDashboard['user'] ?? 0;
                                $thisMonth = $dashboard['user'] ?? 0;
                                
                                $growth = $lastMonth > 0 ? (($thisMonth - $lastMonth) / $lastMonth) * 100 : $thisMonth * 100;
                                $class = $growth >= 0 ? 'text-green-600' : 'text-red-600';
                                ?>
                            <span class="<?= $class; ?> font-medium"><?= number_format(round($growth, 2)); ?>%</span>
                            <span class="text-gray-500 ml-1">so với tháng trước</span>
                        </div>
                    </div>
                    <div class="stats-card bg-secondary-dark rounded-2xl shadow-sm border border-primary p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-100">Bình luận</p>
                                <p class="text-xl font-bold text-gray-100"><?= number_format($dashboard['comment'] ?? 0); ?></p>
                            </div>
                            <a href="<?= admin_url('comments'); ?>">
                                <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center">
                                    <i class="fas fa-comments text-primary text-md"></i>
                                </div>
                            </a>
                        </div>
                        <div class="mt-4 flex flex-wrap items-center gap-1 text-sm md:text-base">
                            <?php
                                $lastMonth = $lastDashboard['comment'] ?? 0;
                                $thisMonth = $dashboard['comment'] ?? 0;
                                
                                $growth = $lastMonth > 0 ? (($thisMonth - $lastMonth) / $lastMonth) * 100 : $thisMonth * 100;
                                $class = $growth >= 0 ? 'text-green-600' : 'text-red-600';
                                ?>
                            <span class="<?= $class; ?> font-medium"><?= number_format(round($growth, 2)); ?>%</span>
                            <span class="text-gray-500 ml-1">so với tháng trước</span>
                        </div>
                    </div>
                    <div class="stats-card bg-secondary-dark rounded-2xl shadow-sm border border-primary p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-100">Báo cáo</p>
                                <p class="text-xl font-bold text-gray-100"><?= number_format($dashboard['report'] ?? 0); ?></p>
                            </div>
                            <a href="<?= admin_url('report'); ?>">
                                <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center">
                                    <i class="fas fa-flag text-primary text-md"></i>
                                </div>
                            </a>
                        </div>
                        <div class="mt-4 flex flex-wrap items-center gap-1 text-sm md:text-base">
                            <?php
                                $lastMonth = $lastDashboard['report'] ?? 0;
                                $thisMonth = $dashboard['report'] ?? 0;
                                
                                $growth = $lastMonth > 0 ? (($thisMonth - $lastMonth) / $lastMonth) * 100 : $thisMonth * 100;
                                $class = $growth >= 0 ? 'text-green-600' : 'text-red-600';
                                ?>
                            <span class="<?= $class; ?> font-medium"><?= number_format(round($growth, 2)); ?>%</span>
                            <span class="text-gray-500 ml-1">so với tháng trước</span>
                        </div>
                    </div>
                    <div class="stats-card bg-secondary-dark rounded-2xl shadow-sm border border-primary p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-100">Dịch truyên</p>
                                <p class="text-xl font-bold text-gray-100"><?= number_format($dashboard['translate'] ?? 0); ?></p>
                            </div>
                            <a href="<?= admin_url('translate'); ?>">
                                <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center">
                                    <i class="fas fa-language text-primary text-md"></i>
                                </div>
                            </a>
                        </div>
                        <div class="mt-4 flex flex-wrap items-center gap-1 text-sm md:text-base">
                            <?php
                                $lastMonth = $lastDashboard['translate'] ?? 0;
                                $thisMonth = $dashboard['translate'] ?? 0;
                                
                                $growth = $lastMonth > 0 ? (($thisMonth - $lastMonth) / $lastMonth) * 100 : $thisMonth * 100;
                                $class = $growth >= 0 ? 'text-green-600' : 'text-red-600';
                                ?>
                            <span class="<?= $class; ?> font-medium"><?= number_format(round($growth, 2)); ?>%</span>
                            <span class="text-gray-500 ml-1">so với tháng trước</span>
                        </div>
                    </div>
                    <div class="stats-card bg-secondary-dark rounded-2xl shadow-sm border border-primary p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-100">Nâng vip</p>
                                <p class="text-xl font-bold text-gray-100"><?= number_format($dashboard['vip'] ?? 0); ?></p>
                            </div>
                            <a href="<?= admin_url('vip'); ?>">
                                <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center">
                                    <i class="fas fa-gem text-primary text-md"></i>
                                </div>
                            </a>
                        </div>
                        <div class="mt-4 flex flex-wrap items-center gap-1 text-sm md:text-base">
                            <?php
                                $lastMonth = $lastDashboard['vip'] ?? 0;
                                $thisMonth = $dashboard['vip'] ?? 0;
                                
                                $growth = $lastMonth > 0 ? (($thisMonth - $lastMonth) / $lastMonth) * 100 : $thisMonth * 100;
                                $class = $growth >= 0 ? 'text-green-600' : 'text-red-600';
                                ?>
                            <span class="<?= $class; ?> font-medium"><?= number_format(round($growth, 2)); ?>%</span>
                            <span class="text-gray-500 ml-1">so với tháng trước</span>
                        </div>
                    </div>
                </div>
                <!--Tháng trước -->
                <div class="mb-6">
                    <h1 class="text-2xl font-bold text-yellow-400">Tháng trước</h1>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <div class="stats-card bg-secondary-dark rounded-2xl shadow-sm border border-yellow-600 p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-100">Lượt đọc</p>
                                <p class="text-xl font-bold text-gray-100" id="totalViews"><?= number_format($lastDashboard['view'] ?? 0); ?></p>
                            </div>
                            <div class="w-10 h-10 bg-yellow-100 rounded-xl flex items-center justify-center">
                                <i class="fas fa-eye text-yellow-600 text-md"></i>
                            </div>
                        </div>
                    </div>
                    <div class="stats-card bg-secondary-dark rounded-2xl shadow-sm border border-yellow-600 p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-100">Tổng truyện</p>
                                <p class="text-xl font-bold text-gray-100"><?= number_format($lastDashboard['manga'] ?? 0); ?></p>
                            </div>
                            <div class="w-10 h-10 bg-yellow-100 rounded-xl flex items-center justify-center">
                                <i class="fas fa-book-open text-yellow-600 text-md"></i>
                            </div>
                        </div>
                    </div>
                    <div class="stats-card bg-secondary-dark rounded-2xl shadow-sm border border-yellow-600 p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-100">Tổng chương</p>
                                <p class="text-xl font-bold text-gray-100"><?= number_format($lastDashboard['chapter'] ?? 0); ?></p>
                            </div>
                            <div class="w-10 h-10 bg-yellow-100 rounded-xl flex items-center justify-center">
                                <i class="fas fa-layer-group text-yellow-600 text-md"></i>
                            </div>
                        </div>
                    </div>
                    <div class="stats-card bg-secondary-dark rounded-2xl shadow-sm border border-yellow-600 p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-100">Người dùng</p>
                                <p class="text-xl font-bold text-gray-100"><?= number_format($lastDashboard['user'] ?? 0); ?></p>
                            </div>
                            <div class="w-10 h-10 bg-yellow-100 rounded-xl flex items-center justify-center">
                                <i class="fas fa-users text-yellow-600 text-md"></i>
                            </div>
                        </div>
                    </div>
                    <div class="stats-card bg-secondary-dark rounded-2xl shadow-sm border border-yellow-600 p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-100">Bình luận</p>
                                <p class="text-xl font-bold text-gray-100"><?= number_format($lastDashboard['comment'] ?? 0); ?></p>
                            </div>
                            <div class="w-10 h-10 bg-yellow-100 rounded-xl flex items-center justify-center">
                                <i class="fas fa-comments text-yellow-600 text-md"></i>
                            </div>
                        </div>
                    </div>
                    <div class="stats-card bg-secondary-dark rounded-2xl shadow-sm border border-yellow-600 p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-100">Báo cáo</p>
                                <p class="text-xl font-bold text-gray-100"><?= number_format($lastDashboard['report'] ?? 0); ?></p>
                            </div>
                            <div class="w-10 h-10 bg-yellow-100 rounded-xl flex items-center justify-center">
                                <i class="fas fa-flag text-yellow-600 text-md"></i>
                            </div>
                        </div>
                    </div>
                    <div class="stats-card bg-secondary-dark rounded-2xl shadow-sm border border-yellow-600 p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-100">Dịch truyên</p>
                                <p class="text-xl font-bold text-gray-100"><?= number_format($lastDashboard['translate'] ?? 0); ?></p>
                            </div>
                            <div class="w-10 h-10 bg-yellow-100 rounded-xl flex items-center justify-center">
                                <i class="fas fa-language text-yellow-600 text-md"></i>
                            </div>
                        </div>
                    </div>
                    <div class="stats-card bg-secondary-dark rounded-2xl shadow-sm border border-yellow-600 p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-100">Nâng vip</p>
                                <p class="text-xl font-bold text-gray-100"><?= number_format($lastDashboard['vip'] ?? 0); ?></p>
                            </div>
                            <div class="w-10 h-10 bg-yellow-100 rounded-xl flex items-center justify-center">
                                <i class="fas fa-gem text-yellow-600 text-md"></i>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="mb-6">
                        <h2 class="text-2xl font-bold text-gray-100">
                        Thống kê khách hàng cũ</h2>
                    </div>
                <!--Khách hàng cũ quay lại-->
                <div class="bg-secondary rounded-lg shadow-md overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-700">
                            <thead class="bg-secondary-light">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Tên
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                       Lượt truy cập
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                       Thiết bị
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Truy cập đầu tiên
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Truy cập gần nhất
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-secondary divide-y divide-gray-700">
                                <!-- Manga Item 1 -->
                                <?php if(!empty($customers['data'])) :?>
                                    <?php foreach($customers['data'] as $customer): ?>
                                        <tr class="hover:bg-secondary-light">
                                            <td class="px-6 py-4">
                                                <div class="text-sm text-gray-300"><?= htmlspecialchars($customer['username'] ?? 'Khách vãng lại'); ?></div>
                                            </td>
                                            <td class="px-6 py-4">
                                                <div class="text-sm text-gray-300"><?= number_format($customer['count'] + $customer['detail'] + $customer['chapter']); ?></div>
                                            </td>
                                            <td class="px-6 py-4">
                                                <div class="text-sm text-gray-300"><?= htmlspecialchars($customer['device_type']); ?></div>
                                            </td>
                                            <td class="px-6 py-4">
                                                <div class="text-sm text-gray-300"><?= date("H:i:s d/m/Y", strtotime(htmlspecialchars($customer['created_at']))); ?></div>
                                            </td>
                                            <td class="px-6 py-4">
                                                <div class="text-sm text-gray-300"><?= date("H:i:s d/m/Y", strtotime(htmlspecialchars($customer['updated_at']))); ?></div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="px-6 py-4 text-sm text-gray-300 text-center">Hiện tại chưa có dữ liệu</td>
                                      </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <!-- Chart 1: View theo mốc -->
                <div class="my-6">
                    <h2 class="text-2xl font-bold text-gray-100">
                    Thống kê lượt đọc</h2>
                </div>
                <div class="w-full h-[300px] sm:h-[400px] md:h-[500px]">
                    <canvas id="viewLineChart" class="w-full h-full"></canvas>
                </div>
                
                <!-- Chart 2: Truyện cập nhật theo ngày / tuần -->
                <div class="my-6">
                    <h2 class="text-2xl font-bold text-gray-100">
                    Thống kê truyện được cập nhật</h2>
                </div>
                <div class="w-full h-[300px] sm:h-[400px] md:h-[500px]">
                    <canvas id="updatedChart" class="w-full h-full"></canvas>
                </div>
                <!-- CDN -->
                <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
                <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>
                <script src="https://cdn.jsdelivr.net/npm/moment@2.29.4/moment.min.js"></script>
                <script src="https://cdn.jsdelivr.net/npm/moment@2.29.4/locale/vi.js"></script>
                <script>
                      // ============ DỮ LIỆU TỪ PHP ============
                      const genderLabels = <?= json_encode($genderLabels) ?>;
                      const genderTotals = <?= json_encode($genderTotals) ?>;
                      
                      const genderThisMonthLabels = <?= json_encode($genderThisMonthLabels) ?>;
                      const genderThisMonthTotals = <?= json_encode($genderThisMonthTotals) ?>;
                    
                      const dataToday = {
                        labels: <?= json_encode($dataAccessToday['labels']) ?>,
                        totals: <?= json_encode($dataAccessToday['totals']) ?>,
                        colors:  ['#1c7ed6', '#f76707', '#37b24d']  // giữ màu cũ
                      };
                      const dataThisMonth = {
                        labels: <?= json_encode($dataAccessThisMonth['labels']) ?>,
                        totals: <?= json_encode($dataAccessThisMonth['totals']) ?>,
                        colors: ['#1c7ed6', '#f76707', '#37b24d']  // giữ màu cũ
                      };
                      const dataLastMonth = {
                        labels: <?= json_encode($dataAccessLastMonth['labels']) ?>,
                        totals: <?= json_encode($dataAccessLastMonth['totals']) ?>,
                        colors:  ['#1c7ed6', '#f76707', '#37b24d']  // giữ màu cũ
                      };
                    
                      // ============ MÀU CHO BIỂU ĐỒ GIỚI TÍNH ============
                      const genderColors = ['#dd248a', '#1c7ed6', '#37b24d']; 
                      const genderThisMonthColors = ['#dd248a', '#1c7ed6', '#37b24d']; 
                      // nếu bạn muốn đúng thứ tự (female, male, other) thì đổi: 
                      // ['#f76707', '#1c7ed6', '#37b24d'] tùy bạn.
                    
                      // ============ HÀM VẼ DOUGHNUT CHART ============
                      function drawDoughnutChart(canvasId, labels, totals, title, centerPluginId, colors, unit = '') {
                        const ctx = document.getElementById(canvasId).getContext('2d');
                        const total = totals.reduce((a, b) => a + b, 0);
                    
                        const centerTextPlugin = {
                          id: centerPluginId,
                          afterDraw(chart) {
                            const { ctx } = chart;
                            if (!chart.getDatasetMeta(0).data.length) return;
                            const centerX = chart.getDatasetMeta(0).data[0].x;
                            const centerY = chart.getDatasetMeta(0).data[0].y;
                    
                            ctx.save();
                            ctx.font = 'bold 16px sans-serif';
                            ctx.fillStyle = '#ffffff';
                            ctx.textAlign = 'center';
                            ctx.textBaseline = 'middle';
                            ctx.fillText(`${total}`, centerX, centerY);
                            ctx.restore();
                          }
                        };
                    
                        new Chart(ctx, {
                          type: 'doughnut',
                          data: {
                            labels: labels,
                            datasets: [{
                              data: totals,
                              backgroundColor: colors,
                              borderColor:     colors
                            }]
                          },
                          options: {
                            responsive: true,
                            plugins: {
                              title: {
                                display: true,
                                text: title,
                                font: { size: 18 },
                                color: '#ffffff',
                                padding: { top: 10, bottom: 20 }
                              },
                              legend: {
                                position: 'left',
                                labels: {
                                  color: '#ffffff',
                                  font: { size: 14 }
                                }
                              },
                              datalabels: {
                                color: '#000000',
                                font: { weight: 'bold', size: 14 },
                                formatter: (value) => value
                              },
                              tooltip: {
                                callbacks: {
                                  label: function (context) {
                                    const label = context.label || '';
                                    const value = context.parsed || 0;
                                    return `${label}: ${value} ${unit}`;
                                  }
                                }
                              }
                            }
                          },
                          plugins: [ChartDataLabels, centerTextPlugin]
                        });
                      }
                    
                      // ============ VẼ BIỂU ĐỒ GIỚI TÍNH ============
                      drawDoughnutChart('userGenderChart', genderLabels, genderTotals, 'Phân bố tổng giới tính', 'centerGender', genderColors, 'người dùng');
                      drawDoughnutChart('userGenderThisMonthChart', genderThisMonthLabels, genderThisMonthTotals, 'Phân bố giới tính tháng này', 'centerGender', genderThisMonthColors, 'người dùng');
                    
                      // ============ VẼ BIỂU ĐỒ TRUY CẬP ============
                      drawDoughnutChart('accessChartToday', dataToday.labels, dataToday.totals, 'Lượt truy cập hôm nay', 'centerToday', dataToday.colors, 'lượt truy cập');
                      drawDoughnutChart('accessChartThisMonth', dataThisMonth.labels, dataThisMonth.totals, 'Lượt truy cập tháng này', 'centerThisMonth', dataThisMonth.colors, 'lượt truy cập');
                      drawDoughnutChart('accessChartLastMonth', dataLastMonth.labels, dataLastMonth.totals, 'Lượt truy cập tháng trước', 'centerLastMonth', dataLastMonth.colors, 'lượt truy cập');
                    
                      // ============ LINE CHART (nếu bạn có) ============
                      const labelsView = <?= json_encode($labels) ?>;
                      const dataView = <?= json_encode($data) ?>;
                      const ctxView = document.getElementById('viewLineChart').getContext('2d');
                    
                      new Chart(ctxView, {
                        type: 'line',
                        data: {
                          labels: labelsView,
                          datasets: [{
                            label: 'Số lượng truyện theo mốc view',
                            data: dataView,
                            fill: false,
                            borderColor: '#3B82F6',
                            tension: 0.3,
                            pointBackgroundColor: '#3B82F6',
                            pointRadius: 4
                          }]
                        },
                        options: {
                          maintainAspectRatio: false,
                          responsive: true,
                          plugins: {
                            legend: { display: true }
                          },
                          scales: {
                            y: {
                              beginAtZero: true,
                              title: {
                                display: true,
                                text: 'Số lượng truyện'
                              }
                            },
                            x: {
                              title: {
                                display: true,
                                text: 'Khoảng lượt view'
                              },
                              ticks: {
                                maxRotation: 0,
                                minRotation: 0,
                                autoSkip: true,
                                maxTicksLimit: 15,
                                callback: function(value, index, ticks) {
                                  const label = this.getLabelForValue(value);
                                  return label.length > 10 ? label.slice(0, 10) + '…' : label;
                                }
                              }
                            }
                          }
                        }
                      });
                    </script>
                    
                    <script>
                        const updatedLabelsDay   = <?= json_encode($labelsUpdated) ?>;  // list ngày như "2025‑07‑01", …
                          const updatedTotalsDay   = <?= json_encode($dataUpdated) ?>;    // số truyện cập nhật mỗi ngày
                        
                          // (Nếu bạn có sẵn dữ liệu tuần từ PHP, truyền luôn)
                          const updatedLabelsWeek  = <?= json_encode($labelsUpdatedWeek ?? []) ?>;
                          const updatedTotalsWeek  = <?= json_encode($dataUpdatedWeek ?? []) ?>;
                      // Lấy dữ liệu ngày hiện có
                      const { labels: dayLabels, totals: dayTotals } = { labels: updatedLabelsDay, totals: updatedTotalsDay };
                      // Tạo dữ liệu tuần nếu chưa có từ server
                      const weekObj = updatedLabelsWeek.length
                        ? { labels: updatedLabelsWeek, totals: updatedTotalsWeek }
                        : groupByWeek(dayLabels, dayTotals);
                    
                      const ctxUpd = document.getElementById('updatedChart').getContext('2d');
                      const updatedChart = new Chart(ctxUpd, {
                        type: 'bar',
                        data: {
                          labels: dayLabels,
                          datasets: [{
                            label: 'Truyện cập nhật',
                            data: dayTotals,
                            backgroundColor: '#3B82F6',
                            borderColor: '#3B82F6',
                            borderWidth: 1,
                            borderRadius: 4,
                          }]
                        },
                        options: {
                          responsive: true,
                          maintainAspectRatio: false,
                          scales: {
                            x: {
                              title: { display: true, text: 'Ngày hoặc Tuần' },
                              ticks: { color: '#fff', maxRotation: 45, minRotation: 30 },
                              grid: { color: 'rgba(255,255,255,0.1)' }
                            },
                            y: {
                              beginAtZero: true,
                              title: { display: true, text: 'Số truyện' },
                              ticks: { color: '#fff' },
                              grid: { color: 'rgba(255,255,255,0.1)' }
                            }
                          },
                          plugins: {
                            legend: { display: false },
                            tooltip: {
                              mode: 'index',
                              intersect: false,
                              callbacks: {
                                label: ctx => `${ctx.dataset.label}: ${ctx.parsed.y}`
                              }
                            }
                          }
                        }
                      });
                    </script>


            </main>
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
</html>