<?php
/*
* Enqueue CSS and JS theme files
*/
function palace_games_theme_enqueue_scripts()
{
    // $uniqid = '1.0.0';
    $uniqid = uniqid();

    //wp_enqueue_script( 'child-script', get_stylesheet_directory_uri() . '/js/script.js', array( 'jquery' ), $uniqid, true );

    $is_experiences_page = is_page_template('experiences.php');
    $is_checkout_page = is_page_template('checkout.php');
    $is_thankyou_page = is_page_template('thank-you.php');
    $is_details_page = is_page_template('booking-details.php');

    if ($is_experiences_page) {
        // Enqueue Swiper CSS
        wp_enqueue_style(
            'swiper-css',
            'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css',
            array(),
            '11.0.0' // Version number
        );

        // Enqueue Swiper JS
        wp_enqueue_script(
            'swiper-js',
            'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js',
            array(),
            '11.0.0', // Version number
        );

        wp_enqueue_style('child-style', get_stylesheet_directory_uri() . '/css/custom.css', array(), $uniqid);
    }

    if ($is_checkout_page || $is_thankyou_page || $is_details_page) {
        wp_enqueue_style('checkout-style', get_stylesheet_directory_uri() . '/css/checkout.css', array(), $uniqid);
    }
}
add_action('wp_enqueue_scripts', 'palace_games_theme_enqueue_scripts');

function initialize_stripe_scripts()
{
    if (is_page_template('checkout.php')) {
        // <script src="https://js.stripe.com/v3/"></script>
?>
        <script src="https://js.stripe.com/basil/stripe.js"></script>
    <?php
    }
}
add_action('wp_head', 'initialize_stripe_scripts');

// Add GA4 gtag.js to header
function add_ga4_gtag()
{
    ?>
    <!-- Global site tag (gtag.js) - Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-9VMGDDHHYN"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());
        gtag('config', 'G-9VMGDDHHYN', {
            'debug_mode': false
        });
    </script>
<?php
}
add_action('wp_head', 'add_ga4_gtag');

