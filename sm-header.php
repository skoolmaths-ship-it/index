<?php
// ==========================================
// 🔧 CONFIGURATION: SUBJECTS MENU
// Structure: Subject → Stage → Year Links
// ==========================================
$menu_subjects = [
    'Maths' => [
        'link' => 'https://skoolmaths.com/maths/',
        'icon' => '🔢',
        'stages' => [
            'Preschool' => [
                'Preschool & Reception' => 'https://skoolmaths.com/preschool-maths-lessons-and-activities/',
            ],
            'Primary' => [
                'Year 1 (KS1)' => 'https://skoolmaths.com/year-1-maths-lessons-and-activities/',
                'Year 2 (KS1)' => 'https://skoolmaths.com/year-2-maths-lessons-and-activities/',
                'Year 3 (KS2)' => 'https://skoolmaths.com/year-3-maths-lessons-and-activities/',
                'Year 4 (KS2)' => 'https://skoolmaths.com/year-4-maths-lessons-and-activities/',
                'Year 5 (KS2)' => 'https://skoolmaths.com/year-5-maths-lessons-and-activities/',
                'Year 6 (KS2)' => 'https://skoolmaths.com/year-6-maths-lessons-and-activities/',
            ],
            'Secondary' => [
                'Year 7 (KS3)'    => 'https://skoolmaths.com/year-7-maths-lessons-and-activities/',
                'Year 8 (KS3)'    => 'https://skoolmaths.com/year-8-maths-lessons-and-activities/',
                'Year 9 (KS3)'    => 'https://skoolmaths.com/year-9-maths-lessons-and-activities/',
                'Year 10 (KS4)'   => 'https://skoolmaths.com/year-10-maths-lessons-and-activities/',
                'Year 11 (KS4)'   => 'https://skoolmaths.com/year-11-maths-lessons-and-activities/',
                'Post-16 (A-Level)' => '/maths/post-16/',
            ],
        ],
    ],
    'Science' => [
        'link' => 'https://skoolmaths.com/science/',
        'icon' => '🔬',
        'stages' => [
            'Primary' => [
                'Year 1' => 'https://skoolmaths.com/year-1-science-lessons-and-activities/',
                'Year 2' => 'https://skoolmaths.com/year-2-science-lessons-and-activities/',
                'Year 3' => 'https://skoolmaths.com/year-3-science-lessons-and-activities/',
                'Year 4' => 'https://skoolmaths.com/year-4-science-lessons-and-activities/',
                'Year 5' => 'https://skoolmaths.com/year-5-science-lessons-and-activities/',
                'Year 6' => 'https://skoolmaths.com/year-6-science-lessons-and-activities/',
            ],
        ],
    ],
    'English' => [
        'link' => 'https://skoolmaths.com/english/',
        'icon' => '📚',
        'stages' => [
            'Primary' => [
                'Year 1' => '/english/year-1/',
                'Year 2' => '/english/year-2/',
                'Year 3' => '/english/year-3/',
                'Year 4' => '/english/year-4/',
                'Year 5' => '/english/year-5/',
                'Year 6' => '/english/year-6/',
            ],
        ],
    ],
];

