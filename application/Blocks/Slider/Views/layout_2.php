<div class="cards-wrapper-14">
    <div class="cards-item-wrapper-14 overflow-x-auto w-full no-scrollbar h-full py-8 ">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-3xl font-bold"><?= $props['title']; ?></h2>
            <a href="?page=1" class="text-primary hover:text-secondary flex items-center transition-colors">
                Refresh <i class="fas fa-sync-alt ml-1"></i>
            </a>
        </div>
        <div id="card-14" class="cards-item relative transform duration-300 ease-linear">
            <?php foreach ($movies['data'] as $movie): ?>
            <div onclick="window.location.href='<?= movie_detail(urlencode($movie['slug'])) ?>'" role="group"
                class="card-wrapper cursor-pointer">
                <div class="group  relative">
                    <div class="card-img relative aspect-[3/2]">
                        <div
                            class="mask absolute group-hover:opacity-100 opacity-0 w-full h-full bg-bgprimary before:group-hover:opacity-90">
                        </div>
                        <img class="rounded-xl" src="<?= htmlspecialchars($movie['thumb_url']) ?>" alt="thumb">
                        <?= renderMovieLangBadges($movie['lang']) ?>
                    </div>
                    <div
                        class="tooltip absolute left-1/2 -translate-x-1/2 top-1/2 -translate-y-1/2 w-[420px] aspect-[1/1] opacity-0 invisible group-hover:visible group-hover:opacity-100 z-20 rounded-lg transition-all duration-300 group-hover:delay-[1000ms] delay-[0ms] overflow-hidden">
                        <div class="flex flex-col h-full w-full">
                            <div
                                class="h-full w-full relative flex-1 before:z-10 before:absolute before:right-0 before:left-0 before:bottom-0 before:h-1/2 before:bg-gradient-to-t before:from-gray-800 before:to-transparent">
                                <img src="<?= htmlspecialchars($movie['thumb_url']) ?>"
                                    class="rounded-xl no-drag h-full w-full object-cover " alt="img">
                            </div>
                            <div class="h-1/2 px-8 py-4 text-sm flex flex-col gap-y-2  w-full bg-gray-800">
                                <div class="flex justify-between gap-0.5 font-medium text-lg text-white">
                                    <p class="line-clamp-1"><?= htmlspecialchars($movie['name']) ?></p>
                                </div>
                                <div class="flex gap-2">
                                    <div
                                        class="btn-4 text-textprimary bg-primary hover:bg-secondary text-white px-4 py-2 rounded-full  transition-colors z-50">
                                        <a href="<?= movie_detail(urlencode($movie['slug'])) ?>"
                                            class="flex items-center justify-center">
                                            <i class="fas fa-play mr-2"></i> Xem ngay
                                        </a>
                                    </div>

                                    <div
                                        class=" w-28 btn-4 text-textprimary bg-black hover:bg-secondary text-white px-4 py-2 rounded-full transition-colors">
                                        <a href="<?= movie_detail(urlencode($movie['slug'])) ?>"
                                            class="flex justify-center items-center">
                                            <i class="fas fa-info-circle mr-2"></i> Chi tiết
                                        </a>
                                    </div>

                                    <div
                                        class=" w-28 btn-4 text-textprimary bg-black hover:bg-secondary text-white px-4 py-2 rounded-full transition-colors">
                                        <a href="" class="flex justify-center items-center">
                                            <i class="fas fa-heart mr-2"></i> Thích
                                        </a>
                                    </div>
                                </div>
                                <div class="flex gap-2 mt-2">
                                    <span class="bg-transparent border border-primary rounded-md px-2 py-1 text-xs">
                                        <span class="text-primary">IMDB </span>
                                        <span
                                            class="font-semibold"><?= htmlspecialchars(round($movie['vote_average'], 1)) ?></span></span>
                                    <span
                                        class="bg-dark border border-gray-700 rounded-md px-2 py-1 text-xs"><?= htmlspecialchars($movie['year']) ?></span>
                                    <span
                                        class="bg-dark border border-gray-700 rounded-md px-2 py-1 text-xs"><?= htmlspecialchars(formatMovieTime($movie['time'], $movie['episode_current'])); ?></span>
                                </div>
                                <div class="flex gap-2 items-center text-textprimary">
                                    <span><?= str_replace(",", " • ", $movie['categories']); ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="text-textprimary pt-2 relative pl-6">
                    <div class="w-[80px] aspect-[2/3] -mt-[55px]">
                        <img class="rounded-xl w-full h-full object-cover"
                            src="<?= htmlspecialchars($movie['poster_url']) ?>" alt="9-16">
                    </div>
                    <div class="absolute top-0 left-32 flex flex-col gap-y-2 py-2">
                        <h4 class="line-clamp-1 hover:text-bgprimary text-md">
                            <?= htmlspecialchars($movie['name']) ?></h4>
                        <div class="flex gap-4">
                            <span
                                class="bg-transparent border border-primary rounded-md px-2 py-1 text-xs"><?= htmlspecialchars($movie['quality']) ?></span>
                            <span
                                class="bg-transparent border border-primary rounded-md px-2 py-1 text-xs"><?= htmlspecialchars($movie['episode_current']) ?></span>
                        </div>
                    </div>

                </div>
            </div>
            <?php endforeach; ?>

        </div>

    </div>
    <button id="prev-card-14" class="btn-cycle prev-btn-card-14">
        <i class="fa-solid fa-chevron-left text-black"></i>
    </button>
    <button id="next-card-14" class="btn-cycle next-btn-card-14">
        <i class="fa-solid fa-chevron-right text-black"></i>
    </button>
</div>