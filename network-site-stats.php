<?php
/*
Plugin Name: Thống kê Site Toàn Mạng
Description: Hiển thị thống kê các website trong hệ thống Multisite
Version: 1.0
Author: Dung
Network: true
*/

// Thêm menu vào Network Admin
add_action('network_admin_menu', function () {
    add_menu_page(
        'Thống kê hệ thống',
        '📊 Thống kê Site',
        'manage_network',
        'network-site-stats',
        'nss_render_page',
        'dashicons-chart-bar'
    );
});

// Hàm hiển thị giao diện
function nss_render_page() {
    ?>
    <div class="wrap">
        <h1 style="margin-bottom: 20px;"> Thống kê toàn bộ Website</h1>

        <style>
            .nss-table {
                width: 100%;
                border-collapse: collapse;
                background: #fff;
                box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            }
            .nss-table th {
                background: #0073aa;
                color: white;
                padding: 12px;
                text-align: center;
            }
            .nss-table td {
                padding: 10px;
                text-align: center;
                border-bottom: 1px solid #ddd;
            }
            .nss-table tr:hover {
                background-color: #f5f5f5;
            }
            .badge {
                padding: 5px 10px;
                border-radius: 6px;
                color: #fff;
                font-size: 12px;
            }
            .badge-post {
                background: #28a745;
            }
            .badge-empty {
                background: #dc3545;
            }
        </style>

        <table class="nss-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tên Website</th>
                    <th>Số bài viết</th>
                    <th>Bài viết mới nhất</th>
                </tr>
            </thead>
            <tbody>

            <?php
            $sites = get_sites();

            foreach ($sites as $site) {
                switch_to_blog($site->blog_id);

                // Đếm bài viết
                $post_count = wp_count_posts()->publish;

                // Lấy bài mới nhất
                $latest_post = get_posts([
                    'numberposts' => 1,
                    'post_status' => 'publish'
                ]);

                $latest_date = !empty($latest_post)
                    ? date("d/m/Y H:i", strtotime($latest_post[0]->post_date))
                    : 'Chưa có';

                // Badge màu
                $badge_class = $post_count > 0 ? 'badge-post' : 'badge-empty';

                echo "<tr>";
                echo "<td><strong>{$site->blog_id}</strong></td>";
                echo "<td>" . get_bloginfo('name') . "</td>";
                echo "<td><span class='badge {$badge_class}'>{$post_count}</span></td>";
                echo "<td>{$latest_date}</td>";
                echo "</tr>";

                restore_current_blog();
            }
            ?>

            </tbody>
        </table>
    </div>
    <?php
}