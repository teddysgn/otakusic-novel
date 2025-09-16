<?php
$youtube_url = $details['trailer_url'];
preg_match('/v=([^&]+)/', $youtube_url, $matches);
$video_id = $matches[1] ?? '';
$thumbnail_url = "https://img.youtube.com/vi/$video_id/maxresdefault.jpg";
?>
<div class="mb-6 bg-dark rounded-lg overflow-hidden">
    <div class="aspect-video relative" id="trailer-container">
        <img src="<?= $thumbnail_url ?>" alt="Trailer" class="w-full h-full object-cover rounded-lg">
        <div class="absolute inset-0 flex items-center justify-center">
            <button onclick="loadTrailer()"
                class="bg-green-600 hover:bg-green-500 text-white w-16 h-16 rounded-full flex items-center justify-center transition-colors">
                <i class="fas fa-play text-2xl"></i>
            </button>
        </div>
    </div>
</div>
<script>
function loadTrailer() {
    const container = document.getElementById("trailer-container");
    const iframe = document.createElement("iframe");
    iframe.src = "https://www.youtube.com/embed/<?= $video_id ?>?autoplay=1";
    iframe.className = "w-full h-full rounded-lg";
    iframe.allow =
        "accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture";
    iframe.allowFullscreen = true;
    container.innerHTML = ""; // Clear old content
    container.appendChild(iframe);
}
</script>