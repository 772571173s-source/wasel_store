<?php
function log_action($conn, $user_id, $action){
    $conn->query("
        INSERT INTO logs (user_id, action)
        VALUES ($user_id, '$action')
    ");
}
?>