<?php
$perms = \Drupal::service('user.permissions')->getPermissions();
foreach ($perms as $name => $info) {
    $title = $info['title'] ?? '';
    if (preg_match('/order_item/i', $name) || preg_match('/order item/i', $title)) {
        echo $name, "\n";
    }
}
