<?php
/**
 * Valhalla Security Labs - Dynamic Header
 * Optimized for SEO, Performance, and Viking Aesthetics
 */

// Define default meta tags if not set on the individual page
$page_title = isset($title) ? $title . " | Valhalla Security Labs" : "Valhalla Security Labs | Elite Offensive Security";
$page_desc  = isset($description) ? $description : "Official portal of Vargr. PhD-led offensive security research, bug bounty hunting, and hardened infrastructure.";
$page_keys  = isset($keywords) ? $keywords : "Vargr, Cybersecurity, Bug Bounty, OSCP, PhD, Valhalla Security Labs, PenTesting, Infosec";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <title><?php echo $page_title; ?></title>
    <meta name="title" content="<?php echo $page_title; ?>">
    <meta name="description" content="<?php echo $page_desc; ?>">
    <meta name="keywords" content="<?php echo $page_keys; ?>">
    <meta name="author" content="Vargr">

    <meta property="og:type" content="website">
    <meta property="og:url" content="https://valhallasecuritylabs.com/">
    <meta property="og:title" content="<?php echo $page_title; ?>">
    <meta property="og:description" content="<?php echo $page_desc; ?>">
    <meta property="og:image" content="assets/img/valhalla-banner.jpg">

    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:title" content="<?php echo $page_title; ?>">
    <meta property="twitter:description" content="<?php echo $page_desc; ?>">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bangers&family=Black+Ops+One&family=Creepster&family=Fira+Code:wght@300;500&family=JetBrains+Mono:ital,wght@0,400;0,700;1,400&family=Metamorphous&family=New+Rocker&family=Nosifer&family=Orbitron:wght@400;900&family=Permanent+Marker&family=Press+Start+2P&family=Rock+Salt&family=Russo+One&family=Special+Elite&family=UnifrakturMaguntia&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="style.css">
    
    <style>
        /* Immediate Global Theming */
        :root {
            --viking-red: #8b0000;
            --hacker-green: #00ff41;
            --deep-black: #0a0a0a;
            --steel-gray: #2e2e2e;
        }

        body {
            background-color: var(--deep-black);
            color: #ffffff;
            font-family: 'JetBrains Mono', monospace;
        }

        h1, h2, h3 { font-family: 'Russo One', sans-serif; text-transform: uppercase; color: var(--viking-red); text-shadow: 2px 2px #000; }
        .hacker-font { font-family: 'Fira Code', monospace; color: var(--hacker-green); }
        .viking-font { font-family: 'New Rocker', cursive; }
    </style>
</head>
<body>

<header class="p-3 border-bottom border-danger bg-dark">
    <div class="container d-flex justify-content-between align-items-center">
        <h1 class="m-0" style="font-size: 1.5rem;"><i class="fa-solid fa-skull-crossbones me-2"></i> VALHALLA <span class="text-white">SECURITY LABS</span></h1>
        <nav>
            <ul class="nav">
                <li class="nav-item"><a href="index.php" class="nav-link text-white">HOME</a></li>
                <li class="nav-item"><a href="research.php" class="nav-link text-white">RESEARCH</a></li>
                <li class="nav-item"><a href="bounties.php" class="nav-link text-white text-danger">BOUNTIES</a></li>
            </ul>
        </nav>
    </div>
</header>