<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="/public/uploads/logo/logo.png">
    
    
    <meta name="description" content='<?= htmlspecialchars(strip_tags($schema['description'])); ?>'>
    <title><?= htmlspecialchars($title); ?></title>
    <meta name="robots" content="index,follow" />
    
    <meta property="og:title" content="<?= $title; ?>">
    <meta property="og:description" content='<?= htmlspecialchars(strip_tags($schema['description'])); ?>'>
    <meta property="og:image" content="https://otakusic.org/favicon.png">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:url" content="<?= $schema['url']; ?>">
    <meta property="og:type" content="<?= $schema['type']; ?>">
    <meta property="og:site_name" content="Otakusic">
    <link rel="canonical" href="<?= $schema['url']; ?>">
    
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= $title; ?>">
    <meta name="twitter:description" content='<?= htmlspecialchars(strip_tags($schema['description'])); ?>'>
    <meta name="twitter:image" content="https://otakusic.org/favicon.png">

    
    <script type="application/ld+json">
        {
          "@context": "https://schema.org",
          "@graph": [
            {
              "@type": "Organization",
              "name": "Otakusic",
              "alternateName": "Otakusic",
              "url": "https://otakusic.org",
              "logo": "https://otakusic.org/favicon.png",
              "contactPoint": {
                "@type": "ContactPoint",
                "telephone": "0936426452",
                "contactType": "technical support",
                "areaServed": "VN",
                "availableLanguage": "Vietnamese"
              },
              "sameAs": [
                "https://otakusic.org"
              ]
            },
            {
              "@type": "WebSite",
              "url": "https://otakusic.org",
              "name": "Otakusic"
            }
          ]
        }
    </script>
    
    
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
        
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
    tailwind.config = {
        theme: {
            extend: {
                colors: {
                    primary: '#8ec5fc',
                    secondary: '#3B82F6',
                    dark: '#121212',
                    darkgray: '#1e1e1e',
                    white: '#ededed'
                }
            }
        }
    }
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@100..900&display=swap');
        @font-face {
          font-family: 'FTVVIPOutfit';
          src: url('/public/assets/frontend/css/1FTVVIPOutfit-Bold.otf') format('opentype');
          font-weight: 700;
        }
        @font-face {
          font-family: 'FTVVIPOutfit';
          src: url('/public/assets/frontend/css/1FTVVIPOutfit-Semibold.otf') format('opentype');
          font-weight: 600;
        }
        @font-face {
          font-family: 'FTVVIPOutfit';
          src: url('/public/assets/frontend/css/1FTVVIPOutfit-Light.otf') format('opentype');
          font-weight: 300;
        }
        
        @font-face {
          font-family: 'FTVVIPOutfit';
          src: url('/public/assets/frontend/css/1FTVVIPOutfit-Light.otf') format('opentype');
          font-weight: 400;
        }



        :root {
            --bg-primary: #121212;
            --bg-secondary: #3B82F6;
            --text-primary: #ffffff;
            --text-secondary: #e0e0e0;
            --accent-primary: #8ec5fc;
            --accent-secondary: #ff85a9;
            --border-color: #8ec5fc;
        }

        .light {
            --bg-primary: #f8f9fa;
            --bg-secondary: #e9ecef;
            --text-primary: #212529;
            --text-secondary: #495057;
            --accent-primary: #8ec5fc;
            --accent-secondary: #ff85a9;
            --border-color: #8ec5fc;
        }

        body {
            font-family: "FTVVIPOutfit", sans-serif;
            background-color: var(--bg-primary);
            color: var(--text-primary);
            transition: background-color 0.3s ease, color 0.3s ease;
        }
        
        h1, h2, h3, h4, h5, p, span {
            font-family: "FTVVIPOutfit", sans-serif !important;
        }


        .bg-theme-primary {
            background-color: var(--bg-primary);
        }

        .bg-theme-secondary {
            background-color: var(--bg-secondary);
        }

        .text-theme-primary {
            color: var(--text-primary);
        }

        .text-theme-secondary {
            color: var(--text-secondary);
        }

        .border-theme {
            border-color: var(--border-color);
        }

        .manga-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            background-color: var(--bg-secondary);
        }

        .manga-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }

        .slider {
            scroll-behavior: smooth;
        }

        .slider-container {
            position: relative;
        }

        .slider-nav {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            z-index: 10;
            cursor: pointer;
        }

        .slider-nav.prev {
            left: 10px;
        }

        .slider-nav.next {
            right: 10px;
        }

        .pagination-btn.active {
            background-color: var(--accent-primary);
            color: white;
        }

        @media (max-width: 768px) {
            .main-content {
                flex-direction: column;
            }
            .main-content > div {
                width: 100%;
            }
        }

        .manga-tab-btn.active {
            color: var(--accent-primary);
            border-bottom: 2px solid var(--accent-primary);
        }

        .manga-tab-pane {
            transition: all 0.3s ease;
        }

        .like-count {
            display: flex;
            align-items: center;
            font-size: 0.875rem;
            color: var(--text-secondary);
        }

        .like-count svg {
            color: var(--accent-primary);
            margin-right: 0.25rem;
        }

        .theme-toggle {
            cursor: pointer;
            padding: 0.5rem;
            border-radius: 9999px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background-color 0.3s ease;
        }

        .theme-toggle:hover {
            background-color: rgba(255, 255, 255, 0.1);
        }

        .light .theme-toggle:hover {
            background-color: rgba(0, 0, 0, 0.1);
        }

        /* Header styles */
        .header-container {
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }

        .search-container {
            position: relative;
        }

        .search-icon {
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .search-icon:hover {
            color: var(--accent-primary);
        }

        .search-input {
            position: absolute;
            right: 0;
            top: 0px;
            transition: width 0.3s ease, opacity 0.3s ease;
            pointer-events: none;
        }

        .search-input.active {
            width: 250px;
            opacity: 1;
            pointer-events: auto;
        }

        @media (max-width: 768px) {
            .search-input.active {
                width: 200px;
            }
        }

        /* Dropdown styles */
        .dropdown {
            position: relative;
        }

        .dropdown-content {
            position: absolute;
            top: 100%;
            left: 0;
            width: max-content;
            background-color: var(--bg-secondary);
            border-radius: 0.5rem;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            opacity: 0;
            visibility: hidden;
            transform: translateY(10px);
            transition: opacity 0.3s ease, transform 0.3s ease, visibility 0.3s;
            z-index: 50;
            padding: 0.5rem 0;
            border: 1px solid var(--border-color);
        }

        .dropdown:hover .dropdown-content {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .dropdown-item {
            padding: 0.25rem;
            display: flex;
            align-items: center;
            transition: background-color 0.2s ease;
            
        }

        .dropdown-item:hover {
            background-color: var(--bg-primary);
        }

        .dropdown-item .genre-icon {
            width: 20px;
            height: 20px;
            margin-right: 0.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Mobile menu */
        .mobile-menu {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: #1e1e1e;
            z-index: 100;
            transform: translateX(-100%);
            transition: transform 0.3s ease;
        }

        .mobile-menu.active {
            transform: translateX(0);
        }

        .mobile-menu-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem;
            border-bottom: 1px solid var(--border-color);
        }

        .mobile-menu-close {
            cursor: pointer;
            font-size: 1.5rem;
        }

        .mobile-menu-content {
            padding: 1rem;
        }

        .mobile-menu-item {
            padding: 0.75rem 0;
            border-bottom: 1px solid var(--border-color);
        }

        .mobile-submenu {
          
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
        }

        .mobile-submenu.active {
            max-height: 500px;
        }

        .mobile-submenu-item {
            padding: 0.5rem 0;
        }

        .mobile-menu-toggle {
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
          /* Main Content Styles */
        main {
            flex: 1;
            padding: 2rem;
            max-width: 1400px;
            margin: 0 auto;
            width: 100%;
        }

        .auth-container {
            display: flex;
            background-color: var(--dark-light);
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            min-height: 600px;
            margin: 2rem auto;
        }

        .auth-image {
            flex: 1;
        }

       

        .auth-image-content {
            position: relative;
            z-index: 1;
            padding: 3rem;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            color: var(--white);
        }

        .auth-image-content h2 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }

        .auth-image-content p {
            font-size: 1.1rem;
            margin-bottom: 2rem;
            line-height: 1.6;
        }

        .auth-forms {
            flex: 1;
            padding: 3rem;
            display: flex;
            flex-direction: column;
        }

        .auth-tabs {
            display: flex;
            margin-bottom: 2rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .auth-tab {
            padding: 1rem 2rem;
            font-size: 1.1rem;
            font-weight: 500;
            color: var(--gray-dark);
            cursor: pointer;
            transition: all 0.3s;
            border-bottom: 2px solid transparent;
        }

        .auth-tab.active {
            color: var(--accent-primary);
            border-bottom: 2px solid var(--accent-primary);
        }

        .form-container {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .auth-form {
            display: none;
            flex-direction: column;
            gap: 1.5rem;
        }

        .auth-form.active {
            display: flex;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .form-group label {
            font-size: 0.9rem;
            color: white;
        }

        .form-group input {
            padding: 0.8rem 1rem;
            border-radius: 5px;
            border: 1px solid #f3f3f3;
            color: gray;
            background: #1e1e1e;
            font-size: 1rem;
            transition: all 0.3s;
        }

        .form-group input:focus {
            outline: none;
            color: black;
            background: #f3f3f3;
            border-color: var(--primary);
            box-shadow: 0 0 0 2px rgba(255, 77, 141, 0.2);
        }

        .form-group .error {
            color: #ff4d4d;
            font-size: 0.8rem;
            margin-top: 0.3rem;
            display: none;
        }

        .form-group.error input {
            border-color: #ff4d4d;
        }

        .form-group.error .error {
            display: block;
        }

        .switch-form {
            margin-top: 1.5rem;
            text-align: center;
            font-size: 0.9rem;
            color: black;
        }

        .switch-form a {
            color: var(--accent-primary);
            text-decoration: none;
            font-weight: 500;
            cursor: pointer;
        }

        .switch-form a:hover {
            text-decoration: underline;
        }


        /* Responsive Styles */
        @media (max-width: 1024px) {
            .footer-container {
                grid-template-columns: repeat(2, 1fr);
            }
            .auth-container {
                flex-direction: column;
            }

            .nav-links, .search-bar {
                display: none;
            }
        }

        @media (max-width: 1280px) {
            .mobile-menu {
                display: block;
            }

            .header-container {
                padding: 0.5rem 0;
            }
        }

        @media (max-width: 576px) {
            .footer-container {
                grid-template-columns: 1fr;
            }

            .auth-forms {
                padding: 2rem 1.5rem;
            }

            .auth-tab {
                padding: 1rem;
            }
        }
        ::-webkit-scrollbar {
          height: 0px; /* thanh cuộn ngang */
          width: 4px ;  /* thanh cuộn dọc */
        }
        ::-webkit-scrollbar-track {
            background: #1e1e1e;
        }
        ::-webkit-scrollbar-thumb {
            background-color: #8ec5fc;
            border-radius: 20px;
        }

           /* Tab animation */
        .tab-content {
            display: none;
        }
        
        .tab-content.active {
            display: block;
            animation: fadeIn 0.5s ease-in-out;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Custom input styles for dark mode */
        .dark-input {
            background-color: #2a2a3e;
            border-color: #3a3a4a;
            color: #e2e2e2;
        }
        
        .dark-input:focus {
            border-color: #8ec5fc;
            box-shadow: 0 0 0 2px rgba(255, 77, 141, 0.2);
        }
        
        /* Custom select styles for dark mode */
        .dark-select {
            background-color: #2a2a3e;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%23e2e2e2' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
            background-position: right 0.5rem center;
            background-repeat: no-repeat;
            background-size: 1.5em 1.5em;
            border-color: #3a3a4a;
            color: #e2e2e2;
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
        }
        
        .dark-select:focus {
            border-color: #8ec5fc;
            box-shadow: 0 0 0 2px rgba(255, 77, 141, 0.2);
        }
        
        /* Nếu không có file config, có thể chèn thẳng vào <style> */
        @keyframes slideInRight {
          from {
            transform: translateX(0%);
            opacity: 0;
          }
          to {
            transform: translateX(-100%);
            opacity: 1;
          }
        }
        
        @keyframes slideOutLeft {
          from {
            transform: translateX(0);
            opacity: 1;
          }
          to {
            transform: translateX(-100%);
            opacity: 0;
          }
        }
        
        .animate-slide-in {
          animation: slideInRight 0.3s forwards;
        }
        
        .animate-slide-out {
          animation: slideOutLeft 0.3s forwards;
        }

    </style>
    <?= \System\Libraries\Render::renderAsset('head', 'frontend') ?>
</head>