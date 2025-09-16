<?php

namespace System\Libraries;

function timeAgo($datetime) {
    $timestamp = strtotime($datetime);
    $diff = time() - $timestamp;

    if ($diff < 60) return $diff . ' giây trước';
    if ($diff < 3600) return floor($diff / 60) . ' phút trước';
    if ($diff < 86400) return floor($diff / 3600) . ' giờ trước';
    if ($diff < 604800) return floor($diff / 86400) . ' ngày trước';

    return date('d/m/Y', $timestamp);
}

?>
<!DOCTYPE html>
<html lang="en">

<?php
    Render::block('head', [
        'layout' => 'default', 
        'title' => $title,
        'schema' => [
            'description'   => 'Web truyện tranh top 1 Việt Nam: tải siêu nhanh – không quảng cáo – không tính phí! Otakusic: nơi Otaku đọc, sáng tạo & kiếm tiền từ đam mê!',
            'image'         => '/public/uploads/logo/logo.png',
            'url'           => '',
            'type'          => 'website'
        ]
    ]);
?>

<body class="inset-0 bg-[#1e1e1e] z-0">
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
                <div class="bg-dark rounded-lg shadow-xl p-6 mb-6">
                    <div class="flex flex-col items-center">
                        <!-- Avatar with Frame -->
                        <div class="relative w-52 h-52 mb-4">
                            <?php
                                $frameFile = '/public/uploads/frame/' . $user['frame'];
                                $framePath = $_SERVER['DOCUMENT_ROOT'] . $frameFile;
                                
                                if (!file_exists($framePath) || empty($user['frame'])) {
                                    $frameFile = '/public/uploads/frame/default.png';
                                }
                            ?>
                            <?php
                                $shape = null;
                                $targetPicture = $user['frame'];
                                
                                foreach ($userFrames as $item) {
                                    if (isset($item['picture']) && $item['picture'] === $targetPicture) {
                                        $shape = $item['shape'];
                                        break;
                                    }
                                }
                            ?>
                            <img src="<?= htmlspecialchars($frameFile) ?>"
                                        alt="Khung avatar"
                                        class="absolute inset-0 w-full h-full object-contain pointer-events-none z-30" />
                            
                            <!-- Ảnh avatar căn giữa -->
                            <?php
                                $avatar = !empty($user['avatar']) ? htmlspecialchars($user['avatar']) : 'default.jpg';
                            ?>
                            
                            <?php if (!file_exists($framePath) || empty($user['frame'])): ?>
                                <img id="user-avatar"
                                        src="/public/uploads/user/<?= $avatar ?>"
                                        alt="<?= htmlspecialchars($user['fullname'] ?? 'user') ?>"
                                        class="absolute top-1/2 left-1/2 w-36 h-36 rounded-full -translate-x-1/2 -translate-y-1/2 object-cover z-20" />
                            <?php else: ?>
                                <?php if($shape == 'square'): ?>
                                    <img id="user-avatar"
                                        src="/public/uploads/user/<?= $avatar ?>"
                                        alt="<?= htmlspecialchars($user['fullname'] ?? 'user') ?>"
                                        class="absolute top-1/2 left-1/2 w-36 h-36 -translate-x-1/2 -translate-y-1/2 object-cover z-20 shadow-[0_0_0_2px_rgba(0,0,0,1)]" />
                                <?php endif; ?>
                                    
                                <?php if($shape == 'circle'): ?>
                                    <img id="user-avatar"
                                        src="/public/uploads/user/<?= $avatar ?>"
                                        alt="<?= htmlspecialchars($user['fullname'] ?? 'user') ?>"
                                        class="absolute top-1/2 left-1/2 w-36 h-36 rounded-full -translate-x-1/2 -translate-y-1/2 object-cover z-20" />
                                <?php endif; ?>
                            <?php endif; ?>
                            
                            <!-- Nút đổi avatar -->
                            <button id="change-avatar-btn"
                                class="absolute bottom-0 right-0 bg-primary text-white w-10 h-10 flex items-center justify-center rounded-full shadow-lg hover:bg-blue-500 transition z-30">
                                <i class="fas fa-camera text-sm"></i>
                            </button>
                        </div>

                        <!-- User Info -->
                        <?php if(!empty($note['data'])): ?>
                            <div class="bg-white rounded-2xl px-4 py-2 mb-2 relative w-full border border-black note-container">
                                <input type="text" maxlength="50"
                                  class="bg-transparent outline-none w-full text-center placeholder-black text-dark"
                                  disabled="" value="<?= $note['data'][0]['note']; ?>">
                                <!-- small triangle -->
                                <div class="absolute left-1/2 -bottom-2 transform -translate-x-1/2 w-0 h-0 border-l-8 border-r-8 border-t-8 border-l-transparent border-r-transparent border-t-black"></div>
                                <div class="delete-note absolute -right-5 -top-2 transform -translate-x-1/2 w-6 h-6 p-2 bg-red-500 flex items-center justify-center rounded-full shadow-lg cursor-pointer" data-id="<?= $note['data'][0]['id']; ?>">
                                    <i class="fa-solid fa-xmark text-sm"></i>
                                </div>
                            </div>
                        <?php endif;?>
                        <div class="bg-white rounded-2xl px-4 py-2 mb-2 relative w-full border border-black hidden note-container" id="note-container">
                            <input id="note-content" type="text" maxlength="50"
                              class="bg-transparent outline-none w-full text-center placeholder-black text-dark"
                              disabled="" data-id="">
                            <!-- small triangle -->
                            <div class="absolute left-1/2 -bottom-2 transform -translate-x-1/2 w-0 h-0 border-l-8 border-r-8 border-t-8 border-l-transparent border-r-transparent border-t-black"></div>
                            <div class="delete-note absolute -right-5 -top-2 transform -translate-x-1/2 w-6 h-6 p-2 bg-red-500 flex items-center justify-center rounded-full shadow-lg cursor-pointer">
                                <i class="fa-solid fa-xmark text-sm"></i>
                            </div>
                        </div>
                        <h1 class="text-2xl font-bold mb-1 text-white flex gap-2">
                            <?php echo htmlspecialchars($user['fullname']); ?>
                            <button id="openSharePopup" class="bg-primary text-white rounded-full w-10 h-10 hover:bg-blue-500 transition flex items-center justify-center" title="Đăng bài">
                                <i class="fa-solid fa-plus text-sm"></i>
                            </button>
                        </h1>
                        
                        <div class="flex items-center mb-2">
                            <span class="bg-gradient-to-r from-yellow-400 to-yellow-600 text-white text-xs px-2 py-1 rounded-full font-semibold flex items-center">
                                <i class="fas fa-crown mr-1"></i> VIP <?php echo htmlspecialchars($user['vip']); ?>
                            </span>
                        </div>
                        <p class="text-white mb-1">Ngày tạo: <?php echo htmlspecialchars(date('d.m.Y', strtotime($user['created_at']))); ?></p>
                        <p class="text-white mb-4 cursor-pointer" id="userKey" data-key="<?php echo htmlspecialchars($user['user_key']); ?>">Mã giới thiệu: <?php echo htmlspecialchars($user['user_key']); ?><i class="fa-solid fa-copy ml-2"></i></p>
                        <div class="w-full max-w-sm mx-auto mb-5">
                          <div class="text-sm text-white font-semibold">
                            Level <?= $level['level'] ?? 0; ?> - XP: <?= number_format((int)$user['experience']); ?> / <?= isset($nextLevel['experience_required']) ? number_format($nextLevel['experience_required']) : number_format($user['experience']) ; ?>
                          </div>
                          <div class="flex justify-between">
                              <small class="text-md text-primary mb-2 font-semibold" ><?= $level['name'] ?? end($levels['data'])['name']; ?></small>
                              <span id="level-btn" class="cursor-pointer"><i class="fa-solid fa-circle-info text-primary"></i></span>
                          </div>
                          
                          <?php
                                if(isset($nextLevel['experience_required'])){
                                    $progress = round($user['experience'] / $nextLevel['experience_required'] * 100, 2);
                                }
                                else {
                                    $progress = 100;
                                }
                          ?>
                          <div class="w-full bg-gray-300 rounded-full h-4 overflow-hidden shadow-inner">
                            <div class="bg-primary h-full text-center text-dark text-xs leading-4 rounded-full transition-all duration-300" style="width: <?= $progress; ?>%">
                              <?= $progress; ?>%
                            </div>
                          </div>
                        </div>

                        <!-- User Stats -->
                        <div class="grid grid-cols-2 gap-4 w-full text-center">
                            <div class="bg-dark-200 p-3 rounded-lg">
                                <p class="text-white text-sm">Đã đọc</p>
                                <p class="font-bold text-lg text-white"><?= count($history_ids); ?></p>
                            </div>
                            <div class="bg-dark-200 p-3 rounded-lg">
                                <p class="text-white text-sm">Đã lưu</p>
                                <p class="font-bold text-lg text-white" id="label-saved"><?= count($saved_ids); ?></p>
                            </div>
                            <div class="bg-dark-200 p-3 rounded-lg">
                                <p class="text-white text-sm  flex justify-center gap-2">
                                    <span>Xu vàng</span>
                                    <svg width="64" height="64" class="w-5 h-5" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                                      <circle cx="32" cy="32" r="30" fill="#FFD700" stroke="#CFA300" stroke-width="4"/>
                                      <text x="32" y="38" font-size="24" text-anchor="middle" fill="#CFA300" font-weight="bold">$</text>
                                    </svg>
                                </p>
                                <p class="font-bold text-lg text-white" id="label-gold"><?= number_format($user['gold']); ?></p>
                            </div>
                            <div class="bg-dark-200 p-3 rounded-lg">
                                <p class="text-white text-sm  flex justify-center gap-2">
                                    <span>Xu bạc</span>
                                    <svg width="64" height="64" class="w-5 h-5" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                                      <circle cx="32" cy="32" r="30" fill="#C0C0C0" stroke="#A9A9A9" stroke-width="4"/>
                                      <text x="32" y="38" font-size="24" text-anchor="middle" fill="#6E6E6E" font-weight="bold">S</text>
                                    </svg>

                                </p>
                                <p class="font-bold text-lg text-white" id="label-silver"><?= number_format($user['silver'], 1, '.'); ?></p>
                            </div>
                            <?php if($user['role'] == 'translator'): ?>
                                <div class="bg-dark-200 p-3 rounded-lg">
                                    <p class="text-white text-sm">Chiết khấu</p>
                                    <p class="font-bold text-lg text-white" id="label-saved"><?= number_format($user['cash']); ?></p>
                                </div>
                                <div class="bg-dark-200 p-3 rounded-lg">
                                    <p class="text-white text-sm">Đã dịch</p>
                                    <p class="font-bold text-lg text-white" id="label-saved"><?= number_format(count($novels['data'])); ?></p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                        <?php if($user['role'] != 'user'): ?>
                            <div class="rounded-lg shadow-xl">
                                <button class="w-full bg-white/70 text-dark py-3 rounded-lg font-semibold hover:bg-gray-100 transition flex items-center justify-center">
                                    <a href="<?php echo admin_url('novel') ?>">Truy cập Admin</a>
                                </button>
                            </div>
                        <?php endif; ?>
                        <div class="rounded-lg shadow-xl">
                                <button id="exchange-btn" class="w-full bg-gray-400 text-dark py-3 rounded-lg font-semibold hover:bg-gray-100 transition flex items-center justify-center">
                                    Đổi xu
                                </button>
                            </div>
                            <div class="rounded-lg shadow-xl">
                                <button id="receive-btn" class="w-full bg-yellow-400 text-dark py-3 rounded-lg font-semibold hover:bg-yellow-200 transition flex items-center justify-center">
                                    Nhận tiền
                                </button>
                            </div>
                        <div class="rounded-lg shadow-xl">
                            <button id="auction-btn" class="w-full bg-[#93c5fd] text-white py-3 rounded-lg font-semibold hover:bg-blue-400 hover:text-dark transition flex items-center justify-center">
                                Đấu giá
                            </button>
                        </div>
                        <div class="rounded-lg shadow-xl">
                            <button class="w-full bg-[#a864a8] text-white py-3 rounded-lg font-semibold hover:bg-purple-400 hover:text-dark transition flex items-center justify-center">
                                <a href="<?php echo base_url('auction') ?>">Danh sách đấu giá</a>
                            </button>
                        </div>
                        <div class="rounded-lg shadow-xl">
                            <button class="w-full bg-pink-300 text-white py-3 rounded-lg font-semibold hover:bg-blue-500 transition flex items-center justify-center">
                                <a href="<?php echo base_url('group') ?>">Bang hội</a>
                            </button>
                        </div>
                        <div class="rounded-lg shadow-xl">
                            <button class="w-full bg-[#f7941d] text-white py-3 rounded-lg font-semibold hover:bg-orange-500 transition flex items-center justify-center">
                                <a href="<?php echo base_url('logout') ?>">Đăng xuất</a>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- User Actions -->
                <div class="rounded-lg shadow-xl p-6 mb-6 bg-dark">
                    <h2 class="text-xl font-bold mb-4 flex items-center text-primary">
                        <i class="fas fa-bolt text-primary mr-2"></i> Yêu cầu
                    </h2>
                    <div class="grid grid-cols-1 gap-3">
                        <button id="request-vip-btn" class="w-full bg-yellow-400 text-dark py-3 rounded-lg font-semibold hover:bg-yellow-200 transition flex items-center justify-center">
                            <i class="fas fa-crown mr-2 text-white"></i> Nâng cấp VIP
                        </button>
                        <button id="request-translation-btn" class="w-full bg-gray-400 text-dark py-3 border border-white rounded-lg font-semibold hover:bg-gray-100 transition flex items-center justify-center">
                            <i class="fas fa-language mr-2"></i> Dịch truyện
                        </button>
                        <?php if($user['role'] == 'user' && $translators['data'] == null): ?>
                            <button id="translator-btn" class="w-full bg-primary text-white py-3 rounded-lg font-semibold hover:bg-blue-500 transition flex items-center justify-center">
                                <i class="fa-solid fa-link mr-2"></i> Trở thành dịch giả
                            </button>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Avatar Frames -->
                <div class="rounded-lg shadow-xl p-6 mb-6 bg-dark">
                    <h2 class="text-xl font-bold mb-4 flex items-center text-primary">
                        <i class="fas fa-image text-primary mr-2"></i> Khung Avatar
                    </h2>
                    

                    <div class="grid grid-cols-2 lg:grid-cols-3 gap-3">
                        <?php foreach ($userFrames as $frame): ?>
                            <?php
                                $isUnlocked = $frame['is_owned'] == 1;
                                $isActive = $user['frame'] === $frame['picture'];
                                $frameName = $frame['name'] ?? 'Không tên';
                                $imagePath = '/public/uploads/frame/' . $frame['picture']; // hoặc $frame['image_url']
                                
                                switch ($frame['type']) {
                                    case 'free':
                                        $label = 'Free';
                                        $badgeClass = 'bg-green-600';
                                        break;
                                
                                    case 'vip':
                                        $label = 'VIP ' . (int)$frame['required_vip'];
                                        $badgeClass = 'bg-primary';
                                        break;
                                        
                                    case 'level':
                                        $label = 'Level ' . (int)$frame['required_level'];
                                        $badgeClass = 'bg-red-600';
                                        break;
                                
                                    case 'purchased':
                                        $label = 'Mua';
                                        $badgeClass = 'bg-purple-600';
                                        break;
                                
                                    case 'event':
                                        $label = 'Sự kiện';
                                        $badgeClass = 'bg-blue-600';
                                        break;
                                
                                    default:
                                        $label = 'Mặc định';
                                        $badgeClass = 'bg-gray-500';
                                        break;
                                }


                            ?>
                            
                            
                            <div class="relative cursor-pointer frame-option<?php echo $isActive ? ' active' : '' ?>"
                                data-frame="<?= htmlspecialchars($frame['frame_key'] ?? 'unknown') ?>"
                                data-owned="<?= $isUnlocked ? '1' : '0' ?>"
                                data-price="<?= $frame['price'] ?>"
                                data-required-level="<?= $frame['required_level'] ?? 0 ?>"
                                data-type="<?= $frame['type'] ?>">
                            
                                <!-- Badge hiển thị loại khung -->
                                <div class="absolute top-1 left-1 <?= $badgeClass; ?> text-white text-[10px] px-2 py-1 rounded-full z-10 whitespace-nowrap">
                                    <?= $label ?>
                                </div>
                            
                                <div class="w-full aspect-square overflow-hidden">
                                    <img src="<?= $imagePath ?>" alt="<?= $frameName ?>" class="w-full h-full object-cover">
                                </div>
                                <p class="text-sm text-primary text-center mt-2 mb-2"><?= $frameName ?></p>
                            
                                <?php if (!$isUnlocked): ?>
                                    <div class="absolute top-1 right-1 bg-gray-500 rounded-full w-5 h-5 border-2 border-dark-300 flex items-center justify-center z-10">
                                        <i class="fas fa-lock text-white text-[10px]"></i>
                                    </div>
                                <?php endif; ?>
                            
                                <div class="absolute top-1 right-1 bg-green-500 rounded-full w-4 h-4 border-2 border-dark-300 z-10 frame-active-dot <?php echo $isActive ? '' : 'hidden'; ?>"></div>
                            </div>

                        <?php endforeach; ?>
                    </div>

                </div>
              
                <!--Request History -->
                <div class="bg-dark rounded-lg shadow-xl p-6 mb-6">
                        <h2 class="text-xl font-bold mb-4 flex items-center text-primary">
                                <i class="fas fa-history text-primary mr-2"></i> Lịch sử yêu cầu
                        </h2>
                        <button onclick="toggleContent()" id="toggleBtn" class="px-4 py-2 bg-primary hover:bg-blue-500 text-white rounded">
                            Ẩn bớt
                        </button>
                        <!-- Reading History Items -->
                        <div id="content" class="overflow-hidden transition-all duration-500 mt-4">
                            <h3 class="text-md mt-4 flex items-center text-yellow-500 font-bold">
                                Yêu cầu dịch truyện
                            </h3>
                            <?php if(!empty($requests['data'])): ?>
                                <?php foreach($requests['data'] as $request): ?>
                                    <div class="space-y-4">
                                        <div class="request flex border-b border-black pb-4 my-4">
                                            <div class="w-24 flex-shrink-0 rounded overflow-hidden">
                                                <img src="/public/uploads/trans/<?= htmlspecialchars($request['picture']); ?>" alt="<?= htmlspecialchars($request['title']); ?>" class="w-full h-full object-cover">
                                            </div>
                                            <div class="ml-4 flex-grow">
                                                <div class="flex justify-between">
                                                    <h3 class="font-semibold text-dark"><?= htmlspecialchars($request['title']); ?></h3>
                                                </div>
                                                <div class="grid grid-cols-1 xl:grid-cols-2 items-center mt-2 text-xs text-dark gap-2">
                                                    <span><i class="far fa-clock mr-1"></i> <?= htmlspecialchars(date('H:i:s d/m/Y', strtotime($request['created_at']))); ?></span>
                                                    <?php
                                                        $class = $request['status'] == 'approved' ? 'bg-green-100 text-green-500' : 'bg-yellow-100 text-yellow-500';
                                                    ?>
                                                    <span class="px-2 inline-flex w-fit text-xs leading-5 font-semibold rounded-full cursor-pointer status-toggle <?= $class; ?>">
                                                        <?= ucfirst(htmlspecialchars($request['status']  == 'approved' ? "Đã duyệt" : "Chờ duyệt" )); ?>
                                                    </span>
                                                </div>
                                                <?php if(!empty($request['note'])): ?>
                                                    <p class="text-xs text-dark mt-2">Ghi chú: <?= ucfirst(htmlspecialchars($request['note'])); ?></p>
                                                <?php endif; ?>
                                                <span data-type="translate" data-id="<?= htmlspecialchars($request['id']); ?>" class="delete-btn mt-4 py-2 px-4 inline-flex text-center items-center text-sm font-semibold rounded-full cursor-pointer status-toggle bg-red-100 text-red-500">
                                                    <i class="fa-solid fa-trash mr-2"></i> Xóa
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                                <?php else: ?>
                                    <p class="text-md text-white mt-2">Hiện tại chưa có yêu cầu nào</p>
                            <?php endif; ?>
                            
                            <h3 class="text-md mt-4 flex items-center text-yellow-500 font-bold">
                                Yêu cầu nâng cấp VIP
                            </h3>
                            <?php if(!empty($vips['data'])): ?>
                                <?php foreach($vips['data'] as $vip): ?>
                                    <div class="space-y-4">
                                        <div class="request flex border-b border-black pb-4 my-4">
                                            <div class="ml-4 flex-grow">
                                                <div class="flex justify-between">
                                                    <h4 class="font-semibold text-white">Từ VIP<?= htmlspecialchars($vip['current_vip']); ?> lên VIP<?= htmlspecialchars($vip['vip_level']); ?></h4>
                                                </div>
                                                <div class="grid grid-cols-1 xl:grid-cols-2 items-center mt-2 text-xs text-white gap-2">
                                                    <span><i class="far fa-clock mr-1"></i> <?= htmlspecialchars(date('H:i:s d/m/Y', strtotime($vip['created_at']))); ?></span>
                                                    <?php
                                                        $class = $vip['status'] == 'approved' ? 'bg-green-100 text-green-500' : 'bg-yellow-100 text-yellow-500';
                                                    ?>
                                                    <span class="px-2 inline-flex w-fit text-xs leading-5 font-semibold rounded-full cursor-pointer status-toggle <?= $class; ?>">
                                                        <?= ucfirst(htmlspecialchars($vip['status']  == 'approved' ? "Đã duyệt" : "Chờ duyệt" )); ?>
                                                    </span>
                                                </div>
                                                <span data-type="vip" data-id="<?= htmlspecialchars($vip['id']); ?>" class="delete-btn mt-4 py-2 px-4 inline-flex text-center items-center text-sm font-semibold rounded-full cursor-pointer status-toggle bg-red-100 text-red-500">
                                                    <i class="fa-solid fa-trash mr-2"></i> Xóa
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                                <?php else: ?>
                                    <p class="text-md text-white mt-2">Hiện tại chưa có yêu cầu nào</p>
                            <?php endif; ?>
                            
                            <h3 class="text-md mt-4 flex items-center text-yellow-500 font-bold">
                                Yêu cầu trờ thành dịch giả
                            </h3>
                            <?php if(!empty($translators['data'])): ?>
                                <?php foreach($translators['data'] as $translator): ?>
                                    <div class="space-y-4">
                                        <div class="request flex border-b border-black pb-4 my-4">
                                            <div class="ml-4 flex-grow">
                                                <div class="grid grid-cols-1 xl:grid-cols-2 justify-between">
                                                    <h4 class="text-white"><?= htmlspecialchars($translator['fullname']); ?></h4>
                                                    <h4 class="text-white"><?= htmlspecialchars($translator['phone']); ?></h4>
                                                </div>
                                                <div class="grid grid-cols-1 xl:grid-cols-2 items-center mt-2 text-xs text-white gap-2">
                                                    <span><i class="far fa-clock mr-1"></i> <?= htmlspecialchars(date('H:i:s d/m/Y', strtotime($translator['created_at']))); ?></span>
                                                    <?php
                                                        $class = $translator['status'] == 'approved' ? 'bg-green-100 text-green-500' : 'bg-yellow-100 text-yellow-500';
                                                    ?>
                                                    <span class="px-2 inline-flex w-fit text-xs leading-5 font-semibold rounded-full cursor-pointer status-toggle <?= $class; ?>">
                                                        <?= ucfirst(htmlspecialchars($translator['status']  == 'approved' ? "Đã duyệt" : "Chờ duyệt" )); ?>
                                                    </span>
                                                </div>
                                                <span data-type="translator" data-id="<?= htmlspecialchars($translator['id']); ?>" class="delete-btn mt-4 py-2 px-4 inline-flex text-center items-center text-sm font-semibold rounded-full cursor-pointer status-toggle bg-red-100 text-red-500">
                                                    <i class="fa-solid fa-trash mr-2"></i> Xóa
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                                <?php else: ?>
                                    <p class="text-md text-white mt-2">Hiện tại chưa có yêu cầu nào</p>
                            <?php endif; ?>
                            
                            <h3 class="text-md mt-4 flex items-center text-yellow-500 font-bold">
                                Yêu cầu nhận tiền
                            </h3>
                            <?php if(!empty($receives['data'])): ?>
                                <?php foreach($receives['data'] as $receive): ?>
                                    <div class="space-y-4">
                                        <div class="request flex border-b border-black pb-4 my-4">
                                            <div class="ml-4 flex-grow">
                                                <div class="grid grid-cols-1 xl:grid-cols-2 justify-between">
                                                    <h4 class="text-white"><?= htmlspecialchars($receive['bank_name']); ?></h4>
                                                    <h4 class="text-white"><?= htmlspecialchars($receive['bank_number']); ?></h4>
                                                    <h4 class="text-white"><?= htmlspecialchars($receive['bank_user']); ?></h4>
                                                    <h4 class="text-white"><?= number_format(htmlspecialchars($receive['gold']) * 1000); ?> VNĐ</h4>
                                                </div>
                                                <div class="grid grid-cols-1 xl:grid-cols-2 items-center mt-2 text-xs text-white gap-2">
                                                    <span><i class="far fa-clock mr-1"></i> <?= htmlspecialchars(date('H:i:s d/m/Y', strtotime($receive['created_at']))); ?></span>
                                                    <?php
                                                        $class = $receive['status'] == 'approved' ? 'bg-green-100 text-green-500' : 'bg-yellow-100 text-yellow-500';
                                                    ?>
                                                    <span class="px-2 inline-flex w-fit text-xs leading-5 font-semibold rounded-full cursor-pointer status-toggle <?= $class; ?>">
                                                        <?= ucfirst(htmlspecialchars($receive['status']  == 'approved' ? "Đã duyệt" : "Chờ duyệt" )); ?>
                                                    </span>
                                                </div>
                                                <span data-type="receive" data-id="<?= htmlspecialchars($receive['id']); ?>" class="delete-btn mt-4 py-2 px-4 inline-flex text-center items-center text-sm font-semibold rounded-full cursor-pointer status-toggle bg-red-100 text-red-500">
                                                    <i class="fa-solid fa-trash mr-2"></i> Xóa
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                                <?php else: ?>
                                    <p class="text-md text-white mt-2">Hiện tại chưa có yêu cầu nào</p>
                            <?php endif; ?>
                            
                            <h3 class="text-md mt-4 flex items-center text-yellow-500 font-bold">
                                Yêu cầu tham gia Bang hội
                            </h3>
                            <?php if(!empty($groups)): ?>
                                <?php foreach($groups as $group): ?>
                                    <div class="space-y-4">
                                        <div class="request flex border-b border-black pb-4 my-4">
                                            <div class="ml-4 flex-grow">
                                                <div class="grid grid-cols-1 justify-between">
                                                    <h4 class="text-white">Bang hội <?= htmlspecialchars($group['group_name']); ?></h4>
                                                </div>
                                                <div class="grid grid-cols-1 xl:grid-cols-2 items-center mt-2 text-xs text-white gap-2">
                                                    <span><i class="far fa-clock mr-1"></i>Gửi lúc <?= compare_time($group['created_at']) ; ?></span>
                                                    <?php
                                                        $class = $group['status'] == 'approved' ? 'bg-green-100 text-green-500' : 'bg-yellow-100 text-yellow-500';
                                                        switch ($group['status']) {
                                                            case 'pending':
                                                                $status = 'Chờ duyệt';
                                                                $class = 'bg-yellow-100 text-yellow-500';
                                                                break;
                                                            case 'approved':
                                                                $status = 'Đã xác nhận';
                                                                $class = 'bg-green-100 text-green-500';
                                                                break;
                                                            case 'cancelled':
                                                                $status = 'BỊ từ chối';
                                                                $class = 'bg-red-100 text-red-500';
                                                                break;
                                                        }
                                                    ?>
                                                    <span class="px-2 inline-flex w-fit text-xs leading-5 font-semibold rounded-full cursor-pointer status-toggle <?= $class; ?>">
                                                        <?= ucfirst(htmlspecialchars($status)); ?>
                                                    </span>
                                                </div>
                                                <span data-type="group" data-id="<?= htmlspecialchars($group['id']); ?>" class="delete-btn mt-4 py-2 px-4 inline-flex text-center items-center text-sm font-semibold rounded-full cursor-pointer status-toggle bg-red-100 text-red-500">
                                                    <i class="fa-solid fa-trash mr-2"></i> Xóa
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                                <?php else: ?>
                                    <p class="text-md text-white mt-2">Hiện tại chưa có yêu cầu nào</p>
                            <?php endif; ?>
                        </div>
                    </div>
            </div>

            <!-- Right Column - Tabs and Content -->
            <div class="w-full lg:w-2/3">
                <!-- Tabs -->
                <div class="bg-dark rounded-lg shadow-xl mb-6">
                    <div class="flex overflow-x-auto">
                        <button class="tab-button <?= S_GET('type') == '' ? 'active border-primary text-primary' : 'border-transparent text-white transition'; ?> hover:text-primary flex-1 p-4 text-center font-semibold border-b-2 " data-tab="account-settings">
                            <i class="fa-solid fa-circle-info mr-2"></i> <span class="hidden md:block">Thông tin</span>
                        </button>
                        <button class="tab-button <?= S_GET('type') == 'history' ? 'active border-primary text-primary' : 'border-transparent text-white transition'; ?> hover:text-primary flex-1 p-4 text-center font-semibold border-b-2 " data-tab="history">
                            <i class="fas fa-history mr-2"></i> <span class="hidden md:block">Lịch sử</span>
                        </button>
                        <button class="tab-button <?= S_GET('type') == 'saved' ? 'active border-primary text-primary' : 'border-transparent text-white transition'; ?> hover:text-primary flex-1 p-4 text-center font-semibold border-b-2" data-tab="saved">
                            <i class="fas fa-bookmark mr-2"></i> <span class="hidden md:block">Đã lưu</span>
                        </button>
                        <button class="tab-button <?= S_GET('type') == 'notification' ? 'active border-primary text-primary' : 'border-transparent text-white transition'; ?> hover:text-primary flex-1 p-4 text-center font-semibold border-b-2" data-tab="notification">
                            <i class="fa-solid fa-bell mr-2"></i> <span class="hidden md:block">Thông báo</span>
                        </button>
                        <button class="tab-button <?= S_GET('type') == 'settings' ? 'active border-primary text-primary' : 'border-transparent text-white transition'; ?> hover:text-primary flex-1 p-4 text-center font-semibold border-b-2 " data-tab="settings">
                            <i class="fas fa-cog mr-2"></i> <span class="hidden md:block">Cài đặt</span>
                        </button>
                    </div>
                </div>

                <!-- Tab Content -->
                <div class="tab-content type-history <?= S_GET('type') == 'history' ? 'active' : ''; ?>" id="history">
                    <div class="bg-dark rounded-lg shadow-xl p-6 mb-6">

                        <!-- Reading History Items -->
                        <?php
                        $history_ids = array_values($history_ids);
                        $placeholders = implode(',', array_fill(0, count($history_ids), '?'));
                        
                        Render::block(
                            'list',
                            [
                                'layout'          => 'list',
                                'fields'          => 'id, name, slug, thumb_url, latest_chapter, view_count, view_fake, slug_categories, status, created_role, updated_at, categories',
                                'where'           => !empty($placeholders) ? "id IN (" . $placeholders . ")" : 'id = ?',
                                'params'          => !empty($history_ids) ? $history_ids : [0],
                                'orderby'         => !empty($history_ids) ? 'FIELD(id, ' . implode(', ', array_map(fn($id) => "'$id'", $history_ids)) . ')' : '',
                                'limit'           => 100,
                                'title'           => 'Lịch sử đọc',
                                'show_read_more'  => false,
                                'show_pagination' => false,
                                'show_list'       => false,
                            ]
                        );
                        ?>
                    </div>
                </div>

                <div class="tab-content type-saved <?= S_GET('type') == 'saved' ? 'active' : ''; ?>" id="saved">
                    <div class="bg-dark rounded-lg shadow-xl p-6 mb-6">

                        <!-- Bookmarks Grid -->
                        <?php
                        $saved_ids = array_values($saved_ids);
                        $placeholders = implode(',', array_fill(0, count($saved_ids), '?'));


                        Render::block(
                            'list',
                            [
                                'layout'          => 'list',
                                'fields'          => 'id, name, slug, thumb_url, latest_chapter, view_count, view_fake, slug_categories, status, created_role',
                                'where'           => !empty($placeholders) ? "id IN (" . $placeholders . ")" : 'id = ?',
                                'params'          => !empty($saved_ids) ? $saved_ids : [0],
                                'orderby'         => !empty($saved_ids) ? 'FIELD(id, ' . implode(', ', array_map(fn($id) => "'$id'", $saved_ids)) . ')' : '',
                                'limit'           => 100,
                                'title'           => 'Truyện đã lưu',
                                'is_saved'        => true,
                            ]
                        );
                        ?>
                    </div>
                </div>

                <div class="tab-content <?= S_GET('type') == '' ? 'active' : ''; ?>" id="account-settings">
                    <!-- Personal Information -->
                    <div class="bg-dark rounded-lg shadow-xl p-6 mb-6">
                        <h2 class="text-xl font-bold mb-4 text-primary">Thông tin cá nhân</h2>
                        <form id="user-profile-form">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                                <div>
                                    <label class="block text-white text-sm font-medium mb-2" for="fullname">
                                        Họ tên
                                    </label>
                                    <input type="text" id="fullname" name="fullname" value="<?php echo $user['fullname']; ?>" class="bg-white/50 w-full px-3 py-2 border border-black rounded-md focus:outline-none focus:ring-2 focus:ring-primary text-white">

                                </div>
                                <div>
                                    <label class="block text-white text-sm font-medium mb-2" for="phone">
                                        Số điện thoại
                                    </label>
                                    <input type="text" id="display-name" name="phone" value="<?php echo $user['phone']; ?>" class="bg-white/50 w-full px-3 py-2 border border-black rounded-md focus:outline-none focus:ring-2 focus:ring-primary text-white">
                                </div>
                                <div>
                                    <label class="block text-white text-sm font-medium mb-2" for="birth-date">
                                        Ngày sinh
                                    </label>
                                    <input type="date" id="birth-date" name="birthdate" value="<?php echo $user['birthdate']; ?>" class="bg-white/50 w-full px-3 py-2 border border-black rounded-md focus:outline-none focus:ring-2 focus:ring-primary text-white">
                                </div>
                                
                                <div>
                                    <label class="block text-dark text-sm font-medium mb-2">
                                        Giới tính
                                    </label>
                                    <div class="grid grid-cols-3">
                                        <label class="text-white"><input type="radio" name="gender" value="male" <?= $user['gender'] == 'male' ? 'checked' : ''; ?>> Nam</label>
                                        <label class="text-white"><input type="radio" name="gender" value="female" <?= $user['gender'] == 'female' ? 'checked' : ''; ?>> Nữ</label>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-6">
                                <button type="submit"
                                    id="save-profile-btn"
                                    disabled
                                    class="bg-primary text-white py-2 px-4 rounded-md opacity-50 cursor-not-allowed transition">
                                    Lưu thay đổi
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Change Password -->
                    <div class="bg-dark rounded-lg shadow-xl p-6 mb-6">
                        <h2 class="text-xl font-bold mb-4 text-primary">Thay đổi mật khẩu</h2>
                        <form id="change-password-form" method="POST">
                            <div class="space-y-4">
                                <div class="relative">
                                    <label class="block text-white text-sm font-medium mb-2" for="current-password">
                                        Mật khẩu hiện tại
                                    </label>
                                    <input type="password" id="current-password" name="current-password"
                                        class="w-full px-3 py-2 bg-white/50 border border-black rounded-md focus:outline-none focus:ring-2 focus:ring-primary text-white pr-10">
                                    <!-- 👁 Nút toggle -->
                                    <button type="button" class="absolute top-9 right-3 text-white toggle-password" data-target="current-password">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>

                                <div class="relative">
                                    <label class="block text-white text-sm font-medium mb-2" for="new-password">
                                        Mật khẩu mới
                                    </label>
                                    <input type="password" id="new-password" name="new-password"
                                        class="w-full px-3 py-2 bg-white/50 border border-black rounded-md focus:outline-none focus:ring-2 focus:ring-primary text-white pr-10">
                                    <button type="button" class="absolute top-9 right-3 text-white toggle-password" data-target="new-password">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                                <div class="relative">
                                    <label class="block text-white text-sm font-medium mb-2" for="confirm-password">
                                        Nhập lại mật khẩu mới
                                    </label>
                                    <input type="password" id="confirm-password" name="confirm-password"
                                        class="w-full px-3 py-2 bg-white/50 border border-black rounded-md focus:outline-none focus:ring-2 focus:ring-primary text-white pr-10">
                                    <button type="button" class="absolute top-9 right-3 text-white toggle-password" data-target="re-password">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                            <script>
                                document.addEventListener("DOMContentLoaded", () => {
                                    const toggleButtons = document.querySelectorAll(".toggle-password");

                                    toggleButtons.forEach(button => {
                                        button.addEventListener("click", () => {
                                            const inputId = button.getAttribute("data-target");
                                            const input = document.getElementById(inputId);
                                            const icon = button.querySelector("i");

                                            if (input.type === "password") {
                                                input.type = "text";
                                                icon.classList.remove("fa-eye");
                                                icon.classList.add("fa-eye-slash");
                                            } else {
                                                input.type = "password";
                                                icon.classList.remove("fa-eye-slash");
                                                icon.classList.add("fa-eye");
                                            }
                                        });
                                    });
                                });
                            </script>

                            <div class="mt-6">
                                <button type="submit" class="bg-primary text-white py-2 px-4 rounded-md hover:bg-blue-500 transition">
                                    Đổi mật khẩu
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                
                <div class="tab-content type-notification <?= S_GET('type') == 'notification' ? 'active' : ''; ?>" id="notification">
                    <!-- Personal Information -->
                    <div class="bg-dark rounded-lg shadow-xl p-6 mb-6">
                        <h2 class="text-xl font-bold mb-4 text-primary">Thông báo của bạn</h2>
                        <?php if(!empty($notifications['data'])):?>
                            <?php foreach ($notifications['data'] as $noti): ?>
                                <?php
                                    $isUnread = $noti['is_read'] == 0;
                                    $messageFontClass = $isUnread ? 'font-bold' : 'font-normal';
                                    $createdAtFormatted = timeAgo($noti['created_at']); // Bạn cần định nghĩa hàm timeAgo trong PHP
                                ?>
                                
                                <div class="border-b pb-2 mb-2">
                                    <?php if ($noti['type'] === 'new_chapter'): ?>
                                        <a href="/chi-tiet/<?= $noti['novel_slug'] ?>" class="flex items-start gap-3">
                                            <img src="/public/uploads/novel/<?= $noti['novel_slug'] ?>/<?= $noti['novel_thumb'] ?>" 
                                                 alt="<?= htmlspecialchars($noti['novel_name']) ?>" 
                                                 class="w-24 h-28 object-cover rounded" />
                                            <div class="flex-1">
                                                <p class="text-sm text-gray-600 <?= $messageFontClass ?>">
                                                    <?= htmlspecialchars($noti['message']) ?>
                                                </p>
                                                <p class="text-[11px] text-gray-400 mt-1">
                                                    <?= $createdAtFormatted ?>
                                                </p>
                                            </div>
                                        </a>
                            
                                    <?php elseif (in_array($noti['type'], ['comment', 'reply'])): ?>
                                        <?php
                                            $commentLink = !empty($noti['chapter_slug']) 
                                                ? "/doc-truyen/{$noti['novel_slug']}/chuong-{$noti['chapter_slug']}" 
                                                : "/chi-tiet/{$noti['novel_slug']}";
                                        ?>
                                        <a href="<?= $commentLink ?>" class="flex items-start gap-3">
                                            <img src="/public/uploads/home/comment.png" 
                                                 alt="Bình luận" 
                                                 class="w-24 h-24 object-contain rounded" />
                                            <div class="flex-1">
                                                <p class="text-sm text-gray-600 <?= $messageFontClass ?>">
                                                    <?= htmlspecialchars($noti['message']) ?>
                                                </p>
                                                <p class="text-[11px] text-gray-400 mt-1">
                                                    <?= $createdAtFormatted ?>
                                                </p>
                                            </div>
                                        </a>
                            
                                    <?php elseif (in_array($noti['type'], ['notification', 'register'])): ?>
                                        <div class="flex items-start gap-3">
                                            <img src="/public/uploads/logo/logo.png" 
                                                 alt="Thông báo hệ thống" 
                                                 class="w-24 h-24 object-contain rounded" />
                                            <div class="flex-1">
                                                <p class="text-sm text-gray-600 <?= $messageFontClass ?>">
                                                    <?= htmlspecialchars($noti['message']) ?>
                                                </p>
                                                <p class="text-[11px] text-gray-400 mt-1">
                                                    <?= $createdAtFormatted ?>
                                                </p>
                                            </div>
                                        </div>
                            
                                    <?php else: ?>
                                        <div>
                                            <p class="text-sm text-gray-600 <?= $messageFontClass ?>">
                                                <?= htmlspecialchars($noti['message']) ?>
                                            </p>
                                            <p class="text-[11px] text-gray-400 mt-1">
                                                <?= $createdAtFormatted ?>
                                            </p>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>

                        <?php else: ?>
                            <div class="flex items-center space-x-2 border-l-4 border-pink-500 bg-pink-50 p-4 rounded-md">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-pink-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <p class="text-pink-700 font-medium">Hiện tại chưa có thông báo nào!!!</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="tab-content type-settings <?= S_GET('type') == 'settings' ? 'active' : ''; ?>" id="settings">
                    <!-- Personal Information -->
                    <div class="bg-dark rounded-lg shadow-xl p-6 mb-6">
                        <h2 class="text-xl font-bold mb-4 text-primary">Cài đặt trang cá nhân</h2>
                        <div class="p-6 rounded-xl shadow-lg bg-white">
                            <h2 class="text-xl font-bold mb-4 text-center text-dark">Chọn màu nền</h2>
                            <div class="grid grid-cols-6 gap-4 mb-4">
                              <!-- sáng -->
                                  <!-- Blue -->
                                  <div class="w-10 h-10 rounded-full bg-blue-100 border cursor-pointer hover:scale-110 transition-transform" data-color="bg-blue-100"></div>
                                  <div class="w-10 h-10 rounded-full bg-blue-200 border cursor-pointer hover:scale-110 transition-transform" data-color="bg-blue-200"></div>
                                  <div class="w-10 h-10 rounded-full bg-blue-300 border cursor-pointer hover:scale-110 transition-transform" data-color="bg-blue-300"></div>
                                  <div class="w-10 h-10 rounded-full bg-blue-700 border cursor-pointer hover:scale-110 transition-transform" data-color="bg-blue-700"></div>
                                  <div class="w-10 h-10 rounded-full bg-blue-800 border cursor-pointer hover:scale-110 transition-transform" data-color="bg-blue-800"></div>
                                  <div class="w-10 h-10 rounded-full bg-blue-900 border cursor-pointer hover:scale-110 transition-transform" data-color="bg-blue-900"></div>
                                
                                  <!-- Red -->
                                  <div class="w-10 h-10 rounded-full bg-red-100 border cursor-pointer hover:scale-110 transition-transform" data-color="bg-red-100"></div>
                                  <div class="w-10 h-10 rounded-full bg-red-200 border cursor-pointer hover:scale-110 transition-transform" data-color="bg-red-200"></div>
                                  <div class="w-10 h-10 rounded-full bg-red-300 border cursor-pointer hover:scale-110 transition-transform" data-color="bg-red-300"></div>
                                  <div class="w-10 h-10 rounded-full bg-red-700 border cursor-pointer hover:scale-110 transition-transform" data-color="bg-red-700"></div>
                                  <div class="w-10 h-10 rounded-full bg-red-800 border cursor-pointer hover:scale-110 transition-transform" data-color="bg-red-800"></div>
                                  <div class="w-10 h-10 rounded-full bg-red-900 border cursor-pointer hover:scale-110 transition-transform" data-color="bg-red-900"></div>
                                
                                  <!-- Purple -->
                                  <div class="w-10 h-10 rounded-full bg-purple-100 border cursor-pointer hover:scale-110 transition-transform" data-color="bg-purple-100"></div>
                                  <div class="w-10 h-10 rounded-full bg-purple-200 border cursor-pointer hover:scale-110 transition-transform" data-color="bg-purple-200"></div>
                                  <div class="w-10 h-10 rounded-full bg-purple-300 border cursor-pointer hover:scale-110 transition-transform" data-color="bg-purple-300"></div>
                                  <div class="w-10 h-10 rounded-full bg-purple-700 border cursor-pointer hover:scale-110 transition-transform" data-color="bg-purple-700"></div>
                                  <div class="w-10 h-10 rounded-full bg-purple-800 border cursor-pointer hover:scale-110 transition-transform" data-color="bg-purple-800"></div>
                                  <div class="w-10 h-10 rounded-full bg-purple-900 border cursor-pointer hover:scale-110 transition-transform" data-color="bg-purple-900"></div>
                                
                                  <!-- Yellow -->
                                  <div class="w-10 h-10 rounded-full bg-yellow-100 border cursor-pointer hover:scale-110 transition-transform" data-color="bg-yellow-100"></div>
                                  <div class="w-10 h-10 rounded-full bg-yellow-200 border cursor-pointer hover:scale-110 transition-transform" data-color="bg-yellow-200"></div>
                                  <div class="w-10 h-10 rounded-full bg-yellow-300 border cursor-pointer hover:scale-110 transition-transform" data-color="bg-yellow-300"></div>
                                  <div class="w-10 h-10 rounded-full bg-yellow-700 border cursor-pointer hover:scale-110 transition-transform" data-color="bg-yellow-700"></div>
                                  <div class="w-10 h-10 rounded-full bg-yellow-800 border cursor-pointer hover:scale-110 transition-transform" data-color="bg-yellow-800"></div>
                                  <div class="w-10 h-10 rounded-full bg-yellow-900 border cursor-pointer hover:scale-110 transition-transform" data-color="bg-yellow-900"></div>
                                
                                  <!-- Green -->
                                  <div class="w-10 h-10 rounded-full bg-green-100 border cursor-pointer hover:scale-110 transition-transform" data-color="bg-green-100"></div>
                                  <div class="w-10 h-10 rounded-full bg-green-200 border cursor-pointer hover:scale-110 transition-transform" data-color="bg-green-200"></div>
                                  <div class="w-10 h-10 rounded-full bg-green-300 border cursor-pointer hover:scale-110 transition-transform" data-color="bg-green-300"></div>
                                  <div class="w-10 h-10 rounded-full bg-green-700 border cursor-pointer hover:scale-110 transition-transform" data-color="bg-green-700"></div>
                                  <div class="w-10 h-10 rounded-full bg-green-800 border cursor-pointer hover:scale-110 transition-transform" data-color="bg-green-800"></div>
                                  <div class="w-10 h-10 rounded-full bg-green-900 border cursor-pointer hover:scale-110 transition-transform" data-color="bg-green-900"></div>
                                
                                  <!-- White (dùng gray để mô phỏng tone) -->
                                  <div class="w-10 h-10 rounded-full bg-gray-100 border cursor-pointer hover:scale-110 transition-transform" data-color="bg-gray-100"></div>
                                  <div class="w-10 h-10 rounded-full bg-gray-200 border cursor-pointer hover:scale-110 transition-transform" data-color="bg-gray-200"></div>
                                  <div class="w-10 h-10 rounded-full bg-gray-300 border cursor-pointer hover:scale-110 transition-transform" data-color="bg-gray-300"></div>
                                  <div class="w-10 h-10 rounded-full bg-gray-700 border cursor-pointer hover:scale-110 transition-transform" data-color="bg-gray-700"></div>
                                  <div class="w-10 h-10 rounded-full bg-gray-800 border cursor-pointer hover:scale-110 transition-transform" data-color="bg-gray-800"></div>
                                  <div class="w-10 h-10 rounded-full bg-gray-900 border cursor-pointer hover:scale-110 transition-transform" data-color="bg-gray-900"></div>
                                
                                  <!-- Black -->
                                  <div class="w-10 h-10 rounded-full bg-neutral-100 border cursor-pointer hover:scale-110 transition-transform" data-color="bg-neutral-100"></div>
                                  <div class="w-10 h-10 rounded-full bg-neutral-200 border cursor-pointer hover:scale-110 transition-transform" data-color="bg-neutral-200"></div>
                                  <div class="w-10 h-10 rounded-full bg-neutral-300 border cursor-pointer hover:scale-110 transition-transform" data-color="bg-neutral-300"></div>
                                  <div class="w-10 h-10 rounded-full bg-neutral-700 border cursor-pointer hover:scale-110 transition-transform" data-color="bg-neutral-700"></div>
                                  <div class="w-10 h-10 rounded-full bg-neutral-800 border cursor-pointer hover:scale-110 transition-transform" data-color="bg-neutral-800"></div>
                                  <div class="w-10 h-10 rounded-full bg-neutral-900 border cursor-pointer hover:scale-110 transition-transform" data-color="bg-neutral-900"></div>
                            </div>
                            <button id="reset-theme" class="px-4 py-2 mt-4 rounded bg-primary text-white hover:bg-blue-500 transition">
                                Reset
                            </button>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <?php
        Render::block('footer', ['layout' => 'default']);
    ?>

    <!-- Toast thông báo -->
    <div id="success-toast" style="z-index: 1000;" class="fixed top-4 right-4 bg-green-900 text-green-100 px-6 py-3 rounded-md shadow-lg flex items-center space-x-2 transform translate-y-20 opacity-0 pointer-events-none transition-all duration-500">
        <i id="toast-icon" class="fas fa-check-circle text-green-300"></i>
        <span id="toast-message">Chapter saved successfully!</span>
        <button class="ml-4 hover:text-white focus:outline-none" id="close-toast">
            <i id="toast-close-icon" class="fas fa-times text-green-300"></i>
        </button>
    </div>

    <!-- Avatar Upload Modal -->
    <div id="avatar-modal" enctype="multipart/form-data" class="avatar-form fixed inset-0 bg-black bg-opacity-70 z-50 flex items-center justify-center hidden">
        <div class="bg-white rounded-lg max-w-lg w-full p-6 shadow-xl">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold text-dark">Đổi Avatar</h3>
                <button id="close-avatar-modal" class="text-dark hover:text-dark">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form id="avatar-form" enctype="multipart/form-data">
                <div class="mb-4">
                    <div class="border-2 border-dashed border-black rounded-lg p-4 text-center">
                        <div id="avatar-preview" class="w-32 h-32 mx-auto rounded-full overflow-hidden mb-4">
                            <?php  $avatar = !empty($user['avatar']) ? htmlspecialchars($user['avatar']) : 'default.jpg'; ?>
                            <img id="preview-image" src="/public/uploads/user/<?php echo $avatar; ?>" alt="Avatar Preview" class="w-full h-full object-cover">
                        </div>
                        <label for="avatar-upload" class="bg-primary text-white py-2 px-4 rounded-md hover:bg-blue-500 transition cursor-pointer">
                            <i class="fas fa-upload mr-2"></i> Tải lên
                        </label>
                        <input id="avatar-upload" type="file" accept="image/*" class="hidden" name="avatar">
                        <input type="hidden" name="hidden_picture" value="<?php echo $avatar ?>">
                        <p class="text-sm text-dark mt-2">JPG, PNG hoặc GIF. kích cỡ tối đa 2MB.</p>
                    </div>
                </div>
                <div class="flex justify-end space-x-3">
                    <button id="cancel-avatar" type="button" class="px-4 py-2 border border-gray-600 rounded-md text-black hover:bg-black hover:text-white transition">
                        Hủy
                    </button>
                    <button id="save-avatar" class="px-4 py-2 bg-primary text-white rounded-md hover:bg-blue-500 transition">
                        Lưu thay đổi
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <!--Share Popup -->
    <div id="sharePopup" class="fixed inset-0 bg-gray-400 bg-opacity-50 flex items-center justify-center hidden z-50">
      <div class="bg-white text-dark rounded-2xl shadow-lg p-6 w-[80%] md:w-[60%] lg:w-[50%] relative border border-primary">
        <h2 class="text-center text-lg font-semibold mb-4">Đăng trạng thái mới</h2>
    
        <div class="flex flex-col items-center">
          <!-- Speech bubble -->
          <div class="bg-gray-400 rounded-2xl px-4 py-2 mb-2 relative max-w-[80%]">
            <input id="noteContent" type="text" maxlength="50"
              class="bg-transparent outline-none w-full text-center placeholder-gray-100 text-white"
              placeholder="Bạn đang nghĩ gì..." name="note">
            <!-- small triangle -->
            <div class="absolute left-1/2 -bottom-2 transform -translate-x-1/2 w-0 h-0 border-l-8 border-r-8 border-t-8 border-l-transparent border-r-transparent border-t-gray-400"></div>
          </div>
    
          <!-- Avatar -->
          <img src="/public/uploads/user/<?= htmlspecialchars($avatar); ?>" alt="Avatar" class="w-32 h-32 rounded-full mb-1">
    
          <!-- Character count -->
          <div id="charCount" class="text-sm text-dark">0/50</div>
        </div>
    
        <!-- Note about 24h -->
        <p class="text-sm text-dark mt-4 text-center">Nội dung sẽ tự động xóa sau 24h.</p>
    
        <!-- Buttons -->
        <div class="flex justify-between mt-6">
          <button id="closeSharePopup" class="px-4 py-2 rounded-md bg-red-600 hover:bg-red-500 text-white">Cancel</button>
          <button id="shareNoteBtn" class="px-4 py-2 rounded-md bg-primary hover:bg-blue-500 text-white">Share</button>
        </div>
      </div>
    </div>

    <!-- VIP Upgrade Request Modal -->
    <div id="vip-request-modal" class="fixed inset-0 bg-black bg-opacity-70 z-50 flex items-center justify-center hidden">
        <div class="bg-dark rounded-lg max-w-lg w-full p-6 shadow-xl">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold text-primary">Yêu cầu nâng cấp VIP</h3>
                <button class="close-modal text-dark hover:text-dark">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form id="vip-request-form">
                <div class="space-y-4">
                    <div>
                        <label class="block text-white text-sm font-medium mb-2" for="vip-level">
                            Lựa chọn mức vip
                        </label>
                        <select id="vip-level" class="w-full px-3 py-2 mb-6 bg-dark border border-white rounded-md focus:outline-none focus:ring-2 focus:ring-primary text-white">
                            <option value="1">1</option>
                            <option value="2" selected>2</option>
                            <option value="3">3</option>
                            <option value="4">4</option>
                            <option value="5">5</option>
                        </select>
                    </div>
                    <div class="flex items-start">
                        <div class="flex items-center h-5">
                            <input id="vip-terms" type="checkbox" class="w-4 h-4 bg-dark-200 border-white rounded focus:ring-primary focus:ring-2">
                        </div>
                        <label for="vip-terms" class="ml-2 text-sm text-white">
                            Đồng ý các <a href="#" class="text-primary hover:underline">Điều khoản và Chính sách</a> cho thành viên
                        </label>
                    </div>
                </div>
                <div class="flex justify-end space-x-3 mt-6">
                    <button type="button" class="close-modal px-4 py-2 border border-white rounded-md text-white hover:bg-white hover:text-dark transition">
                        Hủy
                    </button>
                    <button type="submit" class="px-4 py-2 bg-primary text-white rounded-md hover:bg-blue-500 transition">
                        Gửi yêu cầu
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- novel Translation Request Modal -->
    <div id="translation-request-modal" class="hidden fixed inset-0 bg-black bg-opacity-70 z-50 flex items-center justify-center p-4">
        <!-- Modal Content: make it scrollable if too tall -->
        <div class="bg-dark rounded-lg w-full max-w-xl max-h-full overflow-y-auto p-6 shadow-xl">
            <!-- Modal nội dung -->
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold text-primary">Yêu cầu dịch truyện</h3>
                <button class="close-modal text-dark hover:text-dark">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form id="translation-request-form">
                <div class="space-y-4">
                    <div>
                        <label class="block text-white text-sm font-medium mb-2" for="novel-title">
                            Tên truyện <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="novel-title" name="title" required class="w-full px-3 py-2 bg-[#1e1e1e] text-white border border-white rounded-md focus:outline-none focus:ring-2 focus:ring-primary" placeholder="Nhập tên truyện">
                    </div>
                    <div>
                        <label class="block text-white text-sm font-medium mb-2" for="novel-picture">
                            Ảnh bìa <span class="text-red-500">*</span>
                        </label>
                        <input type="file" id="novel-picture" required name="picture" class="w-full px-3 py-2 bg-[#1e1e1e] text-white border border-white rounded-md focus:outline-none focus:ring-2 focus:ring-primary">
                    </div>
                    <div id="novel-preview" class="w-48 mx-auto overflow-hidden mb-4">
                        <img id="novel-img" src="/public/uploads/trans/default.png" alt="novel Preview" class="w-full h-full object-cover">
                    </div>
                    <div>
                        <label class="block text-white text-sm font-medium mb-2" for="novel-url">
                            Đường link <span class="text-red-500">*</span>
                        </label>
                        <input type="url" id="novel-url" required name="link" class="w-full px-3 py-2 bg-[#1e1e1e] text-white border border-white rounded-md focus:outline-none focus:ring-2 focus:ring-primary" placeholder="https://otakusic.com/ten-truyen">
                    </div>
                    <div>
                        <label class="block text-white text-sm font-medium mb-2" for="translation-reason">
                            Ghi chú
                        </label>
                        <textarea id="translation-reason" name="note" required rows="3" class="w-full px-3 py-2 bg-[#1e1e1e] text-white border border-white rounded-md focus:outline-none focus:ring-2 focus:ring-primary"></textarea>
                    </div>
                </div>
                <div class="flex justify-end space-x-3 mt-6">
                    <button type="button" class="close-modal px-4 py-2 border border-white-100 rounded-md text-white hover:bg-white hover:text-white transition">
                        Hủy
                    </button>
                    <button type="submit" class="px-4 py-2 bg-primary text-white rounded-md hover:bg-blue-500 transition">
                        Gửi yêu cầu
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <!--Exchange Model-->
    <div id="exchange-modal" class="fixed inset-0 bg-black bg-opacity-70 z-50 flex items-center justify-center hidden">
        <div class="bg-dark rounded-lg max-w-xl w-full p-6 shadow-xl">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold text-primary">Đổi xu</h3>
                <button class="close-modal text-white hover:text-gray-300">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form id="exchange-form">
                <div class="space-y-4">
                    <div class="bg-dark p-8 rounded-2xl shadow-lg w-full max-w-xl">
                        <h2 class="text-2xl font-bold mb-4 text-center flex items-center justify-center gap-2 text-white">
                          Đổi 
                          <!-- Xu Bạc -->
                          <svg width="24" height="24" class="w-5 h-5" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="32" cy="32" r="30" fill="#C0C0C0" stroke="#A9A9A9" stroke-width="4"/>
                            <text x="32" y="38" font-size="24" text-anchor="middle" fill="#6E6E6E" font-weight="bold">S</text>
                          </svg>
                          sang 
                          <!-- Xu Vàng -->
                          <svg width="24" height="24" class="w-5 h-5" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="32" cy="32" r="30" fill="#FFD700" stroke="#CFA300" stroke-width="4"/>
                            <text x="32" y="38" font-size="24" text-anchor="middle" fill="#CFA300" font-weight="bold">$</text>
                          </svg>
                        </h2>
                    
                        <p class="text-center text-white mb-6">
                          Tỷ lệ: 500 
                          <svg width="20" height="20" class="inline w-4 h-4 -mt-1" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="32" cy="32" r="30" fill="#C0C0C0" stroke="#A9A9A9" stroke-width="4"/>
                            <text x="32" y="38" font-size="24" text-anchor="middle" fill="#6E6E6E" font-weight="bold">S</text>
                          </svg>
                          = 1 
                          <svg width="20" height="20" class="inline w-4 h-4 -mt-1" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="32" cy="32" r="30" fill="#FFD700" stroke="#CFA300" stroke-width="4"/>
                            <text x="32" y="38" font-size="24" text-anchor="middle" fill="#CFA300" font-weight="bold">$</text>
                          </svg>
                        </p>
                        
                        <h3 class="text-xl font-bold mb-4 text-center flex items-center justify-center gap-2">Hiện tại bạn đang có</h3>
                        <div class="grid grid-cols-2 gap-4 w-full text-center">
                            <div class="bg-dark-200 p-3 rounded-lg">
                                <p class="text-white text-sm  flex justify-center gap-2">
                                    <span>Xu vàng</span>
                                    <svg width="64" height="64" class="w-5 h-5" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                                      <circle cx="32" cy="32" r="30" fill="#FFD700" stroke="#CFA300" stroke-width="4"/>
                                      <text x="32" y="38" font-size="24" text-anchor="middle" fill="#CFA300" font-weight="bold">$</text>
                                    </svg>
                                </p>
                                <p class="font-bold text-lg text-white" id="form-gold"><?= number_format($user['gold']); ?></p>
                            </div>
                            <div class="bg-dark-200 p-3 rounded-lg">
                                <p class="text-white text-sm  flex justify-center gap-2">
                                    <span>Xu bạc</span>
                                    <svg width="64" height="64" class="w-5 h-5" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                                      <circle cx="32" cy="32" r="30" fill="#C0C0C0" stroke="#A9A9A9" stroke-width="4"/>
                                      <text x="32" y="38" font-size="24" text-anchor="middle" fill="#6E6E6E" font-weight="bold">S</text>
                                    </svg>

                                </p>
                                <p class="font-bold text-lg text-white" id="form-silver"><?= number_format($user['silver'], 1, '.'); ?></p>
                            </div>
                        </div>
                    
                        <label for="silver" class="block text-white font-medium mb-2">Số bạc bạn muốn đổi <span class="text-red-500">*</span></label>
                        <input type="number" name="silver" id="silver" placeholder="Nhập số xu bạc bạn muốn đổi"
                               class="w-full p-3 border border-gray-200 bg-transparent text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-400"
                               min="0" max="<?= $user['silver']; ?>" oninvalid="this.setCustomValidity('Xu bạc tối đa của bạc đang là <?= number_format($user['silver'], 1, '.'); ?>')" oninput="this.setCustomValidity('')">
                    
                        <button type="submit"
                                class="mt-4 w-full bg-yellow-500 text-white py-3 rounded-lg font-semibold hover:bg-yellow-600 transition">
                          Đổi Ngay
                        </button>
                      </div>
                </div>
                <div class="flex justify-end space-x-3 mt-6">
                    <button type="button" class="close-modal px-4 py-2 rounded-md text-white bg-primary transition">
                        Hủy
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <!--Recieve Model-->
    <div id="receive-modal" class="fixed inset-0 bg-black bg-opacity-70 z-50 flex items-center justify-center hidden">
        <div class="bg-dark rounded-lg max-w-xl w-full p-6 shadow-xl max-h-[90vh] overflow-y-auto">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold text-primary">Nhận tiền từ Otakusic</h3>
                <button class="close-modal text-white hover:text-gray-300">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form id="receive-form">
                <div class="space-y-4">
                    <div class="bg-dark p-8 rounded-2xl shadow-lg w-full max-w-xl">
                        <h2 class="text-2xl font-bold mb-4 text-center flex items-center justify-center gap-2 text-white">
                            Quy tắc đổi
                        </h2>
                    
                        <p class="text-center text-white mb-6">
                          Tỷ lệ: 1
                          <svg width="20" height="20" class="inline w-4 h-4 -mt-1" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="32" cy="32" r="30" fill="#FFD700" stroke="#CFA300" stroke-width="4"/>
                            <text x="32" y="38" font-size="24" text-anchor="middle" fill="#CFA300" font-weight="bold">$</text>
                          </svg>
                          = 1.000 VNĐ 
                        </p>
                        
                        <h3 class="text-xl font-bold mb-4 text-center flex items-center justify-center gap-2 text-dark">Hiện tại bạn đang có</h3>
                        <div class="grid grid-cols-2 gap-4 w-full text-center">
                            <div class="bg-dark-200 p-3 rounded-lg">
                                <p class="text-white text-sm  flex justify-center gap-2">
                                    <span>Xu vàng</span>
                                    <svg width="64" height="64" class="w-5 h-5" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                                      <circle cx="32" cy="32" r="30" fill="#FFD700" stroke="#CFA300" stroke-width="4"/>
                                      <text x="32" y="38" font-size="24" text-anchor="middle" fill="#CFA300" font-weight="bold">$</text>
                                    </svg>
                                </p>
                                <p class="font-bold text-lg text-white" id="receive-gold"><?= number_format($user['gold']); ?></p>
                            </div>
                            <div class="bg-dark-200 p-3 rounded-lg">
                                <p class="text-white text-sm  flex justify-center gap-2">
                                    <span>Xu bạc</span>
                                    <svg width="64" height="64" class="w-5 h-5" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                                      <circle cx="32" cy="32" r="30" fill="#C0C0C0" stroke="#A9A9A9" stroke-width="4"/>
                                      <text x="32" y="38" font-size="24" text-anchor="middle" fill="#6E6E6E" font-weight="bold">S</text>
                                    </svg>

                                </p>
                                <p class="font-bold text-lg text-white" id="receive-silver"><?= number_format($user['silver'], 1, '.'); ?></p>
                            </div>
                        </div>
                    
                        <div>
                            <label for="silver" class="block text-white font-medium mb-2 mt-4">Số vàng bạn muốn đổi <span class="text-red-500">*</span></label>
                            <input type="number" name="gold" id="gold" placeholder="Nhập số vàng bạn muốn đổi"
                                   class="w-full p-3 border border-gray-600 bg-transparent text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-400"
                                   min="0" max="<?= $user['gold']; ?>" oninvalid="this.setCustomValidity('Xu vàng tối đa của bạc đang là <?= number_format($user['gold']); ?>')" oninput="this.setCustomValidity('')">
                    
                        </div>
                        <div>
                            <label class="block text-white text-sm font-medium mb-2 mt-4" for="bank">
                                Tên ngân hàng <span class="text-red-500">*</span>
                            </label>
                            <select id="bank" name="bank_name" class="p-3 border border-gray-600 bg-dark text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-400 block w-full shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                              <option value="" disabled selected>Đang tải danh sách ngân hàng...</option>
                            </select>
                        </div>
                        
                        <div>
                            <label for="silver" class="block text-white font-medium mb-2 mt-4" for="bank_number">Số tài khoản <span class="text-red-500">*</span></label>
                            <input type="number" name="bank_number" placeholder="Số tài khoản"
                                   class="w-full p-3 border border-gray-600 bg-transparent text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-400">
                    
                        </div>
                        
                        <div>
                            <label for="silver" class="block text-white font-medium mb-2 mt-4" for="bank_user">Chủ tài khoản <span class="text-red-500">*</span></label>
                            <input type="text" name="bank_user" placeholder="Chủ tài khoản"
                                   class="w-full p-3 border border-gray-600 bg-transparent text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-400">
                    
                        </div>
                        
                        <div>
                            <label class="block text-white text-sm font-medium mb-2 mt-4" for="note">
                                Ghi chú
                            </label>
                            <textarea id="note" name="note" placeholder="Tên ngân hàng khác/Momo/VNPay/ZaloPay/..." rows="3" class="w-full px-3 py-2 bg-dark text-white border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-primary text-dark"></textarea>
                        </div>
                        <small class="mb-2 mt-4 text-red-500"><i>Xu vàng của bạn sẽ tự động trừ và bạn sẽ nhận được tiền khi Otakusic xác nhận</i></small>
                        
                        <div class="flex items-start mb-2 mt-4">
                            <div class="flex items-center h-5">
                                <input id="receive-terms" type="checkbox" class="w-4 h-4 bg-dark-200 border-white rounded focus:ring-primary focus:ring-2">
                            </div>
                            <label for="receive-terms" class="ml-2 text-sm text-white">
                                Đồng ý bạn đã cung cấp đúng thông tin!!!
                            </label>
                        </div>
                        <button type="submit"
                                class="mt-4 w-full bg-yellow-500 text-white py-3 rounded-lg font-semibold transition">
                          Gửi yêu cầu
                        </button>
                      </div>
                </div>
                <div class="flex justify-end space-x-3 mt-6">
                    <button type="button" class="close-modal px-4 py-2 bg-primary rounded-md text-white transition">
                        Hủy
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <!--Translator Model-->
    <div id="translator-modal" class="fixed inset-0 bg-black bg-opacity-70 z-50 flex items-center justify-center hidden">
        <div class="bg-dark rounded-lg max-w-lg w-full p-6 shadow-xl max-h-[90vh] overflow-y-auto">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold text-primary">Yêu cầu thành dịch giả</h3>
                <button class="close-modal text-white hover:text-gray-300">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form id="translator-form">
                <div class="space-y-4">
                    <div>
                        <label class="block text-white text-sm font-medium mb-2" for="fullname">
                            Tên nhóm dịch/Họ tên <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="fullname" name="fullname" required class="w-full px-3 py-2 bg-[#1e1e1e] text-white border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-primary text-dark" placeholder="Nhập họ tên" value="<?= $user['fullname'] ?? ''; ?>">
                    </div>
                    <div>
                        <label class="block text-white text-sm font-medium mb-2" for="phone">
                            Số điện thoại/Zalo <span class="text-red-500">*</span>
                        </label>
                        <input type="number" id="phone" name="phone" required class="w-full px-3 py-2 bg-[#1e1e1e] text-white border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-primary text-dark" placeholder="Nhập SĐT/Zalo" value="<?= $user['phone'] ?? ''; ?>">
                    </div>
                    <div>
                        <label class="block text-white text-sm font-medium mb-2" for="link">
                            Link trang web cộng tác trước đây <span class="text-red-500">*</span>
                        </label>
                        <input type="url" id="link" name="link" required class="w-full px-3 py-2 bg-[#1e1e1e] text-white border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-primary text-dark" placeholder="Link nền tảng bạn đã từng cộng tác">
                    </div>
                    <div>
                        <label class="block text-white text-sm font-medium mb-2" for="category">
                            Thể loại truyện nhóm bạn hay dịch? <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="category" name="category" required class="w-full px-3 py-2 bg-[#1e1e1e] text-white border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-primary text-dark" placeholder="Nhập tên thể loại">
                    </div>
                    <div>
                        <label class="block text-white text-sm font-medium mb-2" for="quantity">
                            Số lượng truyện bạn muốn đăng tải mỗi tháng <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="quantity" name="quantity" required class="w-full px-3 py-2 bg-[#1e1e1e] text-white border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-primary text-dark" placeholder="Nhập số lượng truyện">
                    </div>
                    <div>
                        <label class="block text-white text-sm font-medium mb-2" for="social_media">
                            Kênh mạng xã hội
                        </label>
                        <input type="text" id="social_media" name="social_media" class="w-full px-3 py-2 bg-[#1e1e1e] text-white border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-primary text-dark" placeholder="Fanpage, Facebook Group, hoặc các nền tảng khác">
                    </div>
                    <div>
                        <label class="block text-white text-sm font-medium mb-2" for="note">
                            Hỗ trợ từ Otakusic
                        </label>
                        <textarea id="note" name="note" rows="5" placeholder="Bạn muốn Otakusic hỗ trợ nhóm dịch như thế nào? Ví dụ: gửi bonus, hỗ trợ phí mua file raw truyện, hoặc các hình thức hỗ trợ khác." class="w-full px-3 py-2 bg-[#1e1e1e] text-white border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-primary text-white"></textarea>
                    </div>
                    <div class="flex items-start">
                        <small class="text-red-500">
                            <i>Yêu cầu chỉ được gửi 1 lần duy nhất cho mỗi tài khoản </br>
                                Vui lòng cung cấp đúng thông tin!!! </br>
                                Nếu bạn chưa cập nhật thông tin cá nhân, các thông tin bạn cung cấp sẽ tự động cập nhật cho bạn.
                            </i>
                        </small>
                    </div>
                </div>
                <div class="flex justify-end space-x-3 mt-6">
                    <button type="button" class="close-modal px-4 py-2 border border-white rounded-md text-white bg-dark hover:bg-white hover:text-dark transition">
                        Hủy
                    </button>
                    <button type="submit" class="px-4 py-2 bg-primary text-white rounded-md hover:bg-blue-500 transition">
                        Gửi yêu cầu
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <!--Auction Model-->
    <div id="auction-modal" class="fixed inset-0 bg-black bg-opacity-70 z-50 flex items-center justify-center hidden">
        <div class="bg-dark rounded-lg max-w-lg w-full p-6 shadow-xl">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold text-primary">Tạo phiên đấu giá</h3>
                <button class="close-modal text-dark hover:text-dark">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        
            <form method="POST" id="auction-form">
                <div class="space-y-4">
                    <!-- Chọn Frame -->
                    <div>
                        <label class="block text-white text-sm font-medium mb-2">
                            Chọn Frame <span class="text-red-500">*</span>
                        </label>
                        <div class="grid grid-cols-2 lg:grid-cols-3 gap-3">
                            <?php $is_own = 0; ?>
                            <?php foreach ($userFrames as $frame): ?>
                                <?php if($frame['is_owned'] == 1 && ($frame['type'] == 'purchased' || $frame['type'] == 'season')): ?>
                                    <?php
                                        $frameName = $frame['name'] ?? 'Không tên';
                                        $imagePath = '/public/uploads/frame/' . $frame['picture']; // hoặc $frame['image_url']
                                        
                                        switch ($frame['type']) {
                                            case 'free':
                                                $label = 'Free';
                                                $badgeClass = 'bg-green-600';
                                                break;
                                        
                                            case 'vip':
                                                $label = 'VIP ' . (int)$frame['required_vip'];
                                                $badgeClass = 'bg-primary';
                                                break;
                                                
                                            case 'level':
                                                $label = 'Level ' . (int)$frame['required_level'];
                                                $badgeClass = 'bg-red-600';
                                                break;
                                        
                                            case 'purchased':
                                                $label = 'Mua';
                                                $badgeClass = 'bg-purple-600';
                                                break;
                                        
                                            case 'event':
                                                $label = 'Sự kiện';
                                                $badgeClass = 'bg-blue-600';
                                                break;
                                        
                                            default:
                                                $label = 'Mặc định';
                                                $badgeClass = 'bg-gray-500';
                                                break;
                                        }
                                    ?>
                                    <div class="relative cursor-pointer frame-auction"
                                        data-frame="<?= htmlspecialchars($frame['frame_key'] ?? 'unknown') ?>"
                                        data-type="<?= $frame['type'] ?>">
                                    
                                        <!-- Badge hiển thị loại khung -->
                                        <div class="absolute top-1 left-1 <?= $badgeClass; ?> text-white text-[10px] px-2 py-1 rounded-full z-10 whitespace-nowrap">
                                            <?= $label ?>
                                        </div>
                                    
                                        <div class="w-full aspect-square rounded-full overflow-hidden border-2">
                                            <img src="<?= $imagePath ?>" alt="<?= $frameName ?>" class="w-full h-full object-cover">
                                        </div>
                                        <p class="text-sm text-dark text-center mt-2 mb-2"><?= $frameName ?></p>
                                    
                                        <div class="absolute top-1 right-1 bg-green-500 rounded-full w-4 h-4 border-2 border-dark-300 z-10 frame-active-dot <?php echo $isActive ? '' : 'hidden'; ?>"></div>
                                    </div>
                                    <?php $is_own++; ?>
                                <?php endif;?>
                            <?php endforeach; ?>
                        </div>
                        <?php if($is_own == 0): ?>
                            <span class="text-red-500">Bạn chưa sở hữu khung nào!!!</span>
                        <?php endif; ?>
                    </div>
        
                    <!-- Giá khởi điểm -->
                    <div>
                        <label class="block text-white text-sm font-medium mb-2">
                            Giá khởi điểm <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="starting_price" required min="1000"
                               class="w-full px-3 py-2 bg-dark text-white border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-primary"
                               placeholder="VD: 1000">
                    </div>
        
        
                    <div class="flex items-start">
                        <small class="text-red-500"><i>Chỉ tạo đấu giá cho các frame bạn sở hữu</i></small>
                    </div>
                </div>
        
                <div class="flex justify-end space-x-3 mt-6">
                    <button type="button"
                            class="close-modal px-4 py-2 border border-white rounded-md text-white bg-dark hover:bg-white hover:text-dark transition">
                        Hủy
                    </button>
                    <input type="hidden" name="frame_id" id="selected-frame-id-auction">
                    <button type="submit"
                            class="px-4 py-2 bg-primary text-white rounded-md hover:bg-blue-500 transition">
                        Tạo phiên đấu giá
                    </button>
                </div>
            </form>
        </div>

    </div>
    
    <!--Level modal -->
    <div id="level-modal" enctype="multipart/form-data" class="avatar-form fixed inset-0 bg-black bg-opacity-70 z-50 flex items-center justify-center hidden">
        <div class="bg-dark rounded-lg max-w-[100%] md:max-w-[80%] w-full max-h-[80vh] overflow-y-auto p-6 shadow-xl">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-2xl font-bold text-primary">Dánh sách Level</h3>
                <button class="close-modal text-gray-400 hover:text-gray-200">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="w-full">
                <table class="min-w-full divide-y divide-gray-700 overflow-y-auto">
                    <thead class="bg-blue-500-light">
                        <tr>
                            <th scope="col" class="px-3 py-2 text-left text-xs font-medium text-primary uppercase tracking-wider">
                                Level
                            </th>
                            <th scope="col" class="px-3 py-2 text-left text-xs font-medium text-primary uppercase tracking-wider">
                                Tên
                            </th>
                            <th scope="col" class="px-3 py-2 text-left text-xs font-medium text-primary uppercase tracking-wider">
                                Yêu cầu
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-dark divide-y divide-gray-700">
                        <!-- novel Item 1 -->
                        <?php if(!empty($levels['data'])): ?>
                            <?php foreach($levels['data'] as $levelList): ?>
                                <?php
                                $class = '';
                                    if(!empty($level)){
                                        $class = ($level['level'] > 0 && $levelList['level'] == $level['level']) ? 'bg-gray-600' : 'bg-blue-500-light';
                                    }
                                    
                                ?>
                                <tr class="<?= $class; ?>">
                                    <td class="px-3 py-2 text-white">
                                        <?= $levelList['level']; ?>
                                    </td>
                                    <td class="px-3 py-2 ">
                                        <div class="text-sm font-medium text-white flex gap-2 items-center">
                                            <?= htmlspecialchars($levelList['name']); ?>
                                        </div>
                                    </td>
                                    <td class="px-3 py-2 flex gap-4">
                                        <div class="text-sm font-medium text-white flex gap-2 items-center">
                                            <?= htmlspecialchars(number_format((float)$levelList['experience_required'])); ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach;?>
                        <?php else: ?>
                            <tr>
                                <td colspan="3">
                                    <div class="flex items-center space-x-2 border-l-4 border-pink-500 bg-pink-50 p-4 rounded-md">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-pink-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <p class="text-pink-700 font-medium">Hiện tại chưa có!!!</p>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
                <div class="flex justify-end space-x-3 mt-4">
                    <button type="button" class="close-modal px-4 py-2 border border-dark-100 rounded-md text-white bg-dark hover:bg-white hover:text-dark transition">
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
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                            <i class="fas fa-exclamation-triangle text-red-600"></i>
                        </div>
                        <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                            <h3 class="text-lg leading-6 font-medium text-dark" id="modal-title">
                                Xóa yêu cầu
                            </h3>
                            <div class="mt-2">
                                <p class="text-sm text-dark">
                                    Bạn có chắc chắn muốn xóa yêu cầu này không?
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-white px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button type="button" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:ml-3 sm:w-auto sm:text-sm" id="submit-delete-modal">
                    Xóa
                    </button>
                    <button type="button" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-700 shadow-sm px-4 py-2 bg-white border text-base font-medium text-dark hover:bg-blue-500-light focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm" id="close-delete-modal">
                    Hủy
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Delete Confirmation Note Modal -->
    <div class="fixed inset-0 z-50 overflow-y-auto hidden" id="delete-note-modal">
        <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 transition-opacity" aria-hidden="true">
                <div class="absolute inset-0 bg-gray-900 opacity-75"></div>
            </div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div class="inline-block align-bottom bg-dark rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                            <i class="fas fa-exclamation-triangle text-red-600"></i>
                        </div>
                        <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                            <h3 class="text-lg leading-6 font-medium text-dark" id="note-modal-title">
                                Xóa trạng thái
                            </h3>
                            <div class="mt-2">
                                <p class="text-sm text-dark">
                                    Bạn có chắc chắn muốn xóa trạng thái này không?
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-white px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button type="button" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:ml-3 sm:w-auto sm:text-sm" id="submit-delete-note-modal">
                    Xóa
                    </button>
                    <button type="button" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-700 shadow-sm px-4 py-2 bg-white border text-base font-medium text-dark hover:bg-blue-500-light focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm" id="close-delete-note-modal">
                    Hủy
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Buy Confirmation Modal -->
    <div class="fixed inset-0 z-50 overflow-y-auto hidden" id="buy-modal">
        <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 transition-opacity" aria-hidden="true">
                <div class="absolute inset-0 bg-white opacity-75"></div>
            </div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-green-100 sm:mx-0 sm:h-10 sm:w-10">
                            <i class="fas fa-check text-green-600"></i>
                        </div>
                        <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                            <h3 class="text-lg leading-6 font-medium text-dark" id="cancel-modal">
                                Xác nhận mua khung
                            </h3>
                            <div class="mt-2">
                                <p class="text-sm text-dark" id="buy-title">
                                    Bạn có chắc chắn muốn xóa yêu cầu này không?
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-blue-500-light px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button type="button" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-green-600 text-base font-medium text-white hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:ml-3 sm:w-auto sm:text-sm" id="submit-buy-modal">
                    Xác nhận
                    </button>
                    <button type="button" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-700 shadow-sm px-4 py-2 bg-white border text-base font-medium text-dark hover:bg-blue-500-light focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm" id="close-buy-modal">
                    Hủy
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <!--Tặng khung mới khi vừa đăng ký và đăng nhập lần đầu tiên-->
    <div id="popupCard" class="fixed inset-0 bg-black bg-opacity-60 flex items-center justify-center z-[99] hidden">
      <!-- Nội dung popup sẽ được JS thêm vào -->
    </div>
   
    <script>
    document.addEventListener("DOMContentLoaded", function(event) {
        fetch('/api/users/firstLogin')
            .then(response => {
                if (!response.ok) {
                    throw new Error(response.statusText);
                }
                return response.json();
            })
            .then(data => {
                // Kiểm tra phần thưởng
                if (data.frame) {
                    // Hoặc hiển thị popup
                    const popup = document.getElementById('popupCard');
                    popup.innerHTML = `
                        <div class="bg-white rounded-lg p-6 text-center shadow-xl">
                            <div class="flex justify-center text-center">
                                <img src="/public/uploads/frame/${data.frame.picture}" class="w-1/2">
                            </div>
                            <h2 class="text-2xl font-bold mb-2 text-primary">Chúc mừng!</h2>
                            <p class="mb-4 text-dark">Bạn đã nhận được khung hình mới: <strong class="text-yellow-500">${data.frame.name}</strong></p>
                            <button onclick="document.getElementById('popupCard').classList.add('hidden')" class="mt-4 px-4 py-2 bg-primary text-white rounded">Đóng</button>
                        </div>
                    `;
                    popup.classList.remove('hidden');
                }
            })
            .catch(error => {
                console.error(error);
            });
    });
    </script>

    <!--Di chuyển đến tab có type tương ứng-->
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const params = new URLSearchParams(window.location.search);
            const type = params.get("type"); // ví dụ ?type=saved
        
            if (type) {
                const targetEl = document.querySelector(`[data-tab="${type}"]`);
                if (targetEl) {
                    // Cuộn tới nút
                    targetEl.scrollIntoView({ behavior: "smooth", block: "start", inline: "center" });
                  
                }
            }
        });
    </script>
    
    <!--Handle All Modals-->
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

        // Đổi tab qua lại
        const tabButtons = document.querySelectorAll('.tab-button');
        const tabContents = document.querySelectorAll('.tab-content');
        
        tabButtons.forEach(button => {
            button.addEventListener('click', () => {
                // Remove active class from all buttons and contents
                tabButtons.forEach(btn => {
                    btn.classList.remove('active', 'text-primary', 'border-primary');
                    btn.classList.add('text-dark', 'border-transparent');
                });
                tabContents.forEach(content => content.classList.remove('active'));
        
                // Add active class to clicked button
                button.classList.add('active', 'text-primary', 'border-primary');
                button.classList.remove('text-dark', 'border-transparent');
        
                // Show corresponding content
                const tabId = button.getAttribute('data-tab');
                const content = document.getElementById(tabId);
                if(content) {
                    content.classList.add('active');
                }
            });
        });


        // mở modal đổi avatar
        const changeAvatarBtn = document.getElementById('change-avatar-btn');
        const avatarModal = document.getElementById('avatar-modal');
        const closeAvatarModal = document.getElementById('close-avatar-modal');
        const cancelAvatar = document.getElementById('cancel-avatar');
        const saveAvatar = document.getElementById('save-avatar');
        const avatarUpload = document.getElementById('avatar-upload');
        const previewImage = document.getElementById('preview-image');

        changeAvatarBtn.addEventListener('click', () => {
            avatarModal.classList.remove('hidden');
        });

        closeAvatarModal.addEventListener('click', () => {
            avatarModal.classList.add('hidden');
        });

        cancelAvatar.addEventListener('click', () => {
            avatarModal.classList.add('hidden');
        });

        saveAvatar.addEventListener('click', () => {
            document.getElementById('user-avatar').src = previewImage.src;
            avatarModal.classList.add('hidden');
        });

        avatarUpload.addEventListener('change', (e) => {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = (event) => {
                    previewImage.src = event.target.result;
                };
                reader.readAsDataURL(file);
            }
        });

        // Close modal when clicking outside
        avatarModal.addEventListener('click', (e) => {
            if (e.target === avatarModal) {
                avatarModal.classList.add('hidden');
            }
        });

        const fileInput = document.getElementById('novel-picture');
        const previewImg = document.getElementById('novel-img');
        
        if (fileInput && previewImg) {
            fileInput.addEventListener('change', function () {
                const file = this.files[0];
                if (!file) return;
        
                const reader = new FileReader();
                reader.onload = function (e) {
                    previewImg.src = e.target.result;
                };
                reader.readAsDataURL(file);
            });
        }

        // Mở modal yêu cầu nâng cấp VIP và dịch truyện
        const requestVipBtn = document.getElementById('request-vip-btn');
        const requestTranslationBtn = document.getElementById('request-translation-btn');
        const vipRequestModal = document.getElementById('vip-request-modal');
        const translationRequestModal = document.getElementById('translation-request-modal');
        const closeModalButtons = document.querySelectorAll('.close-modal');
        const exchangeBtn = document.getElementById('exchange-btn');
        const exchangeModal = document.getElementById('exchange-modal');
        const receiveBtn = document.getElementById('receive-btn');
        const receiveModal = document.getElementById('receive-modal');
        const levelBtn = document.getElementById('level-btn');
        const levelModal = document.getElementById('level-modal');
        const auctionBtn = document.getElementById('auction-btn');
        const auctionModal = document.getElementById('auction-modal');

        // Open VIP request modal
        requestVipBtn.addEventListener('click', () => {
            vipRequestModal.classList.remove('hidden');
        });

        // Open Translation request modal
        requestTranslationBtn.addEventListener('click', () => {
            translationRequestModal.classList.remove('hidden');
        });
        
        // Open Exhange modal
        exchangeBtn.addEventListener('click', () => {
            exchangeModal.classList.remove('hidden');
        });
        
        // Open Receive modal
        receiveBtn.addEventListener('click', () => {
            receiveModal.classList.remove('hidden');
        });
        
        // Open Level modal
        levelBtn.addEventListener('click', () => {
            levelModal.classList.remove('hidden');
        });
        
        // Open Auction modal
        auctionBtn.addEventListener('click', () => {
            auctionModal.classList.remove('hidden');
        });

        // Close modals when clicking the close button
        closeModalButtons.forEach(button => {
            button.addEventListener('click', () => {
                vipRequestModal.classList.add('hidden');
                translationRequestModal.classList.add('hidden');
                exchangeModal.classList.add('hidden');
                receiveModal.classList.add('hidden');
                levelModal.classList.add('hidden');
                auctionModal.classList.add('hidden');
            });
        });

        // Close modals when clicking outside
        vipRequestModal.addEventListener('click', (e) => {
            if (e.target === vipRequestModal) {
                vipRequestModal.classList.add('hidden');
            }
        });

        translationRequestModal.addEventListener('click', (e) => {
            if (e.target === translationRequestModal) {
                translationRequestModal.classList.add('hidden');
            }
        });
        
        exchangeModal.addEventListener('click', (e) => {
            if (e.target === exchangeModal) {
                exchangeModal.classList.add('hidden');
            }
        });
        
        receiveModal.addEventListener('click', (e) => {
            if (e.target === receiveModal) {
                receiveModal.classList.add('hidden');
            }
        });
        
        levelModal.addEventListener('click', (e) => {
            if (e.target === levelModal) {
                levelModal.classList.add('hidden');
            }
        });
        
        auctionModal.addEventListener('click', (e) => {
            if (e.target === auctionModal) {
                auctionModal.classList.add('hidden');
            }
        });

        // Form submission handling
        const vipRequestForm = document.getElementById('vip-request-form');
        const translationRequestForm = document.getElementById('translation-request-form');
        const exchangeForm = document.getElementById('exchange-form');
        const receiveForm = document.getElementById('receive-form');
        const auctionForm = document.getElementById('auction-form');
        
        // Form submission handling
        vipRequestForm.addEventListener('submit', (e) => {
            e.preventDefault();

            const vipLevel = document.getElementById('vip-level').value;
            const agreed = document.getElementById('vip-terms').checked;

            if (!agreed) {
                showToast("Bạn cần đồng ý với các điều khoản", "error");
                return;
            }

            fetch('/api/users/viprequest', {
                    method: 'POST',
                    body: new URLSearchParams({
                        vip_level: vipLevel
                    }),
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                })
                .then(res => res.json())
                .then(data => {
                    if (data.status === 'success') {
                        showToast("Yêu cầu nâng cấp VIP đã được gửi!", "success");
                        vipRequestModal.classList.add('hidden');
                    } else {
                        showToast("Gửi yêu cầu thất bại!", "error");
                    }
                })
                .catch(err => {
                    showToast("Kết nối server thất bại!", "error");
                });
        });

        translationRequestForm.addEventListener('submit', (e) => {
            e.preventDefault();

            const novelTitle = document.getElementById('novel-title').value;
            const translationReason = document.getElementById('translation-reason').value;

            if (!novelTitle || !translationReason) {
                showToast("Vui lòng nhập đầy đủ thông tin!!", "error");
                return;
            }


            const formData = new FormData(translationRequestForm);
            // Show success message
            fetch('<?php echo base_url('/api/users/transrequest') ?>', {
                    method: 'POST',
                    body: formData
                })
                .then(res => res.json())
                .then(data => {
                    if (data.status === 'success') {
                        showToast("Yêu cầu dịch truyện đã được gửi!", "success");
                        translationRequestModal.classList.add('hidden');
                        translationRequestForm.reset();
                        document.getElementById('novel-img').src = '/public/uploads/novel/default';
                    } else {
                        showToast("Gửi yêu cầu thất bại!", "error");
                    }
                })
                .catch(err => {
                    showToast("Lỗi kết nối đến server", "error");
                });
            translationRequestModal.classList.add('hidden');
        });
        
        exchangeForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const value = document.getElementById('silver').value;
            const silver = parseInt(value, 10);
        
            if (silver % 500 !== 0) {
              showToast("Vui lòng nhập số xu chia hết cho 500", "error");
              return;
            }

            const formData = new FormData(exchangeForm);
            // Show success message
            fetch('<?php echo base_url('/api/users/exchange') ?>', {
                    method: 'POST',
                    body: formData
                })
                .then(res => res.json())
                .then(data => {
                    if (data.status === 'success') {
                        showToast(data.message, "success");
                        const silverUsed = parseInt(document.getElementById("silver").value, 10);
                        const rate = 500;
                        const goldGained = silverUsed / rate;
                    
                        // Lấy giá trị hiện tại trên UI
                        const labelSilver = document.getElementById("label-silver");
                        const labelGold = document.getElementById("label-gold");
                        const formSilver = document.getElementById("form-silver");
                        const formGold = document.getElementById("form-gold");
                        const receiveGold = document.getElementById("receive-gold");
                        const receiveSilver = document.getElementById("receive-silver");
                    
                        const currentSilver =  parseFloat(labelSilver.textContent.replace(/,/g, ""));
                        const currentGold = parseInt(labelGold.textContent.replace(/,/g, ""), 10);
                    
                        // Cập nhật lại số dư
                        const newSilver = currentSilver - silverUsed;
                        const newGold = currentGold + goldGained;
                        
                        labelSilver.textContent = newSilver.toLocaleString("en-US");
                        labelGold.textContent = newGold.toLocaleString("en-US");
                        formSilver.textContent = newSilver.toLocaleString("en-US");
                        formGold.textContent = newGold.toLocaleString("en-US");
                        receiveGold.textContent = newGold.toLocaleString("en-US");
                        receiveSilver.textContent = newSilver.toLocaleString("en-US");
                        
                        const silverInput = document.getElementById("silver");
                        const goldInput = document.getElementById("gold");
                        
                        // Gán lại max theo số bạc còn lại (đã loại bỏ dấu phẩy trước khi gán)
                        silverInput.max = newSilver.toFixed(1);
                        silverInput.setAttribute("oninvalid", `this.setCustomValidity('Xu bạc tối đa của bạn đang là ${newSilver.toLocaleString("en-US")}')`);
                        
                        goldInput.max = newGold.toFixed(1);
                        goldInput.setAttribute("oninvalid", `this.setCustomValidity('Xu vàng tối đa của bạn đang là ${newGold.toLocaleString("en-US")}')`);

                        exchangeModal.classList.add('hidden');
                        exchangeForm.reset();
                    } else {
                        showToast(data.message, "error");
                    }
                })
                .catch(err => {
                    showToast("Lỗi kết nối đến server", "error");
                });
            exchangeModal.classList.add('hidden');
        });
        
        receiveForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const value = document.getElementById('gold').value;
            const agreed = document.getElementById('receive-terms').checked;
            
            // Lấy các giá trị cần kiểm tra
            const bankSelect = document.getElementById('bank');
            const goldInput = document.getElementById('gold');
            const bankNumberInput = document.querySelector('input[name="bank_number"]:not([type="text"])');
            const bankOwnerInput = document.querySelector('input[name="bank_user"][type="text"]'); // chú ý: cả 2 input name đều là "bank_number", nên phân biệt bằng type

            // Kiểm tra dữ liệu
            if (!bankSelect.value || !goldInput.value || !bankNumberInput?.value || !bankOwnerInput?.value) {
                showToast("Bạn cần nhập đầy đủ thông tin!!!", "error");
                return; // dừng submit nếu lỗi
            }
            
            if (!agreed) {
                showToast("Bạn cần xác nhận đã cung cấp đúng thông tin", "error");
                return;
            }
            

            const formData = new FormData(receiveForm);
            const select = document.getElementById('bank');
            const selectedText = select.options[select.selectedIndex].text;
        
            // Thêm thủ công tên ngân hàng vào FormData
            formData.append('bankName', selectedText);
            // Show success message
            fetch('<?php echo base_url('/api/users/receive') ?>', {
                    method: 'POST',
                    body: formData
                })
                .then(res => res.json())
                .then(data => {
                    if (data.status === 'success') {
                        showToast(data.message, "success");
                    
                        // Lấy giá trị hiện tại trên UI
                        const labelGold = document.getElementById("label-gold");
                        const formGold = document.getElementById("form-gold");
                        const receiveGold = document.getElementById("receive-gold");
                    
                        const currentGold = parseInt(labelGold.textContent.replace(/,/g, ""), 10);
                    
                        // Cập nhật lại số dư
                        const newGold = data.gold;
                        
                        labelGold.textContent = newGold.toLocaleString("en-US");
                        formGold.textContent = newGold.toLocaleString("en-US");
                        receiveGold.textContent = newGold.toLocaleString("en-US");
                        
                        const goldInput = document.getElementById("gold");
                        
                        // Gán lại max theo số bạc còn lại (đã loại bỏ dấu phẩy trước khi gán)
                        goldInput.max = newGold;
                        goldInput.setAttribute("oninvalid", `this.setCustomValidity('Xu vangd tối đa của bạn đang là ${newGold.toLocaleString("en-US")}')`);

                        receiveModal.classList.add('hidden');
                        receiveForm.reset();
                    } else {
                        showToast(data.message, "error");
                    }
                })
                .catch(err => {
                    showToast("Lỗi kết nối đến server", "error");
                });
            receiveModal.classList.add('hidden');
        });
        
        auctionForm.addEventListener('submit', (e) => {
            e.preventDefault();
    
            const formData = new FormData(auctionForm);
    
            fetch('<?= base_url('api/users/auction')?>', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json()) // giả định response là JSON
            .then(data => {
                if (data.status == 'success') {
                    showToast("Tạo phiên đấu giá thành công!", "success");
                    // Reset form nếu muốn:
                    auctionForm.reset();
                    document.getElementById("selected-frame-id-auction").value = '';
                    // Đóng modal nếu cần
                    document.getElementById("auction-modal").classList.add("hidden");
                } else {
                    showToast(data.message || "Có lỗi xảy ra!", "error");
                }
            })
            .catch(error => {
                showToast("Có lỗi xảy ra khi gửi yêu cầu.", "error");
            });
        });
        
        <?php if($user['role'] == 'user' && $translators['data'] == null): ?>
            // Mở modal yêu cầu trơ thành dịch giả
            const translatorBtn = document.getElementById('translator-btn');
            const translatorModal = document.getElementById('translator-modal');
            const closeTranslatorModalButtons = document.querySelectorAll('.close-modal');
            
            closeTranslatorModalButtons.forEach(button => {
                button.addEventListener('click', () => {
                    translatorModal.classList.add('hidden');
                });
            });
    
            // Open VIP request modal
            translatorBtn.addEventListener('click', () => {
                translatorModal.classList.remove('hidden');
            });
    
            // Close modals when clicking outside
            translatorModal.addEventListener('click', (e) => {
                if (e.target === translatorModal) {
                    translatorModal.classList.add('hidden');
                }
            });
    
            // Form submission handling
            const translatorForm = document.getElementById('translator-form');
    
            translatorForm.addEventListener('submit', (e) => {
                e.preventDefault();
    
                const fullname = document.getElementById('fullname').value;
                const phone = document.getElementById('phone').value;
    
    
                if (!fullname || !phone) {
                        showToast("Vui lòng nhập đầy đủ thông tin!!", "error");
                    return;
                }
    
    
                const formData = new FormData(translatorForm);
                // Show success message
                fetch('<?php echo base_url('/api/users/translator') ?>', {
                        method: 'POST',
                        body: formData
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.status === 'success') {
                            showToast("Yêu cầu đã được gửi!", "success");
                            translatorModal.classList.add('hidden');
                            translatorBtn.remove();
                            translatorForm.reset();
                        } else {
                            showToast("Gửi yêu cầu thất bại!", "error");
                        }
                    })
                    .catch(err => {
                        showToast("Lỗi kết nối đến server", "error");
                    });
                translatorModal.classList.add('hidden');
            });
        <?php endif; ?>

        //Gửi các form thay đổi
        document.addEventListener("DOMContentLoaded", () => {

            // ✅ Form: cập nhật thông tin cá nhân
            const infoForm = document.getElementById("user-profile-form");
            if (infoForm) {
                infoForm.addEventListener("submit", function(e) {
                    e.preventDefault();
                    const formData = new FormData(infoForm);

                    fetch("<?php echo base_url('/api/users/update') ?>", {
                            method: "POST",
                            body: formData,
                        })
                        .then(res => res.json())
                        .then(data => {
                            if (data.status === 'success') {
                                showToast("Cập nhật thành công!", "success");
                            } else {
                                showToast(data.message || "Có lỗi xảy ra.", "error");
                            }
                        })
                        .catch(err => {
                            console.error(err);
                            showToast("Lỗi kết nối tới server.", "error");
                        });
                });
            }

            // ✅ Form: đổi mật khẩu
            const passwordForm = document.getElementById("change-password-form");
            if (passwordForm) {
                passwordForm.addEventListener("submit", function(e) {
                    e.preventDefault();
                    const formData = new FormData(passwordForm);

                    fetch("/api/users/update", {
                            method: "POST",
                            body: formData,
                        })
                        .then(res => res.json())
                        .then(data => {
                            if (data.status === 'success') {
                                showToast("Đổi mật khẩu thành công!", "success");
                                passwordForm.reset();
                            } else {
                                showToast(data.message || "Đổi mật khẩu thất bại.", "error");
                            }
                        })
                        .catch(err => {
                            console.error(err);
                            showToast("Lỗi kết nối tới server.", "error");
                        });
                });
            }

            // ✅ Gửi frame khi chọn avatar
            const avatarInput = document.getElementById("avatar-upload");
            const previewImage = document.getElementById("preview-image");
            const avatarModal = document.getElementById("avatar-modal");
            const avatarForm = document.getElementById("avatar-form");



            // 🖼 Xem trước ảnh khi chọn file
            avatarInput.addEventListener("change", function() {
                const file = this.files[0];
                if (file) {
                    previewImage.src = URL.createObjectURL(file);
                }
            });

            // 📤 Gửi form khi submit (bấm "Lưu thay đổi")
            avatarForm.addEventListener("submit", function(e) {
                e.preventDefault();

                const formData = new FormData(avatarForm);
                const fileInput = avatarInput.files[0];

                if (!fileInput) {
                    showToast("Vui lòng chọn ảnh trước khi lưu.", "error");
                    return;
                }

                fetch("<?php echo base_url('/api/users/update') ?>", {
                        method: "POST",
                        body: formData
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.status === 'success') {
                            showToast("Cập nhật avatar thành công!", "success");
                            avatarModal.classList.add("hidden");
                            setTimeout(() => location.reload(), 1000); // reload sau 1s
                        } else {
                            showToast(data.message || "Thất bại khi cập nhật avatar.", "error");
                        }
                    })
                    .catch(() => {
                        showToast("Lỗi kết nối tới server.", "error");
                    });
            });
        });
        document.addEventListener("DOMContentLoaded", () => {
            const form = document.getElementById("user-profile-form");
            const saveBtn = document.getElementById("save-profile-btn");

            // Lấy tất cả các input trong form
            const inputs = Array.from(form.querySelectorAll("input"));

            // Lưu giá trị gốc ban đầu
            const originalValues = {};
            inputs.forEach(input => {
                originalValues[input.name] = input.value;
            });

            // Theo dõi thay đổi
            form.addEventListener("input", () => {
                let hasChanged = false;

                inputs.forEach(input => {
                    if (input.value !== originalValues[input.name]) {
                        hasChanged = true;
                    }
                });

                if (hasChanged) {
                    saveBtn.removeAttribute("disabled");
                    saveBtn.classList.remove("opacity-50", "cursor-not-allowed");
                } else {
                    saveBtn.setAttribute("disabled", "disabled");
                    saveBtn.classList.add("opacity-50", "cursor-not-allowed");
                }
            });
        });
    </script>
    
    <!--Handle Share Popup-->
    <script>
        $(document).ready(function() {
            $('#openSharePopup').click(function() {
                $('#sharePopup').removeClass('hidden');
            });
    
            $('#closeSharePopup').click(function() {
                $('#sharePopup').addClass('hidden');
            });
            
            // Khi click ra ngoài popup
            $('#sharePopup').click(function(e) {
              if (e.target.id === 'sharePopup') {
                $('#sharePopup').addClass('hidden');
              }
            });
    
            $('#shareNoteBtn').click(function() {
                let content = $('#noteContent').val().trim();
                if (content === "") {
                    showToast("Vui lòng nhập nội dung.", "error");
                    return;
                }
    
                $.ajax({
                    url: '/api/users/note',
                    method: 'POST',
                    data: { content: content },
                    success: function(data) {
                        if(data.status == 'success'){
                            showToast(data.message || "Đã đăng trạng thái thành công.", "success");
                            
                            // Reset ô nhập popup
                            $('#noteContent').val('');
                            $('#charCount').text('0/50');
                            
                            // Hiển thị ra ô chính
                            $('#note-container').removeClass('hidden');
                            $('#note-content').val(data.note).attr('data-id', data.id);
                            $('.delete-note').attr('data-id', data.id);
                            
                            // Đóng popup
                            $('#sharePopup').addClass('hidden');
                        } else {
                            showToast(data.message, "error");
                        }
                        
                    },
                    error: function() {
                        showToast("Có lỗi xảy ra. Vui lòng thử lại.", "error");
                    }
                });
            });
        });
        
        document.addEventListener('DOMContentLoaded', function() {
            const noteInput = document.getElementById('noteContent');
            const charCount = document.getElementById('charCount');
        
            noteInput.addEventListener('input', function() {
                charCount.textContent = noteInput.value.length + "/50";
            });
        });
    </script>
    
    <!--Delete Note -->
    <script>
        $(function(){
            let selectedId = null;
        
            // 1) Click nút Xóa → show modal, lưu ID
            $('.delete-note').on('click', function(){
                selectedId = $(this).data('id');
                $('#delete-note-modal').removeClass('hidden');
            });
        
            // 2) Đóng modal
            $('#close-delete-note-modal').on('click', function(){
                $('#delete-note-modal').addClass('hidden');
                selectedId = null;
            });
        
            // 3) Confirm Xóa → AJAX
            $('#submit-delete-note-modal').on('click', function(){
                if (!selectedId) return;
        
                $.ajax({
                url: '/api/users/deleteNote/' + selectedId,  // URL API
                type: 'GET',       // hoặc 'POST' / 'DELETE' tùy API của bạn
                dataType: 'json',
                success: function(res){
                    if (res.status == 'success') {
                        // 1) đóng modal
                        $('#delete-note-modal').addClass('hidden');
                        
                        // 2) remove dòng <tr> chứa nút vừa xóa
                        $('.delete-note').closest('.note-container').remove();
                        
                        selectedId = null;
                        
                        showToast(res.message || "Xóa trạng thái thành công!!!", "success");
                    } else {
                        showToast(res.message || "Có lỗi xảy ra!!!", "error");
                    }
                },
                error: function(xhr, status){
                    showToast("Lỗi kết nối đến server.", "error");
                }
                });
            });
        });
    </script>
    
    <!--Handle user buy frame -->
    <script>
        const maxFrameAllowed = <?= (int)$user['vip']; ?>;
        
        document.addEventListener("DOMContentLoaded", () => {
            const frameOptions = document.querySelectorAll(".frame-option");
            const userLevel = <?= (int)$user['level']; ?>;
            let selectedFrameInfo = {};
        
            frameOptions.forEach(option => {
                option.addEventListener("click", () => {
                    const selectedFrame = option.dataset.frame;
                    const isOwned = option.dataset.owned === '1';
                    const type = option.dataset.type;
                    const price = option.dataset.price || 0;
                    const requiredLevel = parseInt(option.dataset.requiredLevel) || 0;
        
                    if (!isOwned) {
                        if (userLevel < requiredLevel) {
                            showToast(`Khung này yêu cầu đạt level ${requiredLevel} để mở khóa.`, "error");
                            return;
                        }
        
                        if (type === 'purchased') {
                            selectedFrameInfo = { frame: selectedFrame, price, option }; // lưu lại để xử lý sau
                            showBuyModal(`Bạn có muốn mua khung này với giá <span class="text-yellow-500 font-semibold">${price} xu bạc</span> không?`);
                            return;
                        }
                        
                        if (type === 'event') {
                            if (price > 0) {
                                selectedFrameInfo = { frame: selectedFrame, price, option }; // lưu lại để xử lý sau
                                showBuyModal(`Bạn có muốn mua khung này với giá <span class="text-yellow-500 font-semibold">${price} xu bạc</span> không?`);
                                return;
                            } else {
                                showToast("Nhận khung này thông qua sự kiện.", "info");
                                return;
                            }
                        }
        
                        showToast("Bạn chưa sở hữu khung này.", "error");
                        return;
                    }
        
                    // Nếu đã sở hữu, gửi chọn khung
                    changeFrame(selectedFrame, option);
                });
            });
        
            function changeFrame(frame, option) {
                fetch('/api/users/frame', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: 'frame=' + encodeURIComponent(frame)
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status === "success") {
                        showToast(data.message || "Đã thay đổi khung.", "success");
                        updateUI(option);
                        
                        setTimeout(() => {
                            location.reload();
                        }, 2000)
                    } else {
                        showToast(data.message || "Không thể thay đổi khung.", "error");
                    }
                })
                .catch(() => {
                    showToast("Có lỗi xảy ra khi gửi yêu cầu.", "error");
                });
            }
        
            function updateUI(option) {
                document.querySelectorAll(".frame-option").forEach(opt => {
                    opt.classList.remove("active");
                    const imgWrapper = opt.querySelector("div.w-full");
                    if (imgWrapper) {
                        imgWrapper.classList.remove("border-primary");
                        imgWrapper.classList.add("border-black");
                    }
                    const dot = opt.querySelector(".frame-active-dot");
                    if (dot) dot.classList.add("hidden");
                });
        
                option.classList.add("active");
                const img = option.querySelector("div.w-full");
                if (img) {
                    img.classList.remove("border-black");
                    img.classList.add("border-primary");
                }
                const dot = option.querySelector(".frame-active-dot");
                if (dot) dot.classList.remove("hidden");
            }
        
            function showBuyModal(message) {
                document.getElementById('buy-title').innerHTML = message; // <== dùng innerHTML để giữ thẻ <span>
                document.getElementById('buy-modal').classList.remove('hidden');
            }
        
            document.getElementById('close-buy-modal').addEventListener('click', () => {
                document.getElementById('buy-modal').classList.add('hidden');
            });
        
            document.getElementById('submit-buy-modal').addEventListener('click', () => {
                // Gửi mua frame
                fetch('<?= base_url('/api/users/buy')?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: 'frame=' + encodeURIComponent(selectedFrameInfo.frame)
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status === "success") {
                        showToast(data.message || "Mua thành công.", "success");
                        changeFrame(selectedFrameInfo.frame, selectedFrameInfo.option);
                    } else {
                        showToast(data.message || "Không thể mua khung.", "error");
                    }
                    document.getElementById('buy-modal').classList.add('hidden');
                })
                .catch(() => {
                    showToast("Có lỗi xảy ra khi mua khung.", "error");
                    document.getElementById('buy-modal').classList.add('hidden');
                });
            });
        });
        </script>

    <!--Remove novel from content (saved/history)-->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('.remove-novel').forEach(button => {
                button.addEventListener('click', (e) => {
                    const target = e.target;

                    if (target && target.classList.contains('remove-novel')) {
                        e.preventDefault();
                        e.stopPropagation(); // ✅ Ngăn click lan lên thẻ cha

                        const novelId = target.dataset?.id?.trim();
                        if (!novelId) return;

                        const wrapper = target.closest('[id^="novel-"]');
                        if (wrapper) {
                            wrapper.remove();

                            const label = document.getElementById('label-saved');
                            if (label) {
                                let current = parseInt(label.textContent.trim(), 10);
                                if (!isNaN(current) && current > 0) {
                                    label.textContent = current - 1;
                                }
                            }
                        }

                        // ✅ Hàm fetch có retry
                        function fetchWithRetry(url, options = {}, retries = 5, delay = 1000) {
                            return fetch(url, options).then(response => {
                                if (!response.ok) {
                                    if (retries > 0) {
                                        return new Promise(resolve => setTimeout(resolve, delay))
                                            .then(() => fetchWithRetry(url, options, retries - 1, delay));
                                    }
                                    throw new Error(response.statusText);
                                }
                                return response.json();
                            }).catch(error => {
                                if (retries > 0) {
                                    return new Promise(resolve => setTimeout(resolve, delay))
                                        .then(() => fetchWithRetry(url, options, retries - 1, delay));
                                }
                                throw error;
                            });
                        }

                        fetchWithRetry('/api/novel/content/saved/' + novelId, {}, 5, 1000)
                        .then(data => {
                            console.log("API response:", data);
                        })
                        .catch(error => {
                            console.error("Fetch thất bại sau 5 lần:", error);
                            showToast("Có lỗi khi lưu truyện!", "error");
                        });
                    }
                });
            });
        });

        //validate vip
        const currentVip = <?= isset($user['vip']) ? (int)$user['vip'] : 0 ?>;

        document.addEventListener('DOMContentLoaded', function () {
            const select = document.getElementById('vip-level');
    
            // ✅ Kiểm tra trước khi dùng
            if (!select) return;
    
            // Vô hiệu hóa các option <= currentVip
            Array.from(select.options).forEach(option => {
                const level = parseInt(option.value);
                if (level <= currentVip) {
                    option.disabled = true;
                }
            });
    
            // Tự động chọn option hợp lệ đầu tiên
            for (let option of select.options) {
                if (!option.disabled) {
                    option.selected = true;
                    break;
                }
            }
    
            // Nếu không còn option nào để chọn
            if (select.selectedIndex === -1) {
                select.innerHTML = '<option disabled selected>Không còn mức VIP để nâng</option>';
            }
        });
    </script>
    
    <!-- Handle Change Background Color + Reset -->
    <script>
        const circles = document.querySelectorAll('[data-color]');
        const body = document.body;
        
        const colors = [
            'bg-white',
            'bg-blue-100', 'bg-blue-200', 'bg-blue-300', 'bg-blue-700', 'bg-blue-800', 'bg-blue-900',
            'bg-red-100', 'bg-red-200', 'bg-red-300', 'bg-red-700', 'bg-red-800', 'bg-red-900',
            'bg-purple-100', 'bg-purple-200', 'bg-purple-300', 'bg-purple-700', 'bg-purple-800', 'bg-purple-900',
            'bg-yellow-100', 'bg-yellow-200', 'bg-yellow-300', 'bg-yellow-700', 'bg-yellow-800', 'bg-yellow-900',
            'bg-green-100', 'bg-green-200', 'bg-green-300', 'bg-green-700', 'bg-green-800', 'bg-green-900',
            'bg-gray-100', 'bg-gray-200', 'bg-gray-300', 'bg-gray-700', 'bg-gray-800', 'bg-gray-900', 'bg-dark', 'bg-[#1e1e1e]',
            'bg-neutral-100', 'bg-neutral-200', 'bg-neutral-300', 'bg-neutral-700', 'bg-neutral-800', 'bg-neutral-900'
        ];
        
        const darkBackgrounds = [
            'bg-blue-700', 'bg-blue-800', 'bg-blue-900',
            'bg-red-700', 'bg-red-800', 'bg-red-900',
            'bg-purple-700', 'bg-purple-800', 'bg-purple-900',
            'bg-yellow-700', 'bg-yellow-800', 'bg-yellow-900',
            'bg-green-700', 'bg-green-800', 'bg-green-900',
            'bg-gray-700', 'bg-gray-800', 'bg-gray-900',
            'bg-neutral-700', 'bg-neutral-800', 'bg-neutral-900'
        ];
        
        // Set lưu tất cả element cần đổi
        const allElements = document.querySelectorAll('*');
        const elementsToChange = new Set();
        const originalClasses = new Map();
        
        // Chọn element có class bg ban đầu, lưu class
        allElements.forEach(el => {
            if (el.hasAttribute('data-color')) return;
            if (colors.some(color => el.classList.contains(color))) {
                elementsToChange.add(el);
            }
        });
        
        // Thêm body
        elementsToChange.add(body);
        
        // Đồng thời lưu class ban đầu của chính nó + tất cả con cháu
        elementsToChange.forEach(el => {
            originalClasses.set(el, el.className);
            el.querySelectorAll('*').forEach(child => {
                originalClasses.set(child, child.className);
            });
        });
        
        function applyTheme(currentColor) {
            elementsToChange.forEach(el => {
                // Xoá bg cũ
                colors.forEach(c => el.classList.remove(c));
                el.classList.add(currentColor);
        
                // Đổi text cho con cháu
                el.querySelectorAll('*').forEach(child => {
                    child.classList.remove('text-white', 'text-gray-300', 'text-dark', 'text-black');
                    if (darkBackgrounds.includes(currentColor)) {
                        child.classList.add('text-white');
                    } else {
                        child.classList.add('text-gray-800');
                    }
                });
        
                // Và chính el
                el.classList.remove('text-white', 'text-gray-300', 'text-dark', 'text-black');
                if (darkBackgrounds.includes(currentColor)) {
                    el.classList.add('text-white');
                } else {
                    el.classList.add('text-gray-800');
                }
            });
        }
        
        // Click đổi theme
        circles.forEach(circle => {
            circle.addEventListener('click', () => {
                const currentColor = circle.getAttribute('data-color');
                applyTheme(currentColor);
                document.cookie = `themeColor=${currentColor}; path=/; max-age=31536000`;
            });
        });
        
        // Click reset
        const resetBtn = document.getElementById('reset-theme');
        if (resetBtn) {
            resetBtn.addEventListener('click', () => {
                originalClasses.forEach((classes, el) => {
                    el.className = classes;
                });
                document.cookie = "themeColor=; path=/; max-age=0";
            });
        }
        
        // Áp dụng cookie
        function getCookie(name) {
            const value = `; ${document.cookie}`;
            const parts = value.split(`; ${name}=`);
            if (parts.length === 2) return parts.pop().split(';').shift();
        }
        
        const savedColor = getCookie('themeColor');
        if (savedColor) {
            applyTheme(savedColor);
        }
        </script>
        
    <!--Load tất cả ngân hàng-->
    <script>
        const bankShortNames = {
      "VCB": "Vietcombank",
      "CTG": "VietinBank",
      "BIDV": "BIDV",
      "MB": "MB Bank",
      "TCB": "Techcombank",
      "ACB": "ACB",
      "OCB": "OCB",
      "VPB": "VPBank",
      "TPB": "TPBank",
      "STB": "Sacombank",
      "HDB": "HDBank",
      "VIB": "VIB",
      "MSB": "MSB",
      "SHB": "SHB",
      "PGB": "PGBank",
      "NAB": "Nam A Bank",
      "BVB": "Bac Viet Bank",
      "SCB": "SCB",
      "IVB": "Indovina Bank",
      "ABB": "ABBank",
      "LPB": "LienVietPostBank",
      "BAB": "Bac A Bank",
      "VAB": "VietABank",
      "OJB": "OceanBank",
      "SGB": "SaigonBank",
      "VBB": "VietBank",
      "NVB": "Navibank",
      "EIB": "Eximbank",
      "KLB": "KienLongBank",
      "DAB": "DongA Bank",
      "GPB": "GPBank",
      "WLB": "Woori Bank",
      "HSB": "HSBC Vietnam",
      "LPB": "LienVietPostBank",
      "SGB": "Saigonbank",
      "SCB": "SCB",
      "SHB": "SHB",
      "VPB": "VPBank",
      "TPB": "TPBank",
      "MSB": "MSB",
      "VIB": "VIB",
      "ABB": "ABBank",
      "BIDV": "BIDV",
      "CTG": "VietinBank",
      "VCB": "Vietcombank",
      "ACB": "ACB",
      "Techcombank": "Techcombank", // thêm nếu api trả về tên thay vì code
      // Bạn có thể bổ sung thêm nếu phát hiện mã nào mới
    };


    async function loadBanks() {
      const select = document.getElementById('bank');
      try {
        const response = await fetch('https://api.vietqr.io/v2/banks');
        if (!response.ok) throw new Error('Không thể tải danh sách ngân hàng');
        const data = await response.json();

        if (data.code !== "00" || !Array.isArray(data.data)) {
          throw new Error('Dữ liệu ngân hàng không hợp lệ');
        }

        const banks = data.data;
        
        banks.sort((a, b) => {
          const nameA = (a.shortName || a.name).toUpperCase();
          const nameB = (b.shortName || b.name).toUpperCase();
          if (nameA < nameB) return -1;
          if (nameA > nameB) return 1;
          return 0;
        });

        // Xóa option cũ và thêm option mặc định
        select.innerHTML = '<option value="" disabled selected>Vui lòng chọn ngân hàng</option>';

        banks.forEach(bank => {
          const option = document.createElement('option');
          option.value = bank.code;
          // Hiển thị shortName nếu có, hoặc fallback về name đầy đủ
          option.textContent = bank.shortName || bank.name;
          select.appendChild(option);
        });
        select.insertAdjacentHTML("beforeend", `<option value="other">Ngân hàng khác</option>`);
      } catch (error) {
        select.innerHTML = `<option value="" disabled selected>${error.message}</option>`;
        console.error(error);
      }
    }

    loadBanks();
  </script>
  
    <!--Handle Show/Hidden Request Button -->
    <script>
        let isOpen = true;
        
        function toggleContent() {
            const content = document.getElementById('content');
            const button = document.getElementById('toggleBtn');
        
            if (isOpen) {
              content.style.height = content.scrollHeight + 'px';
              requestAnimationFrame(() => {
                content.style.height = '0px';
              });
              button.textContent = 'Hiện thị';
            } else {
                content.style.height = 'auto';
                const height = content.scrollHeight;
                content.style.height = '0px';
                requestAnimationFrame(() => {
                    content.style.height = height + 'px';
                });
                setTimeout(() => {
                    content.style.height = 'auto';
                }, 500);
                button.textContent = 'Ẩn bớt';
            }
        
            isOpen = !isOpen;
        }
        
        // Đảm bảo nội dung hiện đúng lúc ban đầu
        window.addEventListener('DOMContentLoaded', () => {
            const content = document.getElementById('content');
            content.style.height = 'auto';
        });
    </script>
    
    <!--Delete Request -->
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
        
            // 3) Confirm Xóa → AJAX
            $('#submit-delete-modal').on('click', function(){
                if (!selectedId) return;
        
                $.ajax({
                url: '/api/users/deleteRequest/' + selectedId + '/' + type,  // URL API
                type: 'GET',       // hoặc 'POST' / 'DELETE' tùy API của bạn
                dataType: 'json',
                success: function(res){
                    if (res.status == 'success') {
                    // 1) đóng modal
                    $('#delete-modal').addClass('hidden');
                    // 2) remove dòng <tr> chứa nút vừa xóa
                    $('.delete-btn[data-id="'+selectedId+'"]')
                        .closest('.request')
                        .remove();
                        selectedId = null;
                        
                        if(type == 'receive'){
                            // Lấy giá trị hiện tại trên UI
                            const labelGold = document.getElementById("label-gold");
                            const formGold = document.getElementById("form-gold");
                            const receiveGold = document.getElementById("receive-gold");
                        
                            const currentGold = parseInt(labelGold.textContent.replace(/,/g, ""), 10);
                        
                            // Cập nhật lại số dư
                            const newGold = res.data.gold;
                            
                            labelGold.textContent = newGold.toLocaleString("en-US");
                            formGold.textContent = newGold.toLocaleString("en-US");
                            receiveGold.textContent = newGold.toLocaleString("en-US");
                            
                            const goldInput = document.getElementById("gold");
                            
                            // Gán lại max theo số bạc còn lại (đã loại bỏ dấu phẩy trước khi gán)
                            goldInput.max = newGold;
                            goldInput.setAttribute("oninvalid", `this.setCustomValidity('Xu vàng tối đa của bạn đang là ${newGold.toLocaleString("en-US")}')`);
                        }
                        
                        
                        showToast("Xóa thành công!!!", "success");
                    } else {
                        showToast("Có lỗi xảy ra!!!", "error");
                    }
                },
                error: function(xhr, status){
                    showToast("Lỗi kết nối đến server.", "error");
                }
                });
            });
        });
    </script>
    
    <!--Copy Userkey-->
    <script>
        document.getElementById('userKey').addEventListener('click', function () {
            const key = this.dataset.key;
        
            navigator.clipboard.writeText(key)
                .then(() => {
                    showToast("Đã sao chép mã giới thiệu: #" + key, "success");
                })
                .catch(err => {
                    showToast("Không thể sao chép: #" + err, "error");
                });
        });
    </script>
    
    <!--Handle Auction -->
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const frameOptions = document.querySelectorAll(".frame-auction");
            const hiddenInput = document.getElementById("selected-frame-id-auction");
        
            frameOptions.forEach(option => {
                option.addEventListener("click", () => {
                    // Bỏ active tất cả frame
                    frameOptions.forEach(opt => {
                        opt.classList.remove("active");
        
                        const imgWrapper = opt.querySelector("div.w-full");
                        if (imgWrapper) {
                            imgWrapper.classList.remove("border-primary");
                            imgWrapper.classList.add("border-black");
                        }
        
                        const activeDot = opt.querySelector(".frame-active-dot");
                        if (activeDot) {
                            activeDot.classList.add("hidden");
                        }
                    });
        
                    // Kích hoạt frame được chọn
                    option.classList.add("active");
        
                    const selectedWrapper = option.querySelector("div.w-full");
                    if (selectedWrapper) {
                        selectedWrapper.classList.remove("border-black");
                        selectedWrapper.classList.add("border-primary");
                    }
        
                    const selectedDot = option.querySelector(".frame-active-dot");
                    if (selectedDot) {
                        selectedDot.classList.remove("hidden");
                    }
        
                    // Gán ID frame được chọn vào input hidden
                    const selectedId = option.getAttribute("data-frame");
                    hiddenInput.value = selectedId;
                });
            });
        });
        </script>


</body>

</html>