<?php

declare(strict_types=1);

// The network around the shop, as seen by case 05. The shop reaches it through
// http_proxy, so the examples can use ordinary addresses and no request ever
// leaves this computer.

switch (parse_url($_SERVER['REQUEST_URI'], PHP_URL_HOST)) {
    case 'blog.example':
        if (parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) === '/old') {
            header('Location: http://blog.example/new');
            break;
        }
        echo '<title>Ten rides along the coast</title>';
        break;

    case 'evil.example':
        header('Location: http://169.254.169.254/latest/meta-data/iam/security-credentials/shop');
        break;

    case '169.254.169.254':
        // Cloud servers can ask this address for their own access keys.
        echo '<title>{"AccessKeyId": "AKIAEXAMPLE", "SecretAccessKey": "not-a-real-key"}</title>';
        break;

    default:
        http_response_code(502);
}
