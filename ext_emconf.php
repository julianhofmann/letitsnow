<?php

$EM_CONF[$_EXTKEY] = [
    'title' => 'Let it snow',
    'description' => 'Spreads a bit of wintry vibes for the visitors of the website sitting on the sofa.',
    'version' => '1.0.2',
    'category' => 'frontend',
    'constraints' => [
        'depends' => [
            'php' => '8.2.0-8.5.99',
            'typo3' => '13.4.0-14.3.99',
            'extbase' => '13.4.0-14.3.99',
            'fluid' => '13.4.0-14.3.99',
            'frontend' => '13.4.0-14.3.99',
        ],
    ],
    'state' => 'stable',
    'uploadfolder' => false,
    'createDirs' => '',
    'author' => 'Julian Hofmann',
    'author_email' => 'info@julian-hofmann.net',
    'autoload' => [
        'psr-4' => [
            'Xitnelat\\LetItSnow\\' => 'Classes/',
        ],
    ],
    'autoload-dev' => [
        'psr-4' => [
            'Xitnelat\\LetItSnow\\Tests\\' => 'Tests/',
        ],
    ],
];
