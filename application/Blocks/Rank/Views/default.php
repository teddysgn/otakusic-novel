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
        <div class="swiper-custom-prev flex items-center justify-center w-10 h-10 bg-white hover:bg-white/40 text-white rounded-full shadow-lg transition-all duration-300">
            <i class="fas fa-chevron-left text-lg text-dark"></i>
        </div>
        
        <!-- Nút Kế tiếp -->
        <div class="swiper-custom-next flex items-center justify-center w-10 h-10 bg-white hover:bg-white/40 text-white rounded-full shadow-lg transition-all duration-300">
            <i class="fas fa-chevron-right text-lg text-dark"></i>
        </div>
    </div>
</div>

<div class="swiper mySwiper h-[250px] lg:h-[300px] xl:h-[350px] bg-transparent pb-5 pt-0 px-2 text-dark">
    <div class="swiper-wrapper">
        <!-- Slide 1 -->
        <?php foreach($novels['data'] as $key => $novel): ?>
            <div class="swiper-slide group w-[600px] rounded-2xl p-4 relative">
                <!-- Số thứ tự -->
                
                    <div class="flex transition-all rounded-xl bg-[linear-gradient(to_right,_#000000,_#82c5fc)]">
                        <div class="absolute -left-8 -top-[43%] h-full w-full flex items-center p-6 z-0 pointer-events-none">
                            <span class="text-[80px] font-extrabold text-blue-500/70 group-hover:text-primary transition-all duration-300">
                                <?= $key + 1; ?>
                            </span>
                        </div>
                    
                        <!-- Hình ảnh bên trái -->
                        <div class="w-[40%] md:w-1/2 relative z-10 p-2">
                            <div class="aspect-[2/3]">
                                <a href="<?= novel_detail($novel['slug']); ?>" title="<?= htmlspecialchars($novel['name']); ?>">
                                    <img src="<?= novel_image($novel['thumb_url'], $novel['slug']); ?>" alt="<?= htmlspecialchars($novel['name']); ?>" title="<?= htmlspecialchars($novel['name']); ?>" class="rounded-lg w-full h-full object-cover relative" />
                                    <?php if($novel['created_role'] == 'translator' || $novel['created_role'] == 'creator'): ?>
                                        <span class="absolute top-3 right-3 px-2 py-1 bg-red-600 text-white text-xs font-semibold rounded">Mới</span>
                                    <?php endif; ?>
                                </a>
                            </div>
                        </div>
                    
                        <!-- Nội dung bên phải -->
                        <div class="w-[60%] md:w-1/2 z-10 flex flex-col justify-between p-2 relative">
                            <div>
                                <a href="<?= novel_detail($novel['slug']); ?>" title="<?= htmlspecialchars($novel['name']); ?>">
                                    <h3 class="text-white line-clamp-2"><?= htmlspecialchars($novel['name']); ?></h3>
                                    <div class="flex items-center text-yellow-300 mb-1">
                                         <i class="fas fa-star"></i> <span class="ml-2 text-sm text-white"><?= $novel['rating']?>/5.0</span>
                                    </div>
                                    <p class="text-sm text-white mb-1"> <i class="fas fa-eye mr-2 text-primary"></i> <?= number_format($novel['view_fake']); ?></p>
                                    <p class="text-sm text-white">Chapter #<?= number_format($novel['latest_chapter']); ?></p>
                                </a>
                                
                                
                                <!-- Tags -->
                                <div class="hidden xl:flex flex-wrap gap-2 mt-3 xl:max-w-96 overflow-hidden max-h-[4.5rem] relative">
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
                                        <a href="<?php echo cat_url($category['slug']); ?>" class="bg-primary/50 text-white px-3 py-1 rounded-full text-sm hover:bg-primary/10 transition line-clamp-1"><?php echo $category['name']; ?></a>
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
    const swiper = new Swiper('.mySwiper', {
      slidesPerView: 'auto',
      spaceBetween: 10,
      slidesPerView: 1.1, // Mặc định là mobile
      loop: true,
      breakpoints: {
          640: {   // Mobile lớn
            slidesPerView: 2,
          },
        // >=768px: tablet
        768: {
          slidesPerView: 2.5,
        },
        // >=1024px: desktop
        1024: {
          slidesPerView: 3,
        },
          1280: {  // Desktop lớn
            slidesPerView: 4.5,
          },
      },
      navigation: {
        nextEl: '.swiper-custom-next',
        prevEl: '.swiper-custom-prev',
      },
    });
</script>