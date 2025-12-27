<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Basic Meta Tags -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    
    <!-- Primary Meta Tags -->
    <title>MANAM Invites | Premium Digital Invitations for Weddings & Special Events</title>
    <meta name="description" content="Create unforgettable moments with MANAM Invites - Beautiful digital invitations for weddings, birthdays, anniversaries and all your special occasions. Launching soon.">
    <meta name="keywords" content="digital invitations, wedding e-invites, online invitations, birthday invitations, anniversary cards, event invitations, MANAM Invites">
    <meta name="author" content="MANAM Invites">
    <meta name="robots" content="index, follow">
    
    <!-- Open Graph / Facebook Meta Tags -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://manaminvites.com/">
    <meta property="og:title" content="MANAM Invites | Premium Digital Invitations">
    <meta property="og:description" content="Beautiful digital invitations for weddings, birthdays and special occasions. Create unforgettable moments with our premium designs.">
    <meta property="og:image" content="https://manaminvites.com/assets/social-preview.jpg">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    
    <!-- Twitter Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:site" content="@manaminvites">
    <meta name="twitter:creator" content="@manaminvites">
    <meta name="twitter:title" content="MANAM Invites | Premium Digital Invitations">
    <meta name="twitter:description" content="Beautiful digital invitations for weddings, birthdays and special occasions. Launching soon.">
    <meta name="twitter:image" content="https://manaminvites.com/assets/social-preview.jpg">
    
    <!-- Canonical URL -->
    <link rel="canonical" href="https://manaminvites.com/">
    
    <!-- Favicon -->
    <link rel="apple-touch-icon" sizes="180x180" href="/assets/favicon/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/assets/favicon/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/assets/favicon/favicon-16x16.png">
    <link rel="manifest" href="/assets/favicon/site.webmanifest">
    
    <!-- Fonts & Styling -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;700&family=Montserrat:wght@300;400;500&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/howler/2.2.4/howler.min.js"></script>
    
    <style>
        .primary-600 { color: #db2777; }
        .primary-100 { color: #fce7f3; }
        
        body {
            overflow-x: hidden;
            font-family: 'Montserrat', sans-serif;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        
        .logo-container {
            text-align: center;
            margin: 20px 0;
        }
        
        .site-logo {
            max-width: 200px;
            height: auto;
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Playfair Display', serif;
        }

        .fade-in {
            opacity: 0;
            animation: fadeIn 0.7s ease-in forwards;
        }

        .fade-in-delay {
            opacity: 0;
            animation: fadeIn 0.7s ease-in forwards 0.3s;
        }

        .fade-in-delay-2 {
            opacity: 0;
            animation: fadeIn 0.7s ease-in forwards 0.8s;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .social-link {
            transition: all 0.3s ease;
        }

        .social-link:hover {
            transform: scale(1.05);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        .bg-overlay::before {
            content: '';
            position: absolute;
            inset: 0;
            background: rgba(0, 0, 0, 0.4);
            z-index: 1;
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="min-h-screen font-sans relative overflow-hidden flex flex-col justify-center bg-cover bg-center bg-no-repeat bg-overlay"
         style="background-image: url('https://images.pexels.com/photos/1878095/pexels-photo-1878095.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1')">
        
        <!-- Main content container -->
        <div class="relative z-10 px-4 py-16 flex flex-col items-center justify-center">
            <!-- Logo -->
            <div class="logo-container">
                <img src="assets/manam-logonew.png" alt="MANAM Invites Logo - Premium Digital Invitations" class="site-logo" width="200" height="60">
            </div>

            <!-- Intro Text -->
            <div class="text-center mb-12 max-w-md mx-auto px-4 fade-in-delay">
                <h1 class="sr-only">MANAM Invites - Digital Invitations</h1>
                <p class="text-lg md:text-xl font-display text-white leading-relaxed">
                    We're creating beautiful digital invitations for your special moments.
                </p>
                <p class="text-lg md:text-xl mt-3 font-display italic primary-100">
                    Launching soon...
                </p>
            </div>

            <!-- Social Links -->
            <div class="flex flex-col sm:flex-row justify-center items-center space-y-4 sm:space-y-0 sm:space-x-6 fade-in-delay-2">
                <?php
                $socialLinks = [
                    ['name' => 'WhatsApp', 'url' => 'https://wa.me/+918501900190', 'icon' => 'message-circle'],
                    ['name' => 'Instagram', 'url' => 'https://www.instagram.com/manaminvites/', 'icon' => 'instagram'],
                    ['name' => 'YouTube', 'url' => 'https://www.youtube.com/@MANAMinvites', 'icon' => 'youtube']
                ];

                foreach ($socialLinks as $link) {
                    echo '<a href="' . htmlspecialchars($link['url']) . '" target="_blank" rel="noopener noreferrer"
                             class="social-link flex items-center space-x-2 px-4 py-2 rounded-full bg-white/90 shadow-md text-pink-600 hover:text-white hover:bg-pink-600 transition-colors duration-300 border border-pink-100"
                             aria-label="Connect with us on ' . htmlspecialchars($link['name']) . '">';
                    
                    include "icons/{$link['icon']}.php";
                    
                    echo '<span class="font-medium text-sm">' . htmlspecialchars($link['name']) . '</span></a>';
                }
                ?>
            </div>
        </div>

        <!-- Audio Player -->
        <div class="fixed bottom-6 right-6 z-10">
            <button id="audioButton"
                    class="flex items-center justify-center w-10 h-10 rounded-full bg-white/80 backdrop-blur-sm shadow-md hover:bg-pink-50 transition-colors duration-300 border border-pink-100"
                    aria-label="Toggle background music">
                <span id="audioIcon" class="text-pink-600">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"></polygon>
                        <path d="M19.07 4.93a10 10 0 0 1 0 14.14M15.54 8.46a5 5 0 0 1 0 7.07"></path>
                    </svg>
                </span>
            </button>
        </div>

        <!-- Footer -->
        <footer class="absolute bottom-3 w-full text-center text-sm text-white">
            <p>&copy; <?php echo date('Y'); ?> MANAMInvites.com. All rights reserved.</p>
        </footer>
    </div>

    <script src="js/audio.js"></script>
</body>
</html>