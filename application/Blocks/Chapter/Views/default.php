<div class="mb-6">
    <h2 class="text-xl font-bold mb-3">Danh sách tập</h2>
    <div class="space-y-3">
        <div
            class="chapter-item active bg-dark rounded-lg p-4 border border-gray-700 flex flex-wrap gap-2 cursor-pointer">
            <?php foreach ($episodes as $ep): ?>
            <a href="watch.php?slug=<?= urlencode($ep['movie_slug']) ?>&episode=<?= urlencode($ep['episode_slug']) ?>"
                class="min-w-24 border border-gray-800 hover:border-primary px-3 py-1 rounded text-base <?= $isActive ? 'bg-primary text-white' : 'bg-dark primary-text' ?>">
                <?= htmlspecialchars($ep['name']) ?>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</div>