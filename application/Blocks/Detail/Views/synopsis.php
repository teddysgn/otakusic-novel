<div class="mb-6">
    <h2 class="text-xl font-bold mb-3">Tóm tắt</h2>
    <div class="bg-dark rounded-lg p-4 border border-gray-800">
        <div class="relative">
            <p class="text-gray-300 leading-relaxed">
                <?= htmlspecialchars_decode($details['content']) ?>
            </p>
            <div class="mt-4 flex items-center">
                <button class="text-primary hover:text-secondary transition-colors text-sm flex items-center">
                    <i class="fas fa-exclamation-triangle mr-1"></i> Nội dung có chứa spoiler
                </button>
            </div>
        </div>
    </div>
</div>