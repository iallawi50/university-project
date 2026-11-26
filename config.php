<?php

$dir = explode(DIRECTORY_SEPARATOR,__DIR__);
$dir=$dir[count($dir) - 1];

return [
    "app" => [
        "name" => $_ENV["APP_NAME"] ?? null,
        "url" => $_ENV["APP_URL"] ?? $dir
    ],
    "database" => [
        'DB_HOST' => $_ENV["DB_HOST"],
        "DB_NAME" => $_ENV["DB_NAME"],
        "DB_USERNAME" => $_ENV["DB_USERNAME"],
        "DB_PASSWORD" => $_ENV["DB_PASSWORD"],
    ],
    "ai" => [
        "base_url" => $_ENV["AI_API_BASE_URL"] ?? "http://172.20.10.3:8000"
    ],
    "mail" => [
        "enabled" => filter_var($_ENV["MAIL_ENABLED"] ?? false, FILTER_VALIDATE_BOOLEAN),
        "mailer" => $_ENV["MAIL_MAILER"] ?? "smtp",
        "host" => $_ENV["MAIL_HOST"] ?? "smtp.gmail.com",
        "port" => (int)($_ENV["MAIL_PORT"] ?? 587),
        "username" => $_ENV["MAIL_USERNAME"] ?? "",
        "password" => $_ENV["MAIL_PASSWORD"] ?? "",
        "encryption" => $_ENV["MAIL_ENCRYPTION"] ?? "tls",
        "from_address" => $_ENV["MAIL_FROM_ADDRESS"] ?? "noreply@cardioweb.com",
        "from_name" => $_ENV["MAIL_FROM_NAME"] ?? ($_ENV["APP_NAME"] ?? "CardioWeb"),
    ]
];
