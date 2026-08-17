<?php

$CONFIG = array (
    "admin" => [
        "fullname" => "Administrator", 
        "password" => "admin",
    ],
    
    "jwt_secret" => "cb_secret_key_change_me_987654321_clickbreaker",

    "webhooks" => [
        "telegram" => [
            "enabled" => false,
            "bot_token" => "",
            "chat_id" => ""
        ],
        "discord" => [
            "enabled" => false,
            "webhook_url" => ""
        ],
        "slack" => [
            "enabled" => false,
            "webhook_url" => ""
        ]
    ]
);

?>