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
            'url'           => base_url('tim-kiem'),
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
        .manga-card {
            transition: transform 0.3s ease;
        }
        .manga-card:hover {
            transform: translateY(-5px);
        }
        .category-tag {
            transition: all 0.3s ease;
        }
        .category-tag:hover, .category-tag.active {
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
        @media (max-width: 768px) {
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
        <h1 class="text-3xl font-bold text-white mb-6">Tìm kiếm truyện tranh tại <a href="<?= base_url(); ?>" class="text-primary hover:text-blue-600">Otakusic</a></h1>
    
        <!-- Filter and Results -->
        <div class="flex flex-col md:flex-row gap-6">
            <!-- Filter Sidebar (Desktop) -->
            <div class="hidden md:block w-full md:w-1/4 lg:w-1/5">
                <div class="rounded-lg p-4 sticky top-24 bg-white/15 rounded-xl">
                    <h2 class="text-xl font-semibold text-white mb-4">Bộ lọc</h2>
                    <form action="#" method="GET" class="category-form">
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
                                        <label class="flex items-center mb-2 <?= $count > 11 ? 'hidden-option' : ''?>">
                                            <input type="radio" name="category" value="<?= $category['slug']; ?>" <?= $category['slug'] == $currentCategory ? 'checked' : ''; ?>>
                                            <span class="ml-2 <?= $category['slug'] == $currentCategory ? 'text-primary' : 'text-gray-200'; ?>"><?= htmlspecialchars($category['name']) ?></span>
                                        </label>
                                        <?php $count++; ?>
                                    <?php endforeach; ?>
                                </div>
                                <button type="button" class="text-primary text-sm mt-2" onclick="toggleShowMore('categories-options')">Mở rộng</button>
                            </div>
                        </div>
                        
                        <!-- Apply Filters Button -->
                        <button type="submit" class="w-full bg-primary hover:bg-blue-500 text-white py-2 rounded-lg transition">Áp dụng</button>
                    </form>
                    <!-- Categories Filter -->
                    
                </div>
            </div>
            
            <!-- Mobile Filter Button -->
            <div class="md:hidden mb-4">
                <button id="mobile-filter-btn" class="w-full bg-white hover:bg-white/20 text-dark border py-2 rounded-lg transition flex items-center justify-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path>
                    </svg>
                    Bộ lọc
                </button>
            </div>
            
            <!-- Filter Overlay (Mobile) -->
            <div class="filter-overlay"></div>
            
            <!-- Filter Sidebar (Mobile) -->
            <div class="filter-sidebar bg-[#1e1e1e] h-full overflow-y-auto md:hidden">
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
                    <form action="#" method="GET" class="category-form" id="mobile-categories-form">
                        <div class="mb-4">
                            <div class="flex justify-between items-center cursor-pointer" onclick="toggleFilter('mobile-categories-filter')">
                                <h3 class="font-medium text-white">Thể loại</h3>
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-200 filter-toggle" fill="none" viewBox="0 0 24 24" stroke="currentColor" data-target="mobile-categories-filter">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </div>
                            <div class="filter-dropdown open mt-2" id="mobile-categories-filter">
                                <div class="filter-options collapsed grid grid-cols-2 md:grid-cols-3 gap-2" id="mobile-categories-options">
                                    <?php foreach ($data['categories'] as $category): ?>
                                        <label class="flex items-center mb-2">
                                            <input type="radio" name="category" <?= $slug == $category['slug'] ? 'checked' : '' ?> value="<?= htmlspecialchars($category['slug']) ?>" class="form-checkbox h-4 w-4 text-primary rounded focus:ring-primary accent-primary">
                                            <span class="ml-2 text-gray-200"><?= htmlspecialchars($category['name']) ?></span>
                                        </label>
                                    <?php endforeach; ?>
                                </div>
                                <button type="button" class="text-primary text-sm mt-2" onclick="toggleShowMore('mobile-categories-options')">Mở rộng</button>
                            </div>
                        </div>
                        
                        <!-- Apply Filters Button -->
                        <button type="submit" class="w-full bg-primary hover:bg-blue-500 text-white py-2 rounded-lg transition">Áp dụng</button>
                    </form>
                </div>
            </div>
            
            <!-- Results Section -->
            <div class="w-full md:w-3/4 lg:w-4/5">
                <!-- Sort and View Options -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-start p-4 bg-white/15 rounded-lg">
                <!-- FORM (chiếm 2 cột trên md) -->
              <div class="md:col-span-2">
                <form id="search-form" action="/tim-kiem" method="GET" class="grid grid-cols-1 gap-4">
                  <!-- Input search -->
                  <input
                    type="text"
                    name="q"
                    value="<?= $keysearch; ?>"
                    placeholder="Tìm truyện..."
                    class="w-full px-4 py-2 rounded-md bg-white/40 text-white placeholder-gray-400 border border-gray-700 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-opacity-50 transition"
                  />
            
                  <!-- Dropdown + Button chung 1 hàng trên md, stacked trên sm -->
                  <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <!-- Dropdown custom -->
                    <div class="relative">
                      <input type="hidden" name="sort" id="sort-input" />
                      <button type="button" onclick="toggleDropdown()"
                        class="w-full flex justify-between items-center px-4 py-2 rounded-md bg-gray-300 text-dark border border-gray-700 hover:border-primary transition">
                        <span id="sort-label" class="truncate">
                          <?php
                            switch ($sort) {
                              case 'name':
                                echo 'Tên A-Z';
                                break;
                              case 'views':
                                echo 'Lượt xem';
                                break;
                              case 'updated':
                                echo 'Mới cập nhật';
                                break;
                              default:
                                echo 'Sắp xếp theo';
                                break;
                            }
                          ?>
                        </span>
                        <i class="fa-solid fa-chevron-down text-sm ml-2"></i>
                      </button>
                      <ul id="sort-dropdown"
                          class="absolute left-0 right-0 mt-1 bg-gray-300 text-dark border border-gray-700 rounded-md shadow-lg hidden z-10">
                        <li class="px-4 py-2 hover:bg-primary hover:text-white cursor-pointer <?= $sort=='name'?'bg-primary text-white':'' ?>"
                            onclick="selectSort('name','Tên A-Z')">
                          Tên A-Z
                        </li>
                        <li class="px-4 py-2 hover:bg-primary hover:text-white cursor-pointer <?= $sort=='views'?'bg-primary text-white':'' ?>"
                            onclick="selectSort('views','Lượt xem')">
                          Lượt xem
                        </li>
                        <li class="px-4 py-2 hover:bg-primary hover:text-white cursor-pointer <?= $sort=='updated'?'bg-primary text-white':'' ?>"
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
                          <?php
                            switch ($status) {
                              case 'completed':
                                echo 'Completed';
                                break;
                              case 'ongoing':
                                echo 'Ongoing';
                                break;
                              default:
                                echo 'Trạng thái';
                                break;
                            }
                          ?>
                        </span>
                        <i class="fa-solid fa-chevron-down text-sm ml-2"></i>
                      </button>
                      <ul id="status-dropdown"
                          class="absolute left-0 right-0 mt-1 bg-gray-300 text-dark border border-gray-700 rounded-md shadow-lg hidden z-10">
                        <li class="px-4 py-2 hover:bg-primary hover:text-white cursor-pointer <?= $status =='completed'?'bg-primary text-white':'' ?>"
                            onclick="selectStatus('completed','Completed')">
                          Completed
                        </li>
                        <li class="px-4 py-2 hover:bg-primary hover:text-white cursor-pointer <?= $status =='ongoing'?'bg-primary text-white':'' ?>"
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
                <span class="text-gray-200 whitespace-nowrap">View:</span>
                <div class="flex gap-2">
                  <button onclick="setViewMode('grid')" id="grid-btn" class=" bg-primary text-white p-1 rounded">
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
                            'where' => $where,
                            'params' => $params,
                            'orderby' => $orderBy,
                            'limit' => 42,
                            'paged' => $paged,
                            'title' => 'Kết quả tìm kiếm cho từ khóa: <span class="text-primary">"' . $keysearch . '"</span>',
                            'show_read_more' => false,
                            'show_pagination' => true,
                            'slug_pagination' => base_url('tim-kiem'),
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
    
    <script>

        // Toggle filter sections
        function toggleFilter(id) {
            const filterDropdown = document.getElementById(id);
            filterDropdown.classList.toggle('open');
            
            // Toggle arrow icon
            const toggleIcon = document.querySelector(`[data-target="${id}"]`);
            if (filterDropdown.classList.contains('open')) {
                toggleIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" />';
            } else {
                toggleIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />';
            }
        }
        
        // Toggle show more/less for filter options
        function toggleShowMore(id) {
            const optionsContainer = document.getElementById(id);
            optionsContainer.classList.toggle('collapsed');
            
            const button = optionsContainer.nextElementSibling;
            if (optionsContainer.classList.contains('collapsed')) {
                button.textContent = 'Mở rộng';
            } else {
                button.textContent = 'Thu gọn';
            }
        }
        
        // Mobile menu toggle
      
        
        // Mobile filter toggle
        const mobileFilterBtn = document.getElementById('mobile-filter-btn');
        const filterSidebar = document.querySelector('.filter-sidebar');
        const filterOverlay = document.querySelector('.filter-overlay');
        const closeFilterBtn = document.getElementById('close-filter-btn');
        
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
      document.querySelector('.category-form').addEventListener('submit', function(e) {
        e.preventDefault();
        // Lấy tất cả param hiện có
        const params = new URLSearchParams(window.location.search);
        // Xem radio nào đang check
        const selected = this.querySelector('input[name="category"]:checked');
        if (selected) {
          params.set('category', selected.value);
        } else {
          params.delete('category');
        }
        // Ghi đè search string
        window.location.search = params.toString();
      });
    </script>
    
    <script>
  document.getElementById('search-form').addEventListener('submit', function(e) {
    const form = this;
    const params = new URLSearchParams(window.location.search);

    // Danh sách param sẽ ghi đè bởi form
    const override = ['q','sort','category', 'status'];

    // Đảm bảo form có input name="category" (nếu cần)
    if (!form.querySelector('[name="category"]')) {
      const catInput = document.createElement('input');
      catInput.type = 'hidden';
      catInput.name = 'category';
      catInput.id   = 'category-input';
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
<script>
function setCookie(name, value, days) {
    let expires = "";
    if (days) {
    const date = new Date();
    date.setTime(date.getTime() + (days*24*60*60*1000));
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
    document.getElementById('mobile-categories-form').addEventListener('submit', function (e) {
        e.preventDefault(); // Ngăn hành vi submit mặc định
    
        const form = e.target;
        const url = new URL(window.location.href);
        const currentParams = new URLSearchParams(url.search);
    
        // Lấy các input trong form (ở đây chỉ cần name và value)
        const formData = new FormData(form);
    
        // Ghi đè hoặc thêm giá trị mới từ form vào URL params
        for (const [key, value] of formData.entries()) {
            currentParams.set(key, value);
        }
    
        // Tạo URL mới giữ nguyên pathname và chứa đủ params
        const newUrl = `${url.pathname}?${currentParams.toString()}`;
    
        // Điều hướng đến URL mới
        window.location.href = newUrl;
    });
</script>


</body>

</html>