<?php
require_once __DIR__ . '/config.php';

$user = get_logged_user();
if (!$user) {
    json_response(['error' => 'No active session'], 401);
}
json_response(['user' => $user]);
