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
                'url'           => base_url(),
                'type'          => 'website'
            ]
        ]);
    ?>
<style>
    .neon-text {
    text-shadow:
      0 0 5px #1F51FF,
      0 0 10px #1F51FF,
      0 0 20px #00FFFF,
      0 0 40px #00FFFF,
      0 0 80px #00FFFF,
      0 0 100px #00FFFF;
  }
</style>

<body class="chapter-dropdown inset-0 bg-[#1e1e1e] z-0">
    <!-- Header -->
    <?php
            Render::block('header', ['layout' => 'default']);
        ?>
    
    <!-- Main Content -->
    <div class="mx-auto px-8 py-8 text-white">
          <!-- Hero -->
  <section class="text-center py-12">
    <h1 class="text-4xl font-bold mb-4 text-primary">ĐẶC QUYỀN HỘI VIÊN</h1>
    <p class="text-lg max-w-xl mx-auto">Đọc truyện, săn thẻ, đấu giá & rút tiền - chỉ cần vui là có xiền!</p>
  </section>

  <div class="max-w-5xl mx-auto px-4">

    <!-- Level -->
    <div class="bg-dark p-6 rounded-2xl shadow hover:shadow-lg transition border my-8">
      <h2 class="text-2xl font-bold mb-2 text-primary">Cày Level – Tích điểm – Leo top</h2>
      <ul class="list-disc ml-6 space-y-1">
        <li><strong>Đọc chap</strong>: +10XP, +5 Bạc</li>
        <li><strong>Chia sẻ</strong>: +5XP, +5 Bạc</li>
        <li><strong>Mời bạn</strong>: +100XP, +100 Bạc</li>
      </ul>
      <p class="mt-2">Cấp càng cao, quà càng xịn</p>
      <p>Xem thông tin Level <u id="level-btn" class="cursor-pointer text-primary">tại đây</u></p>
    </div>
    
    <div id="level-modal" enctype="multipart/form-data" class="avatar-form fixed inset-0 bg-black bg-opacity-70 z-50 flex items-center justify-center hidden">
        <div class="bg-dark rounded-lg max-w-[100%] md:max-w-[80%] w-full max-h-[80vh] overflow-y-auto p-6 shadow-xl">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-2xl font-bold text-primary">Dánh sách Level</h3>
                <button class="close-modal text-gray-400 hover:text-gray-200">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="w-full">
                <table class="min-w-full divide-y divide-gray-700 overflow-y-auto">
                    <thead class="bg-secondary-light">
                        <tr>
                            <th scope="col" class="px-3 py-2 text-left text-xs font-medium text-primary uppercase tracking-wider">
                                Level
                            </th>
                            <th scope="col" class="px-3 py-2 text-left text-xs font-medium text-primary uppercase tracking-wider">
                                Tên
                            </th>
                            <th scope="col" class="px-3 py-2 text-left text-xs font-medium text-primary uppercase tracking-wider">
                                Yêu cầu
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-700">
                        <!-- Manga Item 1 -->
                        <?php if(!empty($levels['data'])): ?>
                            <?php foreach($levels['data'] as $levelList): ?>
                                <?php
                                $class = '';
                                    if(!empty($level)){
                                        $class = ($level['level'] > 0 && $levelList['level'] == $level['level']) ? 'bg-gray-700' : 'bg-secondary-light';
                                    }
                                    
                                ?>
                                <tr class="<?= $class; ?>">
                                    <td class="px-3 py-2 ">
                                        <?= $levelList['level']; ?>
                                    </td>
                                    <td class="px-3 py-2 ">
                                        <div class="text-sm font-medium text-dark flex gap-2 items-center">
                                            <?= htmlspecialchars($levelList['name']); ?>
                                        </div>
                                    </td>
                                    <td class="px-3 py-2 flex gap-4">
                                        <div class="text-sm font-medium text-dark flex gap-2 items-center">
                                            <?= htmlspecialchars(number_format((float)$levelList['experience_required'])); ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach;?>
                        <?php else: ?>
                            <tr>
                                <td colspan="3">
                                    <div class="flex items-center space-x-2 border-l-4 border-pink-500 bg-pink-50 p-4 rounded-md">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-pink-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <p class="text-pink-700 font-medium">Hiện tại chưa có!!!</p>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
                <div class="flex justify-end space-x-3 mt-4">
                    <button type="button" class="close-modal px-4 py-2 border border-dark-100 rounded-md text-dark hover:bg-dark-200 transition">
                        Đóng
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Tiền tệ -->
    <div class="bg-dark p-6 rounded-2xl shadow hover:shadow-lg transition border my-8">
      <h2 class="text-2xl font-bold mb-2 text-primary">Tiền tệ – Kiếm xiền nhẹ tênh</h2>
      <p class="flex items-center gap-1 text-center mt-2">
        <svg width="64" height="64" class="w-5 h-6" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
          <circle cx="32" cy="32" r="30" fill="#C0C0C0" stroke="#A9A9A9" stroke-width="4"/>
          <text x="32" y="38" font-size="24" text-anchor="middle" fill="#6E6E6E" font-weight="bold">S</text>
        </svg> 
        <strong>Bạc:</strong> Dễ kiếm, mua đồ, nâng thẻ.</p>
      <p class="flex items-center gap-1 text-center mt-2">
        <svg width="64" height="64" class="w-5 h-6" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
          <circle cx="32" cy="32" r="30" fill="#FFD700" stroke="#CFA300" stroke-width="4"/>
          <text x="32" y="38" font-size="24" text-anchor="middle" fill="#CFA300" font-weight="bold">$</text>
        </svg>
        <strong>Vàng:</strong> Đổi từ Bạc (500 Bạc = 1 Vàng), để rút tiền, đấu giá, mua VIP.</p>
      <p class="mt-2">1 Vàng = 1.000 VNĐ, đủ 10 Vàng là rút tẹt ga!</p>
    </div>

    <!-- Thẻ bài -->
    <!--<div class="bg-white p-6 rounded-2xl shadow hover:shadow-lg transition border my-8">-->
    <!--  <h2 class="text-2xl font-bold mb-2">🃏 Hệ thẻ bài – Càng hiếm càng giàu</h2>-->
    <!--  <ul class="list-disc ml-6 space-y-1">-->
    <!--    <li>Common: 60%, 10 Vàng (~10k)</li>-->
    <!--    <li>Uncommon: 25%, 50 Vàng (~50k)</li>-->
    <!--    <li>Rare: 10%, 200 Vàng (~200k)</li>-->
    <!--    <li>Epic: 4%, 1.000 Vàng (~1 triệu)</li>-->
    <!--    <li>Legendary: 1%, 5.000 Vàng (~5 triệu)</li>-->
    <!--  </ul>-->
    <!--</div>-->

    <!-- Nhiệm vụ -->
    <div class="bg-dark p-6 rounded-2xl shadow hover:shadow-lg transition border my-8">
      <h2 class="text-2xl font-bold mb-2 text-primary">Nhiệm vụ & Phần thưởng</h2>
      <p><strong>Nhiệm vụ mỗi ngày: </strong>Đọc truyện, like, share, tìm kiếm đến các minigame khác nhau.</p>
      <p><strong>Nhiệm vụ tuần: </strong>Đọc 100 chap, đăng nhập,...</p>
      <p><strong>Nhiệm vụ đặc biệt: </strong>Đạt mốc level và các thử thách đa dạng.</p>
    </div>

    <!-- Săn thẻ -->
    <!--<div class="bg-white p-6 rounded-2xl shadow hover:shadow-lg transition border my-8">-->
    <!--  <h2 class="text-2xl font-bold mb-2">🔍 Săn thẻ ẩn – Trò hack não</h2>-->
    <!--  <p>Click trúng hình ẩn sẽ nhận thẻ. VIP càng cao càng nhiều gợi ý, dễ săn Epic, Legendary!</p>-->
    <!--  <p>Độ khó từ ★ (Common) đến ★★★★★ (Legendary).</p>-->
    <!--</div>-->

    <!-- Nâng cấp -->
    <!--<div class="bg-white p-6 rounded-2xl shadow hover:shadow-lg transition border my-8">-->
    <!--  <h2 class="text-2xl font-bold mb-2">⚒ Nâng cấp thẻ – Ép lên VIP</h2>-->
    <!--  <p>Ghép 5 Common → Rare (10~30%); 5 Uncommon → Epic (5~10%) + tốn Bạc.</p>-->
    <!--  <p>Fail cũng được thẻ xịn hơn để không mất trắng.</p>-->
    <!--</div>-->

    <!-- Đấu giá -->
    <!--<div class="bg-white p-6 rounded-2xl shadow hover:shadow-lg transition border my-8">-->
    <!--  <h2 class="text-2xl font-bold mb-2">🏆 Đấu giá & Rút tiền</h2>-->
    <!--  <p>2 phiên đấu giá/ngày + event cuối tuần. Ai đặt cao ăn trọn, thua hoàn Vàng.</p>-->
    <!--  <p>Đủ Lv.20 + KYC + 10 Vàng = rút về ngân hàng vi vu!</p>-->
    <!--</div>-->

    <!-- VIP -->
    <!--<div class="bg-white p-6 rounded-2xl shadow hover:shadow-lg transition border my-8">-->
    <!--  <h2 class="text-2xl font-bold mb-2">👑 Gói VIP – Lên là giàu</h2>-->
    <!--  <p>Từ VIP 20K → 500K tăng nhiệm vụ, gợi ý săn thẻ, tỷ lệ Epic/Legendary cực cao.</p>-->
    <!--  <p>VIP tích lũy lên Diamond được badge riêng + ưu đãi cực phẩm!</p>-->
    <!--</div>-->

  </div>
    </div>

<script>
    const levelModal = document.getElementById('level-modal');
    const closeModalButtons = document.querySelectorAll('.close-modal');
    const levelBtn = document.getElementById('level-btn');
    
    // Open Level modal
    levelBtn.addEventListener('click', () => {
        levelModal.classList.remove('hidden');
    });
    
    closeModalButtons.forEach(button => {
        button.addEventListener('click', () => {
            levelModal.classList.add('hidden');
        });
    });
    
    levelModal.addEventListener('click', (e) => {
        if (e.target === levelModal) {
            levelModal.classList.add('hidden');
        }
    });
</script>


    <!-- Kêu gọi -->
    <div class="text-center text-primary italic text-lg">
      <p>Vào Otakusic ngay để vừa đọc truyện, vừa kiếm tiền & khoe thẻ siêu hiếm!</p>
    </div>

  </div>
</section>



    </div>

    <!-- Footer -->
    <?php
    Render::block('footer', ['layout' => 'default']);
    ?>
</body>

</html>