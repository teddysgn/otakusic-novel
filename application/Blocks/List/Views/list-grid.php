<?php

namespace System\Libraries;

?>
<style>
  .tooltip-left {
  left: 0 !important;
  transform: none;
}
.tooltip-right {
  right: 0 !important;
  left: auto !important;
  transform: none;
}
.tooltip.tooltip-top {
  bottom: 30% !important;
  top: auto !important;
  margin-bottom: 10px; /* khoảng cách so với phần tử gốc */
}

.tooltip.tooltip-bottom {
  top: 0 !important;
  bottom: auto !important;
  margin-bottom: 10px; /* khoảng cách so với phần tử gốc */
}

</style>
<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-semibold text-white"><?= $props['title'] ?></h2>
    <?php if($props['show_read_more']): ?>
        <a href="<?= $props['link'] ?>" class="text-white hover:text-primary">Xem thêm</a>
    <?php endif; ?>
</div>
<div id="layout-grid" class="transition-all duration-300 ease-in-out grid grid-cols-2 sm:grid-cols-4 md:grid-cols-5 xl:grid-cols-8 gap-4">
    <?php if(!empty($novels['data'])): ?>
        <?php foreach ($novels['data'] as $novel): ?>
            <a href="<?= novel_detail($novel['slug']); ?>" role="group" class="card-wrapper group cursor-pointer relative bg-[linear-gradient(to_bottom_right,_#000000,_#8ec5fc)] hover:border-primary transition-all rounded-xl" title="<?= htmlspecialchars($novel['name']); ?>">
                <div class="group p-3">
                  <div class="card-img relative aspect-[2/3]">
                    <img class="relative rounded-md h-full w-full" src="<?= novel_image($novel['thumb_url'], $novel['slug']); ?>" alt="<?= htmlspecialchars($novel['name']); ?>" loading="lazy" draggable="false" oncontextmenu="return false;">
                     <?php if($novel['created_role'] == 'translator' || $novel['created_role'] == 'creator'): ?>
                        <span class="absolute top-1 left-1 px-2 py-1 bg-red-600 text-white text-xs font-semibold rounded">Mới</span>
                    <?php endif; ?>
                    <div class="absolute bottom-0 flex justify-center w-full gap-0.5">
                      <span class="px-2 py-1 text-textprimary font-normal text-xs bg-primary rounded-t-md">Chapter: <?= htmlspecialchars($novel['latest_chapter']); ?></span>
                    </div>
                    <div class="absolute w-full h-full inset-0 bg-black/20 opacity-0 hover:opacity-100"></div>
                  </div>
                </div>
          
                <!-- Tooltip -->
              
          
                <div class="px-3 pb-2">
                     <h4 class="text-white line-clamp-2 min-h-12 max-w-96 hover:text-primary"><?= htmlspecialchars($novel['name']); ?></h4>
                     <div class="flex items-center justify-between mt-1">
                        <span class="text-primary">
                            <i class="fa-solid fa-eye"></i>
                            <span class="text-xs text-gray-100 ml-1"><?= number_format($novel['view_fake']); ?></span>
                        </span>
                        
                        <span class="text-yellow-400">
                            <i class="fas fa-star"></i>
                            <span class="text-xs text-gray-100 ml-1"><?= $novel['rating']; ?></span>
                        </span>
                    </div>
                </div>
          </a>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
<?php if(empty($novels['data'])): ?>
    <div class="flex items-center space-x-2 border-l-4 border-blue-500 bg-blue-50 p-4 rounded-md">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <p class="text-blue-700 font-medium">Hiện tại đang cập nhật</p>
    </div>
<?php endif; ?>

<?php
if($props['show_pagination']){
    if ($novels['is_next'] || $props['paged'] > 1) {
    Render::block(
        'pagination',
        [
            'data'          => [
                'paged'     => $props['paged'],
                'is_next'   => $novels['is_next'],
                'slug'      => $props['slug_pagination']
            ]
        ]
    );
}
}

?>