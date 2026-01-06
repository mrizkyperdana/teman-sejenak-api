<?php

function response_json($status = 200, $message = "", $data = null)
{
    $CI =& get_instance();
    $CI->output
        ->set_status_header($status)
        ->set_content_type('application/json', 'utf-8')
        ->set_output(json_encode([
            "status"  => $status,
            "message" => $message,
            "data"    => $data
        ], JSON_PRETTY_PRINT))
        ->_display();
    exit;
}
