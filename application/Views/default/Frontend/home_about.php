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
            'url'           => base_url('about'),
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
    <div class="mx-auto px-8 py-8">
       <!-- Hero section -->
  <section class="min-h-screen py-16 px-6  text-white font-sans">
  <div class="max-w-5xl mx-auto space-y-12">

    <!-- Tiêu đề chính -->
<h1 class="text-5xl font-bold text-[#02bff3] text-center mb-8">
    Chào mừng đến với Otakusic!
</h1>

    <!-- Giới thiệu chung dài -->
    <div class="bg-blue-300/30 rounded-xl p-8 shadow-lg">
      <h2 class="text-4xl font-semibold text-[#02bff3] mb-4">Otakusic là gì?</h2>
      <p class="text-lg leading-relaxed mb-4 text-white">
        Nếu bạn là một fan anime, manga hoặc đơn giản là người yêu thích nền văn hoá Otaku đầy màu sắc và sống động, thì bạn vừa mới lạc vào "thiên đường" Otakusic rồi đó! Otakusic không chỉ đơn thuần là một trang web truyện tranh online, mà nó còn là một cộng đồng sôi động, nơi bạn có thể đắm chìm trong thế giới truyện tranh đa dạng, từ những bộ shonen bùng nổ hành động cho đến những câu chuyện tình cảm ngọt lịm, và cả những manga hiếm gặp, độc đáo nữa nhé.
      </p>
      <p class="text-lg leading-relaxed mb-4 text-white">
        Nhưng mà này, đừng nghĩ Otakusic chỉ có mỗi truyện tranh đâu! Chúng tôi mang đến cho bạn cả một "hệ sinh thái" Otaku với hàng loạt tính năng siêu xịn giúp bạn không chỉ đọc mà còn tương tác, sáng tạo và thậm chí là kiếm tiền từ đam mê của mình. Bạn muốn bàn luận với bạn bè? Có ngay hệ thống comment và nhóm riêng tư cho bạn và hội bạn thân. Bạn thích thử sức làm creator? Tải truyện lên, tạo nhóm fan, làm nhiệm vụ và xem lượt view tăng đều đều để... “hốt bạc” nhé.
      </p>
      <p class="text-lg leading-relaxed mb-4 text-white">
        Hơn thế nữa, Otakusic rất biết cách "chiều lòng" những tâm hồn Otaku bằng OtakuFund – nền tảng gây quỹ giúp bạn hiện thực hóa dự án anime/manga, cosplay hay âm nhạc Nhật của riêng mình. Đam mê là phải được thể hiện, và tiền thì cũng cần phải có để “bung lụa” mà!
      </p>
      <p class="text-lg leading-relaxed mb-4 text-white">
        Tóm lại, Otakusic là nơi để bạn sống đúng với cá tính Otaku, phát triển đam mê và kết nối với cộng đồng rộng lớn hơn. Còn chờ gì mà không khám phá ngay nào?
      </p>
    </div>

    <!-- Tính năng chi tiết -->
    <div class="bg-white/20 rounded-xl p-8 space-y-6">
      <h2 class="text-4xl font-bold text-[#02bff3] mb-6">Tính năng "xịn xò" bạn không thể bỏ lỡ</h2>

      <div>
        <h3 class="text-2xl font-semibold text-[#02bff3] mb-2">Bình luận & Thảo luận</h3>
        <p class="mb-2 text-white">Bạn đọc truyện tranh mà không thể bày tỏ cảm xúc thì còn gì vui? Otakusic cho phép bạn comment "xả láng" bên dưới mỗi chap truyện. Muốn khen, chê, troll hay thả meme đều ok hết. Cộng đồng mình vui tính, không sợ “cứng họng” đâu nha!</p>
        <p class="mb-4 text-white">Thậm chí bạn có thể tag bạn bè, tạo polls hỏi ý kiến hay tham gia các event nhỏ trong comment để tăng tương tác.</p>
      </div>
      
      <div>
        <h3 class="text-2xl font-semibold text-[#02bff3] mb-2">Sự kiện “xôm tụ” diễn ra hằng tháng</h3>
        <p class="mb-4 text-white">Mỗi tháng, Otakusic tổ chức các sự kiện hấp dẫn như xếp hạng nhóm có lượt xem nhiều nhất, thách đấu dịch giả, hoặc các cuộc thi sáng tạo truyện tranh.
            Tham gia sự kiện, vừa vui vừa có cơ hội nhận thưởng giá trị!</p>
      </div>
      
      <div>
        <h3 class="text-2xl font-semibold text-[#02bff3] mb-2">Thay đổi khung avatar siêu “cool ngầu”</h3>
        <p class="mb-4 text-white">Muốn nổi bật giữa đám đông? Người dùng có thể tự do lựa chọn và thay đổi khung avatar cá nhân theo phong cách Otakusic hoặc các chủ đề anime, manga cực “chất” để thể hiện cá tính riêng.</p>
      </div>
      
      <div>
        <h3 class="text-2xl font-semibold text-[#02bff3] mb-2">Nâng cấp VIP – Thăng cấp như chơi game </h3>
        <p class=" text-white mb-2"> Mỗi cấp VIP đều có những đặc quyền riêng biệt: </p>
          <ul class="list-disc list-inside mt-3 space-y-1  text-white mb-2">
            <li>Tăng giới hạn đăng truyện, tạo nhóm</li>
            <li>Ưu tiên xét duyệt dự án và nhận xét</li>
            <li>Hệ thống huy hiệu độc quyền hiển thị nổi bật trên profile</li>
            <li>Đặc quyền chia sẻ nội dung không giới hạn</li>
            <li>Ưu đãi giảm giá trong các sự kiện đặc biệt</li>
            <li>Và nhiều quà tặng “xịn” khác dành riêng cho VIP!</li>
          </ul>
          <p class=" text-white mb-4">Hệ thống VIP được thiết kế giống một game nhập vai, bạn có thể thăng cấp từng bậc dựa trên hoạt động, đóng góp và sự tương tác trên nền tảng.
            Thăng cấp không chỉ để… “cho vui”, mà còn mang lại quyền lợi đặc quyền cực kỳ hấp dẫn, giúp bạn trải nghiệm Otakusic “đã” hơn bao giờ hết!</p>
      </div>
      
       <div>
        <h3 class="text-2xl font-semibold text-[#02bff3] mb-2">Hệ thống cấp bậc & kinh nghiệm cho người dùng </h3>
        <p class=" text-white mb-2">Mỗi thành viên Otakusic đều có thể “lên level” như một game thủ chính hiệu! Bạn sẽ kiếm được điểm kinh nghiệm (EXP) thông qua việc hoàn thành nhiệm vụ, đọc truyện hoặc chia sẻ nội dung. </p>
          <p class=" text-white mb-2">Càng hoạt động nhiều, bạn càng tăng cấp bậc, mở khóa thêm các quyền lợi và đặc quyền VIP hấp dẫn. Đây chính là cách để chúng ta cùng nhau xây dựng một cộng đồng năng động và phát triển bền vững.</p>
          <ul class="list-disc list-inside space-y-3  text-white">
              <li>
                <span class="font-semibold">Hoàn thành nhiệm vụ:</span> Tham gia thử thách hằng tuần hoặc sự kiện đặc biệt để nhận EXP.
              </li>
              <li>
                <span class="font-semibold">Đọc truyện:</span> Mỗi lượt đọc sẽ tích luỹ kinh nghiệm cho bạn, vì vậy hãy “cày” thật nhiều bộ truyện yêu thích nhé!
              </li>
              <li>
                <span class="font-semibold">Chia sẻ nội dung:</span> Giúp lan toả Otakusic đến cộng đồng bạn bè để nhận EXP thưởng.
              </li>
            </ul>
      </div>

      <div>
        <h3 class="text-2xl font-semibold text-[#02bff3] mb-2">Tạo nhóm & Kết nối bạn bè</h3>
        <p class=" text-white mb-2">Bạn không cần “độc hành” khi mê truyện tranh nữa đâu. Tại Otakusic, bạn có thể lập nhóm riêng cho hội bạn thân, fangroup hoặc nhóm cùng sở thích để trao đổi, chia sẻ truyện, nhạc và “chém gió” không giới hạn.</p>
        <p class=" text-white mb-4">Nhóm có thể là công khai hoặc bí mật, tha hồ tổ chức mini event, chơi game nhỏ, hay thậm chí cùng nhau làm dự án fanart, fanfic nữa.</p>
      </div>

      <div>
        <h3 class="text-2xl font-semibold text-[#02bff3] mb-2">Kiếm tiền từ lượt xem & nội dung</h3>
        <p class=" text-white mb-2">Chưa từng nghĩ “mê truyện tranh” mà có thể giúp bạn “có thêm thu nhập”? Đúng vậy! Tại Otakusic, mỗi lượt xem truyện hoặc bài đăng của bạn đều được tính và chuyển đổi thành phần thưởng hấp dẫn.</p>
        <p class=" text-white mb-4">Hãy tạo ra nội dung chất lượng, thu hút độc giả, và cùng Otakusic kiếm tiền từ chính đam mê của bạn.</p>
      </div>
      
      <div>
        <h3 class="text-2xl font-semibold text-[#02bff3] mb-2">Trở thành dịch giả tài ba</h3>
        <p class=" text-white mb-2">Bạn không chỉ là độc giả mà còn có thể trở thành dịch giả, giúp xây dựng cộng đồng truyện tranh Việt Nam phong phú hơn. Mỗi bản dịch chất lượng của bạn không chỉ góp phần phát triển nền tảng mà còn tạo nên dấu ấn riêng biệt cho Otakusic!</p>
        <p class=" text-white mb-4">Dịch giả cũng được nhận phần thưởng hấp dẫn dựa trên lượt xem các bộ truyện được đăng tải. Đọc nhiều – kiếm nhiều, thật dễ dàng đúng không nào?.</p>
      </div>

      <div>
        <h3 class="text-2xl font-semibold text-[#02bff3] mb-2">Nhiệm vụ & Thử thách</h3>
        <p class=" text-white mb-2">Để giữ cho cuộc vui không bị nhàm chán, Otakusic xây dựng hệ thống nhiệm vụ siêu thú vị như đọc truyện, bình luận, chia sẻ, tham gia event,... Hoàn thành nhiệm vụ, bạn sẽ nhận được điểm thưởng và nhiều phần quà hấp dẫn.</p>
        <p class=" text-white mb-4">Ai bảo chỉ chơi mà không được thưởng? Đừng bỏ lỡ nhé!</p>
      </div>

      <div>
        <h3 class="text-2xl font-semibold text-[#02bff3] mb-2">Chia sẻ nhanh chóng & lan toả đam mê</h3>
        <p class=" text-white mb-2">Bạn thấy truyện hay, bài hát “đỉnh của chóp”? Đừng giữ riêng cho mình! Chỉ với vài click, chia sẻ lên mạng xã hội, vào nhóm bạn bè hay fanpage yêu thích. Càng nhiều người biết, cộng đồng Otakusic càng phát triển, bạn càng vui.</p>
      </div>
    </div>

    <!-- Giới thiệu OtakuFund dài -->
    <div class="bg-blue-300/30 rounded-xl p-8 shadow-lg space-y-4">
      <h2 class="text-4xl font-bold text-[#02bff3] mb-4">OtakuFund - Cây ATM của những ước mơ Otaku</h2>
      <p class="text-lg leading-relaxed">
        OtakuFund là nền tảng gây quỹ cộng đồng do Otakusic phát triển, dành riêng cho các nghệ sĩ, cosplayer, producer và những người yêu thích anime/manga muốn biến ước mơ thành hiện thực. Bạn có ý tưởng làm một bộ fanfic hoành tráng? Một bộ cosplay siêu đỉnh? Hoặc một bản nhạc cover anime hay ho? OtakuFund sẽ giúp bạn kêu gọi tài trợ, nhận đóng góp từ cộng đồng yêu thích và hỗ trợ bạn hoàn thiện dự án.
      </p>
      <p class="text-lg leading-relaxed">
        Với OtakuFund, bạn không chỉ là người sáng tạo mà còn là người truyền cảm hứng, kết nối và phát triển cộng đồng Otaku ngày càng lớn mạnh.
      </p>
      <p class="italic text-[#02bff3]">“Đừng ngại ước mơ, hãy để OtakuFund giúp bạn làm nên kỳ tích!”</p>
    </div>

    <!-- FAQ -->
    <div class="bg-white/20 rounded-xl p-8 mx-auto">
  <h2 class="text-4xl font-bold text-[#02bff3] mb-8">Câu hỏi thường gặp (FAQ)</h2>

  <div class="space-y-4">
    <div class="faq-item bg-blue-300/30 border border-[#02bff3] rounded p-4 cursor-pointer select-none">
      <div class="flex items-center justify-between">
        <div class="flex items-center space-x-3">
          <svg class="faq-icon w-5 h-5 text-[#02bff3] transition-transform duration-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 9l6 6 6-6" />
          </svg>
          <span class="font-semibold text-[#02bff3]">Làm sao để tạo nhóm trên Otakusic?</span>
        </div>
      </div>
      <p class="mt-2  text-white max-h-0 overflow-hidden transition-[max-height] duration-500 ease-in-out">
        Rất đơn giản! Bạn chỉ cần đăng nhập, vào phần nhóm, chọn “Tạo nhóm mới”, đặt tên và mời bạn bè cùng tham gia. Vậy là bạn đã có hội “chém gió” riêng rồi!
      </p>
    </div>

    <div class="faq-item bg-blue-300/30 rounded p-4 cursor-pointer select-none border border-[#02bff3]">
      <div class="flex items-center justify-between">
        <div class="flex items-center space-x-3">
          <svg class="faq-icon w-5 h-5  text-[#02bff3] transition-transform duration-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 9l6 6 6-6" />
          </svg>
          <span class="font-semibold text-[#02bff3]">Kiếm tiền bằng cách nào trên Otakusic?</span>
        </div>
      </div>
      <p class="mt-2  text-white max-h-0 overflow-hidden transition-[max-height] duration-500 ease-in-out">
        Mỗi lượt xem, lượt tương tác trên nội dung bạn tạo ra đều được tích điểm và đổi thành phần thưởng. Càng chăm chỉ sáng tạo, thu nhập của bạn càng “bự”!
      </p>
    </div>

    <div class="faq-item bg-blue-300/30 rounded p-4 cursor-pointer select-none border border-[#02bff3]">
      <div class="flex items-center justify-between">
        <div class="flex items-center space-x-3">
          <svg class="faq-icon w-5 h-5  text-[#02bff3] transition-transform duration-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 9l6 6 6-6" />
          </svg>
          <span class="font-semibold text-[#02bff3]">Làm sao để tham gia OtakuFund?</span>
        </div>
      </div>
      <p class="mt-2  text-white max-h-0 overflow-hidden transition-[max-height] duration-500 ease-in-out">
        Chỉ cần bạn có dự án liên quan đến anime, cosplay, nhạc Nhật hoặc fan art, hãy gửi đề xuất dự án lên OtakuFund để cộng đồng xem xét và ủng hộ.
      </p>
    </div>
  </div>
</div>

<script>
  document.querySelectorAll('.faq-item').forEach(item => {
    const icon = item.querySelector('.faq-icon');
    const answer = item.querySelector('p');

    // Khởi tạo ẩn câu trả lời
    answer.style.maxHeight = '0';

    item.addEventListener('click', () => {
      // Nếu đang mở thì đóng
      const isOpen = answer.style.maxHeight && answer.style.maxHeight !== '0px';
      // Đóng hết tất cả FAQ
      document.querySelectorAll('.faq-item p').forEach(p => p.style.maxHeight = '0');
      document.querySelectorAll('.faq-icon').forEach(ic => ic.style.transform = 'rotate(0deg)');

      if (!isOpen) {
        answer.style.maxHeight = answer.scrollHeight + 'px';
        icon.style.transform = 'rotate(180deg)';
      }
    });
  });
</script>


    <!-- Kêu gọi -->
    <div class="text-center text-[#02bff3] italic text-lg">
      <p>Đã đọc đến đây thì còn chần chờ gì nữa? Tham gia Otakusic ngay để trở thành một phần của đại gia đình Otaku tuyệt vời nhất Việt Nam!</p>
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