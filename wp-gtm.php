<?php
/**
 * Created by PhpStorm.
 * User: cyan
 * Date: 2019/8/23
 * Time: 10:40
 */
header("Access-Control-Allow-Origin: *");

require(dirname(__FILE__) . '/wp-load.php');

function advich_gtm()
{
    header('Content-Type:application/json; charset=utf-8');

    if (isset($_POST['token']) && !empty($_POST['token'])) {

        $token = $_POST['token'];

        $aToken = get_option("admp_manage_url");

        if ($token == $aToken) {

            if (isset($_POST['gtmHead']) && isset($_POST['gtmBody'])) {

                update_option("admp_manage_gtmHead", $_POST['gtmHead']);
                update_option("admp_manage_gtmBody", $_POST['gtmBody']);

                $data['data'] = "ok";
                $data['status'] = "300";
                $data['msg'] = "You're the best";

            }

        } else {
            $data['data'] = "null";
            $data['status'] = "101";
            $data['msg'] = "Token is incorrect ";
        }
    } else {
        $data['data'] = "null";
        $data['status'] = "102";
        $data['msg'] = "Missing parameter token";
    }

    $result = json_encode($data);
    echo $result;
}

advich_gtm();