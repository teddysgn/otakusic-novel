<section class="mb-12">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-white"><?= $props['title'] ?></h2>
        <a href="<?= $props['link'] ?>" class="text-primary hover:text-secondary transition">Xem thêm</a>
    </div>
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-4">
        
        <?php foreach ($mangas['data'] as $manga): ?>
       
        <div onclick="window.location.href='<?= manga_detail($manga['slug']); ?>'" role="group" class="card-wrapper group cursor-pointer">
                <div class="group relative">
                  <div class="card-img relative aspect-[2/3]">
                    <img class="rounded-md" src="<?= manga_image($manga['thumb_url'], $manga['slug']); ?>" alt="<?= htmlspecialchars($manga['name']); ?>" title="<?= htmlspecialchars($manga['name']); ?>">
                    <div class="absolute bottom-0 flex justify-center w-full gap-0.5">
                      <span class="px-2 py-1 text-textprimary font-normal text-sm bg-primary rounded-t-md">Chapter: <?= htmlspecialchars($manga['latest_chapter']); ?></span>
                    </div>
                    <div class="absolute w-full h-full inset-0 bg-black/20 opacity-0 hover:opacity-100"></div>
                  </div>
                </div>
              
                <!-- Tooltip -->
                <div class="tooltip absolute left-1/2 -translate-x-1/2 top-0 h-full aspect-[1/1] opacity-0 invisible group-hover:visible group-hover:opacity-100 z-20 rounded-lg transition-all duration-300 group-hover:delay-[1000ms] delay-[0ms] overflow-hidden">
                  <div class="flex flex-col h-full w-full">
                    <div class="h-full w-full relative flex-1 before:z-10 before:absolute before:right-0 before:left-0 before:bottom-0 before:h-1/2 before:bg-gradient-to-t before:from-gray-800 before:to-transparent">
                      <img src="<?= manga_image($manga['thumb_url'], $manga['slug']); ?>" class="no-drag absolute h-full w-full object-cover " alt="<?= htmlspecialchars($manga['name']); ?>">
                    </div>
                    <div class="h-1/2 px-4 py-3 text-sm flex flex-col gap-y-2 w-full bg-gray-800">
                      <div class="flex justify-between gap-0.5 font-medium text-lg text-white">
                        <p class="line-clamp-2"><?= htmlspecialchars($manga['name']); ?></p>
                      </div>
                      <div class="flex gap-2">
                        <a href="<?= chapter_url('manga', $manga['slug'], 1)?>" class="bg-primary rounded-md px-2 py-1">Đọc liền</a>
                        <div onclick="window.location.href='<?= manga_detail($manga['slug']); ?>'" class="bg-gray-500 hover:bg-gray-600 rounded-md px-2 py-1">Chi tiết</div>
                      </div>
            
                      <div class="flex gap-1 flex-wrap items-center text-textprimary">
                      <?php 
                        $allCategories = explode(',', $manga['categories']); 
                        $categories = array_slice($allCategories, 0, 5); // Lấy 5 danh mục đầu
                        foreach ($categories as $category): 
                      ?>
                        <span class="px-2 py-1 text-xs bg-transparent border border-primary rounded-md hover:bg-primary">
                          <?= htmlspecialchars(trim($category)); ?>
                        </span>
                      <?php endforeach; ?>
                    </div>


                    </div>
                  </div>
                </div>
              
                <div class="pt-2">
                    <div class="flex items-center mt-1">
                        <span class="text-primary">
                            <i class="fa-solid fa-eye"></i>
                        </span>
                        <span class="text-xs text-gray-400 ml-1"><?= number_format($manga['view_count']); ?></span>
                    </div>
                     <h4 class="text-white line-clamp-2 min-h-14 hover:text-primary"><?= htmlspecialchars($manga['name']); ?></h4>
                </div>
              </div>
        <?php endforeach; ?>
    </div>
</section>

