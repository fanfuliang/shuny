<?php
error_reporting(0);
require(dirname(__FILE__) . '/wp-config.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);
    $id = $_POST['id'];
    $res = explode(",", $id);
    if (is_array($res)) {
        foreach ($res as $k => $v) {
            $sql = $conn->query("UPDATE wp_wpforms_entries SET admp_status=1 WHERE entry_id = {$v}");
        }
        if ($sql) {
            $data = array('status' => "1000");
        } else {
            $data = array('status' => "1001");
        }
        echo json_encode($data);
        exit();
    }
}