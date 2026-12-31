<?php

$EM_CONF[$_EXTKEY] = [
    'title' => 'Evergreen Errors',
    'description' => 'Exception handlers for TYPO3 that never send a 50x HTTP status code',
    'category' => 'misc',
    'author' => 'b13 GmbH',
    'author_email' => 'typo3@b13.com',
    'author_company' => 'b13 GmbH, Stuttgart',
    'state' => 'stable',
    'version' => '0.1.3',
    'constraints' => [
        'depends' => [
            'typo3' => '9.5.0-14.99.99',
        ],
    ],
];
