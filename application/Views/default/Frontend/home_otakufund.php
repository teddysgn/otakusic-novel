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
            'url'           => base_url('otakufund'),
            'type'          => 'website'
        ]
    ]);
?>

<body class="chapter-dropdown inset-0 bg-[#1e1e1e] z-0">
    <!-- Header -->
    <?php
        Render::block('header', ['layout' => 'default']);
    ?>
    
    
    
    <!-- Main Content -->
    <div class="mx-auto px-8 py-8">
        <div class="flex text-center justify-center">
            <img src="/public/uploads/home/otakufund_welcome.png" class="w-full md:w-1/2">
        </div>
      
      
       <!-- Hero section -->
  <section class="text-center text-primary">
    <div class="bg-opacity-60 p-6 rounded-lg inline-block">
      <h2 class="text-3xl md:text-5xl font-bold mb-4">Chào mừng đến với Otakufund!</h2>
      <p class="text-lg max-w-xl mx-auto">Nơi hội tụ của các tín đồ anime, manga và văn hóa Nhật Bản. Cùng khám phá, chia sẻ và tận hưởng thế giới otaku!</p>
    </div>
  </section>
  <div class="flex text-center justify-center">
        <img src="/public/uploads/home/otakufund_banner.png" class="w-full md:w-3/4">
    </div>

  <!-- About Section -->
  <section class="pb-20 pt-6">
  <div class="max-w-6xl mx-auto px-6">
    <!-- Tiêu đề chính -->
    <h2 class="text-3xl md:text-5xl font-bold text-primary text-center mb-6">OtakuFund là gì?</h2>
    <p class="text-lg text-white text-center max-w-3xl mx-auto mb-6">
      OtakuFund là quỹ phát triển trực thuộc Otakusic, được vận hành hoàn toàn bằng 100% vốn tự có. Quỹ được tạo ra với sứ mệnh hỗ trợ toàn diện cho các cá nhân và startup đang theo đuổi các dự án liên quan đến văn hóa anime, manga và nhạc tại Việt Nam.
    </p>
    <p class="text-lg text-white text-center max-w-3xl mx-auto mb-12">
      Không chỉ dừng lại ở việc hỗ trợ tài chính, OtakuFund còn cung cấp tài nguyên, kinh nghiệm và mạng lưới kết nối để đồng hành cùng các dự án trong nhiều lĩnh vực — từ sáng tạo nội dung (như cover, cosplay, fanmade, media…) đến phát triển sản phẩm, dịch vụ gắn liền với thế giới otaku. Dù bạn là nghệ sĩ, nhà phát triển hay người khởi nghiệp, OtakuFund luôn sẵn sàng đồng hành cùng những ý tưởng táo bạo và đậm chất otaku.
    </p>

    <!-- Sứ mệnh -->
    <div class="bg-blue-900/10 rounded-xl p-8 mb-16">
      <h3 class="text-3xl font-bold text-primary mb-4">Sứ mệnh của OtakuFund</h3>
      <ul class="list-disc list-inside text-white space-y-3">
        <li>Khuyến khích sản xuất nội dung anime độc lập và sáng tạo trong nước.</li>
        <li>Xây dựng cộng đồng người ủng hộ vững mạnh, tin tưởng và minh bạch.</li>
        <li>Hỗ trợ nghệ sĩ trẻ, cosplayer, producer và cả đội nhóm fanmade.</li>
        <li>Truyền cảm hứng để anime Việt có thể phát triển bền vững.</li>
      </ul>
    </div>

    <!-- Cách hoạt động -->
    <div class="mb-20">
      <h3 class="text-3xl font-bold text-primary mb-6">OtakuFund dành cho ai?</h3>
      <div class="grid md:grid-cols-3 gap-8">
        <div class="bg-blue-900/10 border border-blue-700 p-6 rounded-lg shadow">
          <h4 class="font-semibold text-xl text-blue-400 mb-2">Nghệ sĩ & Producer</h4>
          <p class="text-white text-sm">Những người sáng tạo âm nhạc lấy cảm hứng từ anime, muốn có một nền tảng để công bố và gây quỹ cho dự án của mình.</p>
        </div>
        <div class="bg-blue-900/10 border border-blue-700 p-6 rounded-lg shadow">
          <h4 class="font-semibold text-xl text-blue-400 mb-2">Cosplayer & Fan Artist</h4>
          <p class="text-white text-sm">Các nghệ sĩ thị giác đang tạo ra sản phẩm nghệ thuật liên quan đến anime/manga có thể kêu gọi cộng đồng ủng hộ để thực hiện sản phẩm độc quyền.</p>
        </div>
        <div class="bg-blue-900/10 border border-blue-700 p-6 rounded-lg shadow">
          <h4 class="font-semibold text-xl text-blue-400 mb-2">Cộng đồng yêu thích anime</h4>
          <p class="text-white text-sm">Bất kỳ ai yêu văn hoá otaku đều có thể tham gia gây quỹ, kết nối, và hỗ trợ những tài năng trẻ trong cộng đồng.</p>
        </div>
      </div>
    </div>

    <!-- Câu hỏi thường gặp -->
    <section class="border border-primary rounded-lg py-10">
  <div class="max-w-6xl mx-auto px-6">

    <!-- Câu hỏi thường gặp -->
    <div>
      <h3 class="text-3xl font-bold text-primary mb-6">Câu hỏi thường gặp</h3>
      <div class="space-y-4">
        <div class="faq-item bg-blue-900/20 p-4 rounded-lg cursor-pointer flex flex-col select-none">
          <div class="flex justify-between items-center font-semibold text-primary">
            <span>Tôi có thể tạo dự án trên OtakuFund không?</span>
            <svg class="w-5 h-5 text-primary transition-transform duration-300" fill="none" stroke="currentColor" stroke-width="2"
              viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path>
            </svg>
          </div>
          <div class="faq-content max-h-0 overflow-hidden transition-[max-height] duration-500 ease-in-out text-white text-sm mt-2">
            Có! Chỉ cần bạn có nội dung liên quan đến anime, âm nhạc, cosplay hoặc cộng đồng otaku – bạn có thể gửi yêu cầu xét duyệt dự án.
          </div>
        </div>
        <div class="faq-item bg-blue-900/20 p-4 rounded-lg cursor-pointer flex flex-col select-none">
          <div class="flex justify-between items-center font-semibold text-primary">
            <span>Có yêu cầu gì để nhận được tài trợ không?</span>
            <svg class="w-5 h-5 text-primary transition-transform duration-300" fill="none" stroke="currentColor" stroke-width="2"
              viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path>
            </svg>
          </div>
          <div class="faq-content max-h-0 overflow-hidden transition-[max-height] duration-500 ease-in-out text-white text-sm mt-2">
            Dự án cần minh bạch, có lộ trình rõ ràng, và phần thưởng thực tế dành cho người ủng hộ.
          </div>
        </div>
        <div class="faq-item bg-blue-900/20 p-4 rounded-lg cursor-pointer flex flex-col select-none">
          <div class="flex justify-between items-center font-semibold text-primary">
            <span>Người ủng hộ có thể theo dõi tiến độ ở đâu?</span>
            <svg class="w-5 h-5 text-primary transition-transform duration-300" fill="none" stroke="currentColor" stroke-width="2"
              viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path>
            </svg>
          </div>
          <div class="faq-content max-h-0 overflow-hidden transition-[max-height] duration-500 ease-in-out text-white text-sm mt-2">
            Tại trang chi tiết từng dự án, bạn có thể thấy log cập nhật, hình ảnh, và trao đổi trực tiếp với creator.
          </div>
        </div>
      </div>
    </div>
  </div>

  <script>
    document.querySelectorAll('.faq-item').forEach(item => {
      const content = item.querySelector('.faq-content');
      const icon = item.querySelector('svg');

      item.addEventListener('click', () => {
        if (content.style.maxHeight) {
          content.style.maxHeight = null;
          icon.style.transform = 'rotate(0deg)';
        } else {
          content.style.maxHeight = content.scrollHeight + 'px';
          icon.style.transform = 'rotate(180deg)';
        }
      });
    });
  </script>
</section>

  </div>
</section>


    </div>

    <!-- Footer -->
    <?php
    Render::block('footer', ['layout' => 'default']);
    ?>
</body>

</html>