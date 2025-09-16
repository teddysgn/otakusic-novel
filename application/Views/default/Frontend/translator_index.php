<?php

namespace System\Libraries;

?>
<!DOCTYPE html>
<html lang="en">

<?php
Render::block('head', ['layout' => 'default', 'title' => $title]);
?>

<body class="inset-0 bg-[#1e1e1e] z-0">
    <!-- Header -->
    <?php
    Render::block('header', ['layout' => 'default']);
    ?>

    <!-- Main Content -->
    <div class="mx-auto px-8 py-8">
        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Left Column - Profile Info -->
            <div class="w-full lg:w-1/3">
                <!-- Profile Card -->
                <div class="bg-blue-900/10 rounded-lg shadow-xl p-6 mb-6">
                    <div class="flex flex-col items-center">
                        <!-- User Info -->
                        <h1 class="text-2xl font-bold mb-1 text-primary">Danh sách dịch giả</h1>
                        <p class="mb-2 text-white">Dịch giả nhà Otakusic: Hội những “tay chơi bàn phím” chuyên thả muối & drama.</p>
                        <p class="mb-2 text-white">Hello mấy bà nha, tụi tui chính là “dàn hậu cần siêu cấp” đứng sau tất tần tật mấy bộ truyện làm tim mấy bà đập đùng đùng đây. 🫰</p>
                        <p class="mb-2 text-white">Mỗi người mỗi style: có người deep lắng, có người mặn chát, có người bắt lỗi chính tả siêu gắt.</p>
                        <p class="mb-2 text-white">Nhờ vậy truyện nhà Otakusic lúc nào cũng đủ vị: ngọt, ngược, muối ớt — tha hồ hít drama không sợ nhạt!</p>
                        <p class="mb-2 text-white">Vậy nên nếu lỡ khóc rớt mood hay cười bể bụng, nhớ thả tim để tụi tui có động lực cày phím tiếp nha mấy bà.</p>
                        <p class="mb-2 text-white">Giờ thì kéo xuống khám phá “bảng vàng” dịch giả thần thánh của Otakusic đi. Ai là bias của mấy bà nè?</p>
                    </div>
                </div>
            </div>

            <!-- Right Column - Tabs and Content -->
             <div class="w-full lg:w-2/3">
                <form id="search-form" action="<?= base_url('dich-gia')?>" method="GET" class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                  <!-- Input search -->
                  <input
                    type="text"
                    name="q"
                    value="<?= $keysearch; ?>"
                    placeholder="Tìm dịch giả..."
                    class="w-full px-4 py-2 rounded-md bg-white text-dark placeholder-gray-400 border border-gray-700 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-opacity-50 transition"
                  />
            
                  <!-- Dropdown + Button chung 1 hàng trên md, stacked trên sm -->
                  <button type="submit" class="w-full px-6 py-2 bg-primary text-white rounded-md hover:bg-primary/90 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-opacity-50 transition">
                      Tìm kiếm
                    </button>
                </form>
                <table class="min-w-full divide-y divide-white overflow-y-auto rounded-md">
                    <thead class="bg-secondary-light">
                        <tr>
                            <th scope="col" class="px-3 py-2 text-left text-xs font-medium text-primary uppercase tracking-wider">
                                STT
                            </th>
                            <th scope="col" class="px-3 py-2 text-left text-xs font-medium text-primary uppercase tracking-wider">
                                Tên dịch giả
                            </th>
                            <th scope="col" class="px-3 py-2 text-left text-xs font-medium text-primary uppercase tracking-wider">
                                Tổng truyện
                            </th>
                            <th scope="col" class="px-3 py-2 text-left text-xs font-medium text-primary uppercase tracking-wider">
                                View
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white/15 divide-y divide-white rounded-md">
                        <?php if(!empty($translators)): ?>
                            <!-- Manga Item 1 -->
                            <?php $count = 1 ?>
                            <?php foreach($translators as $translator): ?>
                                <tr class="bg-secondary-light">
                                    <td class="px-3 py-2 text-white">
                                        #<?= $count; ?>
                                    </td>
                                    <td class="info-group px-3 py-2 flex items-center gap-4 group hover:bg-dark-100 transition cursor-pointer">
                                        <a href="<?= base_url('dich-gia') . $translator['id']; ?>">
                                            <img id="user-avatar"
                                                src="/public/uploads/user/<?= $translator['avatar'] ?? 'default.jpg' ?>"
                                                alt="<?= htmlspecialchars($translator['fullname']) ?>"
                                                class="w-16 h-16 rounded-full object-cover z-20" />
                                            <div class="text-sm font-medium text-white group-hover:text-primary transition-colors duration-200">
                                                <p class="mb-2 group-hover:text-primary"><?= htmlspecialchars($translator['fullname']); ?></p>
                                                
                                            </div>
                                        </a>
                                    </td>
                                    <td class="px-3 py-2 text-white">
                                        <?= number_format($translator['count']); ?>
                                    </td>
                                    <td class="px-3 py-2 text-white">
                                        <?= number_format($translator['view']); ?>
                                    </td>
                                </tr>
                                <?php $count++; ?>
                            <?php endforeach;?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4">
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


</body>

</html>