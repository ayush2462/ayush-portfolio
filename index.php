<?php
require_once 'config/config.php';
require_once 'includes/functions.php';

// Get data from various sources
$github_data = getGitHubData(GITHUB_USERNAME);
$portfolio_data = getPortfolioData();

// Merge data with fallback to config
$profile = array_merge($personal_info, [
    'avatar' => $github_data['user']['avatar_url'] ?? 'assets/images/placeholder-avatar.png',
    'github_followers' => $github_data['user']['followers'] ?? 0,
    'github_repos' => $github_data['user']['public_repos'] ?? 0,
    'github_bio' => $github_data['user']['bio'] ?? $personal_info['bio']
]);

$repositories = $github_data['repositories'] ?? [];

// Generate meta data
$meta = generateMetaTags('Home', $profile['bio']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo sanitize($meta['title']); ?></title>
    <meta name="description" content="<?php echo sanitize($meta['description']); ?>">
    
    <!-- Open Graph Meta Tags -->
    <meta property="og:title" content="<?php echo sanitize($meta['title']); ?>">
    <meta property="og:description" content="<?php echo sanitize($meta['description']); ?>">
    <meta property="og:image" content="<?php echo sanitize($meta['image']); ?>">
    <meta property="og:url" content="<?php echo SITE_URL; ?>">
    <meta property="og:type" content="website">
    
    <!-- Twitter Card Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo sanitize($meta['title']); ?>">
    <meta name="twitter:description" content="<?php echo sanitize($meta['description']); ?>">
    <meta name="twitter:image" content="<?php echo sanitize($meta['image']); ?>">
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="assets/images/favicon.ico">
    
    <!-- CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@200;300;400;500;600;700;800;900&family=JetBrains+Mono:wght@200;300;400;500;600;700;800&family=Playfair+Display:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
    <style>
        /* ===== MODERN VARIABLES ===== */
        :root {
            /* Colors - Modern Glassmorphic Dark Theme */
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --secondary-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            --accent-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            --dark-gradient: linear-gradient(135deg, #0c0c0c 0%, #1a1a2e 50%, #16213e 100%);
            
            --bg-primary: #0a0a0f;
            --bg-secondary: #1a1a2e;
            --bg-tertiary: #16213e;
            --bg-glass: rgba(255, 255, 255, 0.03);
            --bg-glass-hover: rgba(255, 255, 255, 0.08);
            --bg-card: rgba(255, 255, 255, 0.05);
            
            --text-primary: #ffffff;
            --text-secondary: #b4b4c7;
            --text-tertiary: #8a8aa3;
            --text-accent: #667eea;
            
            --border-primary: rgba(255, 255, 255, 0.1);
            --border-accent: rgba(102, 126, 234, 0.3);
            
            /* Typography */
            --font-primary: 'Inter', system-ui, -apple-system, sans-serif;
            --font-display: 'Playfair Display', serif;
            --font-mono: 'JetBrains Mono', 'Fira Code', monospace;
            
            /* Shadows & Effects */
            --shadow-sm: 0 2px 4px rgba(0, 0, 0, 0.1);
            --shadow-md: 0 4px 8px rgba(0, 0, 0, 0.15);
            --shadow-lg: 0 8px 24px rgba(0, 0, 0, 0.2);
            --shadow-xl: 0 16px 40px rgba(0, 0, 0, 0.25);
            --shadow-glow: 0 0 20px rgba(102, 126, 234, 0.4);
            --shadow-glow-strong: 0 0 40px rgba(102, 126, 234, 0.6);
            
            /* Spacing */
            --space-xs: 0.25rem;
            --space-sm: 0.5rem;
            --space-md: 1rem;
            --space-lg: 1.5rem;
            --space-xl: 2rem;
            --space-2xl: 3rem;
            --space-3xl: 4rem;
            --space-4xl: 6rem;
            --space-5xl: 8rem;
            
            /* Border Radius */
            --radius-sm: 0.5rem;
            --radius-md: 0.75rem;
            --radius-lg: 1rem;
            --radius-xl: 1.5rem;
            --radius-2xl: 2rem;
            --radius-full: 50%;
            
            /* Transitions */
            --transition-fast: 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            --transition-normal: 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            --transition-slow: 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            
            /* Layout */
            --header-height: 5rem;
            --max-width: 1400px;
            --content-width: 1200px;
        }

        /* ===== BASE STYLES ===== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
            overflow-x: hidden;
        }

        body {
            font-family: var(--font-primary);
            background: var(--dark-gradient);
            color: var(--text-primary);
            line-height: 1.7;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        /* ===== SCROLLBAR ===== */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: var(--bg-primary);
        }

        ::-webkit-scrollbar-thumb {
            background: var(--primary-gradient);
            border-radius: var(--radius-full);
        }

        /* ===== HEADER ===== */
        .header {
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
            background: rgba(10, 10, 15, 0.85);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border-primary);
            transition: var(--transition-normal);
        }

        .nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: var(--header-height);
            max-width: var(--max-width);
            margin: 0 auto;
            padding: 0 var(--space-xl);
        }

        .nav__logo a {
            font-family: var(--font-display);
            font-size: 1.8rem;
            font-weight: 700;
            background: var(--primary-gradient);
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-decoration: none;
        }

        .nav__menu {
            display: flex;
            align-items: center;
            gap: var(--space-2xl);
        }

        .nav__list {
            display: flex;
            gap: var(--space-xl);
            list-style: none;
        }

        .nav__link {
            color: var(--text-secondary);
            text-decoration: none;
            font-weight: 500;
            position: relative;
            padding: var(--space-sm) 0;
            transition: var(--transition-normal);
        }

        .nav__link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--primary-gradient);
            transition: var(--transition-normal);
        }

        .nav__link:hover,
        .nav__link.active {
            color: var(--text-primary);
        }

        .nav__link:hover::after,
        .nav__link.active::after {
            width: 100%;
        }

        .nav__toggle {
            display: none;
            flex-direction: column;
            gap: 4px;
            cursor: pointer;
            padding: var(--space-sm);
        }

        .nav__toggle span {
            width: 25px;
            height: 2px;
            background: var(--text-primary);
            transition: var(--transition-normal);
        }

        /* ===== HERO SECTION ===== */
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
            background: var(--dark-gradient);
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 20% 50%, rgba(102, 126, 234, 0.15) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(116, 75, 162, 0.15) 0%, transparent 50%),
                radial-gradient(circle at 40% 80%, rgba(75, 172, 254, 0.1) 0%, transparent 50%);
        }

        .hero__container {
            max-width: var(--content-width);
            margin: 0 auto;
            padding: 0 var(--space-xl);
            display: grid;
            grid-template-columns: 1fr auto;
            gap: var(--space-4xl);
            align-items: center;
            position: relative;
            z-index: 2;
        }

        .hero__content {
            max-width: 600px;
        }

        .hero__greeting {
            font-size: 1.2rem;
            color: var(--text-accent);
            font-family: var(--font-mono);
            margin-bottom: var(--space-md);
            opacity: 0;
            animation: fadeInUp 0.8s ease-out 0.2s forwards;
        }

        .hero__title {
            font-family: var(--font-display);
            font-size: clamp(2.5rem, 5vw, 4rem);
            font-weight: 800;
            line-height: 1.1;
            margin-bottom: var(--space-md);
            background: var(--primary-gradient);
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            opacity: 0;
            animation: fadeInUp 0.8s ease-out 0.4s forwards;
        }

        .hero__subtitle {
            font-size: clamp(1.2rem, 3vw, 1.8rem);
            color: var(--text-secondary);
            margin-bottom: var(--space-xl);
            font-weight: 300;
            opacity: 0;
            animation: fadeInUp 0.8s ease-out 0.6s forwards;
        }

        .hero__description {
            font-size: 1.1rem;
            color: var(--text-tertiary);
            margin-bottom: var(--space-2xl);
            line-height: 1.7;
            opacity: 0;
            animation: fadeInUp 0.8s ease-out 0.8s forwards;
        }

        .hero__buttons {
            display: flex;
            gap: var(--space-lg);
            flex-wrap: wrap;
            opacity: 0;
            animation: fadeInUp 0.8s ease-out 1s forwards;
        }

        .hero__image {
            position: relative;
            opacity: 0;
            animation: fadeInRight 0.8s ease-out 0.6s forwards;
        }

        .hero__img {
            width: 320px;
            height: 320px;
            border-radius: var(--radius-2xl);
            object-fit: cover;
            border: 3px solid transparent;
            background: var(--primary-gradient);
            padding: 3px;
            box-shadow: var(--shadow-xl), var(--shadow-glow);
            transition: var(--transition-slow);
        }

        .hero__img:hover {
            transform: scale(1.05) rotate(2deg);
            box-shadow: var(--shadow-xl), var(--shadow-glow-strong);
        }

        .hero__social {
            position: absolute;
            left: -80px;
            top: 50%;
            transform: translateY(-50%);
            display: flex;
            flex-direction: column;
            gap: var(--space-lg);
        }

        .social__link {
            width: 50px;
            height: 50px;
            background: var(--bg-glass);
            backdrop-filter: blur(20px);
            border: 1px solid var(--border-primary);
            border-radius: var(--radius-lg);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-accent);
            font-size: 1.2rem;
            transition: var(--transition-normal);
            text-decoration: none;
        }

        .social__link:hover {
            background: var(--primary-gradient);
            color: white;
            transform: translateX(8px);
            box-shadow: var(--shadow-glow);
        }

        /* ===== ABOUT SECTION ===== */
        .about {
            padding: var(--space-5xl) 0;
            position: relative;
        }

        .about::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 70% 30%, rgba(102, 126, 234, 0.08) 0%, transparent 50%);
        }

        .about__container {
            max-width: var(--content-width);
            margin: 0 auto;
            padding: 0 var(--space-xl);
            position: relative;
            z-index: 2;
        }

        .section__header {
            text-align: center;
            margin-bottom: var(--space-4xl);
        }

        .section__subtitle {
            font-family: var(--font-mono);
            font-size: 0.9rem;
            color: var(--text-accent);
            margin-bottom: var(--space-md);
            letter-spacing: 0.1em;
            text-transform: uppercase;
        }

        .section__title {
            font-family: var(--font-display);
            font-size: clamp(2rem, 4vw, 3.5rem);
            font-weight: 700;
            background: var(--primary-gradient);
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: var(--space-lg);
        }

        .about__content {
            display: grid;
            grid-template-columns: auto 1fr;
            gap: var(--space-4xl);
            align-items: center;
        }

        .about__image {
            position: relative;
        }

        .about__img {
            width: 400px;
            height: 500px;
            object-fit: cover;
            border-radius: var(--radius-2xl);
            box-shadow: var(--shadow-xl);
            transition: var(--transition-slow);
        }

        .about__img:hover {
            transform: scale(1.02);
        }

        .about__data h3 {
            font-family: var(--font-display);
            font-size: 2.2rem;
            margin-bottom: var(--space-xl);
            color: var(--text-primary);
        }

        .about__description {
            font-size: 1.1rem;
            color: var(--text-secondary);
            margin-bottom: var(--space-2xl);
            line-height: 1.8;
        }

        .about__stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: var(--space-xl);
            margin-bottom: var(--space-2xl);
        }

        .stat__card {
            background: var(--bg-glass);
            backdrop-filter: blur(20px);
            border: 1px solid var(--border-primary);
            border-radius: var(--radius-xl);
            padding: var(--space-xl);
            text-align: center;
            transition: var(--transition-normal);
            position: relative;
            overflow: hidden;
        }

        .stat__card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 2px;
            background: var(--primary-gradient);
        }

        .stat__card:hover {
            background: var(--bg-glass-hover);
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }

        .stat__number {
            font-size: 2.5rem;
            font-weight: 800;
            background: var(--primary-gradient);
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            display: block;
            margin-bottom: var(--space-sm);
        }

        .stat__label {
            color: var(--text-tertiary);
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            font-size: 0.85rem;
        }

        /* ===== SKILLS SECTION ===== */
        .skills {
            padding: var(--space-5xl) 0;
            background: linear-gradient(180deg, var(--bg-primary) 0%, var(--bg-secondary) 100%);
        }

        .skills__container {
            max-width: var(--content-width);
            margin: 0 auto;
            padding: 0 var(--space-xl);
        }

        .skills__grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: var(--space-2xl);
            margin-top: var(--space-3xl);
        }

        .skill__category {
            background: var(--bg-glass);
            backdrop-filter: blur(20px);
            border: 1px solid var(--border-primary);
            border-radius: var(--radius-xl);
            padding: var(--space-2xl);
            transition: var(--transition-normal);
            position: relative;
            overflow: hidden;
        }

        .skill__category::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 3px;
            background: var(--primary-gradient);
        }

        .skill__category:hover {
            background: var(--bg-glass-hover);
            transform: translateY(-8px);
            box-shadow: var(--shadow-lg);
        }

        .skill__header {
            display: flex;
            align-items: center;
            gap: var(--space-lg);
            margin-bottom: var(--space-xl);
        }

        .skill__icon {
            width: 60px;
            height: 60px;
            background: var(--primary-gradient);
            border-radius: var(--radius-lg);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
        }

        .skill__title {
            font-size: 1.4rem;
            font-weight: 600;
            color: var(--text-primary);
        }

        .skills__list {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: var(--space-lg);
        }

        .skill__item {
            display: flex;
            align-items: center;
            gap: var(--space-md);
            padding: var(--space-md);
            background: rgba(255, 255, 255, 0.02);
            border-radius: var(--radius-md);
            transition: var(--transition-normal);
        }

        .skill__item:hover {
            background: rgba(255, 255, 255, 0.05);
            transform: translateX(5px);
        }

        .skill__dot {
            width: 8px;
            height: 8px;
            background: var(--accent-gradient);
            border-radius: var(--radius-full);
            flex-shrink: 0;
        }

        .skill__name {
            color: var(--text-secondary);
            font-weight: 500;
        }

        /* ===== PROJECTS SECTION ===== */
        .projects {
            padding: var(--space-5xl) 0;
            position: relative;
        }

        .projects__container {
            max-width: var(--content-width);
            margin: 0 auto;
            padding: 0 var(--space-xl);
        }

        .projects__grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(380px, 1fr));
            gap: var(--space-2xl);
            margin-top: var(--space-3xl);
        }

        .project__card {
            background: var(--bg-glass);
            backdrop-filter: blur(20px);
            border: 1px solid var(--border-primary);
            border-radius: var(--radius-xl);
            padding: var(--space-2xl);
            transition: var(--transition-normal);
            position: relative;
            overflow: hidden;
            height: fit-content;
        }

        .project__card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 3px;
            background: var(--secondary-gradient);
        }

        .project__card:hover {
            background: var(--bg-glass-hover);
            transform: translateY(-10px);
            box-shadow: var(--shadow-xl);
            border-color: var(--border-accent);
        }

        .project__header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            margin-bottom: var(--space-lg);
        }

        .project__title {
            font-size: 1.3rem;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: var(--space-sm);
        }

        .project__description {
            color: var(--text-secondary);
            line-height: 1.6;
            margin-bottom: var(--space-xl);
        }

        .project__tech {
            display: flex;
            flex-wrap: wrap;
            gap: var(--space-sm);
            margin-bottom: var(--space-xl);
        }

        .tech__tag {
            padding: var(--space-xs) var(--space-md);
            background: var(--bg-tertiary);
            color: var(--text-accent);
            border-radius: var(--radius-full);
            font-size: 0.8rem;
            font-family: var(--font-mono);
            font-weight: 500;
            border: 1px solid var(--border-primary);
        }

        .project__stats {
            display: flex;
            align-items: center;
            gap: var(--space-lg);
            margin-bottom: var(--space-xl);
            font-size: 0.9rem;
            color: var(--text-tertiary);
        }

        .project__stat {
            display: flex;
            align-items: center;
            gap: var(--space-xs);
        }

        .project__actions {
            display: flex;
            gap: var(--space-md);
        }

        /* ===== CONTACT SECTION ===== */
        .contact {
            padding: var(--space-5xl) 0;
            background: var(--bg-secondary);
        }

        .contact__container {
            max-width: var(--content-width);
            margin: 0 auto;
            padding: 0 var(--space-xl);
        }

        .contact__content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: var(--space-4xl);
            margin-top: var(--space-3xl);
        }

        .contact__info h3 {
            font-size: 1.8rem;
            margin-bottom: var(--space-xl);
            color: var(--text-primary);
        }

        .contact__cards {
            display: flex;
            flex-direction: column;
            gap: var(--space-lg);
        }

        .contact__card {
            background: var(--bg-glass);
            backdrop-filter: blur(20px);
            border: 1px solid var(--border-primary);
            border-radius: var(--radius-xl);
            padding: var(--space-xl);
            transition: var(--transition-normal);
            display: flex;
            align-items: center;
            gap: var(--space-lg);
        }

        .contact__card:hover {
            background: var(--bg-glass-hover);
            transform: translateX(8px);
            border-color: var(--border-accent);
        }

        .contact__card-icon {
            width: 60px;
            height: 60px;
            background: var(--primary-gradient);
            border-radius: var(--radius-lg);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            color: white;
            flex-shrink: 0;
        }

        .contact__card-content h4 {
            font-size: 1.1rem;
            margin-bottom: var(--space-xs);
            color: var(--text-primary);
        }

        .contact__card-data {
            color: var(--text-secondary);
            margin-bottom: var(--space-sm);
        }

        .contact__card-link {
            color: var(--text-accent);
            font-weight: 500;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: var(--space-xs);
            transition: var(--transition-normal);
        }

        .contact__card-link:hover {
            color: var(--text-primary);
        }

        .contact__form {
            background: var(--bg-glass);
            backdrop-filter: blur(20px);
            border: 1px solid var(--border-primary);
            border-radius: var(--radius-xl);
            padding: var(--space-2xl);
        }

        .form__group {
            margin-bottom: var(--space-xl);
            position: relative;
        }

        .form__label {
            display: block;
            margin-bottom: var(--space-sm);
            color: var(--text-primary);
            font-weight: 500;
        }

        .form__input,
        .form__textarea {
            width: 100%;
            padding: var(--space-lg);
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--border-primary);
            border-radius: var(--radius-lg);
            color: var(--text-primary);
            font-family: var(--font-primary);
            font-size: 1rem;
            transition: var(--transition-normal);
        }

        .form__input:focus,
        .form__textarea:focus {
            outline: none;
            border-color: var(--text-accent);
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
            background: rgba(255, 255, 255, 0.08);
        }

        .form__textarea {
            min-height: 150px;
            resize: vertical;
        }

        /* ===== BUTTONS ===== */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: var(--space-sm);
            padding: var(--space-lg) var(--space-xl);
            border: none;
            border-radius: var(--radius-full);
            font-weight: 600;
            text-decoration: none;
            transition: var(--transition-normal);
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: var(--transition-slow);
        }

        .btn:hover::before {
            left: 100%;
        }

        .btn-primary {
            background: var(--primary-gradient);
            color: white;
            box-shadow: var(--shadow-md);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-lg), var(--shadow-glow);
        }

        .btn-secondary {
            background: var(--bg-glass);
            color: var(--text-primary);
            border: 1px solid var(--border-primary);
            backdrop-filter: blur(20px);
        }

        .btn-secondary:hover {
            background: var(--bg-glass-hover);
            border-color: var(--text-accent);
            transform: translateY(-3px);
        }

        .btn-outline {
            background: transparent;
            color: var(--text-accent);
            border: 2px solid var(--text-accent);
        }

        .btn-outline:hover {
            background: var(--text-accent);
            color: white;
            box-shadow: var(--shadow-glow);
        }

        /* ===== FOOTER ===== */
        .footer {
            background: var(--bg-primary);
            border-top: 1px solid var(--border-primary);
            padding: var(--space-4xl) 0 var(--space-xl);
        }

        .footer__container {
            max-width: var(--content-width);
            margin: 0 auto;
            padding: 0 var(--space-xl);
            text-align: center;
        }

        .footer__title {
            font-family: var(--font-display);
            font-size: 2rem;
            margin-bottom: var(--space-lg);
            background: var(--primary-gradient);
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .footer__nav {
            display: flex;
            justify-content: center;
            gap: var(--space-2xl);
            margin-bottom: var(--space-2xl);
        }

        .footer__link {
            color: var(--text-secondary);
            text-decoration: none;
            font-weight: 500;
            transition: var(--transition-normal);
        }

        .footer__link:hover {
            color: var(--text-accent);
        }

        .footer__social {
            display: flex;
            justify-content: center;
            gap: var(--space-lg);
            margin-bottom: var(--space-2xl);
        }

        .footer__social-link {
            width: 50px;
            height: 50px;
            background: var(--bg-glass);
            backdrop-filter: blur(20px);
            border: 1px solid var(--border-primary);
            border-radius: var(--radius-lg);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-accent);
            font-size: 1.2rem;
            transition: var(--transition-normal);
            text-decoration: none;
        }

        .footer__social-link:hover {
            background: var(--primary-gradient);
            color: white;
            transform: translateY(-3px);
            box-shadow: var(--shadow-glow);
        }

        .footer__copy {
            color: var(--text-tertiary);
            font-size: 0.9rem;
            border-top: 1px solid var(--border-primary);
            padding-top: var(--space-lg);
        }

        /* ===== SCROLL TO TOP ===== */
        .scroll-top {
            position: fixed;
            bottom: var(--space-xl);
            right: var(--space-xl);
            width: 60px;
            height: 60px;
            background: var(--primary-gradient);
            border-radius: var(--radius-full);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.2rem;
            text-decoration: none;
            opacity: 0;
            visibility: hidden;
            transition: var(--transition-normal);
            z-index: 100;
            box-shadow: var(--shadow-lg);
        }

        .scroll-top.show {
            opacity: 1;
            visibility: visible;
        }

        .scroll-top:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-xl), var(--shadow-glow);
        }

        /* ===== ANIMATIONS ===== */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeInRight {
            from {
                opacity: 0;
                transform: translateX(30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(-10px);
            }
        }

        .animate-float {
            animation: float 6s ease-in-out infinite;
        }

        /* ===== RESPONSIVE DESIGN ===== */
        @media (max-width: 1200px) {
            .hero__container,
            .about__content {
                grid-template-columns: 1fr;
                gap: var(--space-3xl);
                text-align: center;
            }

            .hero__social,
            .about__image {
                position: static;
                transform: none;
            }

            .hero__social {
                flex-direction: row;
                justify-content: center;
                margin-top: var(--space-xl);
            }

            .about__img {
                width: 300px;
                height: 350px;
                justify-self: center;
            }
        }

        @media (max-width: 768px) {
            .nav__menu {
                position: fixed;
                top: var(--header-height);
                left: -100%;
                width: 100%;
                height: calc(100vh - var(--header-height));
                background: rgba(10, 10, 15, 0.95);
                backdrop-filter: blur(20px);
                flex-direction: column;
                justify-content: flex-start;
                padding-top: var(--space-3xl);
                transition: var(--transition-normal);
            }

            .nav__menu.active {
                left: 0;
            }

            .nav__list {
                flex-direction: column;
                gap: var(--space-2xl);
            }

            .nav__toggle {
                display: flex;
            }

            .nav__toggle.active span:nth-child(1) {
                transform: rotate(45deg) translate(6px, 6px);
            }

            .nav__toggle.active span:nth-child(2) {
                opacity: 0;
            }

            .nav__toggle.active span:nth-child(3) {
                transform: rotate(-45deg) translate(6px, -6px);
            }

            .hero__img {
                width: 250px;
                height: 250px;
            }

            .about__stats {
                grid-template-columns: 1fr;
            }

            .skills__grid {
                grid-template-columns: 1fr;
            }

            .skills__list {
                grid-template-columns: 1fr;
            }

            .projects__grid {
                grid-template-columns: 1fr;
            }

            .contact__content {
                grid-template-columns: 1fr;
                gap: var(--space-2xl);
            }

            .footer__nav {
                flex-wrap: wrap;
                gap: var(--space-lg);
            }
        }

        @media (max-width: 480px) {
            .nav {
                padding: 0 var(--space-lg);
            }

            .hero__container,
            .about__container,
            .skills__container,
            .projects__container,
            .contact__container,
            .footer__container {
                padding: 0 var(--space-lg);
            }

            .hero__buttons {
                flex-direction: column;
                align-items: center;
            }

            .about__img {
                width: 250px;
                height: 300px;
            }

            .skill__category {
                padding: var(--space-xl);
            }

            .project__card {
                padding: var(--space-xl);
            }

            .contact__form {
                padding: var(--space-xl);
            }
        }

        /* ===== UTILITY CLASSES ===== */
        .text-gradient {
            background: var(--primary-gradient);
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .glass-card {
            background: var(--bg-glass);
            backdrop-filter: blur(20px);
            border: 1px solid var(--border-primary);
            border-radius: var(--radius-xl);
        }

        .hover-lift:hover {
            transform: translateY(-5px);
        }

        .hover-glow:hover {
            box-shadow: var(--shadow-glow);
        }

        /* ===== LOADING STATES ===== */
        .loading {
            position: relative;
            overflow: hidden;
        }

        .loading::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.1), transparent);
            animation: shimmer 1.5s infinite;
        }

        @keyframes shimmer {
            0% { left: -100%; }
            100% { left: 100%; }
        }

        /* ===== ENHANCED FOCUS STATES ===== */
        .btn:focus,
        .form__input:focus,
        .form__textarea:focus,
        .nav__link:focus {
            outline: 2px solid var(--text-accent);
            outline-offset: 2px;
        }

        /* ===== THEME TOGGLE ===== */
        .theme-toggle {
            position: fixed;
            top: 50%;
            right: var(--space-lg);
            transform: translateY(-50%);
            width: 50px;
            height: 50px;
            background: var(--bg-glass);
            backdrop-filter: blur(20px);
            border: 1px solid var(--border-primary);
            border-radius: var(--radius-full);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: var(--transition-normal);
            z-index: 100;
        }

        .theme-toggle:hover {
            background: var(--primary-gradient);
            box-shadow: var(--shadow-glow);
        }
    </style>
