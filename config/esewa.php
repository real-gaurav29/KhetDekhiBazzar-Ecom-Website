<?php
const ESEWA_SANDBOX = true;
const ESEWA_PRODUCT_CODE = "EPAYTEST";
const ESEWA_SECRET_KEY = "8gBm/:&EnhH.1/q";
const ESEWA_BASE_URL = "http://localhost/ecom";
const ESEWA_SIGNED_FIELDS = "total_amount,transaction_uuid,product_code";

function esewa_form_url()
{
    return ESEWA_SANDBOX
        ? "https://rc-epay.esewa.com.np/api/epay/main/v2/form"
        : "https://epay.esewa.com.np/api/epay/main/v2/form";
}

function esewa_status_url($transaction_uuid, $total_amount)
{
    $base = ESEWA_SANDBOX
        ? "https://rc.esewa.com.np/api/epay/transaction/status/"
        : "https://esewa.com.np/api/epay/transaction/status/";

    return $base . "?" . http_build_query([
        "product_code" => ESEWA_PRODUCT_CODE,
        "total_amount" => esewa_amount($total_amount),
        "transaction_uuid" => $transaction_uuid
    ]);
}

function esewa_amount($amount)
{
    return number_format((float) $amount, 2, ".", "");
}

function esewa_signature(array $data, $signed_field_names)
{
    $fields = explode(",", $signed_field_names);
    $parts = [];

    foreach ($fields as $field) {
        $parts[] = $field . "=" . ($data[$field] ?? "");
    }

    return base64_encode(hash_hmac("sha256", implode(",", $parts), ESEWA_SECRET_KEY, true));
}

function esewa_decode_response($encoded)
{
    $decoded = base64_decode($encoded, true);

    if ($decoded === false) {
        return null;
    }

    $data = json_decode($decoded, true);
    return is_array($data) ? $data : null;
}

function esewa_verify_response_signature(array $data)
{
    if (empty($data["signature"]) || empty($data["signed_field_names"])) {
        return false;
    }

    $signature = esewa_signature($data, $data["signed_field_names"]);
    return hash_equals($signature, $data["signature"]);
}

function esewa_check_status($transaction_uuid, $total_amount)
{
    $url = esewa_status_url($transaction_uuid, $total_amount);

    if (function_exists("curl_init")) {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 15);
        $response = curl_exec($ch);
        curl_close($ch);
    } else {
        $response = @file_get_contents($url);
    }

    if (!$response) {
        return null;
    }

    $data = json_decode($response, true);
    return is_array($data) ? $data : null;
}
?>
