<?php
if (PHP_SAPI !== 'cli') exit;

$selected_template = '';
$has_thumbnail = false;
$show_title = true;
$has_page = true;
$loop = 0;

function is_page_template($template) { global $selected_template; return $selected_template === $template; }
function get_header() {}
function get_footer() {}
function have_posts() { global $has_page, $loop; return $has_page && $loop === 0; }
function the_post() { global $loop; ++$loop; }
function post_class() { echo 'class="page"'; }
function the_ID() { echo '1'; }
function get_the_ID() { return 1; }
function has_post_thumbnail() { global $has_thumbnail; return $has_thumbnail; }
function ahx_should_show_page_title($id) { global $show_title; return $show_title; }
function the_post_thumbnail($size) { echo '<img alt="" src="fixture.png">'; }
function the_title() { echo 'Test page'; }
function the_content() { echo '<section>Test content</section>'; }
function esc_attr($value) { return htmlspecialchars($value, ENT_QUOTES, 'UTF-8'); }
function esc_html__($value, $domain) { return htmlspecialchars($value, ENT_QUOTES, 'UTF-8'); }
function get_template_part($slug) { require dirname(__DIR__) . '/' . $slug . '.php'; }

$render = static function($template) use (&$loop) {
    $loop = 0;
    ob_start();
    require dirname(__DIR__) . '/' . $template;
    return ob_get_clean();
};
$assert = static function($condition, $message) {
    if (!$condition) throw new RuntimeException($message);
};

$standard = $render('page.php');
$assert(substr_count($standard, 'class="container"') === 1 && !str_contains($standard, 'container--full-width'), 'Default page must stay centered.');
$assert(str_contains($standard, '<h1 class="entry-title">Test page</h1>'), 'Default title missing.');

$selected_template = 'template-full-width.php';
$full = $render('template-full-width.php');
$assert(substr_count($full, 'class="container container--full-width"') === 1, 'Full-width page container missing.');
$assert(str_contains($full, '<section>Test content</section>'), 'Full-width page content missing.');

$has_thumbnail = true;
$full = $render('template-full-width.php');
$assert(substr_count($full, 'class="container container--full-width"') === 2, 'Featured title and content must both be full-width.');
$assert(str_contains($full, 'post-featured-image-title'), 'Featured page title missing.');
$show_title = false;
$assert(!str_contains($render('template-full-width.php'), 'entry-title'), 'Hidden page title must remain hidden.');

$has_page = false;
$empty = $render('template-full-width.php');
$assert(str_contains($empty, 'class="container container--full-width"') && str_contains($empty, 'Keine Seite gefunden.'), 'Empty page fallback must use the selected layout.');

echo "Passed: page layout checks (default, full width, featured image, hidden title, empty result).\n";
