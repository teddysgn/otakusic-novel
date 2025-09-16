<div class="mb-6">
    <h2 class="text-xl font-bold mb-3">Diễn viên</h2>
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3">
        <?php foreach ($details['actors'] as $act): ?>
        <div class="bg-dark rounded-lg overflow-hidden border border-gray-800">
            <img src="https://m.media-amazon.com/images/M/MV5BZTIyZWY4ZjktOGJiZi00NGFkLTllMjctZjJjMmNiMjIxOTY2XkEyXkFqcGc@._V1_FMjpg_UX1000_.jpg"
                alt="Timothée Chalamet" class="w-full h-auto">
            <div class="p-2">
                <h3 class="font-medium text-sm"> <?= htmlspecialchars($act) ?></h3>
                <p class="text-xs text-gray-400"></p>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>