<?php
    use System\Libraries\Session;
    
    $userId    = Session::get('user_id');
    $novelSlug = $novel_slug;
    $chapterSlug = $chapter_slug ?? '';
    ?>
<!-- Comments Section -->
<div class="container mx-auto mt-4 mb-32">
    <div class="mx-auto">
        <h2 class="text-2xl font-bold text-primary mb-6">Bình luận</h2>
        <div id="comment-box-wrapper"></div>
        <!-- Comment List (rendered by JS) -->
        <div id="comment-list">
            <div id="no-comment-placeholder" class="bg-blue-900/20 rounded-lg p-4 mb-6 text-center text-primary hidden">
                Chưa có bình luận nào.
            </div>
        </div>
        <!-- Load More Button -->
        <div class="text-center mt-8">
            <button id="load-more-comments" class="bg-white/15 hover:bg-white/30 text-white px-6 py-2 rounded-lg transition">Xem thêm bình luận</button>
        </div>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function () {
      function fetchWithRetry(url, options = {}, maxTries = 3, delay = 1000) {
        return new Promise((resolve, reject) => {
          let attempts = 0;
          const attempt = () => {
            fetch(url, options)
              .then(res => {
                if (!res.ok) throw new Error('Fetch failed');
                return res.json();
              })
              .then(resolve)
              .catch(err => {
                attempts++;
                if (attempts < maxTries) {
                  setTimeout(attempt, delay);
                } else {
                  reject(err);
                }
              });
          };
          attempt();
        });
      }
    
      // Lấy thông tin user trước
      fetchWithRetry('/api/users/get')
        .then(data => {
          document.getElementById('comment-box-wrapper').innerHTML = data.html;
          initCommentSystem();
        })
        .catch(() => {
          document.getElementById('comment-box-wrapper').innerHTML = '<a href="/login" class="text-white">Tài khoản</a>';
          initCommentSystem();
        });
    
      function initCommentSystem() {
        const postSlug = <?= json_encode($novelSlug) ?>;
        const chapterSlug = <?= json_encode($chapterSlug) ?>;
        const apiUrl = '/api/novel/comment/<?= $novelSlug; ?>/<?= $chapterSlug; ?>';
        const commentBtn = document.getElementById('submit-comment');
        const commentText = document.getElementById('comment-text');
        const commentList = document.getElementById('comment-list');
        const loadMoreBtn = document.getElementById('load-more-comments');
        const placeholder = document.getElementById('no-comment-placeholder');
    
        let page = 1;
        const limit = 10;
        let currentUserId = null;
    
        function compareTime(timeString) {
          if (!timeString) return 'Vừa xong';
          const parsed = Date.parse(timeString);
          if (isNaN(parsed)) return 'Vừa xong';
          const now = new Date();
          const given = new Date(parsed);
          const diff = (now - given) / 1000;
          if (diff < 60) return 'Vừa xong';
          if (diff < 3600) return `${Math.floor(diff / 60)} phút trước`;
          if (diff < 86400) return `${Math.floor(diff / 3600)} giờ trước`;
          if (diff < 86400 * 7) return `${Math.floor(diff / 86400)} ngày trước`;
          if (diff < 86400 * 30) return `${Math.floor(diff / (86400 * 7))} tuần trước`;
          if (diff < 86400 * 365) return `${Math.floor(diff / (86400 * 30))} tháng trước`;
          return given.toLocaleString('vi-VN');
        }
    
        function renderComment(comment, isReply = false) {
          let frameHtml = `<img src="/public/uploads/frame/${comment.frame || 'default.png'}" alt="Khung avatar" class="absolute inset-0 w-full h-full object-contain pointer-events-none z-30" />`;
          let userAvatar = "";
    
          if (comment.shape === "square") {
            userAvatar = `<img src="/public/uploads/user/${comment.avatar || 'default.jpg'}" alt="${comment.fullname}" class="absolute top-1/2 left-1/2 w-12 h-12 -translate-x-1/2 -translate-y-1/2 object-cover z-20" />`;
          }
          if (comment.shape === "circle") {
            userAvatar = `<img src="/public/uploads/user/${comment.avatar || 'default.jpg'}" alt="${comment.fullname}" class="absolute top-1/2 left-1/2 w-10 h-10 rounded-full -translate-x-1/2 -translate-y-1/2 object-cover z-20" />`;
          }
    
          return `
            <div class="bg-white/15 rounded-lg p-4 ${isReply ? 'ml-12 mt-1 mb-1' : 'mb-3'}" data-comment-id="${comment.id}" data-parent-id="${comment.parent_id || ''}">
              <div class="flex items-start gap-3">
                <div class="relative w-16 h-16">
                  ${frameHtml} ${userAvatar}
                </div>
                <div class="flex-1">
                  <div class="flex justify-between items-center">
                    <h3 class="font-semibold text-white">${comment.fullname || 'Ẩn danh'}</h3>
                    <div class="flex gap-3 items-center">
                      <span class="text-xs text-gray-200">${compareTime(comment.created_at)}</span>
                      ${currentUserId && comment.user_id == currentUserId
                        ? `<button class="delete-comment text-sm text-red-500 hover:underline" data-id="${comment.id}">🗑 Xóa</button>` : ''}
                    </div>
                  </div>
                  <p class="text-gray-200">${comment.text}</p>
                  ${currentUserId ? `
                  <button class="reply-btn text-xs text-primary hover:underline mt-1" data-id="${comment.id}" data-name="${comment.user_name}"><i class="fa-solid fa-reply"></i> Trả lời</button>
                  <div class="reply-box hidden mt-2">
                    <textarea class="reply-text w-full bg-dark/15 text-dark p-2 rounded mb-2" rows="2" placeholder="Nhập trả lời..."></textarea>
                    <button class="submit-reply bg-primary text-white px-3 py-1 rounded" data-parent="${comment.id}">Gửi</button>
                  </div>` : ''}
                </div>
              </div>
            </div>`;
        }
    
        function loadComments() {
          fetchWithRetry(`/api/novel/allComment/${postSlug}/${chapterSlug}/?page=${page}&limit=${limit}`)
            .then(data => {
              if (data.status !== 'success') return;
              const comments = data.data || [];
              if (comments.length === 0 && page === 1) {
                placeholder?.classList.remove('hidden');
                loadMoreBtn.style.display = 'none';
                return;
              }
    
              const grouped = comments.filter(c => !c.parent_id).map(parent => ({
                ...parent,
                replies: comments.filter(c => c.parent_id == parent.id)
              }));
    
              grouped.forEach(parent => {
                commentList.insertAdjacentHTML('beforeend', renderComment(parent));
                parent.replies.forEach(reply => {
                  commentList.insertAdjacentHTML('beforeend', renderComment(reply, true));
                });
              });
    
              if (!data.is_next) loadMoreBtn.style.display = 'none';
              page++;
            })
            .catch(err => console.error('Lỗi khi tải bình luận:', err));
        }
    
        // Lấy ID user trước, rồi mới load comment
        fetchWithRetry('/api/users/getId')
          .then(data => {
            currentUserId = data.id;
            loadComments();
    
            commentBtn?.addEventListener('click', () => {
              const text = commentText.value.trim();
              if (!text) return alert("Vui lòng nhập nội dung bình luận.");
    
              fetchWithRetry(apiUrl, {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: new URLSearchParams({ text, user_id: currentUserId }).toString()
              }).then(res => {
                if (res.status === 'success') {
                  commentList.insertAdjacentHTML('afterbegin', renderComment(res.data));
                  commentText.value = '';
                  iziToast.success({ title: 'Thành công', message: 'Bình luận đã được gửi.', position: 'topRight' });
                } else {
                  alert("Đăng bình luận thất bại!");
                }
              }).catch(() => {
                alert("Hệ thống đang tiếp nhận quá nhiều request. Bạn hãy thử đăng lại bình luận này!!!");
              });
            });
          })
          .catch(() => {
            // Nếu không lấy được user ID thì vẫn load comment nhưng không có nút trả lời
            loadComments();
          });
    
        loadMoreBtn?.addEventListener('click', loadComments);
    
        document.addEventListener('click', function (e) {
          if (e.target.classList.contains('reply-btn')) {
            const parent = e.target.closest('[data-comment-id]');
            const replyBox = parent.querySelector('.reply-box');
            replyBox.classList.toggle('hidden');
          }
    
          if (e.target.classList.contains('submit-reply')) {
            const parent = e.target.closest('[data-comment-id]');
            const textarea = parent.querySelector('.reply-text');
            const text = textarea.value.trim();
            const parentId = e.target.dataset.parent;
    
            if (!text) return alert("Vui lòng nhập nội dung.");
    
            fetchWithRetry(apiUrl, {
              method: 'POST',
              headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
              body: new URLSearchParams({
                text,
                user_id: currentUserId,
                parent_id: parentId
              }).toString()
            }).then(res => {
              if (res.status === 'success') {
                const replyHtml = renderComment(res.data, true);
                parent.insertAdjacentHTML('afterend', replyHtml);
                textarea.value = '';
                iziToast.success({ title: 'Thành công', message: 'Đã trả lời bình luận.', position: 'topRight' });
              } else {
                alert("Thất bại khi gửi trả lời.");
              }
            }).catch(() => alert("Lỗi khi gửi trả lời."));
          }
    
          if (e.target.classList.contains('delete-comment')) {
            openDeleteModal(e.target.dataset.id);
          }
        });
    
        let pendingDeleteId = null;
        const deleteModal = document.getElementById('delete-modal');
        const confirmDeleteBtn = document.getElementById('confirm-delete');
        const cancelDeleteBtn = document.getElementById('cancel-delete');
    
        function openDeleteModal(commentId) {
          pendingDeleteId = commentId;
          deleteModal.classList.remove('hidden');
        }
        function closeDeleteModal() {
          deleteModal.classList.add('hidden');
        }
    
        confirmDeleteBtn?.addEventListener('click', () => {
          if (!pendingDeleteId) return;
          fetchWithRetry(`/api/novel/deleteComment/${pendingDeleteId}`, { method: 'POST' })
            .then(res => {
              if (res.status === 'success') {
                const parentEl = document.querySelector(`[data-comment-id="${pendingDeleteId}"]`);
                if (parentEl) {
                  parentEl.remove();
                  document.querySelectorAll(`[data-parent-id="${pendingDeleteId}"]`).forEach(el => el.remove());
                }
                iziToast.success({ title: 'Đã xóa', message: 'Bình luận đã được xóa.', position: 'topRight' });
                pendingDeleteId = null;
                closeDeleteModal();
              } else {
                iziToast.error({ title: 'Lỗi', message: 'Không thể xóa bình luận.', position: 'topRight' });
              }
            })
            .catch(() => {
              iziToast.error({ title: 'Lỗi mạng', message: 'Không thể kết nối tới máy chủ.', position: 'topRight' });
            });
        });
    
        cancelDeleteBtn?.addEventListener('click', closeDeleteModal);
      }
    });
