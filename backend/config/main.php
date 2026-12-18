<?php

$params = array_merge(
    require __DIR__ . '/../../common/config/params.php',
    require __DIR__ . '/../../common/config/params-local.php',
    require __DIR__ . '/params.php',
    require __DIR__ . '/params-local.php'
);

return [
    'id' => 'app-backend',
    'basePath' => dirname(__DIR__),
    'controllerNamespace' => 'backend\controllers',
    'bootstrap' => ['log'],
    'modules' => [],
    // Component definitions. Access them through Yii::$app, e.g. Yii::$app->request
    // or Yii::$app->user. Yii creates components when they are first accessed,
    // except components listed in "bootstrap".
    'components' => [
        'request' => [
            // Name of the request parameter used to submit the CSRF token.
            'csrfParam' => '_csrf-backend',
        ],
        'user' => [
            // User model used to load the currently logged-in identity.
            'identityClass' => \common\models\User::class,
            // Allow Yii to remember a user between visits using an identity cookie.
            'enableAutoLogin' => true,
            'identityCookie' => ['name' => '_identity-backend', 'httpOnly' => true],
        ],
        'session' => [
            // Cookie name for this app's session; distinct from the frontend app.
            'name' => 'advanced-backend',
        ],
        'log' => [
            // Include a deeper stack trace in development/debug mode.
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets' => [
                [
                    // Write error and warning messages to Yii's log file.
                    'class' => \yii\log\FileTarget::class,
                    'levels' => ['error', 'warning'],
                ],
            ],
        ],
        'errorHandler' => [
            // Route to display when Yii handles an application error.
            'errorAction' => 'site/error',
        ],
        'urlManager' => [
            // Use clean URLs without "index.php"; "rules" can define custom URL mappings.
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'rules' => [
                'video/update/<video_id>' => 'video/update'
            ],
        ],
        'assetManager' => [
            // Appends the file's last modified timestamp to asset URLs
            // so browsers load updated CSS and JS instead of using cached versions.
            'appendTimestamp' => true,
        ],
    ],
    // Application parameters; access values as Yii::$app->params['key'].
    'params' => $params,
];
