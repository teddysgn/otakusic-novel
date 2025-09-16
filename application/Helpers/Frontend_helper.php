<?php
if (!defined('ROOT_PATH')) {
    exit('No direct access allowed.');
}
if (!function_exists('base_url')) {
    function base_url($path = '')
    {
        global $base_url;
        if (empty($base_url)) {
            $app_url = config('app');
            $base_url = !empty($app_url['app_url']) ? $app_url['app_url'] : '/';
            unset($app_url);
        }
        return rtrim($base_url, '/') . '/' . LANG . '/' . trim($path, '/') . '/';
    }
}


if (!function_exists('public_url')) {
    function public_url($path = '')
    {
        global $public_url;
        if (empty($public_url)) {
            $app_url = config('app');
            $public_url = !empty($app_url['app_url']) ? $app_url['app_url'] : '/';
            unset($app_url);
        }
        return rtrim($public_url, '/') . '/' . trim($path, '/');
    }
}

if (!function_exists('admin_url')) {
    function admin_url($path = '')
    {
        global $base_url;
        if (empty($base_url)) {
            $app_url = config('app');
            $base_url = !empty($app_url['app_url']) ? $app_url['app_url'] : '/';
            unset($app_url);
        }
        return rtrim($base_url, '/') . '/admin/' . trim($path, '/') . '/';
    }
}

if (!function_exists('novel_url')) {
    function novel_detail($slug = '')
    {
        return rtrim(public_url('/chi-tiet/' . $slug), '/'); //End of URL is: .html, .jpg, .webp...v.v.v. need remove / at the End
    }
    function novel_cat($slug = '')
    {
        return base_url('/novel/' . $slug); // URL: /vi/novel/cat/hanh-dong/ or /vi/novel/trending/
    }
}

if (!function_exists('cat_url')) {
    function cat_url($slug)
    {
        // Kiểm tra nếu thiếu slug hoặc posttype thì trả về rỗng
        if (empty($slug)) {
            return '';
        }

        // Chuẩn hóa đầu ra URL
        $slug = htmlspecialchars($slug, ENT_QUOTES, 'UTF-8');

        // Tạo URL theo cấu trúc ./lang/posttype/cat/slug
        return sprintf('/the-loai/%s/', $slug);
    }
}

if (!function_exists('chapter_url')) {
    function chapter_url($posttype, $slug, $index)
    {
        // Kiểm tra nếu thiếu slug hoặc posttype thì trả về rỗng
        if (empty($slug) || empty($posttype)) {
            return '';
        }

        // Chuẩn hóa đầu ra URL
        $posttype = htmlspecialchars($posttype, ENT_QUOTES, 'UTF-8');
        $slug = htmlspecialchars($slug, ENT_QUOTES, 'UTF-8');
        $index = htmlspecialchars($index, ENT_QUOTES, 'UTF-8');

        // Tạo URL theo cấu trúc ./lang/posttype/slug/tap-1
        return sprintf('/doc-truyen/%s/chuong-%s/', $slug, $index);
    }
}
// user url generation
if (!function_exists('user_url')) {
    function user_url($slug = '')
    {

        // Chuẩn hóa đầu ra URL
        $slug = htmlspecialchars($slug, ENT_QUOTES, 'UTF-8');

        // Kiểm tra nếu thiếu slug hoặc posttype thì trả về rỗng
        if (empty($slug)) {
            return '';
        }
        // Tạo URL theo cấu trúc ./lang/user/posts/slug
        return sprintf('/user/%s/', $slug);
    }
}


if (!function_exists('novel_image')) {
    function novel_image($url, $slug = '')
    {
        // Kiểm tra nếu thiếu slug hoặc posttype thì trả về rỗng
        if (empty($url)) {
            return '';
        }

        return sprintf('/public/uploads/novel/%s/%s',  $slug, $url);
        
    }
}


