<?php
$menu_subjects = [
    'Maths'   => 'https://skoolmaths.com/maths/',
    'Science' => 'https://skoolmaths.com/science/',
    'English' => 'https://skoolmaths.com/english/',
];

$cart_url = function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : '/cart/';
?>

<div style="height: 90px; width: 100%;"></div>

<style>
    /* =============================================
       BASE HEADER
    ============================================= */
    .sm-header {
        font-family: 'Poppins', sans-serif;
        background: #ffffff;
        border-bottom: 3px solid #22ad91;
        position: fixed;
        top: 0; left: 0;
        width: 100%;
        height: 90px;
        z-index: 9999;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        transition: top 0.3s ease;
    }
    body.admin-bar .sm-header { top: 32px; }
    @media screen and (max-width: 782px) {
        body.admin-bar .sm-header { top: 46px; }
    }

    .sm-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 24px;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: flex-start;
        gap: 20px;
    }

    /* Logo */
    .sm-logo img {
        height: 30px;
        width: auto;
        display: block;
        object-fit: contain;
    }

    /* =============================================
       DESKTOP NAV
    ============================================= */
    .sm-nav {
        display: flex;
        gap: 6px;
        height: 100%;
        align-items: center;
        margin-left: 10px;
    }

    .sm-menu-item {
        position: relative;
        height: 100%;
        display: flex;
        align-items: center;
    }

    .sm-link {
        text-decoration: none;
        color: #1e293b;
        font-weight: 600;
        font-size: 15px;
        padding: 10px 14px;
        display: flex;
        align-items: center;
        gap: 6px;
        border-radius: 8px;
        transition: background 0.2s, color 0.2s;
        white-space: nowrap;
        border: none;
        background: transparent;
        font-family: inherit;
        cursor: pointer;
    }
    .sm-link:hover,
    .sm-menu-item:hover > .sm-link { color: #22ad91; background: #f0fdf9; }

    .sm-caret {
        font-size: 9px;
        opacity: 0.45;
        transition: transform 0.2s;
    }
    .sm-menu-item:hover .sm-caret { transform: rotate(180deg); }

    /* =============================================
       SUBJECTS DROPDOWN
    ============================================= */
    .sm-dropdown {
        position: absolute;
        top: 100%;
        left: 0;
        transform: translateY(10px);
        background: white;
        border-radius: 0 0 12px 12px;
        box-shadow: 0 16px 32px rgba(0,0,0,0.14);
        border-top: 4px solid #ffd166;
        opacity: 0;
        visibility: hidden;
        transition: opacity 0.2s ease, transform 0.2s ease, visibility 0.2s;
        min-width: 220px;
        padding: 8px;
        pointer-events: none;
    }
    .sm-menu-item:hover > .sm-dropdown,
    .sm-menu-item:focus-within > .sm-dropdown,
    .sm-menu-item.sm-open > .sm-dropdown {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
        pointer-events: auto;
    }
    .sm-menu-item:focus-within > .sm-link .sm-caret,
    .sm-menu-item.sm-open > .sm-link .sm-caret { transform: rotate(180deg); }

    .sm-dropdown-link {
        display: block;
        padding: 10px 12px;
        font-size: 14px;
        font-weight: 600;
        color: #475569;
        text-decoration: none;
        border-radius: 6px;
        transition: all 0.15s;
    }
    .sm-dropdown-link:hover {
        background: #f0fdf9;
        color: #22ad91;
    }

    /* =============================================
       ACTIONS
    ============================================= */
    .sm-actions {
        display: flex;
        align-items: center;
        flex-shrink: 0;
        margin-left: auto;
    }
    .sm-cart-link {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        background: #f1f5f9;
        color: #1e293b;
        font-size: 20px;
        transition: background 0.2s, transform 0.2s;
    }
    .sm-cart-link:hover {
        background: #ecfdf5;
        transform: translateY(-1px);
    }

    /* =============================================
       HAMBURGER
    ============================================= */
    .sm-hamburger {
        display: none;
        font-size: 26px;
        cursor: pointer;
        color: #1e293b;
        padding: 10px;
        margin-left: 2px;
        line-height: 1;
        border: none;
        background: transparent;
    }

    /* =============================================
       MOBILE DRAWER (hidden by default)
    ============================================= */
    #mobileDrawer { display: none; }

    /* =============================================
       MOBILE RESPONSIVE
    ============================================= */
    @media (max-width: 1024px) {
        .sm-nav     { display: none; }
        .sm-hamburger { display: block; }

        #mobileDrawer.mobile-menu-active {
            display: flex !important;
            flex-direction: column;
            position: fixed;
            top: 90px; left: 0;
            width: 100%;
            height: calc(100vh - 90px);
            background: white;
            padding: 16px 20px 40px;
            overflow-y: auto;
            border-top: 1px solid #f1f5f9;
            box-shadow: inset 0 8px 20px -10px rgba(0,0,0,0.08);
            z-index: 9998;
        }
        body.admin-bar #mobileDrawer.mobile-menu-active { top: 122px; height: calc(100vh - 122px); }
        @media screen and (max-width: 782px) {
            body.admin-bar #mobileDrawer.mobile-menu-active { top: 136px; height: calc(100vh - 136px); }
        }

        /* --- Mobile top-level items --- */
        .mob-item {
            border-bottom: 1px solid #f1f5f9;
        }
        .mob-link,
        .mob-toggle {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
            padding: 16px 4px;
            font-size: 17px;
            font-weight: 600;
            color: #1e293b;
            text-decoration: none;
            background: transparent;
            border: none;
            cursor: pointer;
            text-align: left;
        }
        .mob-caret { font-size: 10px; opacity: 0.4; transition: transform 0.2s; }
        .mob-item.mob-open .mob-caret { transform: rotate(180deg); }

        /* --- Mobile subject list --- */
        .mob-subjects { display: none; padding: 0 0 10px 12px; }
        .mob-item.mob-open > .mob-subjects { display: block; }

        .mob-subject-link {
            display: block;
            padding: 11px 8px;
            font-size: 15px;
            font-weight: 500;
            color: #475569;
            text-decoration: none;
        }
        .mob-subject-link:hover,
        .mob-subject-link:active {
            color: #22ad91;
        }

        .mob-cart-wrap {
            display: flex;
            justify-content: flex-start;
            margin-top: 24px;
        }
        .mob-cart-wrap .sm-cart-link {
            width: 46px;
            height: 46px;
            font-size: 22px;
        }
    }

    /* Desktop safety: always hide drawer */
    @media (min-width: 1025px) {
        #mobileDrawer { display: none !important; }
    }
