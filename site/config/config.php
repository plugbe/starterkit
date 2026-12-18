<?php


use Kirby\Cms\App;
use Kirby\Uuid\Uuid;
use Kirby\Cms\Page;


$translatorAccounts = [
    'helpdesk@reclamebureauplug.be',
];

$translatorButton = function (App $kirby) use ($translatorAccounts) {
    $user = $kirby->user();

    if (!$user) {
        return null;
    }

    if (!in_array(strtolower($user->email()), $translatorAccounts, true)) {
        return null;
    }

    return [
        'component' => 'k-content-translator-view-button',
    ];
};


/**
 * The config file is optional. It accepts a return array with config options
 * Note: Never include more than one return statement, all options go within this single return array
 * In this example, we set debugging to true, so that errors are displayed onscreen. 
 * This setting must be set to false in production.
 * All config options: https://getkirby.com/docs/reference/system/options
 */

return [
    'languages' => true,
    'debug' => true,
    'yaml.handler' => 'symfony', // already makes use of the more modern Symfony YAML parser: https://getkirby.com/docs/reference/system/options/yaml (will become the default in a future Kirby version)
    'panel' => [
        'language' => 'nl',
        'css'   => 'assets/css/panel.css',
        'menu'  => [
            'site' => [
                'current' => function (): bool {
                    $path = App::instance()->request()->path()->toString();
                    return Str::contains($path, 'site');
                },
            ],
            'system',
            'users',
            '-',
            'languages',
            'panelforms',
            'popup' => [
                'icon'  => 'megaphone',
                'label' => 'Pop-up',
                'link'  => 'pages/popup',
                'current' => function (): bool {
                    $path = App::instance()->request()->path()->toString();
                    return Str::contains($path, 'pages/popup');
                },
            ],
            '-',
            'retour'
        ],
        'viewButtons' => [
            'site' => [
                'open',
                'preview',
                '-',
                'content-translator' => $translatorButton,
                'languages',
            ],
            'page' => [
                'open',
                'preview',
                '-',
                'settings',
                'content-translator' => $translatorButton,
                'languages',
                'status',
            ],
        ],
    ],
    'markdown' => [
        'safe'  => false
    ],
    'auth' => [
        'methods' => ['password', 'password-reset']
    ],
    # enable cache
    'cache' => [
        'pages' => [
            'active' => false
        ]
    ],
    'plug.forms' => [
        // sender and recipient: change both before go-live
        'from'      => 'helpdesk@plug.be',
        'to'        => 'form@plug.be',
        'recaptcha' => [
            'siteKey' => null,
            'secret'  => null,
        ],
        'forms'     => require __DIR__ . '/forms.php',
    ],
    'johannschopplich.content-translator' => [
        'DeepL' => [
            'apiKey' => ''
        ]
    ],
    'tobimori.seo.canonicalBase' => 'https://www.test.be',
    // 'tobimori.seo.lang' => 'nl-BE', // ENKEL ALS EEN TALIG WEBSITE IS
    'tobimori.seo.robots' => [
        'active' => true,
        'content' => [
            '*' => [
                'Allow' => ['/'],
                'Disallow' => ['/kirby', '/panel', '/content']
            ]
        ]
    ],
    'tobimori.seo.sitemap' => [
        'groupByTemplate' => false, // Create separate sitemaps for each template type
        'excludeTemplates' => ['error'], // Exclude templates from sitemap
        'changefreq' => 'weekly', // Change frequency, can be a string or a function
        'priority' => fn(Page $p) => number_format(($p->isHomePage()) ? 1 : max(1 - 0.2 * $p->depth(), 0.2), 1), // Priority, can be a string or a function
    ],
    'thumbs' => [
        'srcsets' => [
            'default' => [
                '800w' => ['width' => 800, 'quality' => 80],
                '1024w' => ['width' => 1024, 'quality' => 80],
                '1440w' => ['width' => 1440, 'quality' => 80],
                '2048w' => ['width' => 2048, 'quality' => 80]
            ],
            'webp' => [
                '800w' => ['width' => 800, 'quality' => 80, 'format' => 'webp'],
                '1024w' => ['width' => 1024, 'quality' => 80, 'format' => 'webp'],
                '1440w' => ['width' => 1440, 'quality' => 80, 'format' => 'webp'],
                '2048w' => ['width' => 2048, 'quality' => 80, 'format' => 'webp']
            ]
        ]
    ],
    'routes'    => require_once 'routes.php'
];