if (!function_exists('api_count_view')) {
    function api_count_view($slug, $chapter_id)
    {
        // Kiểm tra nếu thiếu slug hoặc posttype thì trả về rỗng
        if (empty($slug)) {
            return '';
        }

        // Chuẩn hóa đầu ra URL
        $slug           = htmlspecialchars($slug, ENT_QUOTES, 'UTF-8');
        $chapter_id     = htmlspecialchars($chapter_id, ENT_QUOTES, 'UTF-8');

        // Tạo URL theo cấu trúc ./lang/posttype/123
        return base_url(sprintf('api/novel/view/%s/%s', $slug, $chapter_id));
    }
}

if (!function_exists('api_content')) {
    function api_content($type)
    {
        $type         = htmlspecialchars($type, ENT_QUOTES, 'UTF-8');
        return base_url(sprintf('api/novel/content/%s', $type));
    }
}

if (!function_exists('api_comment')) {
    function api_comment($user_id, $novel_slug)
    {
        // Kiểm tra nếu thiếu slug hoặc posttype thì trả về rỗng
        if (empty($novel_slug) || empty($user_id)) {
            return '';
        }

        // Chuẩn hóa đầu ra URL
        $novel_slug         = htmlspecialchars($novel_slug, ENT_QUOTES, 'UTF-8');
        $user_id         = htmlspecialchars($user_id, ENT_QUOTES, 'UTF-8');

        // Tạo URL theo cấu trúc ./lang/posttype/123
        return base_url(sprintf('api/novel/comment/%s/%s', $user_id, $novel_slug));
    }
}

if (!function_exists('compare_time')) {
    function compare_time($time)
    {
        $now = new DateTime();
        $given = new DateTime($time);
        $diff = $now->getTimestamp() - $given->getTimestamp();

        if ($diff < 60 * 60) {
            // Dưới 1 giờ
            $minutes = floor($diff / 60);
            return $minutes > 0 ? "$minutes phút trước" : "Vừa xong";
        } elseif ($diff < 60 * 60 * 24) {
            // Dưới 1 ngày
            $hours = floor($diff / (60 * 60));
            return "$hours giờ trước";
        } elseif ($diff < 60 * 60 * 24 * 7) {
            // Dưới 1 tuần
            $days = floor($diff / (60 * 60 * 24));
            return "$days ngày trước";
        } elseif ($diff < 60 * 60 * 24 * 30) {
            // Dưới 1 tháng
            $weeks = floor($diff / (60 * 60 * 24 * 7));
            return "$weeks tuần trước";
        } elseif ($diff < 60 * 60 * 24 * 365) {
            // Dưới 1 năm
            $months = floor($diff / (60 * 60 * 24 * 30));
            return "$months tháng trước";
        } else {
            // Trên 1 năm, hiển thị ngày giờ gốc
            return date('d/m/Y H:i', strtotime($time));
        }
    }
}


function renameImagesToThumb(string $rootPath)
{
    $rii = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($rootPath, FilesystemIterator::SKIP_DOTS),
        RecursiveIteratorIterator::SELF_FIRST
    );

    foreach ($rii as $file) {
        if (!$file->isFile()) {
            continue;
        }

        $dir      = $file->getPath();                   // thư mục chứa file
        $basename = $file->getFilename();               // tên file hiện tại
        $ext      = strtolower(pathinfo($basename, PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','gif'];          // chỉ xử lý ảnh

        // Bỏ qua nếu đã là thumb.jpg hoặc không phải file ảnh
        if ($basename === 'thumb.jpg' || !in_array($ext, $allowed, true)) {
            continue;
        }

        $newPath = $dir . DIRECTORY_SEPARATOR . 'thumb.jpg';

        // Nếu chưa có thumb.jpg, thì rename; nếu đã có, bạn có thể tùy chọn xóa file cũ hoặc bỏ qua
        if (!file_exists($newPath)) {
            if (!rename($file->getPathname(), $newPath)) {
                error_log("Không thể đổi tên {$file->getPathname()} thành $newPath");
            }
        } else {
            // Ví dụ: xóa file trùng
            // unlink($file->getPathname());
        }
    }
}