</head>
<body>
    <!-- Theme Toggle -->
    <button class="theme-toggle" id="theme-toggle" aria-label="Toggle theme">
        <i class="fas fa-moon"></i>
    </button>

    <!-- Header -->
    <header class="header" id="header">
        <nav class="nav">
            <div class="nav__logo">
                <a href="#home"><?php echo sanitize($profile['name']); ?></a>
            </div>
            <div class="nav__menu" id="nav-menu">
                <ul class="nav__list">
                    <li class="nav__item">
                        <a href="#home" class="nav__link active">Home</a>
                    </li>
                    <li class="nav__item">
                        <a href="#about" class="nav__link">About</a>
                    </li>
                    <li class="nav__item">
                        <a href="#skills" class="nav__link">Skills</a>
                    </li>
                    <li class="nav__item">
                        <a href="#projects" class="nav__link">Projects</a>
                    </li>
                    <li class="nav__item">
                        <a href="#contact" class="nav__link">Contact</a>
                    </li>
                </ul>
            </div>
            <div class="nav__toggle" id="nav-toggle">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </nav>
    </header>

    <main class="main">
        <!-- Hero Section -->
        <section class="hero" id="home">
            <div class="hero__container">
                <div class="hero__content">
                    <p class="hero__greeting">👋 Hello, I'm</p>
                    <h1 class="hero__title"><?php echo sanitize($profile['name']); ?></h1>
                    <h2 class="hero__subtitle"><?php echo sanitize($profile['title']); ?></h2>
                    <p class="hero__description">
                        <?php echo sanitize($profile['bio']); ?>
                    </p>
                    <div class="hero__buttons">
                        <a href="#contact" class="btn btn-primary">
                            <i class="fas fa-envelope"></i>
                            Let's Connect
                        </a>
                        <a href="<?php echo sanitize($profile['contact']['github']); ?>" target="_blank" class="btn btn-secondary">
                            <i class="fab fa-github"></i>
                            View Work
                        </a>
                    </div>
                </div>
                
                <div class="hero__image animate-float">
                    <div class="hero__social">
                        <a href="<?php echo sanitize($profile['contact']['linkedin']); ?>" target="_blank" class="social__link" title="LinkedIn">
                            <i class="fab fa-linkedin"></i>
                        </a>
                        <a href="<?php echo sanitize($profile['contact']['github']); ?>" target="_blank" class="social__link" title="GitHub">
                            <i class="fab fa-github"></i>
                        </a>
                        <a href="mailto:<?php echo sanitize(SITE_EMAIL); ?>" class="social__link" title="Email">
                            <i class="fas fa-envelope"></i>
                        </a>
                    </div>
                    <img src="<?php echo sanitize($profile['avatar']); ?>" alt="<?php echo sanitize($profile['name']); ?>" class="hero__img">
                </div>
            </div>
        </section>

        <!-- About Section -->
        <section class="about" id="about">
            <div class="about__container">
                <div class="section__header">
                    <p class="section__subtitle">Get to know me</p>
                    <h2 class="section__title">About Me</h2>
                </div>
                
                <div class="about__content">
                    <div class="about__image">
                        <img src="<?php echo sanitize($profile['avatar']); ?>" alt="<?php echo sanitize($profile['name']); ?>" class="about__img">
                    </div>
                    
                    <div class="about__data">
                        <h3>Passionate Developer & Creative Problem Solver</h3>
                        <p class="about__description">
                            <?php echo sanitize($profile['github_bio'] ?: $profile['bio']); ?>
                            I believe in writing clean, efficient code and creating meaningful digital experiences 
                            that make a difference. When I'm not coding, you'll find me exploring new technologies 
                            and contributing to open-source projects.
                        </p>
                        
                        <div class="about__stats">
                            <div class="stat__card hover-lift">
                                <span class="stat__number"><?php echo $profile['github_repos']; ?>+</span>
                                <span class="stat__label">Projects</span>
                            </div>
                            <div class="stat__card hover-lift">
                                <span class="stat__number"><?php echo $profile['github_followers']; ?>+</span>
                                <span class="stat__label">Followers</span>
                            </div>
                            <div class="stat__card hover-lift">
                                <span class="stat__number">3+</span>
                                <span class="stat__label">Years Experience</span>
                            </div>
                        </div>
                        
                        <div class="about__details">
                            <div class="detail__item">
                                <i class="fas fa-graduation-cap"></i>
                                <span><?php echo sanitize($profile['education']); ?></span>
                            </div>
                            <div class="detail__item">
                                <i class="fas fa-map-marker-alt"></i>
                                <span><?php echo sanitize($profile['location']); ?></span>
                            </div>
                            <div class="detail__item">
                                <i class="fas fa-calendar-alt"></i>
                                <span>Available for opportunities</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Skills Section -->
        <section class="skills" id="skills">
            <div class="skills__container">
                <div class="section__header">
                    <p class="section__subtitle">My expertise</p>
                    <h2 class="section__title">Skills & Technologies</h2>
                </div>
                
                <div class="skills__grid">
                    <div class="skill__category hover-lift">
                        <div class="skill__header">
                            <div class="skill__icon">
                                <i class="fas fa-code"></i>
                            </div>
                            <h3 class="skill__title">Development</h3>
                        </div>
                        <div class="skills__list">
                            <?php foreach (array_slice($profile['skills'], 0, 15) as $skill): ?>
                            <div class="skill__item">
                                <div class="skill__dot"></div>
                                <span class="skill__name"><?php echo sanitize($skill); ?></span>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    
                    <div class="skill__category hover-lift">
                        <div class="skill__header">
                            <div class="skill__icon">
                                <i class="fas fa-tools"></i>
                            </div>
                            <h3 class="skill__title">Tools & Platforms</h3>
                        </div>
                        <div class="skills__list">
                            <div class="skill__item">
                                <div class="skill__dot"></div>
                                <span class="skill__name">Git & GitHub</span>
                            </div>
                           
                            <div class="skill__item">
                                <div class="skill__dot"></div>
                                <span class="skill__name">VS Code</span>
                            </div>
                            <div class="skill__item">
                                <div class="skill__dot"></div>
                                <span class="skill__name">Node JS</span>
                            </div>
                            <div class="skill__item">
                                <div class="skill__dot"></div>
                                <span class="skill__name">Microsoft Office</span>
                            </div>
                            <div class="skill__item">
                                <div class="skill__dot"></div>
                                <span class="skill__name">Pycharm</span>
                            </div>
                            <div class="skill__item">
                                <div class="skill__dot"></div>
                                <span class="skill__name">Postman</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="skill__category hover-lift">
                        <div class="skill__header">
                            <div class="skill__icon">
                                <i class="fas fa-heart"></i>
                            </div>
                            <h3 class="skill__title">Interests</h3>
                        </div>
                        <div class="skills__list">
                            <?php foreach ($profile['interests'] as $interest): ?>
                            <div class="skill__item">
                                <div class="skill__dot"></div>
                                <span class="skill__name"><?php echo sanitize($interest); ?></span>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Projects Section -->
        <section class="projects" id="projects">
            <div class="projects__container">
                <div class="section__header">
                    <p class="section__subtitle">My recent work</p>
                    <h2 class="section__title">Featured Projects</h2>
                </div>
                
                <div class="projects__grid">
                    <?php if (!empty($repositories)): ?>
                        <?php foreach (array_slice($repositories, 0, 6) as $index => $repo): ?>
                        <div class="project__card hover-lift" style="animation-delay: <?php echo $index * 0.1; ?>s">
                            <div class="project__header">
                                <h3 class="project__title"><?php echo sanitize($repo['name']); ?></h3>
                                <div class="project__links">
                                    <a href="<?php echo sanitize($repo['html_url']); ?>" target="_blank" class="project__link" title="View Code">
                                        <i class="fab fa-github"></i>
                                    </a>
                                    <?php if ($repo['homepage']): ?>
                                    <a href="<?php echo sanitize($repo['homepage']); ?>" target="_blank" class="project__link" title="Live Demo">
                                        <i class="fas fa-external-link-alt"></i>
                                    </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <p class="project__description">
                                <?php echo sanitize($repo['description'] ?: 'A showcase of modern development practices and clean code architecture.'); ?>
                            </p>
                            
                            <?php if ($repo['language']): ?>
                            <div class="project__tech">
                                <span class="tech__tag" style="border-color: <?php echo getLanguageColor($repo['language']); ?>;">
                                    <?php echo sanitize($repo['language']); ?>
                                </span>
                                <span class="tech__tag">Git</span>
                                <span class="tech__tag">Open Source</span>
                            </div>
                            <?php endif; ?>
                            
                            <div class="project__stats">
                                <div class="project__stat">
                                    <i class="fas fa-star"></i>
                                    <span><?php echo $repo['stargazers_count']; ?></span>
                                </div>
                                <div class="project__stat">
                                    <i class="fas fa-code-branch"></i>
                                    <span><?php echo $repo['forks_count']; ?></span>
                                </div>
                                <div class="project__stat">
                                    <i class="fas fa-clock"></i>
                                    <span><?php echo timeAgo($repo['updated_at']); ?></span>
                                </div>
                            </div>
                            
                            <div class="project__actions">
                                <a href="<?php echo sanitize($repo['html_url']); ?>" target="_blank" class="btn btn-outline">
                                    <i class="fab fa-github"></i>
                                    Code
                                </a>
                                <?php if ($repo['homepage']): ?>
                                <a href="<?php echo sanitize($repo['homepage']); ?>" target="_blank" class="btn btn-secondary">
                                    <i class="fas fa-external-link-alt"></i>
                                    Demo
                                </a>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="projects__empty">
                            <div class="empty__icon">
                                <i class="fas fa-folder-open"></i>
                            </div>
                            <h3>No Projects Found</h3>
                            <p>Projects will appear here once the GitHub connection is established.</p>
                            <a href="<?php echo sanitize($profile['contact']['github']); ?>" target="_blank" class="btn btn-primary">
                                <i class="fab fa-github"></i>
                                Visit GitHub
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
                
                <?php if (!empty($repositories) && count($repositories) > 6): ?>
                <div class="projects__footer">
                    <a href="<?php echo sanitize($profile['contact']['github']); ?>" target="_blank" class="btn btn-primary">
                        <i class="fab fa-github"></i>
                        View All Projects
                    </a>
                </div>
                <?php endif; ?>
            </div>
        </section>

        <!-- Contact Section -->
        <section class="contact" id="contact">
            <div class="contact__container">
                <div class="section__header">
                    <p class="section__subtitle">Let's work together</p>
                    <h2 class="section__title">Get In Touch</h2>
                </div>
                
                <div class="contact__content">
                    <div class="contact__info">
                        <h3>Let's create something amazing together</h3>
                        <p style="color: var(--text-secondary); margin-bottom: var(--space-2xl); line-height: 1.7;">
                            I'm always open to discussing new opportunities, creative projects, 
                            or just having a chat about technology and innovation.
                        </p>
                        
                        <div class="contact__cards">
                            <div class="contact__card hover-lift">
                                <div class="contact__card-icon">
                                    <i class="fas fa-envelope"></i>
                                </div>
                                <div class="contact__card-content">
                                    <h4>Email</h4>
                                    <p class="contact__card-data"><?php echo sanitize(SITE_EMAIL); ?></p>
                                    <a href="mailto:<?php echo sanitize(SITE_EMAIL); ?>" class="contact__card-link">
                                        Send Email <i class="fas fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                            
                            <div class="contact__card hover-lift">
                                <div class="contact__card-icon">
                                    <i class="fab fa-linkedin"></i>
                                </div>
                                <div class="contact__card-content">
                                    <h4>LinkedIn</h4>
                                    <p class="contact__card-data">Professional Network</p>
                                    <a href="<?php echo sanitize($profile['contact']['linkedin']); ?>" target="_blank" class="contact__card-link">
                                        Connect <i class="fas fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                            
                            <div class="contact__card hover-lift">
                                <div class="contact__card-icon">
                                    <i class="fab fa-github"></i>
                                </div>
                                <div class="contact__card-content">
                                    <h4>GitHub</h4>
                                    <p class="contact__card-data">Open Source Projects</p>
                                    <a href="<?php echo sanitize($profile['contact']['github']); ?>" target="_blank" class="contact__card-link">
                                        Follow <i class="fas fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <form class="contact__form glass-card" id="contact-form">
                        <h3 style="margin-bottom: var(--space-xl); color: var(--text-primary);">Send me a message</h3>
                        
                        <div class="form__group">
                            <label class="form__label">Full Name</label>
                            <input type="text" name="name" class="form__input" placeholder="Your full name" required>
                        </div>
                        
                        <div class="form__group">
                            <label class="form__label">Email Address</label>
                            <input type="email" name="email" class="form__input" placeholder="your.email@example.com" required>
                        </div>
                        
                        <div class="form__group">
                            <label class="form__label">Subject</label>
                            <input type="text" name="subject" class="form__input" placeholder="What's this about?">
                        </div>
                        
                        <div class="form__group">
                            <label class="form__label">Message</label>
                            <textarea name="message" class="form__textarea" placeholder="Tell me about your project, idea, or just say hello!" required></textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-primary" style="width: 100%;">
                            <i class="fas fa-paper-plane"></i>
                            Send Message
                        </button>
                    </form>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer__container">
            <h2 class="footer__title"><?php echo sanitize($profile['name']); ?></h2>
            
            <nav class="footer__nav">
                <a href="#about" class="footer__link">About</a>
                <a href="#skills" class="footer__link">Skills</a>
                <a href="#projects" class="footer__link">Projects</a>
                <a href="#contact" class="footer__link">Contact</a>
            </nav>
            
            <div class="footer__social">
                <a href="<?php echo sanitize($profile['contact']['linkedin']); ?>" target="_blank" class="footer__social-link">
                    <i class="fab fa-linkedin"></i>
                </a>
                <a href="<?php echo sanitize($profile['contact']['github']); ?>" target="_blank" class="footer__social-link">
                    <!-- <i class="fab fa-github"></i> -->
                </a>
                <a href="mailto:<?php echo sanitize(SITE_EMAIL); ?>" class="footer__social-link">
                    <i class="fas fa-envelope"></i>
                </a>
            </div>
            
            <p class="footer__copy">
                © <?php echo date('Y'); ?> <?php echo sanitize($profile['name']); ?>. Crafted with passion and code.
            </p>
        </div>
    </footer>

    <!-- Scroll to Top -->
    <a href="#home" class="scroll-top" id="scroll-top">
        <i class="fas fa-arrow-up"></i>
    </a>

    <!-- JavaScript -->
    <script>
        // ===== NAVIGATION FUNCTIONALITY =====
        const navToggle = document.getElementById('nav-toggle');
        const navMenu = document.getElementById('nav-menu');
        const navLinks = document.querySelectorAll('.nav__link');
        const header = document.getElementById('header');

        // Toggle mobile menu
        navToggle?.addEventListener('click', () => {
            navMenu.classList.toggle('active');
            navToggle.classList.toggle('active');
        });

        // Close mobile menu when clicking on links
        navLinks.forEach(link => {
            link.addEventListener('click', () => {
                navMenu.classList.remove('active');
                navToggle.classList.remove('active');
            });
        });

        // ===== SCROLL EFFECTS =====
        const scrollTop = document.getElementById('scroll-top');

        window.addEventListener('scroll', () => {
            const scrollY = window.pageYOffset;
            
            // Header background on scroll
            if (scrollY >= 80) {
                header.style.background = 'rgba(10, 10, 15, 0.95)';
                header.style.boxShadow = '0 4px 20px rgba(0, 0, 0, 0.3)';
            } else {
                header.style.background = 'rgba(10, 10, 15, 0.85)';
                header.style.boxShadow = 'none';
            }
            
            // Show/hide scroll to top button
            if (scrollY >= 500) {
                scrollTop.classList.add('show');
            } else {
                scrollTop.classList.remove('show');
            }
        });

        // ===== ACTIVE NAVIGATION LINK =====
        const sections = document.querySelectorAll('section[id]');

        function scrollActive() {
            const scrollY = window.pageYOffset;

            sections.forEach(current => {
                const sectionHeight = current.offsetHeight;
                const sectionTop = current.offsetTop - 100;
                const sectionId = current.getAttribute('id');
                const navLink = document.querySelector(`.nav__link[href*="${sectionId}"]`);

                if (scrollY > sectionTop && scrollY <= sectionTop + sectionHeight) {
                    navLink?.classList.add('active');
                } else {
                    navLink?.classList.remove('active');
                }
            });
        }

        window.addEventListener('scroll', scrollActive);

        // ===== SMOOTH SCROLLING =====
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // ===== CONTACT FORM =====
        const contactForm = document.getElementById('contact-form');

        contactForm?.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const button = this.querySelector('button[type="submit"]');
            const originalText = button.innerHTML;
            
            // Show loading state
            button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
            button.disabled = true;
            
            // Simulate form submission (replace with actual endpoint)
            setTimeout(() => {
                button.innerHTML = '<i class="fas fa-check"></i> Message Sent!';
                button.style.background = 'var(--success-gradient, #10b981)';
                
                // Reset form
                this.reset();
                
                // Reset button after 3 seconds
                setTimeout(() => {
                    button.innerHTML = originalText;
                    button.disabled = false;
                    button.style.background = '';
                }, 3000);
            }, 2000);
        });

        // ===== THEME TOGGLE =====
        const themeToggle = document.getElementById('theme-toggle');
        let isDark = true;

        themeToggle?.addEventListener('click', () => {
            isDark = !isDark;
            
            if (isDark) {
                // Dark theme (default)
                themeToggle.innerHTML = '<i class="fas fa-moon"></i>';
                document.documentElement.style.setProperty('--bg-primary', '#0a0a0f');
                document.documentElement.style.setProperty('--bg-secondary', '#1a1a2e');
                document.documentElement.style.setProperty('--text-primary', '#ffffff');
            } else {
                // Light theme
                themeToggle.innerHTML = '<i class="fas fa-sun"></i>';
                document.documentElement.style.setProperty('--bg-primary', '#ffffff');
                document.documentElement.style.setProperty('--bg-secondary', '#f8fafc');
                document.documentElement.style.setProperty('--text-primary', '#1a202c');
            }
        });

        // ===== INTERSECTION OBSERVER FOR ANIMATIONS =====
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        // Observe elements for animation
        document.querySelectorAll('.skill__category, .project__card, .stat__card').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(20px)';
            el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(el);
        });

        // ===== TYPING EFFECT FOR HERO SUBTITLE =====
        const subtitle = document.querySelector('.hero__subtitle');
        if (subtitle) {
            const text = subtitle.textContent;
            subtitle.textContent = '';
            
            let i = 0;
            const typeWriter = () => {
                if (i < text.length) {
                    subtitle.textContent += text.charAt(i);
                    i++;
                    setTimeout(typeWriter, 50);
                }
            };
            
            // Start typing effect after hero animation
            setTimeout(typeWriter, 1500);
        }

        // ===== PARALLAX SCROLLING =====
        window.addEventListener('scroll', () => {
            const scrolled = window.pageYOffset;
            const parallaxElements = document.querySelectorAll('.animate-float');
            
            parallaxElements.forEach(element => {
                const speed = 0.5;
                element.style.transform = `translateY(${scrolled * speed}px)`;
            });
        });

        // ===== ENHANCED HOVER EFFECTS =====
        document.querySelectorAll('.project__card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.background = 'var(--bg-glass-hover)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.background = 'var(--bg-glass)';
            });
        });

        // ===== LOADING SCREEN =====
        window.addEventListener('load', () => {
            const loader = document.querySelector('.loader');
            if (loader) {
                loader.style.opacity = '0';
                setTimeout(() => {
                    loader.style.display = 'none';
                }, 500);
            }
        });

        // ===== COPY TO CLIPBOARD =====
        function copyToClipboard(text) {
            navigator.clipboard.writeText(text).then(() => {
                // Show success message
                const toast = document.createElement('div');
                toast.textContent = 'Copied to clipboard!';
                toast.style.cssText = `
                    position: fixed;
                    top: 20px;
                    right: 20px;
                    background: var(--primary-gradient);
                    color: white;
                    padding: 12px 20px;
                    border-radius: 8px;
                    z-index: 1000;
                    transition: opacity 0.3s ease;
                `;
                document.body.appendChild(toast);
                
                setTimeout(() => {
                    toast.style.opacity = '0';
                    setTimeout(() => document.body.removeChild(toast), 300);
                }, 2000);
            });
        }

        // ===== PERFORMANCE OPTIMIZATION =====
        // Debounce scroll events
        function debounce(func, wait) {
            let timeout;
            return function executedFunction(...args) {
                const later = () => {
                    clearTimeout(timeout);
                    func(...args);
                };
                clearTimeout(timeout);
                timeout = setTimeout(later, wait);
            };
        }

        // Apply debounced scroll
        const debouncedScroll = debounce(() => {
            scrollActive();
        }, 10);

        window.addEventListener('scroll', debouncedScroll);

        // ===== KEYBOARD ACCESSIBILITY =====
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                navMenu.classList.remove('active');
                navToggle.classList.remove('active');
            }
        });

        // ===== PRELOAD CRITICAL IMAGES =====
        const criticalImages = [
            '<?php echo sanitize($profile['avatar']); ?>'
        ];

        criticalImages.forEach(src => {
            const img = new Image();
            img.src = src;
        });

        // ===== INITIALIZE PAGE =====
        document.addEventListener('DOMContentLoaded', () => {
            // Add loaded class to body for CSS animations
            document.body.classList.add('loaded');
            
            // Initialize any additional components
            console.log('🚀 Portfolio loaded successfully!');
        });
    </script>

    <style>
        /* ===== ADDITIONAL STYLES FOR ENHANCED FUNCTIONALITY ===== */
        
        /* About section details */
        .about__details {
            display: flex;
            flex-direction: column;
            gap: var(--space-lg);
            margin-top: var(--space-2xl);
        }

        .detail__item {
            display: flex;
            align-items: center;
            gap: var(--space-md);
            padding: var(--space-md);
            background: var(--bg-glass);
            border-radius: var(--radius-lg);
            border: 1px solid var(--border-primary);
            transition: var(--transition-normal);
        }

        .detail__item:hover {
            background: var(--bg-glass-hover);
            transform: translateX(5px);
        }

        .detail__item i {
            color: var(--text-accent);
            font-size: 1.1rem;
            width: 20px;
        }

        .detail__item span {
            color: var(--text-secondary);
            font-weight: 500;
        }

        /* Project links */
        .project__links {
            display: flex;
            gap: var(--space-sm);
        }

        .project__link {
            width: 35px;
            height: 35px;
            background: var(--bg-tertiary);
            border-radius: var(--radius-md);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-accent);
            transition: var(--transition-normal);
            text-decoration: none;
        }

        .project__link:hover {
            background: var(--primary-gradient);
            color: white;
            transform: scale(1.1);
        }

        /* Projects empty state */
        .projects__empty {
            grid-column: 1 / -1;
            text-align: center;
            padding: var(--space-4xl);
            background: var(--bg-glass);
            border-radius: var(--radius-xl);
            border: 1px solid var(--border-primary);
        }

        .empty__icon {
            font-size: 4rem;
            color: var(--text-accent);
            margin-bottom: var(--space-xl);
            opacity: 0.5;
        }

        .projects__empty h3 {
            font-size: 1.5rem;
            margin-bottom: var(--space-md);
            color: var(--text-primary);
        }

        .projects__empty p {
            color: var(--text-secondary);
            margin-bottom: var(--space-xl);
        }

        /* Projects footer */
        .projects__footer {
            text-align: center;
            margin-top: var(--space-3xl);
        }

        /* Enhanced mobile navigation */
        @media (max-width: 768px) {
            .nav__menu {
                border-top: 1px solid var(--border-primary);
            }

            .nav__list {
                padding: var(--space-xl) 0;
            }

            .nav__link {
                font-size: 1.1rem;
                padding: var(--space-lg);
                border-radius: var(--radius-lg);
                transition: var(--transition-normal);
            }

            .nav__link:hover {
                background: var(--bg-glass);
            }
        }

        /* Enhanced project cards for mobile */
        @media (max-width: 480px) {
            .projects__grid {
                grid-template-columns: 1fr;
                gap: var(--space-xl);
            }

            .project__card {
                margin: 0 var(--space-sm);
            }

            .project__actions {
                flex-direction: column;
            }

            .hero__buttons {
                width: 100%;
            }

            .btn {
                width: 100%;
                justify-content: center;
            }
        }

        /* Loading states */
        .loading-state {
            opacity: 0.6;
            pointer-events: none;
        }

        .success-state {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%) !important;
        }

        /* Enhanced accessibility */
        @media (prefers-reduced-motion: reduce) {
            * {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }

        /* Focus visible for better accessibility */
        .nav__link:focus-visible,
        .btn:focus-visible,
        .social__link:focus-visible {
            outline: 2px solid var(--text-accent);
            outline-offset: 2px;
        }

        /* High contrast mode support */
        @media (prefers-contrast: high) {
            :root {
                --bg-glass: rgba(255, 255, 255, 0.1);
                --border-primary: rgba(255, 255, 255, 0.3);
                --text-secondary: #ffffff;
            }
        }

        /* Print styles */
        @media print {
            .header,
            .scroll-top,
            .theme-toggle,
            .hero__social,
            .footer__social {
                display: none;
            }

            body {
                background: white;
                color: black;
            }

            .section {
                page-break-inside: avoid;
            }
        }

        /* Enhanced button states */
        .btn:active {
            transform: translateY(0) scale(0.98);
        }

        .btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        /* Tooltip styles */
        [title] {
            position: relative;
        }

        [title]:hover::after {
            content: attr(title);
            position: absolute;
            bottom: 100%;
            left: 50%;
            transform: translateX(-50%);
            background: var(--bg-primary);
            color: var(--text-primary);
            padding: var(--space-sm) var(--space-md);
            border-radius: var(--radius-md);
            font-size: var(--text-sm);
            white-space: nowrap;
            z-index: 1000;
            border: 1px solid var(--border-primary);
            box-shadow: var(--shadow-lg);
        }

        [title]:hover::before {
            content: '';
            position: absolute;
            bottom: 100%;
            left: 50%;
            transform: translateX(-50%) translateY(2px);
            border: 5px solid transparent;
            border-top-color: var(--bg-primary);
            z-index: 1000;
        }

        /* Enhanced form validation styles */
        .form__input:invalid {
            border-color: #ef4444;
        }

        .form__input:valid {
            border-color: #10b981;
        }

        /* Custom selection colors */
        ::selection {
            background: var(--primary-color);
            color: white;
        }

        ::-moz-selection {
            background: var(--primary-color);
            color: white;
        }

        /* Enhanced glassmorphism */
        .glass-enhanced {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(30px) saturate(180%);
            border: 1px solid rgba(255, 255, 255, 0.15);
        }

        /* Gradient text animation */
        .gradient-animate {
            background: linear-gradient(-45deg, #667eea, #764ba2, #f093fb, #f5576c);
            background-size: 400% 400%;
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: gradientShift 8s ease infinite;
        }

        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* Status indicators */
        .status-online {
            position: relative;
        }

        .status-online::after {
            content: '';
            position: absolute;
            bottom: 10px;
            right: 10px;
            width: 15px;
            height: 15px;
            background: #10b981;
            border: 3px solid white;
            border-radius: 50%;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7);
            }
            70% {
                box-shadow: 0 0 0 10px rgba(16, 185, 129, 0);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(16, 185, 129, 0);
            }
        }

        /* Enhanced project card hover */
        .project__card::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: var(--gradient-primary);
            opacity: 0;
            transition: var(--transition-normal);
            z-index: -1;
        }

        .project__card:hover::after {
            opacity: 0.03;
        }

        /* Micro-interactions */
        .micro-bounce:hover {
            animation: microBounce 0.6s ease;
        }

        @keyframes microBounce {
            0%, 20%, 50%, 80%, 100% {
                transform: translateY(0);
            }
            40% {
                transform: translateY(-5px);
            }
            60% {
                transform: translateY(-3px);
            }
        }

        /* Progressive enhancement */
        .js-enabled .animate-on-scroll {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.6s ease, transform 0.6s ease;
        }

        .js-enabled .animate-on-scroll.visible {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
</body>
</html>