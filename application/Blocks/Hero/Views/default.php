<!-- Swiper CSS -->
<div class="swiper slider-container">
    <div class="swiper-wrapper">
        <?php foreach ($novels['data'] as $novel): ?>
        <div class="swiper-slide">
            <div class="relative w-full h-fit overflow-hidden">
                <div class="absolute inset-0 w-full h-full bg-cover bg-center blur-sm" style=" filter: brightness(0.4); background-image: url('<?= novel_image($novel['thumb_url'], $novel['slug']); ?>');"></div>
        
                <div class="relative z-10 container mx-auto flex justify-center md:justify-start items-center px-4 py-6 flex items-start h-full my-auto">
                    <!-- novel Cover -->
                    <div class="flex flex-col md:flex-row gap-6 md:gap-4 justify-center items-center">
        
                        <div class="relative inline-block">
                            <!-- Larger blurred image (glow effect) -->
                            <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 scale-110 ">
                                <img src="<?= novel_image($novel['thumb_url'], $novel['slug']); ?>" alt="<?= $novel['name']; ?>" class="w-64 h-80 object-cover rounded-lg blur-md brightness-200 max-w-none" loading="lazy" draggable="false" oncontextmenu="return false;">
                            </div>
        
                            <!-- Smaller sharp image on top -->
                            <a href="<?= novel_detail($novel['slug']); ?>">
                                <img src="<?= novel_image($novel['thumb_url'], $novel['slug']); ?>" alt="<?= $novel['name']; ?>" class="w-60 h-[350px] object-cover rounded-lg relative z-10" loading="lazy" draggable="false" oncontextmenu="return false;">
                            </a>
                                
                            
                        </div>
        
        
        
                        <div class="ml-4 md:ml-6 min-w-96 max-w-md lg:max-w-xl">
                            <!-- Tên truyện -->
                            <a href="<?= novel_detail($novel['slug']); ?>">
                                <h2 class="text-2xl md:text-3xl font-bold text-white max-w-[28rem] xl:max-w-[55rem] line-clamp-3">
                                    <?= htmlspecialchars($novel['name']); ?>
                                </h2>
                            </a>
                        
                            <!-- Tag + View -->
                            <div class="flex items-center my-4 gap-2">
                                <div class="text-white text-xl font-bold" id="novel_view"><?= $novel['view_fake']; ?></div>
                                <div class="text-white text-sm">Lượt xem</div>
                                <?php $color = $novel['finish'] == 'ongoing' ? 'red' : 'green'; ?>
                                <a href="/tim-kiem/?status=<?= strtolower($novel['finish'] ?? 'ongoing'); ?>" class="bg-<?= $color; ?>-600 hover:bg-<?= $color; ?>-300 text-white px-3 py-1 rounded-full text-sm transition">
                                   <?= ucfirst($novel['finish'] ?? 'Ongoing'); ?>
                                </a>
                                <a href="<?= novel_detail($novel['slug']); ?>"
                                   class="bg-primary hover:bg-blue-500 text-dark px-3 py-1 rounded-full text-sm transition">
                                   Đọc ngay
                                </a>
                            </div>
                            
                            <!-- Mô tả truyện -->
                            <p class="text-gray-200 mt-3 text-sm md:text-base line-clamp-5">
                                <?= trim(strip_tags($novel['content'])); ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Navigation -->
    <div class="slider-nav prev bg-black/50 p-2 rounded-full">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
        </svg>
    </div>
    <div class="slider-nav next bg-black/50 p-2 rounded-full">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
        </svg>
    </div>

</div>


<script>
    document.addEventListener("DOMContentLoaded", () => {
      const slides = document.querySelectorAll('.swiper-slide');
      let maxHeight = 0;
    
      // Tìm chiều cao lớn nhất của nội dung trong slide
      slides.forEach(slide => {
        const inner = slide.querySelector('.relative'); // container chính của bạn
        if (inner) {
          const h = inner.scrollHeight;
          if (h > maxHeight) maxHeight = h;
        }
      });
    
      // Set height đồng bộ cho tất cả slide
      slides.forEach(slide => {
        slide.style.height = maxHeight + "px";
      });
    
      new Swiper('.slider-container', {
        loop: true,
        navigation: {
          nextEl: '.next',
          prevEl: '.prev',
        },
        speed: 600,
      });
    });


</script>
