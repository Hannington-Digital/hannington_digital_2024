<!doctype html>
<html lang="en-GB">
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="profile" href="https://gmpg.org/xfn/11">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
  <script src="https://code.iconify.design/3/3.1.0/iconify.min.js"></script>

  <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
  <div id="page" class="site-content">
    <header id="masthead" class="site-header">
      <nav aria-label="Main">
        <div class="navbar container">
          <a class="site-name" href="<?php echo esc_url( home_url( '/' ) ); ?>">Hannington Digital<span>.</span></a>

          <button type="button" id="showMenu" class="nav-toggle" aria-label="Open menu">
            <span></span>
            <span></span>
          </button>

          <div class="menu-container">
            <div class="menu-header">
              <span class="site-name">Hannington Digital<span>.</span></span>
              <button type="button" id="closeMenu" class="nav-toggle" aria-label="Close menu">&times;</button>
            </div>
            <div class="menu-body">
              <?php wp_nav_menu( array(
                  'theme_location' => 'header-menu',
                  'menu_class'     => 'menu',
                  'fallback_cb'    => false,
              ) ); ?>
            </div>
            <div class="menu-footer">
              <div class="wp-block-button">
                <a class="wp-block-button__link wp-element-button w-100" href="<?php echo esc_url( home_url( '/about/#contact' ) ); ?>">Enquire here</a>
              </div>
            </div>
          </div>

          <a class="nav-enquire" href="<?php echo esc_url( home_url( '/about/#contact' ) ); ?>">Enquire here</a>
        </div>
      </nav>
    </header><!-- #masthead -->
