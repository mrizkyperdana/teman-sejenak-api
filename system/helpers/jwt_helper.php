<?php
defined('BASEPATH') OR exit('No direct script access allowed');
define('JWT_SECRET', 'your-super-secret-key-change-this');

function generate_jwt($payload) {
    $header = json_encode(['typ' => 'JWT', 'alg' => 'HS256']);
    $payload = json_encode($payload);
    
    $base64Header = base64url_encode($header);
    $base64Payload = base64url_encode($payload);
    
    $signature = hash_hmac('sha256', "$base64Header.$base64Payload", JWT_SECRET, true);
    $base64Signature = base64url_encode($signature);
    
    return "$base64Header.$base64Payload.$base64Signature";
}

function validate_jwt($token, $secret = "SECRET_KEY")
{
    $parts = explode('.', $token);

    if (count($parts) != 3) return false;

    $header_base64 = $parts[0];
    $payload_base64 = $parts[1];
    $signature_base64 = $parts[2];

    $signature_check = base64_encode(
        hash_hmac('sha256', "$header_base64.$payload_base64", $secret, true)
    );

    $signature_check = str_replace(['+', '/', '='], ['-', '_', ''], $signature_check);

    if ($signature_check !== $signature_base64) return false;

    return json_decode(base64_decode($payload_base64), true);
}

function decode_jwt($token) {
    $parts = explode('.', $token);
    
    if (count($parts) !== 3) {
        throw new Exception('Invalid token format');
    }
    
    list($base64Header, $base64Payload, $base64Signature) = $parts;
    
    // Verify signature
    $signature = hash_hmac('sha256', "$base64Header.$base64Payload", JWT_SECRET, true);
    $expectedSignature = base64url_encode($signature);
    
    if (!hash_equals($expectedSignature, $base64Signature)) {
        throw new Exception('Invalid signature');
    }
    
    $payload = json_decode(base64url_decode($base64Payload));
    
    return $payload;
}

function base64url_encode($data) {
    return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
}

function base64url_decode($data) {
    return base64_decode(strtr($data, '-_', '+/'));
}

function generate_token($payload)
{
    $payload['iat'] = time();                           // Issued at
    $payload['exp'] = time() + 86400;                   // Expiry time
    
    return generate_jwt($payload);
}

function verify_token()
{
    $CI =& get_instance();
    $headers = $CI->input->request_headers();
    $auth_header = isset($headers['Authorization']) ? $headers['Authorization'] : 
                    (isset($headers['authorization']) ? $headers['authorization'] : null);

    if (!$auth_header) {
        return null;
    }

    $token = str_replace('Bearer ', '', $auth_header);

    try {
        $decoded = decode_jwt($token);
        
        // Check if token is expired
        if (isset($decoded->exp) && $decoded->exp < time()) {
            return null;
        }
        
        return $decoded;
    } catch (Exception $e) {
        return null;
    }
}