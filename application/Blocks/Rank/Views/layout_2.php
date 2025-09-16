<style>
    .outline-text {
    color: transparent;
    -webkit-text-stroke: 2px #e834d1;
    text-stroke: 2px #e834d1;
    }
</style>
<div class="flex justify-between items-center mb-2">
  <h2 class="text-2xl font-semibold text-white">
    <?= $props['title'] ?>
  </h2>
    <div class="flex gap-3">
        <!-- Nút Trước đó -->
        <div class="swiper-new-custom-prev-<?= $props['key']; ?> flex items-center justify-center w-10 h-10 bg-white hover:bg-white/40 text-white rounded-full shadow-lg transition-all duration-300">
            <i class="fas fa-chevron-left text-lg text-dark"></i>
        </div>
        
        <!-- Nút Kế tiếp -->
        <div class="swiper-new-custom-next-<?= $props['key']; ?> flex items-center justify-center w-10 h-10 bg-white hover:bg-white/40 text-white rounded-full shadow-lg transition-all duration-300">
            <i class="fas fa-chevron-right text-lg text-dark"></i>
        </div>
    </div>
</div>

<div class="swiper swiper-new-<?= $props['key']; ?> h-[400px] lg:h-[350px] xl:h-[550px] bg-transparent pb-5 pt-0 px-2 text-dark">
    <div class="swiper-wrapper">
        <!-- Slide 1 -->
        <?php foreach($novels['data'] as $key => $novel): ?>
            <div class="swiper-slide group w-[600px] rounded-2xl p-2 relative h-full">
                <!-- Số thứ tự -->
                
                    <div class="transition-all rounded-xl !h-fit bg-[linear-gradient(to_right,_#000000,_#4a6fa5)] flex flex-col h-full">
                        <!-- Hình ảnh bên trái -->
                        <div class="">
                            <div class="aspect-[2/3] relative">
                                <a href="<?= novel_detail($novel['slug']); ?>" title="<?= htmlspecialchars($novel['name']); ?>">
                                    <img src="<?= novel_image($novel['thumb_url'], $novel['slug']); ?>" alt="<?= htmlspecialchars($novel['name']); ?>" title="<?= htmlspecialchars($novel['name']); ?>" class="rounded-lg w-full h-full object-cover relative" />
                                    <?php if($novel['created_role'] == 'translator' || $novel['created_role'] == 'creator'): ?>
                                        <span class="absolute top-3 right-3 px-2 py-1 bg-red-600 text-white text-xs font-semibold rounded">Mới</span>
                                    <?php endif; ?>
                                    <div class="absolute bottom-0 flex justify-center w-full gap-0.5">
                                      <span class="px-2 py-1 text-textprimary font-normal text-xs bg-primary rounded-t-md">Chapter: <?= htmlspecialchars($novel['latest_chapter']); ?></span>
                                    </div>
                                </a>
                            </div>
                        </div>
                    
                        <!-- Nội dung bên phải -->
                        <div class="relative z-10 flex flex-col justify-between p-2">
                            <div>
                                <a href="<?= novel_detail($novel['slug']); ?>" title="<?= htmlspecialchars($novel['name']); ?>">
                                    <h3 class=" text-white line-clamp-2 min-h-12"><?= htmlspecialchars($novel['name']); ?></h3>
                                    <div class="flex items-center justify-between mt-1">
                                        <span class="text-primary">
                                            <i class="fa-solid fa-eye"></i>
                                            <span class="text-xs text-gray-100 ml-1"><?= number_format($novel['view_fake']); ?></span>
                                        </span>
                                        
                                        <span class="text-yellow-400">
                                            <i class="fas fa-star"></i>
                                            <span class="text-xs text-gray-100 ml-1"><?= $novel['rating']; ?>/5.0</span>
                                        </span>
                                    </div>
                                    
                                </a>
                                <!-- Tags -->
                                <div class="hidden xl:flex flex-wrap gap-2 mt-3 xl:max-w-96 overflow-hidden max-h-[4.5rem] min-h-16 relative">
                                     <?php
                                         $categories_novel = explode(', ', htmlspecialchars($novel['categories']));
                                         $categories_slug  = explode(', ', htmlspecialchars($novel['slug_categories']));
                
                                         $result = [];
                                         foreach ($categories_slug as $i => $slug) {
                                             $result[] = [
                                                 'slug' => $slug,
                                                 'name' => $categories_novel[$i],
                                             ];
                                         }
                                     ?>
                
                                    <?php foreach ($result as $category): ?>
                                        <a href="<?php echo cat_url($category['slug']); ?>" class="bg-blue-500/50 text-white px-3 py-1 rounded-full text-sm hover:bg-blue/10 transition"><?php echo $category['name']; ?></a>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>
            </div>

        <?php endforeach; ?>
        <!-- Thêm các slide khác tương tự -->
    </div>
    <!-- Điều hướng -->
    
    
    
</div>
<script>
    function equalizeSwiperHeights(swiper) {
  let maxHeight = 0;

  swiper.slides.forEach(slide => {
    slide.style.height = "auto"; // reset
    if (slide.offsetHeight > maxHeight) {
      maxHeight = slide.offsetHeight;
    }
  });

  swiper.slides.forEach(slide => {
    slide.style.height = maxHeight + "px";
  });
}

const swiperNew<?= $props['key']; ?> = new Swiper('.swiper-new-<?= $props['key']; ?>', {
  spaceBetween: 0,
  slidesPerView: 2,
  loop: true,
  breakpoints: {
    768: { slidesPerView: 4 },
    1024: { slidesPerView: 6 },
    1280: {  // Desktop lớn
        slidesPerView: 8,
      },
  },
  navigation: {
    nextEl: '.swiper-new-custom-next-<?= $props['key']; ?>',
    prevEl: '.swiper-new-custom-prev-<?= $props['key']; ?>',
  },
  on: {
    init: function () {
      equalizeSwiperHeights(this);
    },
    resize: function () {
      equalizeSwiperHeights(this);
    },
    breakpoint: function () {
      equalizeSwiperHeights(this);
    }
  }
});


</script>