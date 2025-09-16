<div class="w-full xl:w-[30%] order-1 xl:order-2">
    <!-- Most Read Manga -->
    <section class="bg-darkgray rounded-lg p-4 mb-8">
        <h2 class="text-xl font-bold text-white mb-4">Bảng xếp hạng</h2>
        <!-- Tab Content -->
        <div class="manga-tab-content">
            <!-- Top Week Content -->
            <div id="top-week" class="manga-tab-pane active space-y-4">
                <?php foreach ($mangasTop['data'] as $manga): ?>
                <a href="<?= manga_detail($manga['slug']); ?>"
                    class="flex items-center gap-3 hover:bg-dark/50 p-2 rounded transition">
                    <img loading="lazy" src="<?= manga_image($manga['thumb_url'], $manga['slug']); ?>" alt="<?= htmlspecialchars($manga['name']); ?>" title="<?= htmlspecialchars($manga['name']); ?>" class="w-16 h-20 object-cover rounded shrink-0">
                    <div>
                        <h3 class="font-semibold text-white line-clamp-2"><?= htmlspecialchars($manga['name']); ?></h3>
                        <p class="text-sm text-gray-400  line-clamp-2"><?= htmlspecialchars($manga['categories']); ?></p>
                       
                        <div class="flex items-center mt-1">
                            <span class="text-primary">
                                <i class="fa-solid fa-eye"></i>
                            </span>
                            <span
                                class="text-xs text-gray-400 ml-2"><?= number_format(htmlspecialchars($manga['view_count'])); ?>
                            </span>
                        </div>
                    </div>
                </a>
                <?php endforeach; ?>
            </div>


        </div>
    </section>

    <!-- Most Liked Manga (Special Design) -->
    <section class="mb-8">
        <?php $featured = $mangasFeatured['data'][0]; ?>
        <h2 class="text-xl font-bold text-white mb-4">Truyện nhiều người đọc nhất</h2>
        <div class="bg-gradient-to-r from-primary to-secondary rounded-lg overflow-hidden">
            <div class="p-4 bg-dark/70">
                <a href="<?= manga_detail($featured['slug']); ?>" class="block">
                    <img loading="lazy" src="<?= manga_image($featured['thumb_url'], $featured['slug']); ?>" alt="Top Rated Manga"
                        class="w-full h-48 object-cover rounded mb-3" title="<?= htmlspecialchars($featured['name']); ?>" draggable="false" oncontextmenu="return false;">
                    <h3 class="font-bold text-white text-lg"><?= htmlspecialchars($featured['name']); ?></h3>
                    <p class="text-sm text-gray-200 mb-2"><?= htmlspecialchars($featured['categories']); ?></p>
                    <p class="text-sm text-gray-200 mt-3"><?= nl2br($featured['content']); ?></p>
                    <div class="mt-3 flex items-center text-sm text-white">
                        <span class="text-primary">
                            <i class="fa-solid fa-eye"></i>
                        </span>
                        <span class="flex items-center ml-2">
                            <?= number_format(htmlspecialchars($featured['view_count'])); ?>
                        </span>
                    </div>
                </a>
            </div>
        </div>
    </section>
</div>