</style>

<div class="sm-header">
    <div class="sm-container">

        <!-- Logo -->
        <a href="<?php echo esc_url( home_url() ); ?>" class="sm-logo">
            <img src="https://skoolmaths.com/wp-content/uploads/2021/02/logo_2.svg" alt="Skoolmaths">
        </a>

        <!-- Desktop Nav -->
        <nav class="sm-nav" aria-label="Main navigation">

            <!-- Home -->
            <div class="sm-menu-item">
                <a href="<?php echo esc_url( home_url() ); ?>" class="sm-link">Home</a>
            </div>

            <!-- Subjects Dropdown -->
            <div class="sm-menu-item sm-menu-item--subjects">
                <button type="button" class="sm-link sm-subjects-toggle" aria-haspopup="true" aria-expanded="false">
                    Subjects <span class="sm-caret">▼</span>
                </button>
                <div class="sm-dropdown" role="menu" aria-label="Subjects menu">
                    <?php foreach ( $menu_subjects as $subject => $subject_link ) : ?>
                        <a href="<?php echo esc_url( $subject_link ); ?>" class="sm-dropdown-link" role="menuitem"><?php echo esc_html( $subject ); ?></a>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="sm-menu-item">
                <a href="/plans-pricing/" class="sm-link">Plans &amp; Pricing</a>
            </div>

            <div class="sm-menu-item">
                <a href="/shop-online/" class="sm-link">Shop</a>
            </div>

            <div class="sm-menu-item">
                <?php if ( is_user_logged_in() ) : ?>
                    <a href="/my-account/" class="sm-link">Dashboard</a>
                <?php else : ?>
                    <a href="/my-account/" class="sm-link">Login</a>
                <?php endif; ?>
            </div>

        </nav>

        <!-- Desktop Cart -->
        <div class="sm-actions">
            <a href="<?php echo esc_url( $cart_url ); ?>" class="sm-cart-link" aria-label="Cart">🛒</a>
        </div>

        <!-- Hamburger -->
        <button class="sm-hamburger" onclick="smToggleMenu()" aria-label="Toggle menu" aria-expanded="false">☰</button>

    </div><!-- .sm-container -->

    <!-- Mobile Drawer (populated by JS) -->
    <div id="mobileDrawer" aria-hidden="true"></div>

