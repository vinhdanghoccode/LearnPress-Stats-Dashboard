<?php
/*
Plugin Name: LearnPress Stats Dashboard
Description: Thống kê LearnPress
Version: 1.0
Author: Tian
*/

// Tổng khóa học
function lp_total_courses() {
    $args = array(
        'post_type' => 'lp_course',
        'post_status' => 'publish',
        'posts_per_page' => -1
    );
    $query = new WP_Query($args);
    return $query->found_posts;
}

// Tổng học viên
function lp_total_students() {
    global $wpdb;

    $count = $wpdb->get_var("
        SELECT COUNT(DISTINCT user_id)
        FROM {$wpdb->prefix}learnpress_user_items
        WHERE item_type = 'lp_course'
    ");

    return $count;
}

// Khóa học hoàn thành
function lp_completed_courses() {
    global $wpdb;

    $count = $wpdb->get_var("
        SELECT COUNT(*)
        FROM {$wpdb->prefix}learnpress_user_items
        WHERE status = 'completed'
        AND item_type = 'lp_course'
    ");

    return $count;
}

// Dashboard Widget
function lp_stats_dashboard_widget() {
    wp_add_dashboard_widget(
        'lp_stats_widget',
        'LearnPress Stats',
        'lp_stats_display'
    );
}
add_action('wp_dashboard_setup', 'lp_stats_dashboard_widget');

// Hiển thị Dashboard
function lp_stats_display() {
    echo "<p><b>Tổng khóa học:</b> " . lp_total_courses() . "</p>";
    echo "<p><b>Tổng học viên:</b> " . lp_total_students() . "</p>";
    echo "<p><b>Đã hoàn thành:</b> " . lp_completed_courses() . "</p>";
}

// Shortcode
function lp_stats_shortcode() {
    ob_start();
    ?>
    <div>
        <h3>Thống kê LearnPress</h3>
        <p>Tổng khóa học: <?php echo lp_total_courses(); ?></p>
        <p>Tổng học viên: <?php echo lp_total_students(); ?></p>
        <p>Đã hoàn thành: <?php echo lp_completed_courses(); ?></p>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode('lp_total_stats', 'lp_stats_shortcode');