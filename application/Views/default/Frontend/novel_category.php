<?php

namespace System\Libraries;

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
            'url'           => base_url('the-loai/' . htmlspecialchars($slug)),
            'type'          => 'website'
        ]
    ]);
?>

<body class="chapter-dropdown overflow-x-hidden inset-0 bg-[#1e1e1e] z-0">
    <!-- Header -->
    <?php
        Render::block('header', ['layout' => 'default']);
    ?>

    <style>
        .novel-card {
            transition: transform 0.3s ease;
        }

        .novel-card:hover {
            transform: translateY(-5px);
        }

        .category-tag {
            transition: all 0.3s ease;
        }

        .category-tag:hover,
        .category-tag.active {
            background-color: #8ec5fc;
            color: white;
        }

        .filter-dropdown {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
        }

        .filter-dropdown.open {
            max-height: fit-content;
        }

        .pagination-btn.active {
            background-color: #8ec5fc;
            color: white;
        }

        .filter-options {
            transition: all 0.3s ease;
        }

        .filter-options.collapsed .hidden-option {
            display: none;
        }

        @media (max-width: 1280px) {
            .filter-sidebar {
                position: fixed;
                top: 0;
                left: -100%;
                width: 100%;
                height: 100%;
                z-index: 50;
                transition: left 0.3s ease;
            }

            .filter-sidebar.open {
                left: 0;
            }

            .filter-overlay {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background-color: rgba(0, 0, 0, 0.5);
                z-index: 40;
                opacity: 0;
                pointer-events: none;
                transition: opacity 0.3s ease;
            }

            .filter-overlay.open {
                opacity: 1;
                pointer-events: auto;
            }
        }
    </style>

    <div class="mx-auto px-8 py-8">
        <h1 class="text-3xl font-bold text-white mb-6">Thể loại truyện tranh</h1>

        <!-- Filter and Results -->
        <div class="flex flex-col xl:flex-row gap-6">
            <!-- Filter Sidebar (Desktop) -->
            <div class="hidden xl:block w-full xl:w-1/4 2xl:w-1/5">
                <div class="bg-white/15 rounded-lg p-4 sticky top-24 rounded-xl">
                    <h2 class="text-xl font-semibold text-white mb-4">Bộ lọc</h2>
                    <div class="mb-4">
                        <div class="flex justify-between items-center cursor-pointer" onclick="toggleFilter('categories-filter')">
                            <h3 class="font-medium text-white">Thể loại</h3>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-200 filter-toggle" fill="none" viewBox="0 0 24 24" stroke="currentColor" data-target="categories-filter">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </div>
                        <div class="filter-dropdown open mt-2" id="categories-filter">
                            <div class="filter-options collapsed" id="categories-options">
                                <?php $count = 1; ?>
                                <?php foreach ($data['categories'] as $category): ?>
                                    <label class="flex items-center mb-2 <?= $count > 11 ? 'hidden-option' : '' ?>">
                                        <a href="<?= cat_url($category['slug']); ?>">
                                            <span class="ml-2 <?= $category['slug'] == $slug ? 'text-primary' : 'text-gray-200'; ?>"><?= htmlspecialchars($category['name']) ?></span>
                                        </a>
                                    </label>
                                    <?php $count++; ?>
                                <?php endforeach; ?>
                            </div>
                            <button type="button" class="text-primary text-sm mt-2" onclick="toggleShowMore('categories-options')">Mở rộng</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Mobile Filter Button -->
            <div class="xl:hidden mb-4">
                <button id="mobile-filter-btn" class="w-full bg-[#1e1e1e] hover:bg-dark/20 text-white border py-2 rounded-lg transition flex items-center justify-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path>
                    </svg>
                    Bộ lọc
                </button>
            </div>

            <!-- Filter Overlay (Mobile) -->
            <div class="filter-overlay"></div>

            <!-- Filter Sidebar (Mobile) -->
            <div class="filter-sidebar chapter-dropdown bg-dark h-full overflow-y-auto xl:hidden">
                <div class="p-4">
                    <div class="flex justify-between items-center mb-4">
                        <h2 class="text-xl font-semibold text-white">Bộ lọc</h2>
                        <button id="close-filter-btn" class="text-white hover:text-primary">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>

                    <!-- Mobile Filters -->
                    <!-- Categories Filter -->
                    <div class="mb-4">
                        <div class="flex justify-between items-center cursor-pointer" onclick="toggleFilter('mobile-categories-filter')">
                            <h3 class="font-medium text-white">Thể loại</h3>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-200 filter-toggle" fill="none" viewBox="0 0 24 24" stroke="currentColor" data-target="mobile-categories-filter">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </div>
                        <div class="filter-dropdown open mt-2" id="mobile-categories-filter">
                            <div class="filter-options collapsed grid grid-cols-2 md:grid-cols-3 gap-2" id="mobile-categories-options">
                                <?php $count = 1; ?>
                                <?php foreach ($data['categories'] as $category): ?>
                                    <label class="flex items-center mb-2 <?= $count > 18 ? 'hidden-option' : ''?>">
                                        <a href="<?= cat_url($category['slug']); ?>">
                                            <span class="ml-2 text-gray-200"><?= htmlspecialchars($category['name']) ?></span>
                                        </a>
                                    </label>
                                    <?php $count++; ?>
                                <?php endforeach; ?>
                            </div>
                            <button type="button" class="text-primary text-sm mt-2" onclick="toggleShowMore('mobile-categories-options')">Mở rộng</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Results Section -->
            <div class="w-full xl:w-3/4 2xl:w-4/5">
                <!-- Sort and View Options -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-start p-4 rounded-lg bg-white/15">
                <!-- FORM (chiếm 2 cột trên md) -->
              <div class="md:col-span-2">
                <form id="search-form" action="/tim-kiem" method="GET" class="grid grid-cols-1 gap-4">
                  <!-- Input search -->
                  <input
                    type="text"
                    name="q"
                    value=""
                    placeholder="Tìm truyện..."
                    class="w-full px-4 py-2 rounded-md bg-white/40 text-white placeholder-gray-400 border border-gray-700 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-opacity-50 transition"
                  />
                  <input name="category" type="hidden" value="<?= htmlspecialchars($slug) ?>">
            
                  <!-- Dropdown + Button chung 1 hàng trên md, stacked trên sm -->
                  <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <!-- Dropdown custom -->
                    <div class="relative">
                        <input type="hidden" name="sort" id="sort-input" />
                        <button type="button" onclick="toggleDropdown()"
                            class="w-full flex justify-between items-center px-4 py-2 rounded-md bg-gray-300 text-dark border border-gray-700 hover:border-primary transition">
                            <span id="sort-label" class="truncate">
                                Sắp xếp theo
                            </span>
                            <i class="fa-solid fa-chevron-down text-sm ml-2"></i>
                        </button>
                        <ul id="sort-dropdown"
                            class="absolute left-0 right-0 mt-1 bg-gray-300 text-dark border border-gray-700 rounded-md shadow-lg hidden z-10">
                            <li class="px-4 py-2 hover:bg-primary hover:text-white cursor-pointer"
                                onclick="selectSort('name','Tên A-Z')">
                                Tên A-Z
                            </li>
                            <li class="px-4 py-2 hover:bg-primary hover:text-white cursor-pointer"
                                onclick="selectSort('views','Lượt xem')">
                                Lượt xem
                            </li>
                            <li class="px-4 py-2 hover:bg-primary hover:text-white cursor-pointer"
                                onclick="selectSort('updated','Mới cập nhật')">
                                Mới cập nhật
                            </li>
                        </ul>
                    </div>
                    
                    <div class="relative">
                      <input type="hidden" name="status" id="status-input" />
                      <button type="button" onclick="toggleDropdownStatus()"
                        class="w-full flex justify-between items-center px-4 py-2 rounded-md bg-gray-300 text-dark border border-gray-700 hover:border-primary transition">
                        <span id="status-label" class="truncate">
                            Trạng thái
                        </span>
                        <i class="fa-solid fa-chevron-down text-sm ml-2"></i>
                      </button>
                      <ul id="status-dropdown"
                          class="absolute left-0 right-0 mt-1 bg-gray-300 text-dark border border-gray-700 rounded-md shadow-lg hidden z-10">
                        <li class="px-4 py-2 hover:bg-primary hover:text-white cursor-pointer"
                            onclick="selectStatus('completed','Completed')">
                          Completed
                        </li>
                        <li class="px-4 py-2 hover:bg-primary hover:text-white cursor-pointer"
                            onclick="selectStatus('ongoing','Ongoing')">
                          Ongoing
                        </li>
                      </ul>
                    </div>
            
                    <!-- Button tìm kiếm -->
                    <button
                      type="submit"
                      class="w-full px-6 py-2 bg-primary text-white rounded-md hover:bg-primary/90 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-opacity-50 transition"
                    >
                      Tìm kiếm
                    </button>
                  </div>
                </form>
              </div>
            
              <!-- VIEW -->
              <div class="flex items-center justify-end gap-4 pt-2 sm:pt-0">
                <span class="text-gray-300 whitespace-nowrap">View:</span>
                <div class="flex gap-2">
                  <button onclick="setViewMode('grid')" id="grid-btn" class="bg-primary text-white p-1 rounded">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
                        </svg>
                    </button>
                     <button onclick="setViewMode('list')" id="list-btn" class="bg-dark hover:bg-darkgray text-white p-1 rounded">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                </div>
              </div>
            </div>


                
                <!-- Results Grid -->
                <?php
                Render::block(
                    'list',
                    [
                        'layout' => 'list',
                        'fields' => 'id, name, slug, thumb_url, latest_chapter, view_count, view_fake, slug_categories, status, created_role, updated_at, categories',
                        // 'where' => "FIND_IN_SET(?, REPLACE(slug_categories, ' ', '')) > 0",
                        'where' => "CONCAT(',', REPLACE(slug_categories, ' ', ''), ',') LIKE CONCAT('%,', ?, ',%') AND status = ?",
                        'params' => [$slug, 'active'],
                        'orderby' => 'updated_at DESC',
                        'limit' => 42,
                        'paged' => $paged,
                        'title' => 'Thể loại truyện: <span class="text-primary">' . $curentCategory['name'] . '</span>',
                        'show_read_more' => false,
                        'show_pagination' => true,
                        'slug_pagination' => cat_url($slug),
                        'show_list' => true,
                    ]
                );
                ?>
            </div>
        </div>
    </div>




    <!-- Footer -->

    <?php
    Render::block('footer', ['layout' => 'default']);
    ?>

    <!--//change layout -->


    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Toggle filter sections
            window.toggleFilter = function(id) {
                const filterDropdown = document.getElementById(id);
                filterDropdown.classList.toggle('open');

                // Toggle arrow icon
                const toggleIcon = document.querySelector(`[data-target="${id}"]`);
                if (filterDropdown.classList.contains('open')) {
                    toggleIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" />';
                } else {
                    toggleIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />';
                }
            };

            // Toggle show more/less for filter options
            window.toggleShowMore = function(id) {
                const optionsContainer = document.getElementById(id);
                optionsContainer.classList.toggle('collapsed');

                const button = optionsContainer.nextElementSibling;
                if (optionsContainer.classList.contains('collapsed')) {
                    button.textContent = 'Mở rộng';
                } else {
                    button.textContent = 'Thu gọn';
                }
            };

            // Mobile filter toggle
            const mobileFilterBtn = document.getElementById('mobile-filter-btn');
            const filterSidebar = document.querySelector('.filter-sidebar');
            const filterOverlay = document.querySelector('.filter-overlay');
            const closeFilterBtn = document.getElementById('close-filter-btn');

            if (mobileFilterBtn && filterSidebar && filterOverlay && closeFilterBtn) {
                mobileFilterBtn.addEventListener('click', () => {
                    filterSidebar.classList.add('open');
                    filterOverlay.classList.add('open');
                    document.body.style.overflow = 'hidden';
                });

                closeFilterBtn.addEventListener('click', () => {
                    filterSidebar.classList.remove('open');
                    filterOverlay.classList.remove('open');
                    document.body.style.overflow = '';
                });

                filterOverlay.addEventListener('click', () => {
                    filterSidebar.classList.remove('open');
                    filterOverlay.classList.remove('open');
                    document.body.style.overflow = '';
                });
            }
        });
    </script>

    <script>
        document.querySelectorAll('.category-form').forEach(function(form) {
            form.addEventListener('submit', function(e) {
                e.preventDefault();

                const selected = form.querySelector('input[name="category"]:checked');

                if (selected) {
                    const slug = selected.value;
                    const url = `<?= public_url(); ?>/the-loai/${encodeURIComponent(slug)}`;

                    window.location.href = url;
                } else {
                    alert('Vui lòng chọn một danh mục!');
                }
            });
        });
    </script>

    <script>
        function toggleDropdown() {
            document.getElementById('sort-dropdown').classList.toggle('hidden');
        }

        function selectSort(value, label) {
            document.getElementById('sort-input').value = value;
            document.getElementById('sort-label').textContent = label;
            
            const listItems = document.querySelectorAll('#sort-dropdown li');
            listItems.forEach(li => li.classList.remove('bg-primary', 'text-white'));
        
            // Thêm class 'bg-primary' vào <li> được chọn
            const selectedItem = Array.from(listItems).find(li => li.textContent.trim() === label);
            if (selectedItem) {
                selectedItem.classList.add('bg-primary', 'text-white');
            }
            
            document.getElementById('sort-dropdown').classList.add('hidden');
        }

        document.addEventListener('click', function(e) {
            const dropdown = document.getElementById('sort-dropdown');
            const button = document.querySelector('button[onclick="toggleDropdown()"]');
            if (!dropdown.contains(e.target) && !button.contains(e.target)) {
                dropdown.classList.add('hidden');
            }
        });
    </script>
    
    <script>
          function toggleDropdownStatus() {
            document.getElementById('status-dropdown').classList.toggle('hidden');
          }
        
          function selectStatus(value, label) {
            document.getElementById('status-input').value = value;
            document.getElementById('status-label').textContent = label;
            
            const listItems = document.querySelectorAll('#status-dropdown li');
            listItems.forEach(li => li.classList.remove('bg-primary', 'text-white'));
        
            // Thêm class 'bg-primary' vào <li> được chọn
            const selectedItem = Array.from(listItems).find(li => li.textContent.trim() === label);
            if (selectedItem) {
                selectedItem.classList.add('bg-primary', 'text-white');
            }
          
            document.getElementById('status-dropdown').classList.add('hidden');
          }
        
          document.addEventListener('click', function(e) {
            const dropdownStatus = document.getElementById('status-dropdown');
            const buttonStatus = document.querySelector('button[onclick="toggleDropdownStatus()"]');
            if (!dropdownStatus.contains(e.target) && !buttonStatus.contains(e.target)) {
              dropdownStatus.classList.add('hidden');
            }
          });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const form = document.getElementById('search-form');
            const params = new URLSearchParams(window.location.search);
            const override = ['q', 'sort', 'category'];

            form.addEventListener('submit', function() {
                // 2. Xóa trước các input hidden đã tạo ở lần submit trước (nếu có)
                form.querySelectorAll('input[data-cloned]').forEach(el => el.remove());

                // 3. Kéo theo các param cũ (ngoại trừ q, sort, category)
                for (const [key, value] of params) {
                    if (override.includes(key)) continue;
                    const inp = document.createElement('input');
                    inp.type = 'hidden';
                    inp.name = key;
                    inp.value = value;
                    inp.dataset.cloned = 'true';
                    form.appendChild(inp);
                }

                // 4. Với q và sort: nếu user không điền thì giữ giá trị cũ
                override.filter(k => k !== 'category').forEach(key => {
                    const existingValue = params.get(key);
                    const field = form.querySelector(`[name="${key}"]`);
                    if (field && !field.value && existingValue) {
                        field.value = existingValue;
                    }
                });

                // Không cần e.preventDefault() — form sẽ submit bình thường
            });
        });
    </script>


    <script>
        function setCookie(name, value, days) {
            let expires = "";
            if (days) {
                const date = new Date();
                date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
                expires = "; expires=" + date.toUTCString();
            }
            document.cookie = name + "=" + value + expires + "; path=/";
        }

        function getCookie(name) {
            const nameEQ = name + "=";
            const ca = document.cookie.split(';');
            for (let i = 0; i < ca.length; i++) {
                let c = ca[i].trim();
                if (c.indexOf(nameEQ) === 0) return c.substring(nameEQ.length);
            }
            return null;
        }

        function setViewMode(mode) {
          const gridLayout = document.getElementById("layout-grid");
          const listLayout = document.getElementById("layout-list");
          const gridBtn = document.getElementById("grid-btn");
          const listBtn = document.getElementById("list-btn");
        
          // Kiểm tra nếu layout không tồn tại thì bỏ qua
          if (!gridLayout || !listLayout) return;
        
          if (mode === "grid") {
            gridLayout.classList.remove("hidden");
            listLayout.classList.add("hidden");
        
            if (gridBtn) {
              gridBtn.className = "bg-primary text-white p-1 rounded";
            }
            if (listBtn) {
              listBtn.className = "bg-dark hover:bg-darkgray text-white p-1 rounded";
            }
          } else {
            listLayout.classList.remove("hidden");
            gridLayout.classList.add("hidden");
        
            if (listBtn) {
              listBtn.className = "bg-primary text-white p-1 rounded";
            }
            if (gridBtn) {
              gridBtn.className = "bg-dark hover:bg-darkgray text-white p-1 rounded";
            }
          }
        
          // Lưu chế độ hiển thị vào cookie nếu có hỗ trợ
          if (typeof setCookie === "function") {
            setCookie("viewMode", mode, 7);
          }
        }
        
        document.addEventListener("DOMContentLoaded", () => {
          const savedMode = typeof getCookie === "function" ? getCookie("viewMode") : null;
          setViewMode(savedMode || "grid");
        
          const gridBtn = document.getElementById("grid-btn");
          const listBtn = document.getElementById("list-btn");
        
          if (gridBtn) gridBtn.addEventListener("click", () => setViewMode("grid"));
          if (listBtn) listBtn.addEventListener("click", () => setViewMode("list"));
        });

        document.addEventListener("DOMContentLoaded", () => {
            const savedMode = typeof getCookie === "function" ? getCookie("viewMode") : null;
            setViewMode(savedMode || "grid");

            const gridBtn = document.getElementById("grid-btn");
            const listBtn = document.getElementById("list-btn");

            if (gridBtn) gridBtn.addEventListener("click", () => setViewMode("grid"));
            if (listBtn) listBtn.addEventListener("click", () => setViewMode("list"));
        });
    </script>
    
    <script>
      document.getElementById('search-form').addEventListener('submit', function(e) {
        const form = this;
        const params = new URLSearchParams(window.location.search);
    
        // Danh sách param sẽ ghi đè bởi form
        const override = ['q','sort','category', 'status'];
    
        
        // ⬇️ Nếu không có input category, tạo mới với slug mặc định từ PHP
          if (!form.querySelector('[name="category"]')) {
            const catInput = document.createElement('input');
            catInput.type = 'hidden';
            catInput.name = 'category';
            catInput.id   = 'category-input';
            catInput.value = typeof defaultCategorySlug !== 'undefined' ? "<?= htmlspecialchars($slug) ?>" : '';
            form.appendChild(catInput);
          }
    
        // Lặp qua mọi param cũ
        for (const [key, value] of params) {
          if (override.includes(key)) continue;
          // nếu form chưa có input tương ứng, tạo hidden
          if (!form.querySelector(`[name="${key}"]`)) {
            const inp = document.createElement('input');
            inp.type  = 'hidden';
            inp.name  = key;
            inp.value = value;
            form.appendChild(inp);
          }
        }
    
        // Với q, sort, category: nếu user không điền thì giữ giá trị cũ
        override.forEach(key => {
          const existingValue = params.get(key);
          const field = form.querySelector(`[name="${key}"]`);
          if (field && !field.value && existingValue) {
            field.value = existingValue;
          }
        });
      });
    </script>
</body>

</html>