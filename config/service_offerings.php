<?php

/**
 * Services page “What we build” cards.
 * Replace each `image` path with your own file under public/ (same path or update here).
 * Recommended size: ~800×450px or wider landscape JPG/WebP.
 */
return [
    [
        'image' => 'assets/frontend/images/aviator-flight.png',
        'icon' => 'fa-puzzle-piece',
        'title' => 'Custom Aviator Game Development',
        'desc' => 'Build a branded Aviator game with custom aircraft, a synchronized multiplier, and player controls for desktop and mobile.',
        'features' => [
            'Custom aircraft artwork and flight animation',
            'Real-time round engine and round history',
            'Desktop and mobile player screens',
            'Account and session integration',
        ],
    ],
    [
        'image' => 'assets/frontend/images/aviator-studio-laptop.png',
        'icon' => 'fa-gauge-high',
        'title' => 'Aviator Admin Panel',
        'desc' => 'Manage Aviator game settings and player accounts. Review player history, bets, cash-outs, and round results from one dashboard.',
        'features' => [
            'Game settings and player management',
            'Individual player activity and bet history',
            'Round results and cash-out records',
            'Operator reporting',
        ],
    ],
    [
        'image' => 'assets/frontend/images/aviator-systems.webp',
        'icon' => 'fa-credit-card',
        'title' => 'Aviator Wallet Integration',
        'desc' => 'Connect the Aviator game to your platform wallet for balances, round entries, and settlement events.',
        'features' => [
            'Balance checks and entry events',
            'Cash-out and settlement callbacks',
            'Retry handling and reconciliation',
            'Sandbox integration testing',
        ],
    ],
    [
        'image' => 'assets/frontend/images/aviator-systems.webp',
        'icon' => 'fa-code',
        'title' => 'Aviator API Development',
        'desc' => 'Connect player sessions, wallet events, and live round updates to your existing platform.',
        'features' => [
            'Account and session handoff',
            'Round event and results endpoints',
            'Wallet callbacks and error handling',
            'API documentation and integration testing',
        ],
    ],
    [
        'image' => 'assets/frontend/images/aviator-devices-hero.png',
        'icon' => 'fa-magnifying-glass-chart',
        'title' => 'White Label Aviator Games',
        'desc' => 'Start with a configurable Aviator build and adapt the interface, aircraft, and platform connections to your brand.',
        'features' => [
            'Branded artwork and interface',
            'Desktop and mobile game layouts',
            'Agreed round configuration',
            'Platform and operator handoff',
        ],
    ],
    [
        'image' => 'assets/frontend/images/aviator-mobile.webp',
        'icon' => 'fa-screwdriver-wrench',
        'title' => 'Aviator QA and Launch Support',
        'desc' => 'Review the game on mobile and desktop, test reconnect behavior, and verify platform handoff before rollout.',
        'features' => [
            'Round transitions and reconnect checks',
            'Mobile and desktop player testing',
            'Wallet and session checks',
            'Deployment and operator handover notes',
        ],
    ],
];
