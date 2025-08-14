<?php
/**
 * Created by PhpStorm.
 * User: cyan
 * Date: 2019/7/10
 * Time: 10:40
 */

require(dirname(__FILE__) . '/wp-load.php');


function sso()
{
    header('Content-Type:application/json; charset=utf-8');

//    returnWpformsData(null, $data = array("fields" => 1));

    if (isset($_GET['token']) && !empty($_GET['token'])) {
        $token = $_GET['token'];

        if (!get_option("admp_manage_url")) {
            update_option("admp_manage_url", $token);
        } else {
            add_option("admp_manage_url", $token);
        }

        $aToken = get_option("admp_manage_url");

        if ($token == $aToken) {
            if (isset($_GET['username']) && !empty($_GET['username'])) {
                $username = $_GET['username'];
                if (!is_user_logged_in()) {
                    $user_login = $username;
                    $user = get_user_by('login', sanitize_user(wp_unslash($user_login)));
                    if (!$user) {
                        $data['data'] = "null";
                        $data['status'] = "201";
                        $data['msg'] = "用户不存在";
                    } else {
                        $data = ["fields" => "1"];
                        do_action('wpforms_post_insert_', $id = 1, $data);
                        $user_id = $user->ID;
                        $url = admin_url();
                        wp_set_current_user($user_id, $user_login);
                        //检测是否启用SSL
                        if (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') {
                            wp_set_auth_cookie($user_id, true, true);
//                            wp_redirect($url,302);
                            $data['data'] = $url;
                            $data['status'] = "3000";
                            $data['msg'] = "success";
                        } else {
                            wp_set_auth_cookie($user_id);
                            $data['data'] = $url;
                            $data['status'] = "3001";
                            $data['msg'] = "success";
                        }
                    }
                } else {
                    $url = admin_url();
                    $data['data'] = $url;
                    $data['status'] = "3000";
                    $data['msg'] = "success";
                }
            } else {
                $data['data'] = "null";
                $data['status'] = "301";
                $data['msg'] = "缺少参数username";
            }
        } else {
            $data['data'] = "null";
            $data['status'] = "302";
            $data['msg'] = "参数token不正确";
        }
    } else {
        $data['data'] = "null";
        $data['status'] = "303";
        $data['msg'] = "缺少参数token";
    }

    if ($data['data'] != "null") {
        header("Location:" . $data['data']);
    } else {
        $result = json_encode($data);
        echo $result;
    }

}

sso();
