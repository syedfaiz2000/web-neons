<header class="header">
    <div class="container">
        <div class="header-main">
            <div class="header-main__nav">
                <div class="header-main__nav-logo">
                    <a href="index.php">
                        <img src="/images/logo.png" alt="WebNeons Logo">
                    </a>
                </div>
                <nav class="header-main__nav-menu">
                    <ul>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="about-us.php">About Us</a></li>

                        <!-- Dropdown wala li -->
                        <li class="has-dropdown">
                            <a href="#">Solution & Services</a>
                            <ul class="dropdown">
                                <li><a href="/web-portal.php">Web Portal</a></li>
                                <li><a href="/mobile-app.php">Mobile APP Development</a></li>
                                <li><a href="/seo.php">SEO Services</a></li>
                                <li><a href="/digital-marketing.php">Digital Marketing</a></li>
                                <li><a href="/e-commerce.php">E-commerce</a></li>
                                <li><a href="/logo-design.php">Logo Design</a></li>
                                <li><a href="/creative-copywriting.php">Creative Copywriting</a></li>
                                <li><a href="/video-animation.php">Video Animation</a></li>
                                <li><a href="/marketing-collateral.php">Marketing Collateral</a></li>
                            </ul>
                        </li>

                        <li><a href="/packages.php">Packages</a></li>
                        <li><a href="/portfolio.php">Portfolio</a></li>
                        <li><a href="/contact-us.php">Contact</a></li>
                    </ul>
                </nav>
            </div>
            <div class="header-main__cta">
                <a href="/contact-us.php" class="themeBtnNew">Speak To An Expert</a>
            </div>
        </div>
    </div>


    <div class="mobile-menu" id="mobileMenu">
        <div class="container">
            <ul>
                <li><a href="about-us.php">About Us</a></li>
                <li><a href="">The Process</a></li>
                <li><a href="">Pricing</a></li>
                <li><a href="">Design Articles</a></li>
                <li><a href="">Work</a></li>
            </ul>
            <a href="" class="themeBtnNew">Speak To An Expert</a>
        </div>
    </div>
</header>


<style>
    .hamburger {
        display: none;
        flex-direction: column;
        gap: 5px;
        cursor: pointer;
        padding: 6px;
        border: none;
        background: none;
    }

    .hamburger span {
        display: block;
        width: 22px;
        height: 2px;
        background: #000;
        border-radius: 2px;
        transition: transform 0.25s, opacity 0.2s;
        transform-origin: center;
    }

    .hamburger.open span:nth-child(1) {
        transform: translateY(6.5px) rotate(45deg);
    }

    .hamburger.open span:nth-child(2) {
        opacity: 0;
        transform: scaleX(0);
    }

    .hamburger.open span:nth-child(3) {
        transform: translateY(-6.5px) rotate(-45deg);
    }

    .mobile-menu {
        display: none;
        border-top: 1px solid #eee;
        padding: 0.75rem 0 1rem;
    }

    .mobile-menu.open {
        display: block;
    }

    .mobile-menu ul {
        list-style: none;
        display: flex;
        flex-direction: column;
        padding: 0;
    }

    .mobile-menu ul li a {
        display: block;
        padding: 10px 0;
        border-bottom: 1px solid #eee;
        color: #555;
        text-decoration: none;
    }

    @media (max-width: 768px) {
        .header-main__nav-menu {
            display: none;
        }

        .header-main__cta {
            display: none;
        }

        .hamburger {
            display: flex;
        }
    }
</style>