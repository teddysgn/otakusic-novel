<?php

namespace System\Libraries;

?>
<!DOCTYPE html>
<html lang="en">

<?php
Render::block('head', ['layout' => 'default', 'title' => $title]);
?>

<body class="inset-0 bg-[#1e1e1e] z-0 text-gray-200">
    <!-- Header -->
    <?php
    Render::block('header', ['layout' => 'default']);
    ?>

    <!-- Main Content -->
    <div class="mx-auto px-8 py-8">
        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Left Column - Profile Info -->
            <div class="w-full lg:w-1/3">
                <!-- Profile Card -->
                <div class="bg-white/15 rounded-lg shadow-xl p-6 mb-6">
                    <div class="flex flex-col items-center">
                        <div class="relative w-40 h-40 mb-4">
                            <img id="user-avatar"
                                src="/public/uploads/group/<?= htmlspecialchars($info['avatar']) ?>"
                                alt="<?= htmlspecialchars($info['name'] ?? 'Bang hội') ?>"
                                class="absolute top-1/2 left-1/2 w-36 h-36 -translate-x-1/2 -translate-y-1/2 rounded-full object-cover z-20" />
                                    
                            <!-- Nút đổi avatar -->
                            <button id="edit-group"
                                class="absolute bottom-0 right-0 bg-primary text-white w-10 h-10 flex items-center justify-center rounded-full shadow-lg hover:bg-blue-500 transition z-30">
                                <i class="fas fa-edit text-sm"></i>
                            </button>
                        </div>
                        <!-- User Info -->
                        <h1 class="text-2xl font-bold mb-1 text-primary"><?= htmlspecialchars($info['name']); ?></h1>
                        <p class="mb-2 text-white"><i class="fas fa-users mr-2"></i> <?= htmlspecialchars($count); ?>/<?= htmlspecialchars($info['size']); ?></p>
                        <p class="mb-2 text-white" id="total_contribute">Tổng điểm: <?= number_format(htmlspecialchars($info['point'])); ?></p>
                        <p class="mb-2 text-white"><?= htmlspecialchars($info['description']); ?></p>
                    </div>
                    <div class="grid grid-cols-2 my-6 justify-center gap-4">
                        <?php if($host['role'] == 'host'): ?>
                            <div class="rounded-lg shadow-xl">
                                <button id="request-btn" class="w-full bg-primary text-white py-3 rounded-lg font-semibold hover:bg-blue-500 transition flex items-center justify-center">
                                    Yêu cầu
                                </button>
                            </div>
                        <?php endif; ?>
                        <div class="rounded-lg shadow-xl" id="leave-btn">
                            <button class="w-full bg-red-600 text-white py-3 rounded-lg font-semibold hover:bg-red-400 transition flex items-center justify-center">
                                Rời bang
                            </button>
                        </div>
                        <div class="rounded-lg shadow-xl" id="rank-btn">
                            <button class="w-full bg-yellow-300 text-dark py-3 rounded-lg font-semibold hover:bg-yellow-200 transition flex items-center justify-center">
                                Xếp hạng
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column - Tabs and Content -->
            <div class="w-full lg:w-2/3">
                <table class="min-w-full divide-y divide-white overflow-y-auto">
                    <thead class="bg-blue-500-light">
                        <tr>
                            <th scope="col" class="px-3 py-2 text-left text-xs font-medium text-primary uppercase tracking-wider">
                                STT
                            </th>
                            <th scope="col" class="px-3 py-2 text-left text-xs font-medium text-primary uppercase tracking-wider">
                                <div class="flex items-center cursor-pointer">
                                    Thông tin
                                </div>
                            </th>
                            <th scope="col" class="px-3 py-2 text-left text-xs font-medium text-primary uppercase tracking-wider">
                                <div class="flex items-center cursor-pointer">
                                    Cống hiến
                                </div>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white/15 divide-y divide-white">
                        <!-- Manga Item 1 -->
                        <?php $i = 1 ?>
                        <?php foreach($membersList as $member): ?>
                            <tr class="bg-blue-500-light">
                                <td class="px-3 py-2 text-white">
                                    <?= $i; ?>
                                </td>
                                <td class="px-3 py-2 ">
                                    <div class="text-sm font-medium text-gray-200 flex gap-2 items-center">
                                        <?= htmlspecialchars($member['fullname']); ?>
                                        <?php if($member['role'] == 'host'): ?>
                                            <i class="fas fa-crown mr-1 text-yellow-300"></i>
                                        <?php endif; ?>
                                    </div>
                                    <?php if($member['user_id'] != $host['user_id']): ?>
                                        <div class="text-sm font-medium text-white">Hoạt động <?= compare_time(htmlspecialchars($member['last_online'])) ; ?></div>
                                    <?php endif;?>
                                </td>
                                <td class="px-3 py-2">
                                    <div class="text-sm font-medium text-gray-200"><?= number_format(htmlspecialchars($member['contribute'])); ?></div>
                                </td>
                                <?php if($host['role'] == 'host'): ?>
                                    <?php if($host['user_id'] != $member['user_id']): ?>
                                        <td class="px-3 py-2">
                                            <button class="kick-user-btn bg-primary hover:bg-blue-500 py-2 px-4 rounded-md text-sm" data-user-id="<?= $member['user_id']; ?>">Đá</button>
                                        </td>
                                    <?php else: ?>
                                        <td class="px-3 py-2">
                                            
                                        </td>
                                    <?php endif;?>
                                <?php endif;?>
                            </tr>
                            <?php $i++; ?>
                        <?php endforeach;?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <?php
    Render::block('footer', ['layout' => 'default']);
    ?>

    <!-- Toast thông báo -->
    <div id="success-toast" style="z-index: 1000;" class="fixed top-4 right-4 bg-green-900 text-green-100 px-3 py-2 rounded-md shadow-lg flex items-center space-x-2 transform translate-y-20 opacity-0 pointer-events-none transition-all duration-500">
        <i id="toast-icon" class="fas fa-check-circle text-green-300"></i>
        <span id="toast-message">Chapter saved successfully!</span>
        <button class="ml-4 hover:text-white focus:outline-none" id="close-toast">
            <i id="toast-close-icon" class="fas fa-times text-green-300"></i>
        </button>
    </div>

    <!--edit Group Modal -->
    <div id="edit-modal" enctype="multipart/form-data" class="avatar-form fixed inset-0 bg-black bg-opacity-70 z-50 flex items-center justify-center hidden">
        <div class="bg-dark rounded-lg max-w-lg w-full max-h-[90vh] overflow-y-auto p-6 shadow-xl">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-2xl font-bold text-white">Thông tin Bang hội</h3>
                <button class="close-modal text-gray-400 hover:text-gray-200">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form id="edit-form" enctype="multipart/form-data">
                <div class="mb-4">
                    <div>
                        <label class="block text-white text-sm font-medium mb-2 mt-4" for="name">
                            Tên bang hội <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="name" name="name" required class="w-full px-3 py-2 bg-dark text-white border border-dark-100 rounded-md focus:outline-none focus:ring-2 focus:ring-primary text-gray-200" placeholder="Nhập tên bang hội" value="<?= htmlspecialchars($info['name']); ?>">
                    </div>
                    <div>
                        <label class="block text-white text-sm font-medium mb-2 mt-4" for="description">
                            Giới thiệu <span class="text-red-500">*</span>
                        </label>
                        <textarea id="description" rows="5" name="description" class="w-full px-3 py-2 bg-dark text-white border border-dark-100 rounded-md focus:outline-none focus:ring-2 focus:ring-primary text-gray-200" placeholder="Nhập giới thiệu"><?= htmlspecialchars($info['description']); ?></textarea>
                    </div>
                    <?php
                        $framePath = '/public/uploads/group/';
                        $frameDir  = $_SERVER['DOCUMENT_ROOT'] . $framePath;
                        $frames    = glob($frameDir . '*.webp');
                    ?>
    
                    <div>
                        <label class="block text-white text-sm font-medium mb-2 mt-4">
                            Avartar <span class="text-red-500">*</span>
                        </label>
                        <div class="grid grid-cols-2 lg:grid-cols-3 gap-3 mt-4">
                            <?php foreach ($frames as $index => $frameFile): ?>
                                <?php
                                    $fileName = basename($frameFile);
                                    $frameNumber = $fileName;
                                    $isActive = htmlspecialchars($info['avatar']) == $fileName ? 'ring-4 ring-primary' : '';
                                ?>
                                <div class="relative cursor-pointer frame-option group border-2 border-transparent rounded-full transition <?= $isActive; ?>"
                                     data-frame="<?php echo $frameNumber ?>">
                                    <div class="w-full aspect-square rounded-full overflow-hidden">
                                        <img src="<?php echo $framePath . $fileName ?>"
                                             alt="Frame<?php echo $frameNumber ?>"
                                             class="w-full h-full object-cover">
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                
                <div class="flex justify-end space-x-3">
                    <button type="button" class="close-modal px-4 py-2 border border-dark-100 rounded-md text-white hover:bg-dark-200 transition">
                        Hủy
                    </button>
                    <input type="hidden" name="avatar" id="avatar" value="">
                    <input type="hidden" name="id" value="<?= htmlspecialchars($info['id']); ?>">
                    <button type="submit" class="px-4 py-2 bg-primary text-white rounded-md hover:bg-blue-500 transition">
                        Lưu thay đổi
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <!--Request Modal -->
    <div id="request-modal" enctype="multipart/form-data" class="avatar-form fixed inset-0 bg-black bg-opacity-70 z-50 flex items-center justify-center hidden">
        <div class="bg-dark rounded-lg max-w-[100%] md:max-w-[80%] w-full max-h-[90vh] overflow-y-auto p-6 shadow-xl">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-2xl font-bold text-white">Yêu cầu tham gia Bang hội</h3>
                <button class="close-modal text-gray-400 hover:text-gray-200">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="w-full">
                <table class="min-w-full divide-y divide-gray-700 overflow-y-auto">
                    <thead class="bg-blue-500-light">
                        <tr>
                            <th scope="col" class="px-3 py-2 text-left text-xs font-medium text-primary uppercase tracking-wider">
                                STT
                            </th>
                            <th scope="col" class="px-3 py-2 text-left text-xs font-medium text-primary uppercase tracking-wider">
                                <div class="flex items-center cursor-pointer">
                                    Thông tin
                                </div>
                            </th>
                            <th scope="col" class="px-3 py-2 text-left text-xs font-medium text-primary uppercase tracking-wider">
                                <div class="flex items-center cursor-pointer">
                                    Hành động
                                </div>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-dark divide-y divide-gray-700">
                        <!-- Manga Item 1 -->
                        <?php if(!empty($requests)): ?>
                            <?php $i = 1 ?>
                            <?php foreach($requests as $request): ?>
                                <tr class="bg-blue-500-light">
                                    <td class="px-3 py-2 ">
                                        <?= $i; ?>
                                    </td>
                                    <td class="px-3 py-2 ">
                                        <div class="text-sm font-medium text-gray-200 flex gap-2 items-center">
                                            <?= htmlspecialchars($request['fullname']); ?>
                                        </div>
                                        <div class="text-sm font-medium text-gray-200">Level <?= htmlspecialchars($request['level'] ?? 0) ; ?> - VIP <?= htmlspecialchars($request['vip'] ?? 0) ; ?></div>
                                        <div class="text-sm font-medium text-gray-400">Gửi lúc: <?= compare_time($request['created_at']) ; ?></div>
                                    </td>
                                    <td class="px-3 py-2 flex gap-4">
                                        <button 
                                            type="button" 
                                            data-type="approved" 
                                            data-user-id="<?= htmlspecialchars($request['user_id']) ; ?>" 
                                            data-id="<?= htmlspecialchars($request['id']) ; ?>" 
                                            data-group-id="<?= htmlspecialchars($info['id']); ?>" 
                                            class="action-request px-2 py-1 rounded-full rounded-md text-white bg-green-500 hover:bg-green-200 hover:text-dark transition">
                                            <i class="fa-solid fa-check"></i>
                                        </button>
                                        <button 
                                            type="button" 
                                            data-type="cancel" 
                                            data-user-id="<?= htmlspecialchars($request['user_id']) ; ?>" 
                                            data-id="<?= htmlspecialchars($request['id']) ; ?>" 
                                            data-group-id="<?= htmlspecialchars($info['id']); ?>"  
                                            class="action-request px-2 py-1 rounded-full rounded-md text-white bg-red-500 hover:bg-red-200 hover:text-dark transition">
                                            <i class="fa-solid fa-xmark"></i>
                                        </button>
                                    </td>
                                </tr>
                                <?php $i++; ?>
                            <?php endforeach;?>
                        <?php else: ?>
                            <tr>
                                <td colspan="3">
                                    <div class="flex items-center space-x-2 border-l-4 border-blue-500 bg-blue-50 p-4 rounded-md">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <p class="text-blue-700 font-medium">Hiện tại chưa có yêu cầu!!!</p>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
                <div class="flex justify-end space-x-3 mt-4">
                    <button type="button" class="close-modal px-4 py-2 border border-dark-100 rounded-md text-white hover:bg-dark-200 transition">
                        Đóng
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <!--Rank Modal -->
    <div id="rank-modal" enctype="multipart/form-data" class="avatar-form fixed inset-0 bg-black bg-opacity-70 z-50 flex items-center justify-center hidden">
        <div class="bg-dark rounded-lg max-w-[100%] md:max-w-[80%] w-full max-h-[90vh] overflow-y-auto p-6 shadow-xl">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-2xl font-bold text-white">Xếp hạng Bang hội</h3>
                <button class="close-modal text-gray-400 hover:text-gray-200">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="w-full">
                <table class="min-w-full divide-y divide-gray-700 overflow-y-auto">
                    <thead class="bg-blue-500-light">
                        <tr>
                            <th scope="col" class="px-3 py-2 text-left text-xs font-medium text-primary uppercase tracking-wider">
                                Hạng
                            </th>
                            <th scope="col" class="px-3 py-2 text-left text-xs font-medium text-primary uppercase tracking-wider">
                                <div class="flex items-center cursor-pointer">
                                    Thông tin
                                </div>
                            </th>
                            <th scope="col" class="px-3 py-2 text-left text-xs font-medium text-primary uppercase tracking-wider">
                                <div class="flex items-center cursor-pointer">
                                    Điểm
                                </div>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-dark divide-y divide-gray-700">
                        <!-- Manga Item 1 -->
                        <?php if(!empty($ranks)): ?>
                            <?php $i = 1 ?>
                            <?php foreach($ranks['data'] as $rank): ?>
                                <tr class="bg-blue-500-light">
                                    <td class="px-3 py-2">
                                        #<?= $i; ?>
                                    </td>
                                    <td class="info-group px-3 py-2 flex items-center gap-4 group hover:bg-dark-100 transition cursor-pointer">
                                        <img
                                            src="/public/uploads/group/<?= htmlspecialchars($rank['avatar']) ?>"
                                            alt="<?= htmlspecialchars($rank['name']) ?>"
                                            class="w-16 h-16 rounded-full object-cover z-20" />
                                        <div class="text-sm font-medium text-gray-200 group-hover:text-primary transition-colors duration-200">
                                            <p class="mb-2 group-hover:text-primary"><?= htmlspecialchars($rank['name']); ?></p>
                                            <span class="group-hover:text-primary">
                                                <i class="fas fa-users mr-2"></i> <?= htmlspecialchars($rank['count']); ?> /100
                                            </span>
                                        </div>
                                    </td>
                                    <td class="px-3 py-2">
                                        <?= number_format(htmlspecialchars($rank['point'])); ?>
                                    </td>
                                </tr>
                                <?php $count++; ?>
                                <?php $i++; ?>
                            <?php endforeach;?>
                        <?php else: ?>
                            <tr>
                                <td colspan="3">
                                    <div class="flex items-center space-x-2 border-l-4 border-blue-500 bg-blue-50 p-4 rounded-md">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <p class="text-blue-700 font-medium">Hiện tại Bang hội!!!</p>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
                <div class="flex justify-end space-x-3 mt-4">
                    <button type="button" class="close-modal px-4 py-2 border border-dark-100 rounded-md text-white hover:bg-dark-200 transition">
                        Đóng
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Delete Confirmation Modal -->
    <div class="fixed inset-0 z-50 overflow-y-auto hidden" id="delete-modal">
        <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 transition-opacity" aria-hidden="true">
                <div class="absolute inset-0 bg-gray-900 opacity-75"></div>
            </div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div class="inline-block align-bottom bg-dark rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                <div class="bg-dark px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                            <i class="fas fa-exclamation-triangle text-red-600"></i>
                        </div>
                        <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                            <h3 class="text-lg leading-6 font-medium text-gray-200" id="modal-title">
                                Đá thành viên
                            </h3>
                            <div class="mt-2">
                                <p class="text-sm text-gray-400 mb-4">
                                    Bạn có chắc chắn muốn đã thành viên này không?
                                </p>
                                <p class="text-sm text-gray-400">
                                    Sau khi đã, mọi điểm cống hiện của thành viên này sẽ trừ vào điểm Bang hội của bạn.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-blue-500-light px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button type="button" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:ml-3 sm:w-auto sm:text-sm" id="submit-delete-modal">
                    Đá
                    </button>
                    <button type="button" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-700 shadow-sm px-4 py-2 bg-dark border text-base font-medium text-gray-300 hover:bg-blue-500-light focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm" id="close-delete-modal">
                    Hủy
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <div class="fixed inset-0 z-50 overflow-y-auto hidden" id="leave-modal">
        <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 transition-opacity" aria-hidden="true">
                <div class="absolute inset-0 bg-gray-900 opacity-75"></div>
            </div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div class="inline-block align-bottom bg-dark rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                <div class="bg-dark px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                            <i class="fas fa-exclamation-triangle text-red-600"></i>
                        </div>
                        <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                            <h3 class="text-lg leading-6 font-medium text-gray-200" id="modal-title">
                                Rời Bang hội
                            </h3>
                            <div class="mt-2">
                                <p class="text-sm text-gray-400 mb-4">
                                    Bạn có chắc chắn muốn rời Bang hội không?
                                </p>
                                <?php if($host['role'] == 'host'): ?>
                                    <p class="text-sm text-gray-400">
                                        Sau khi rời, Chủ bang sẽ được được chuyển sang cho người có cống hiến cao nhất.
                                    </p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-blue-500-light px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button type="button" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:ml-3 sm:w-auto sm:text-sm" id="submit-leave-modal">
                    Rời
                    </button>
                    <button type="button" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-700 shadow-sm px-4 py-2 bg-dark border text-base font-medium text-gray-300 hover:bg-blue-500-light focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm" id="close-leave-modal">
                    Hủy
                    </button>
                </div>
            </div>
        </div>
    </div>
    <script>
        //thông báo toast
        function showToast(message, type = 'success') {
            const existingToasts = document.querySelectorAll('.toast-notification');
            const toastCount = existingToasts.length;
        
            const topOffset = 16 + (toastCount * 56);
        
            const toast = document.createElement('div');
            toast.className = `toast-notification fixed right-4 bg-green-900 text-green-100 px-6 py-3 rounded-md shadow-lg flex items-center space-x-2 opacity-0 transition-opacity duration-500`;
            toast.style.top = `${topOffset}px`;
            toast.style.zIndex = 1000;
        
            const icon = document.createElement('i');
            icon.classList.add('fas');
        
            const closeIcon = document.createElement('i');
            closeIcon.classList.add('fas', 'fa-times');
        
            // Xử lý theo type
            if (type === 'error') {
                toast.classList.remove('bg-green-900', 'text-green-100');
                toast.classList.add('bg-red-900', 'text-red-100');
                icon.classList.add('fa-times-circle', 'text-red-300');
                closeIcon.classList.add('text-red-300');
            } else if (type === 'info') {
                toast.classList.remove('bg-green-900', 'text-green-100');
                toast.classList.add('bg-blue-500', 'text-blue-100');
                icon.classList.add('fa-info-circle', 'text-blue-300');
                closeIcon.classList.add('text-blue-300');
            } else {
                icon.classList.add('fa-check-circle', 'text-green-300');
                closeIcon.classList.add('text-green-300');
            }
        
            const messageSpan = document.createElement('span');
            messageSpan.innerHTML = message;
        
            const closeBtn = document.createElement('button');
            closeBtn.className = 'ml-4 hover:text-white focus:outline-none';
            closeBtn.appendChild(closeIcon);
            closeBtn.addEventListener('click', () => removeToast(toast));
        
            toast.appendChild(icon);
            toast.appendChild(messageSpan);
            toast.appendChild(closeBtn);
        
            document.body.appendChild(toast);
        
            setTimeout(() => {
                toast.classList.remove('opacity-0');
                toast.classList.add('opacity-100');
            }, 10);
        
            setTimeout(() => removeToast(toast), 5000);
        }
    
        function removeToast(toast) {
            toast.classList.remove('opacity-100');
            toast.classList.add('opacity-0');
            setTimeout(() => toast.remove(), 500);
        }


        // Mở modal yêu cầu nâng cấp VIP và dịch truyện
        const editBtn = document.getElementById('edit-group');
        const editModal = document.getElementById('edit-modal');
        const requestBtn = document.getElementById('request-btn');
        const requestModal = document.getElementById('request-modal');
        const closeModalButtons = document.querySelectorAll('.close-modal');
        // Open VIP request modal
        editBtn.addEventListener('click', () => {
            editModal.classList.remove('hidden');
        });
        
        // Open VIP request modal
        requestBtn.addEventListener('click', () => {
            requestModal.classList.remove('hidden');
        });

        // Close modals when clicking the close button
        closeModalButtons.forEach(button => {
            button.addEventListener('click', () => {
                editModal.classList.add('hidden');
                requestModal.classList.add('hidden');
            });
        });

        // Close modals when clicking outside
        editModal.addEventListener('click', (e) => {
            if (e.target === editModal) {
                editModal.classList.add('hidden');
            }
        });
        
        requestModal.addEventListener('click', (e) => {
            if (e.target === requestModal) {
                requestModal.classList.add('hidden');
            }
        });
        // Form submission handling
        const editForm = document.getElementById('edit-form');
        // Form submission handling
        editForm.addEventListener('submit', (e) => {
            e.preventDefault();

            const formData = new FormData(editForm);

            fetch('<?= base_url('/api/group/edit') ?>', {
                method: 'POST',
                body: formData, // Gửi toàn bộ input trong form
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    showToast(data.message, "success");
                    editModal.classList.add('hidden');
                    
                    setTimeout(() => {
                        window.location.href = "<?= base_url('/group/info') ?>";
                    }, 1500);
                } else {
                    showToast(data.message, "error");
                }
            })
            .catch(err => {
                showToast("Kết nối server thất bại!", "error");
            });
        });
    </script>
    
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('.action-request').forEach(button => {
                button.addEventListener('click', () => {
                    const id = button.dataset.id;
                    const userId = button.dataset.userId;
                    const actionType = button.dataset.type;
                    const groupId = button.dataset.groupId;
        
                    fetch('/api/group/action', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                        },
                        body: new URLSearchParams({
                            id: id,
                            user_id: userId,
                            action: actionType,
                            group_id: groupId
                        })
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.status === 'success') {
                            showToast(data.message, 'success');
                            const tr = button.closest('tr');
                            if (tr) tr.remove();
                        } else {
                            showToast(data.message || 'Lỗi xử lý yêu cầu', 'error');
                        }
                    })
                    .catch(() => {
                        showToast('Có lỗi xảy ra khi gửi yêu cầu.', 'error');
                    });
                });
            });
        });

        </script>

    <script>
        $(function(){
            let selectedId = null;
            let type = null;
        
            // 1) Click nút Xóa → show modal, lưu ID
            $('.delete-btn').on('click', function(){
                selectedId = $(this).data('id');
                type = $(this).data('type');
                $('#delete-modal').removeClass('hidden');
            });
        
            // 2) Đóng modal
            $('#close-delete-modal').on('click', function(){
                $('#delete-modal').addClass('hidden');
                selectedId = null;
            });
        });
    </script>
        
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const frameOptions = document.querySelectorAll('.frame-option');
            const avatarInput = document.getElementById('avatar');
    
            frameOptions.forEach(function (option) {
                option.addEventListener('click', function () {
                    // Xóa hiệu ứng chọn khỏi tất cả ảnh
                    frameOptions.forEach(el => el.classList.remove('ring-4', 'ring-primary'));
    
                    // Thêm hiệu ứng vào ảnh đang chọn
                    option.classList.add('ring-4', 'ring-primary');
    
                    // Cập nhật input ẩn
                    const selectedFrame = option.getAttribute('data-frame');
                    avatarInput.value = selectedFrame;
                });
            });
        });
    </script>
    
    <!--Đá thành viên-->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const deleteModal = document.getElementById('delete-modal');
            const closeBtn = document.getElementById('close-delete-modal');
            const confirmBtn = document.getElementById('submit-delete-modal');
            let currentUserId = null;
            let currentButton = null;
        
            // Gán sự kiện click cho nút "Đá"
            document.querySelectorAll('.kick-user-btn').forEach(button => {
                button.addEventListener('click', () => {
                    currentUserId = button.dataset.userId;
                    currentButton = button;
                    deleteModal.classList.remove('hidden');
                });
            });
        
            // Đóng modal
            closeBtn.addEventListener('click', () => {
                deleteModal.classList.add('hidden');
                currentUserId = null;
                currentButton = null;
            });
        
            // Xác nhận xóa
            confirmBtn.addEventListener('click', () => {
                if (!currentUserId) return;
        
                fetch('/api/group/delete', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: new URLSearchParams({ user_id: currentUserId })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.status === 'success') {
                        // Xoá dòng <tr> chứa nút vừa click
                        const tr = currentButton.closest('tr');
                        if (tr) tr.remove();
                        
                        if (data.contribute !== undefined) {
                            document.getElementById('total_contribute').textContent = Number(data.contribute).toLocaleString('en-US');
                        }
        
                        showToast(data.message || 'Xóa thành công', 'success');
                        deleteModal.classList.add('hidden');
                    } else {
                        showToast(data.message || 'Thao tác thất bại', 'error');
                    }
                })
                .catch(err => {
                    console.error('Lỗi fetch:', err);
                    showToast("Có lỗi xảy ra!!!", "error");
                })
                .finally(() => {
                    deleteModal.classList.add('hidden');
                    currentUserId = null;
                    currentButton = null;
                });
            });
        });

    </script>
    
    <!--Rời bang-->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const leaveModal = document.getElementById('leave-modal');
            const closeLeaveBtn = document.getElementById('close-leave-modal');
            const leaveBtn = document.getElementById('leave-btn');
            const confirmLeaveBtn = document.getElementById('submit-leave-modal');
        
            // Gán sự kiện click cho nút "Đá"
            leaveBtn.addEventListener('click', () => {
                leaveModal.classList.remove('hidden');
            });
        
            // Đóng modal
            closeLeaveBtn.addEventListener('click', () => {
                leaveModal.classList.add('hidden');
            });
        
            // Xác nhận xóa
            confirmLeaveBtn.addEventListener('click', () => {
                fetch('/api/group/leave', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                })
                .then(res => res.json())
                .then(data => {
                    if (data.status === 'success') {
                        showToast(data.message || 'Rời Bang hội thành công', 'success');
                       window.location.href = "<?= base_url('group') ?>";
                    } else {
                        showToast(data.message || 'Thao tác thất bại', 'error');
                    }
                })
                .catch(err => {
                    console.error('Lỗi fetch:', err);
                    showToast("Có lỗi xảy ra!!!", "error");
                })
            });
        });
        
        document.addEventListener('DOMContentLoaded', () => {
            const rankModal = document.getElementById('rank-modal');
            const closeRankBtn = document.getElementById('close-rank-modal');
            const rankBtn = document.getElementById('rank-btn');
            const closeRankModal = document.querySelectorAll('.close-modal');
        
            // Gán sự kiện click cho nút "Đá"
            rankBtn.addEventListener('click', () => {
                rankModal.classList.remove('hidden');
            });
        
             // Close modals when clicking the close button
            closeRankModal.forEach(button => {
                button.addEventListener('click', () => {
                    rankModal.classList.add('hidden');
                });
            });
            
            rankModal.addEventListener('click', (e) => {
                if (e.target === rankModal) {
                    rankModal.classList.add('hidden');
                }
            });
        });

    </script>
</body>

</html>