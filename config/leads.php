<?php

return [
    'notification_email' => env('MAIL_LEADS_TO', env('MAIL_FROM_ADDRESS')),
    'slack_webhook' => env('SLACK_WEBHOOK_URL_LEADS'),
];
