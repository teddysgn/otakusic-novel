<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title); ?></title>
    <link rel="shortcut icon" href="https://otakusic.com/favicon.ico">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            DEFAULT: '#8ec5fc',
                            light: '#8ec5fc',
                            dark: '#3B82F6'
                        },
                        secondary: {
                            DEFAULT: '#1a1a2e',
                            light: '#252541',
                            dark: '#0f0f1a'
                        }
                    }
                }
            }
        }
    </script>
    <style>
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        ::-webkit-scrollbar-thumb {
            background: #8ec5fc;
            border-radius: 3px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #8ec5fc;
        }
        
        /* Prevent content from jumping when scrollbar appears */
        html {
            scrollbar-gutter: stable;
            overflow-x: hidden;
        }
        
        body {
            overflow-x: hidden;
        }
    </style>
</head>