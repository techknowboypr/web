<?php
// Social media links configuration
$socialLinks = [
    [
        'name' => 'WhatsApp',
        'url' => 'https://wa.me/+918501900190',
        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg>'
    ],
    [
        'name' => 'Instagram',
        'url' => 'https://www.instagram.com/manaminvites/',
        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>'
    ],
    [
        'name' => 'YouTube',
        'url' => 'https://www.youtube.com/@MANAMinvites',
        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33A2.78 2.78 0 0 0 3.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2 29 29 0 0 0 .46-5.25 29 29 0 0 0-.46-5.33z"></path><polygon points="9.75 15.02 15.5 11.75 9.75 8.48 9.75 15.02"></polygon></svg>'
    ]
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Primary Meta Tags -->
    <title>Manam Invites - Beautiful Digital Wedding Invitations & E-Cards</title>
    <meta name="title" content="Manam Invites - Beautiful Digital Wedding Invitations & E-Cards">
    <meta name="description" content="Create stunning digital invitations for weddings, engagements, and special occasions. Personalized e-cards with elegant designs, music, and animations. Based in India.">
    <meta name="keywords" content="digital invitations, wedding cards, e-cards, digital wedding cards, wedding invitations, engagement cards, Indian wedding cards, animated invitations, Manam Invites">
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://manaminvites.com/">
    <meta property="og:title" content="Manam Invites - Beautiful Digital Wedding Invitations & E-Cards">
    <meta property="og:description" content="Create stunning digital invitations for weddings, engagements, and special occasions. Personalized e-cards with elegant designs, music, and animations.">
    <meta property="og:image" content="assets/manam-logonew.png">

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="https://manaminvites.com/">
    <meta property="twitter:title" content="Manam Invites - Beautiful Digital Wedding Invitations & E-Cards">
    <meta property="twitter:description" content="Create stunning digital invitations for weddings, engagements, and special occasions. Personalized e-cards with elegant designs, music, and animations.">
    <meta property="twitter:image" content="assets/manam-logonew.png">

    <!-- Additional SEO Meta Tags -->
    <meta name="robots" content="index, follow">
    <meta name="author" content="Manam Invites">
    <meta name="language" content="English">
    <link rel="canonical" href="https://manaminvites.com/">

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
		
		.logo-container{
			text-align:center;
			margin: 20px 0;
		}
		.site-logo {
			max-with: 200px;
			height: outo;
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
<body>
    <div class="min-h-screen font-sans relative overflow-hidden flex flex-col justify-center bg-cover bg-center bg-no-repeat bg-overlay"
         style="background-image: url('https://images.pexels.com/photos/1878095/pexels-photo-1878095.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1')">
        
        <!-- Main content container -->
        <div class="relative z-10 px-4 py-16 flex flex-col items-center justify-center">
            <!-- Logo -->
            <div class="logo-container">
              <img src="assets/manam-logonew.png" alt="Manam Invites - Digital Wedding Invitations" class="site-logo" />
            </div>

            <!-- Intro Text -->
            <div class="text-center mb-12 max-w-md mx-auto px-4 fade-in-delay">
                <h1 class="text-2xl md:text-3xl font-display text-white mb-4">Digital Wedding Invitations & E-Cards</h1>
                <p class="text-lg md:text-xl font-display text-white leading-relaxed">
                    We're creating beautiful digital invitations for your special moments.
                </p>
                <p class="text-lg md:text-xl mt-3 font-display italic primary-100">
                    Launching soon...
                </p>
            </div>

            <!-- Social Links -->
            <div class="flex flex-col sm:flex-row justify-center items-center space-y-4 sm:space-y-0 sm:space-x-6 fade-in-delay-2">
                <?php foreach ($socialLinks as $link): ?>
                    <a href="<?php echo htmlspecialchars($link['url']); ?>" 
                       target="_blank" 
                       rel="noopener noreferrer"
                       class="social-link flex items-center space-x-2 px-4 py-2 rounded-full bg-white/90 shadow-md text-pink-600 hover:text-white hover:bg-pink-600 transition-colors duration-300 border border-pink-100">
                        <span class="w-4 h-4"><?php echo $link['icon']; ?></span>
                        <span class="font-medium text-sm"><?php echo htmlspecialchars($link['name']); ?></span>
                    </a>
                <?php endforeach; ?>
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
        <div class="absolute bottom-3 w-full text-center text-sm text-white">
            <p>&copy; <?php echo date('Y'); ?> MANAMInvites.com. All rights reserved.</p>
        </div>
    </div>

    <script src="js/audio.js"></script>
</body>
</html>