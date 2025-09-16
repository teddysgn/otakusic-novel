<div>
    <h2 class="text-xl font-bold mb-3"><?= $props['title']; ?></h2>
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-2">
        <?php foreach ($movies['data'] as $movie): ?>
        <div
            class="movie-card bg-dark rounded-lg overflow-hidden border border-gray-800 hover:border-primary cursor-pointer">
            <a href="<?= movie_detail(urlencode($movie['slug'])) ?>" title="<?= htmlspecialchars($movie['name']); ?>">
                <div class="relative">
                    <img src="<?= htmlspecialchars($movie['poster_url']) ?>"
                        alt="<?= htmlspecialchars($movie['name']) ?>" class="w-full h-auto">
                    <div
                        class="absolute bottom-2 right-2 bg-dark/80 text-white text-xs px-2 py-1 rounded flex items-center">
                        <i class="fas fa-star text-yellow-500 mr-1"></i> 8.0
                    </div>
                </div>
                <div class="p-3">
                    <h3 class="font-medium line-clamp-2 text-sm"><?= htmlspecialchars($movie['name']) ?></h3>
                    <p class="text-xs text-gray-400"><?= htmlspecialchars($movie['year']) ?> •
                        <?= htmlspecialchars($movie['countries']) ?></p>
                </div>
            </a>
        </div>
        <?php endforeach; ?>
    </div>
</div>