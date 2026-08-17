<?php
include_once __DIR__ . "/config.php";

function post_http_json($url, $data_json) {
    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data_json);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            'Content-Type: application/json',
            'Content-Length: ' . strlen($data_json)
        ));
        curl_setopt($ch, CURLOPT_TIMEOUT, 3);
        $result = curl_exec($ch);
        curl_close($ch);
        return $result;
    } else {
        $opts = array('http' => array(
            'method'  => 'POST',
            'header'  => 'Content-Type: application/json',
            'content' => $data_json,
            'timeout' => 3
        ));
        $context  = stream_context_create($opts);
        return @file_get_contents($url, false, $context);
    }
}

function dispatch_telemetry_webhook($category, $log_text) {
    global $CONFIG;
    if (!isset($CONFIG['webhooks'])) return;

    $webhooks = $CONFIG['webhooks'];
    $timestamp = date('Y-m-d H:i:s T');
    $snippet = mb_strimwidth(trim($log_text), 0, 300, "...");

    // 1. Discord Webhook
    if (!empty($webhooks['discord']['enabled']) && !empty($webhooks['discord']['webhook_url'])) {
        $discord_payload = array(
            "username" => "Click Breaker Bot",
            "avatar_url" => "https://raw.githubusercontent.com/fortawesome/Font-Awesome/master/svgs/solid/bolt.svg",
            "embeds" => array(
                array(
                    "title" => "⚡ Click Breaker — New Telemetry Received",
                    "description" => "```\n" . $snippet . "\n```",
                    "color" => 44249, // #06B6D4
                    "fields" => array(
                        array("name" => "Module", "value" => $category, "inline" => true),
                        array("name" => "Timestamp", "value" => $timestamp, "inline" => true)
                    ),
                    "footer" => array("text" => "Click Breaker Telemetry System")
                )
            )
        );
        post_http_json($webhooks['discord']['webhook_url'], json_encode($discord_payload));
    }

    // 2. Telegram Webhook
    if (!empty($webhooks['telegram']['enabled']) && !empty($webhooks['telegram']['bot_token']) && !empty($webhooks['telegram']['chat_id'])) {
        $tg_url = "https://api.telegram.org/bot" . $webhooks['telegram']['bot_token'] . "/sendMessage";
        $tg_text = "<b>⚡ Click Breaker Telemetry</b>\n" .
                   "<b>Module:</b> " . htmlspecialchars($category) . "\n" .
                   "<b>Time:</b> " . htmlspecialchars($timestamp) . "\n\n" .
                   "<code>" . htmlspecialchars($snippet) . "</code>";
        $tg_payload = array(
            "chat_id" => $webhooks['telegram']['chat_id'],
            "text" => $tg_text,
            "parse_mode" => "HTML"
        );
        post_http_json($tg_url, json_encode($tg_payload));
    }

    // 3. Slack Webhook
    if (!empty($webhooks['slack']['enabled']) && !empty($webhooks['slack']['webhook_url'])) {
        $slack_payload = array(
            "text" => "*Click Breaker Telemetry Event* [" . $category . "]\n```" . $snippet . "```"
        );
        post_http_json($webhooks['slack']['webhook_url'], json_encode($slack_payload));
    }
}
?>
