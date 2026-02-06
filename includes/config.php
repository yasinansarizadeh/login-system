<?php
session_start();

$users_file = 'users.json';

function get_users() {
    global $users_file;
    if (!file_exists($users_file)) {
        file_put_contents($users_file, json_encode([]));
    }
    return json_decode(file_get_contents($users_file), true);
}

function save_user($user) {
    $users = get_users();
    $users[] = $user;
    file_put_contents('users.json', json_encode($users));
}

function find_user($username) {
    $users = get_users();
    foreach ($users as $user) {
        if ($user['username'] === $username) {
            return $user;
        }
    }
    return null;
}
?>