</div><!-- .sm-header -->

<script>
(function () {

    /* =============================================
       DESKTOP SUBJECTS TOGGLE (click support)
    ============================================= */
    var subjectsItem = document.querySelector('.sm-menu-item--subjects');
    var subjectsToggle = subjectsItem ? subjectsItem.querySelector('.sm-subjects-toggle') : null;

    if (subjectsItem && subjectsToggle) {
        subjectsToggle.addEventListener('click', function (event) {
            event.preventDefault();
            var nextState = !subjectsItem.classList.contains('sm-open');
            subjectsItem.classList.toggle('sm-open', nextState);
            subjectsToggle.setAttribute('aria-expanded', nextState ? 'true' : 'false');
        });

        document.addEventListener('click', function (event) {
            if (subjectsItem.contains(event.target)) return;
            subjectsItem.classList.remove('sm-open');
            subjectsToggle.setAttribute('aria-expanded', 'false');
        });
    }

    /* =============================================
       MOBILE DRAWER BUILD
    ============================================= */
    var subjectsData = <?php
        $js_subjects = [];
        foreach ( $menu_subjects as $subject => $link ) {
            $js_subjects[] = [
                'label'  => $subject,
                'link'   => $link,
            ];
        }
        echo json_encode( $js_subjects, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES );
    ?>;

    var isLoggedIn = <?php echo is_user_logged_in() ? 'true' : 'false'; ?>;
    var homeUrl    = <?php echo json_encode( esc_url( home_url() ) ); ?>;
    var cartUrl    = <?php echo json_encode( esc_url( $cart_url ) ); ?>;

    function buildMobileDrawer() {
        var drawer = document.getElementById('mobileDrawer');
        if (!drawer || drawer.dataset.built) return;
        drawer.dataset.built = '1';

        var html = '';

        /* -- Home -- */
        html += '<div class="mob-item"><a href="' + homeUrl + '" class="mob-link">Home</a></div>';

        /* -- Subjects dropdown -- */
        html += '<div class="mob-item">';
        html += '<button class="mob-toggle" onclick="smMobToggle(this)">Subjects <span class="mob-caret">▼</span></button>';
        html += '<div class="mob-subjects">';

        subjectsData.forEach(function (subject) {
            html += '<a href="' + subject.link + '" class="mob-subject-link">' + subject.label + '</a>';
        });

        html += '</div></div>'; // .mob-subjects .mob-item

        html += '<div class="mob-item"><a href="/plans-pricing/" class="mob-link">Plans &amp; Pricing</a></div>';
        html += '<div class="mob-item"><a href="/shop-online/" class="mob-link">Shop</a></div>';
        html += '<div class="mob-item"><a href="/my-account/" class="mob-link">' + (isLoggedIn ? 'Dashboard' : 'Login') + '</a></div>';
        html += '<div class="mob-cart-wrap"><a href="' + cartUrl + '" class="sm-cart-link" aria-label="Cart">🛒</a></div>';

        drawer.innerHTML = html;
    }

    /* =============================================
       MOBILE TOGGLE HELPERS
    ============================================= */
    window.smToggleMenu = function () {
        var drawer   = document.getElementById('mobileDrawer');
        var hamburger = document.querySelector('.sm-hamburger');
        var isOpen   = drawer.classList.toggle('mobile-menu-active');
        hamburger.innerHTML = isOpen ? '✕' : '☰';
        hamburger.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        drawer.setAttribute('aria-hidden', isOpen ? 'false' : 'true');
        if (isOpen) buildMobileDrawer();
    };

    window.smMobToggle = function (btn) {
        var item = btn.closest('.mob-item');
        item.classList.toggle('mob-open');
    };

})();
</script>
