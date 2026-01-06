<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('post_request')) {

    function post_request()
    {
        $CI =& get_instance();

        $contentType = $CI->input->get_request_header('Content-Type');

        if ($contentType && strpos($contentType, 'application/json') !== false) {
            $raw = file_get_contents('php://input');
            $json = json_decode($raw, true);

            return is_array($json) ? $json : [];
        }

        if (!empty($_POST)) {
            return $_POST;
        }

        return [];
    }
}

// PUT
if (!function_exists('put_request')) {

    function put_request(): array
    {
        $CI =& get_instance();

        $contentType = strtolower(
            $CI->input->get_request_header('Content-Type') ?? ''
        );

        if (strpos($contentType, 'application/json') !== false) {
            $raw = file_get_contents('php://input');
            $data = json_decode($raw, true);

            return is_array($data) ? $data : [];
        }

        parse_str(file_get_contents('php://input'), $data);
        return is_array($data) ? $data : [];
    }
}



// DELETE
if (!function_exists('delete_request')) {

    function delete_request()
    {
        $CI =& get_instance();

        // Ambil Content-Type
        $contentType = $CI->input->get_request_header('Content-Type');

        // Jika JSON
        if ($contentType && strpos($contentType, 'application/json') !== false) {
            $raw = file_get_contents('php://input');
            $json = json_decode($raw, true);

            return is_array($json) ? $json : [];
        }

        // Fallback ke form-data / x-www-form-urlencoded
        parse_str(file_get_contents('php://input'), $delete_vars);
        return $delete_vars;
    }
}