</script>
<div class="fixed inset-0 z-50 overflow-y-auto hidden" id="delete-modal">
    <div class="flex items-center justify-center min-h-screen px-4 text-center">
        <div class="fixed inset-0 transition-opacity" aria-hidden="true">
            <div class="absolute inset-0 bg-gray-900 opacity-75"></div>
        </div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>
        <div class="inline-block align-bottom bg-dark rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
            <div class="bg-black/50 px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                <div class="sm:flex sm:items-start">
                    <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-600 sm:mx-0 sm:h-10 sm:w-10">
                        <i class="fas fa-exclamation-triangle text-red-1000"></i>
                    </div>
                    <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                        <h3 class="text-lg leading-6 font-medium text-gray-200">Xóa bình luận</h3>
                        <div class="mt-2">
                            <p class="text-sm text-gray-400">Bạn có chắc chắn muốn xóa bình luận này không?</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-black/50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                <button type="button" id="confirm-delete" class="w-full inline-flex justify-center rounded-md px-4 py-2 bg-red-600 text-white hover:bg-red-700 sm:ml-3 sm:w-auto sm:text-sm">
                Xóa
                </button>
                <button type="button" id="cancel-delete" class="mt-3 w-full inline-flex justify-center rounded-md px-4 py-2 bg-black text-gray-300 hover:bg-dark-light sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                Hủy
                </button>
            </div>
        </div>
    </div>
</div>
<?php if ($userId): ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/izitoast/dist/css/iziToast.min.css" />
<!-- iziToast JS -->
<script src="https://cdn.jsdelivr.net/npm/izitoast/dist/js/iziToast.min.js"></script>
<?php endif; ?>