// First subject key — used to pre-activate the mega menu panel
$first_subject = array_key_first($menu_subjects);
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
        justify-content: space-between;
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
       MEGA MENU (Subjects)
    ============================================= */
    .sm-mega {
        position: absolute;
        top: 90px;
        left: 50%;
        transform: translateX(-50%) translateY(12px);
        background: white;
        border-radius: 0 0 16px 16px;
        box-shadow: 0 20px 50px rgba(0,0,0,0.14);
        border-top: 4px solid #ffd166;
        opacity: 0;
        visibility: hidden;
        transition: opacity 0.2s ease, transform 0.2s ease, visibility 0.2s;
        display: flex;
        min-width: 560px;
        overflow: hidden;
        pointer-events: none;
    }
    .sm-menu-item:hover .sm-mega {
        opacity: 1;
        visibility: visible;
        transform: translateX(-50%) translateY(0);
        pointer-events: auto;
    }

    /* Left panel: subject selector */
    .sm-mega-left {
        width: 190px;
        background: #f8fafc;
        border-right: 1px solid #e8f0f8;
        padding: 12px 0;
        flex-shrink: 0;
    }

    .sm-mega-subject-btn {
        display: flex;
        align-items: center;
        gap: 10px;
        width: 100%;
        padding: 13px 20px;
        cursor: pointer;
        font-size: 14px;
        font-weight: 600;
        color: #334155;
        transition: all 0.15s;
        border: none;
        background: transparent;
        text-align: left;
        border-left: 3px solid transparent;
        text-decoration: none;
    }
    .sm-mega-subject-btn:hover,
    .sm-mega-subject-btn.sm-active {
        background: #ecfdf5;
        color: #22ad91;
        border-left-color: #22ad91;
    }
    .sm-mega-subject-icon { font-size: 18px; line-height: 1; }

    /* Right panel: stage + year links */
    .sm-mega-right {
        flex: 1;
        padding: 22px 24px 20px;
        min-width: 0;
    }

    .sm-mega-panel { display: none; }
    .sm-mega-panel.sm-active { display: block; }

    .sm-mega-panel-header {
        display: flex;
        align-items: baseline;
        justify-content: space-between;
        margin-bottom: 16px;
        padding-bottom: 12px;
        border-bottom: 1px solid #f1f5f9;
    }
    .sm-mega-panel-title {
        font-size: 17px;
        font-weight: 700;
        color: #1e293b;
    }
    .sm-mega-panel-all {
        font-size: 12px;
        font-weight: 600;
        color: #22ad91;
        text-decoration: none;
    }
    .sm-mega-panel-all:hover { text-decoration: underline; }

    .sm-mega-stages { display: flex; flex-direction: column; gap: 16px; }

    .sm-mega-stage-label {
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        color: #94a3b8;
        margin-bottom: 6px;
    }

    .sm-mega-years { display: flex; flex-direction: column; gap: 1px; }

    .sm-mega-year-link {
        display: block;
        padding: 7px 10px;
        font-size: 13.5px;
        font-weight: 500;
        color: #475569;
        text-decoration: none;
        border-radius: 6px;
        transition: all 0.15s;
    }
    .sm-mega-year-link:hover {
        background: #f0fdf9;
        color: #22ad91;
        padding-left: 14px;
    }

    /* =============================================
       ACTION BUTTONS
    ============================================= */
    .sm-actions { display: flex; gap: 12px; align-items: center; flex-shrink: 0; }

    .sm-btn {
        padding: 11px 22px;
        border-radius: 50px;
        font-weight: 700;
        font-size: 13.5px;
        text-decoration: none;
        white-space: nowrap;
        transition: transform 0.2s, box-shadow 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .sm-btn:hover { transform: translateY(-2px); }

    .sm-btn-plans  { background: #ffd166; color: #1e293b; }
    .sm-btn-login  { color: #22ad91; background: #ecfdf5; border: 1px solid rgba(34,173,145,0.25); }
    .sm-btn-dashboard { color: #22ad91; background: #ecfdf5; border: 1px solid rgba(34,173,145,0.25); }
    .sm-btn-logout { color: #ef4444; background: transparent; border: 1px solid rgba(239,68,68,0.2); }

    /* =============================================
       HAMBURGER
    ============================================= */
    .sm-hamburger {
        display: none;
        font-size: 26px;
        cursor: pointer;
        color: #1e293b;
        padding: 10px;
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
        .sm-actions { display: none; }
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

        /* --- Mobile subject accordion (level 2) --- */
        .mob-subjects { display: none; padding: 0 0 10px 12px; }
        .mob-item.mob-open > .mob-subjects { display: block; }

        .mob-subject-item { border-left: 3px solid #ffd166; margin-bottom: 8px; }

        .mob-subject-toggle {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 11px 14px;
            font-size: 15px;
            font-weight: 600;
            color: #1e293b;
            text-decoration: none;
            cursor: pointer;
            background: #f8fafc;
            border: none;
            width: 100%;
            text-align: left;
        }
        .mob-subject-item.mob-open .mob-subject-toggle { color: #22ad91; }
        .mob-subject-item.mob-open .mob-caret { transform: rotate(180deg); }

        /* --- Mobile stages (level 3) --- */
        .mob-stages { display: none; padding: 8px 14px 12px; background: #f8fafc; }
        .mob-subject-item.mob-open > .mob-stages { display: block; }

        .mob-stage-label {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #94a3b8;
            margin: 10px 0 5px;
        }
        .mob-stage-label:first-child { margin-top: 0; }

        .mob-year-link {
            display: block;
            padding: 8px 10px;
            font-size: 14px;
            color: #475569;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 500;
        }
        .mob-year-link:hover, .mob-year-link:active { color: #22ad91; background: #ecfdf5; }

        /* --- Mobile action buttons --- */
        .mob-actions {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-top: 28px;
        }
        .mob-actions .sm-btn {
            width: 100%;
            justify-content: center;
            padding: 15px;
            font-size: 15px;
            border-radius: 12px;
        }
    }

    /* Desktop safety: always hide drawer */
    @media (min-width: 1025px) {
        #mobileDrawer { display: none !important; }
    }
</style>

<?php
// Build data attribute for JS mega menu activation
$subject_keys = array_keys($menu_subjects);
?>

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

            <!-- Subjects Mega Menu -->
            <div class="sm-menu-item">
                <a href="#" class="sm-link" aria-haspopup="true" aria-expanded="false">
                    Subjects <span class="sm-caret">▼</span>
                </a>

                <div class="sm-mega" role="region" aria-label="Subjects menu">

                    <!-- Left: subject selector -->
                    <div class="sm-mega-left">
                        <?php foreach ( $menu_subjects as $subject => $data ) :
                            $slug = sanitize_title( $subject );
                            $is_first = ( $subject === $first_subject );
                        ?>
                        <button
                            class="sm-mega-subject-btn<?php echo $is_first ? ' sm-active' : ''; ?>"
                            data-panel="panel-<?php echo esc_attr( $slug ); ?>"
                            aria-controls="panel-<?php echo esc_attr( $slug ); ?>"
                        >
                            <span class="sm-mega-subject-icon"><?php echo $data['icon']; ?></span>
                            <?php echo esc_html( $subject ); ?>
                        </button>
                        <?php endforeach; ?>
                    </div>

                    <!-- Right: year/stage panels -->
                    <div class="sm-mega-right">
                        <?php foreach ( $menu_subjects as $subject => $data ) :
                            $slug = sanitize_title( $subject );
                            $is_first = ( $subject === $first_subject );
                        ?>
                        <div
                            class="sm-mega-panel<?php echo $is_first ? ' sm-active' : ''; ?>"
                            id="panel-<?php echo esc_attr( $slug ); ?>"
                        >
                            <div class="sm-mega-panel-header">
                                <span class="sm-mega-panel-title"><?php echo $data['icon']; ?> <?php echo esc_html( $subject ); ?></span>
                                <a href="<?php echo esc_url( $data['link'] ); ?>" class="sm-mega-panel-all">All <?php echo esc_html( $subject ); ?> →</a>
                            </div>
                            <div class="sm-mega-stages">
                                <?php foreach ( $data['stages'] as $stage => $years ) : ?>
                                <div>
                                    <div class="sm-mega-stage-label"><?php echo esc_html( $stage ); ?></div>
                                    <div class="sm-mega-years">
                                        <?php foreach ( $years as $year_label => $year_link ) : ?>
                                        <a href="<?php echo esc_url( $year_link ); ?>" class="sm-mega-year-link"><?php echo esc_html( $year_label ); ?></a>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>

                </div><!-- .sm-mega -->
            </div><!-- Subjects item -->

        </nav>

        <!-- Desktop Actions -->
        <div class="sm-actions">
            <a href="/plans-pricing/" class="sm-btn sm-btn-plans">Plans &amp; Pricing</a>
            <a href="/shop-online/" class="sm-btn" style="color:#1e293b; background:#f1f5f9;">🛒 Shop</a>
            <?php if ( is_user_logged_in() ) : ?>
                <a href="/my-account/" class="sm-btn sm-btn-dashboard">Dashboard</a>
                <a href="<?php echo esc_url( wp_logout_url( home_url() ) ); ?>" class="sm-btn sm-btn-logout">Logout</a>
            <?php else : ?>
                <a href="/my-account/" class="sm-btn sm-btn-login">Login</a>
            <?php endif; ?>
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
       DESKTOP MEGA MENU: subject panel switching
    ============================================= */
    document.querySelectorAll('.sm-mega-subject-btn').forEach(function (btn) {
        btn.addEventListener('mouseenter', function () {
            var panelId = this.dataset.panel;
            // Deactivate all
            document.querySelectorAll('.sm-mega-subject-btn').forEach(function (b) { b.classList.remove('sm-active'); });
            document.querySelectorAll('.sm-mega-panel').forEach(function (p) { p.classList.remove('sm-active'); });
            // Activate selected
            this.classList.add('sm-active');
            var panel = document.getElementById(panelId);
            if (panel) panel.classList.add('sm-active');
        });
    });

    /* =============================================
       MOBILE DRAWER BUILD
    ============================================= */
    var subjectsData = <?php
        $js_subjects = [];
        foreach ( $menu_subjects as $subject => $data ) {
            $stages_js = [];
            foreach ( $data['stages'] as $stage => $years ) {
                $years_js = [];
                foreach ( $years as $label => $url ) {
                    $years_js[] = [ 'label' => $label, 'url' => $url ];
                }
                $stages_js[] = [ 'label' => $stage, 'years' => $years_js ];
            }
            $js_subjects[] = [
                'label'  => $subject,
                'link'   => $data['link'],
                'icon'   => $data['icon'],
                'stages' => $stages_js,
            ];
        }
        echo json_encode( $js_subjects, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES );
    ?>;

    var isLoggedIn = <?php echo is_user_logged_in() ? 'true' : 'false'; ?>;
    var homeUrl    = <?php echo json_encode( esc_url( home_url() ) ); ?>;
    var logoutUrl  = <?php echo json_encode( esc_url( wp_logout_url( home_url() ) ) ); ?>;

    function buildMobileDrawer() {
        var drawer = document.getElementById('mobileDrawer');
        if (!drawer || drawer.dataset.built) return;
        drawer.dataset.built = '1';

        var html = '';

        /* -- Home -- */
        html += '<div class="mob-item"><a href="' + homeUrl + '" class="mob-toggle" style="text-decoration:none;">Home</a></div>';

        /* -- Subjects accordion -- */
        html += '<div class="mob-item" id="mobSubjectsItem">';
        html += '<button class="mob-toggle" onclick="smMobToggle(this)">Subjects <span class="mob-caret">▼</span></button>';
        html += '<div class="mob-subjects">';

        subjectsData.forEach(function (subject) {
            var sid = 'mob-subj-' + subject.label.replace(/\s+/g, '-').toLowerCase();
            html += '<div class="mob-subject-item" id="' + sid + '">';
            html += '<button class="mob-subject-toggle" onclick="smMobSubjectToggle(this)">';
            html += subject.icon + ' ' + subject.label + ' <span class="mob-caret">▼</span></button>';
            html += '<div class="mob-stages">';
            subject.stages.forEach(function (stage) {
                html += '<div class="mob-stage-label">' + stage.label + '</div>';
                stage.years.forEach(function (yr) {
                    html += '<a href="' + yr.url + '" class="mob-year-link">' + yr.label + '</a>';
                });
            });
            html += '<a href="' + subject.link + '" class="mob-year-link" style="color:#22ad91;font-weight:600;margin-top:6px;">All ' + subject.label + ' →</a>';
            html += '</div></div>'; // .mob-stages .mob-subject-item
        });

        html += '</div></div>'; // .mob-subjects .mob-item

        /* -- Actions -- */
        html += '<div class="mob-actions">';
        html += '<a href="/plans-pricing/" class="sm-btn sm-btn-plans">Plans &amp; Pricing</a>';
        html += '<a href="/shop-online/" class="sm-btn" style="color:#1e293b;background:#f1f5f9;">🛒 Shop</a>';
        if (isLoggedIn) {
            html += '<a href="/my-account/" class="sm-btn sm-btn-dashboard">Dashboard</a>';
            html += '<a href="' + logoutUrl + '" class="sm-btn sm-btn-logout">Logout</a>';
        } else {
            html += '<a href="/my-account/" class="sm-btn sm-btn-login">Login</a>';
        }
        html += '</div>';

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

    window.smMobSubjectToggle = function (btn) {
        var item = btn.closest('.mob-subject-item');
        // Close siblings
        item.closest('.mob-subjects').querySelectorAll('.mob-subject-item').forEach(function (el) {
            if (el !== item) el.classList.remove('mob-open');
        });
        item.classList.toggle('mob-open');
    };

})();
</script>
