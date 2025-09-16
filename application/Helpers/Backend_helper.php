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
        return rtrim($base_url, '/') . '/' . trim($path, '/') . '/';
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


if (!function_exists('auth_url')) {
    function auth_url($path = '')
    {
        global $base_url;
        if (empty($base_url)) {
            $app_url = config('app');
            $base_url = !empty($app_url['app_url']) ? $app_url['app_url'] : '/';
            unset($app_url);
        }
        return rtrim($base_url, '/') . '/account/' . trim($path, '/') . '/';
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

if (!function_exists('manga_image')) {
    function novel_image($url, $slug = '')
    {
        // Kiểm tra nếu thiếu slug hoặc posttype thì trả về rỗng
        if (empty($url)) {
            return '';
        }

        return sprintf('/public/uploads/novel/%s/%s',  $slug, $url);
        
    }
}


if (!function_exists('manga_url')) {
    function manga_detail($slug = '')
    {
        return rtrim(public_url('/chi-tiet/' . $slug), '/'); //End of URL is: .html, .jpg, .webp...v.v.v. need remove / at the End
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



if (!function_exists('manga_url')) {
    function manga_form($slug = '')
    {
        return rtrim(admin_url('/chapter/' . $slug), '/'); //End of URL is: .html, .jpg, .webp...v.v.v. need remove / at the End
    }
    function manga_cat($slug = '')
    {
        return base_url('/chapter/' . $slug); // URL: /vi/manga/cat/hanh-dong/ or /vi/manga/trending/
    }
}


if (!function_exists('create_slug')) {
    function create_slug($string) {
        $string = mb_strtolower($string, 'UTF-8');

        // Chuyển có dấu sang không dấu
        $string = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $string);

        // Loại bỏ ký tự không mong muốn
        $string = preg_replace('/[^a-z0-9]+/', '-', $string);
        $string = trim($string, '-');

        return $string;
    }
}
if (!function_exists('randomString')) {
    function randomString($length = 10) {
        $chars = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $maxIndex = strlen($chars) - 1;
        $str = '';
        for ($i = 0; $i < $length; $i++) {
            // random_int đảm bảo crypto-safe
            $idx = random_int(0, $maxIndex);
            $str .= $chars[$idx];
        }
        return $str;
    }
}

if (!function_exists('isValidDateMMDDYYYY')) {
    function isValidDateMMDDYYYY($dateStr) {
        // Kiểm tra đúng định dạng mm/dd/yyyy
        if (!preg_match('/^(0[1-9]|1[0-2])\/(0[1-9]|[12]\d|3[01])\/\d{4}$/', $dateStr)) {
            return false;
        }

        // Tách các phần: mm, dd, yyyy
        [$month, $day, $year] = explode('/', $dateStr);

        // Kiểm tra ngày hợp lệ
        if (!checkdate((int)$month, (int)$day, (int)$year)) {
            return false;
        }

        // So sánh với ngày hiện tại (ngày sinh không được lớn hơn hôm nay)
        $dob = DateTime::createFromFormat('m/d/Y', $dateStr);
        $now = new DateTime();

        if ($dob > $now) {
            return false;
        }

        return true;
    }
}

if (!function_exists('is_valid_date')) {
    function is_valid_date($input_date) {
    // Chuyển ngày nhập vào và ngày hiện tại về định dạng timestamp
    $input = strtotime($input_date);
    $today = strtotime(date('Y-m-d')); // Lấy ngày hiện tại (không tính giờ phút giây)

    // So sánh
    return $input <= $today;
}
}



if (!function_exists('deleteDirectory')) {
    function deleteDirectory(string $dir): bool {
        if (!is_dir($dir)) {
            return false;
        }

        foreach (scandir($dir) as $item) {
            if ($item === '.' || $item === '..') continue;
            $path = $dir . DIRECTORY_SEPARATOR . $item;
            if (is_dir($path)) {
                // Đệ quy xóa thư mục con
                if (!deleteDirectory($path)) {
                    return false;
                }
            } else {
                // Xóa file
                if (!unlink($path)) {
                    return false;
                }
            }
        }

        // Thư mục bây giờ đã rỗng, xóa nó
        return rmdir($dir);
}
}

if (!function_exists('deleteFile')) {
    function deleteFile(string $filePath): bool {
        // Kiểm tra xem file tồn tại và là file thực sự
        if (is_file($filePath)) {
            return unlink($filePath);
        }

        return false; // Không phải file hoặc không tồn tại
    }
}

