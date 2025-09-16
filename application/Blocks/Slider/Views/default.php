<section class="mb-6">
    <div class="flex justify-between items-center mb-2">
        <h2 class="text-2xl font-semibold text-dark"><?= $props['title'] ?></h2>
        <a href="<?= $props['link']; ?>" class="text-dark hover:text-primary transition">Xem thêm</a>
    </div>
    <div class="cards-wrapper-12">
        <div class="cards-item-wrapper-12 overflow-x-auto w-full no-scrollbar h-full">
          <div id="card-12" class="cards-item relative transform duration-300 ease-linear">
                <?php foreach ($novels['data'] as $novel): ?>
                  <a href="<?= novel_detail($novel['slug']); ?>" role="group" class="card-wrapper group cursor-pointer bg-[linear-gradient(to_bottom_right,_#000000,_#f472b6)] border border-white hover:border-primary transition-all rounded-md p-3" title="<?= htmlspecialchars($novel['name']); ?>">
                    <div class="group relative">
                      <div class="card-img relative aspect-[2/3]">
                        <img class="rounded-md" src="<?= novel_image($novel['thumb_url'], $novel['slug']); ?>" alt="<?= htmlspecialchars($novel['name']); ?>" draggable="false" oncontextmenu="return false;">
                        <div class="absolute bottom-0 flex justify-center w-full gap-0.5">
                          <span class="px-2 py-1 text-textprimary font-normal text-sm bg-primary rounded-t-md">Chapter: <?= htmlspecialchars($novel['latest_chapter']); ?></span>
                        </div>
                        <div class="absolute w-full h-full inset-0 bg-black/20 opacity-0 hover:opacity-100"></div>
                      </div>
                    </div>
                    
                    <div class="pt-2">
                        <div class="flex items-center justify-between mt-1">
                            <span class="text-primary">
                                <i class="fa-solid fa-eye"></i>
                                <span class="text-xs text-white ml-1"><?= number_format($novel['view_fake']); ?></span>
                            </span>
                            
                            <span class="text-yellow-400">
                                <i class="fas fa-star"></i>
                                <span class="text-xs text-white ml-1"><?= $novel['rating']; ?>/5.0</span>
                            </span>
                            
                        </div>
                         <h4 class="text-white line-clamp-2 min-h-12 hover:text-primary"><?= htmlspecialchars($novel['name']); ?></h4>
                    </div>
                  </a>
    
             <?php endforeach; ?>
              <!-- Tiếp tục với các card phim khác... -->
          </div>
            
        </div>
        <button id="prev-card-12" class="btn-cycle prev-btn-card-12">
          <i class="fa-solid fa-chevron-left text-black"></i>
        </button >
        <button  id="next-card-12" class="btn-cycle next-btn-card-12">
          <i class="fa-solid fa-chevron-right text-black"></i>
        </button >
      </div>
    </section>