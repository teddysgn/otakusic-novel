
<div id="popupCard" class="fixed inset-0 bg-black bg-opacity-60 flex items-center justify-center z-[99] hidden">
  <!-- Nội dung popup sẽ được JS thêm vào -->
</div>
<!-- iziToast CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/izitoast/dist/css/iziToast.min.css">
<!-- iziToast JS -->
<script src="https://cdn.jsdelivr.net/npm/izitoast/dist/js/iziToast.min.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const apiUrl = '<?= api_count_view($slug, $chapter_id) ?>';
    const countViewMaxTries = 3;

    function fetchRewardData(retry = 0) {
        fetch(apiUrl)
            .then(response => {
                if (!response.ok) throw new Error(response.statusText);
                return response.json();
            })
            .then(data => {
                (data.tasks || []).forEach(task => {
                    showToast('Nhiệm vụ hoàn thành: ' + task.name, "success");
                });

                if (data.reward && data.reward.id) {
                    const popup = document.getElementById('popupCard');
                    popup.innerHTML = `
                        <div class="bg-white rounded-lg p-6 text-center shadow-xl relative w-[90%] max-w-md">
                            <div class="flex justify-center text-center mb-4">
                                <img src="/public/uploads/home/card.png" class="w-1/2 mx-auto">
                            </div>
                            <h2 class="text-2xl font-bold mb-2 text-primary">Chúc mừng!</h2>
                            <p class="mb-2 text-dark">Bạn đã nhận được thẻ: <strong>${data.reward.name}</strong> (${data.reward.other_name})</p>
                            <p class="mb-4 text-dark">Phần thưởng bạn nhận được là <strong class="text-yellow-500">${data.reward.reward} vàng</strong></p>
                            <button onclick="document.getElementById('popupCard').classList.add('hidden')" class="mt-4 px-4 py-2 bg-primary text-white rounded">Đóng</button>
                        </div>
                    `;
                    popup.classList.remove('hidden');
                }
            })
            .catch(err => {
                console.warn(`Lỗi fetch (${retry + 1}/${countViewMaxTries}):`, err);
                if (retry + 1 < countViewMaxTries) {
                    setTimeout(() => fetchRewardData(retry + 1), 2000); // Thử lại sau 2 giây
                }
            });
    }

    setTimeout(fetchRewardData, 30000); // Bắt đầu sau 30 giây
});
</script>
