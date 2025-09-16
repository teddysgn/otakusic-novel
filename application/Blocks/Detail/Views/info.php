<script src="https://cdnjs.cloudflare.com/ajax/libs/color-thief/2.3.2/color-thief.umd.js"></script>
<script>
const img = document.getElementById('poster');
const colorThief = new ColorThief();

img.onload = () => {
    const color = colorThief.getColor(img); // [r, g, b]
    const cssColor = `rgb(${color[0]}, ${color[1]}, ${color[2]})`;

    // Áp dụng vào shadow
    img.style.boxShadow = `-60px 0 100px -20px ${cssColor}, 60px 0 100px -20px ${cssColor}`;
};
</script>
<div class="bg-dark rounded-lg overflow-hidden border border-gray-800 sticky top-24">
    <div class="flex justify-center">
        <img src="<?= htmlspecialchars($details['poster_url']) ?>" alt="<?= htmlspecialchars($details['name']) ?>"
            class="w-2/3 h-auto"
            style="box-shadow: -40px 0 100px -20px rgba(34, 197, 94, 0.5), 40px 0 100px -20px rgba(34, 197, 94, 0.5);">
    </div>


    <div class="p-4">
        <div class="flex justify-between items-center mb-3">
            <span
                class="bg-primary text-white px-2 py-1 rounded text-sm"><?= htmlspecialchars($details['countries']) ?></span>
            <div class="flex items-center">
                <i class="fas fa-star text-yellow-500 mr-1"></i>
                <span class="font-bold"><?= htmlspecialchars($details['vote_average']) ?>/10</span>

            </div>
        </div>
        <div class="flex justify-between text-sm text-gray-400 mb-4">
            <span><i class="far fa-clock mr-1"></i>
                <?= htmlspecialchars(formatMovieTime($details['time'], $details['episode_current'])); ?></span>

            <span><i class="far fa-calendar mr-1"></i> <?= htmlspecialchars($details['year']) ?></span>

            <span><i class="fas fa-film mr-1"></i> <?= htmlspecialchars($details['quality']) ?></span>
        </div>
        <div class="flex space-x-2 mb-4">
            <a href="watch.php?slug=<?= urlencode($details['slug']) ?>"
                class="bg-primary hover:bg-secondary text-white flex-1 py-2 rounded-md flex items-center justify-center transition-colors">
                <i class="fas fa-play mr-2"></i> Xem ngay
            </a>
            <button
                class="bg-dark hover:bg-gray-800 text-white px-3 py-2 rounded-md border border-gray-700 transition-colors">
                <i class="far fa-bookmark"></i>
            </button>
            <button
                class="bg-dark hover:bg-gray-800 text-white px-3 py-2 rounded-md border border-gray-700 transition-colors">
                <i class="fas fa-share-alt"></i>
            </button>
        </div>
        <!-- Movie Rating -->
        <div class="mb-4">
            <h3 class="text-sm font-semibold mb-2">Đánh giá phim:</h3>
            <div class="flex space-x-1">
                <button class="text-yellow-500 text-xl"><i class="fas fa-star"></i></button>
                <button class="text-yellow-500 text-xl"><i class="fas fa-star"></i></button>
                <button class="text-yellow-500 text-xl"><i class="fas fa-star"></i></button>
                <button class="text-yellow-500 text-xl"><i class="fas fa-star"></i></button>
                <button class="text-gray-500 text-xl"><i class="fas fa-star"></i></button>
            </div>
        </div>
        <!-- Available On -->
        <div>
            <h3 class="text-sm font-semibold mb-2">Thể loại:</h3>
            <div class="flex space-x-2">
                <?php
                $categories = $details['categories'];
                $slugs = $details['category_slugs'];

                foreach (array_map(null, $categories, $slugs) as [$category, $slug]) {
                    echo '<a href="https://phimapi.com/v1/api/the-loai/' . htmlspecialchars($slug) . '?page=1&sort_field=_id&sort_type=asc&limit=10">';
                    echo '<span class="bg-dark border border-gray-700 rounded-md px-2 py-1 text-xs">' . htmlspecialchars($category) . '</span>';
                    echo '</a>';
                }
                ?>
            </div>
        </div>
    </div>
</div>