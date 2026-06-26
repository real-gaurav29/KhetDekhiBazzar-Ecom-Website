<?php
const KHALTI_SANDBOX = true;
const KHALTI_SECRET_KEY = "YOUR_KHALTI_SECRET_KEY_HERE";
const KHALTI_BASE_URL = "http://localhost/ecom";

function khalti_initiate_url()
{
    return KHALTI_SANDBOX
        ? "https://dev.khalti.com/api/v2/epayment/initiate/"
        : "https://khalti.com/api/v2/epayment/initiate/";
}

function khalti_lookup_url()
{
    return KHALTI_SANDBOX
        ? "https://dev.khalti.com/api/v2/epayment/lookup/"
        : "https://khalti.com/api/v2/epayment/lookup/";
}

function khalti_is_configured()
{
    return KHALTI_SECRET_KEY !== "" && KHALTI_SECRET_KEY !== "YOUR_KHALTI_SECRET_KEY_HERE";
}

function khalti_amount_paisa($amount)
{
    return (int) round(((float) $amount) * 100);
}

function khalti_request_json($url, array $payload)
{
    if (!khalti_is_configured()) {
        return ["ok" => false, "data" => null, "error" => "Khalti secret key is not configured."];
    }

    $body = json_encode($payload);
    $headers = [
        "Authorization: key " . KHALTI_SECRET_KEY,
        "Content-Type: application/json"
    ];

    if (function_exists("curl_init")) {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $body);
        curl_setopt($ch, CURLOPT_TIMEOUT, 20);
        $response = curl_exec($ch);
        $error = curl_error($ch);
        $http_code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
    } else {
        $context = stream_context_create([
            "http" => [
                "method" => "POST",
                "header" => implode("\r\n", $headers),
                "content" => $body,
                "timeout" => 20
            ]
        ]);
        $response = @file_get_contents($url, false, $context);
        $error = "";
        $http_code = $response ? 200 : 0;
    }

    if (!$response) {
        return ["ok" => false, "data" => null, "error" => $error ?: "No response from Khalti."];
    }

    $data = json_decode($response, true);
    if (!is_array($data)) {
        return ["ok" => false, "data" => null, "error" => "Invalid Khalti response."];
    }

    if ($http_code < 200 || $http_code >= 300) {
        $message = $data["detail"] ?? $data["error_key"] ?? "Khalti request failed.";
        return ["ok" => false, "data" => $data, "error" => $message];
    }

    return ["ok" => true, "data" => $data, "error" => ""];
}

function khalti_initiate_payment(array $payload)
{
    return khalti_request_json(khalti_initiate_url(), $payload);
}

function khalti_lookup_payment($pidx)
{
    return khalti_request_json(khalti_lookup_url(), ["pidx" => $pidx]);
}
?>
