<div class="cards-wrapper-13">
    <div class="cards-item-wrapper-13 overflow-x-auto w-full no-scrollbar h-full py-8 ">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-3xl font-bold"><?= $props['title']; ?></h2>
            <a href="?page=<?= $page ?>" class="text-primary hover:text-secondary flex items-center transition-colors">
                Refresh <i class="fas fa-sync-alt ml-1"></i>
            </a>
        </div>
        <div id="card-13" class="cards-item relative transform duration-300 ease-linear">
            <?php $i = 1;
            foreach ($movies['data'] as $movie): ?>
            <a href="<?= movie_detail(urlencode($movie['slug'])) ?>" role="group"
                class="card-wrapper cursor-pointer" title="<?= htmlspecialchars($manga['name']); ?>">
                <div class="group relative ">
                    <div class="card-img relative aspect-[2/3]">
                        <div
                            class="mask absolute group-hover:opacity-100 opacity-0 w-full h-full bg-bgprimary before:group-hover:opacity-90">
                        </div>
                        <img class="group-hover:scale-95" src="<?= htmlspecialchars($movie['poster_url']) ?>"
                            alt="logo">
                        <?= renderMovieLangBadges($movie['lang']) ?>
                    </div>
                   
                </div>

                <div class="text-textprimary pt-4  flex flex-col gap-2 relative pl-[66px]">
                    <div
                        class="font-bold text-primary absolute left-0 top-0 w-[50px] italic text-center text-[4em] bg-clip-text">
                        <?= $i ?>
                        <!-- Số hạng hiển thị ở đây -->
                    </div>
                    <h4 class="line-clamp-2 hover:text-primary text-md"><?= htmlspecialchars($movie['name']) ?></h4>
                    <p class="line-clamp-2 text-textdefaultsoft text-sm"><?= htmlspecialchars($movie['origin_name']) ?>
                    </p>
                    <div class="flex gap-4">
                        <span
                            class="bg-transparent border border-primary rounded-md px-2 py-1 text-xs"><?= htmlspecialchars($movie['quality']) ?></span>
                        <span
                            class="bg-transparent border border-primary rounded-md px-2 py-1 text-xs"><?= htmlspecialchars($movie['episode_current']) ?></span>
                    </div>
                </div>
            </a>
            <?php $i++;
            endforeach; ?>
        </div>

    </div>
    <button id="prev-card-13" class="btn-cycle prev-btn-card-13">
        <i class="fa-solid fa-chevron-left text-black"></i>
    </button>
    <button id="next-card-13" class="btn-cycle next-btn-card-13">
        <i class="fa-solid fa-chevron-right text-black"></i>
    </button>
</div>