<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Font Options
    |--------------------------------------------------------------------------
    |
    | Here you may specify font family and font color.
    |
    */

    'font_family' => 'Helvetica, Arial, sans-serif',

    'font_color' => '#373d3f',

    /*
    |--------------------------------------------------------------------------
    | Default Colors for datasets
    |--------------------------------------------------------------------------
    |
    | Here you may specify which hexadecimal colors below you wish
    | to use as your default colors palette in that order.
    |
    */

    'colors' => [
        '#008FFB', '#00E396', '#feb019', '#ff455f', '#775dd0', '#80effe',
        '#0077B5', '#ff6384', '#c9cbcf', '#0057ff', '#00a9f4', '#2ccdc9', '#5e72e4'
    ],

    /*
    |--------------------------------------------------------------------------
    | CDN URL
    |--------------------------------------------------------------------------
    | You can override the CDN URL for ApexCharts. By default we use jsDelivr
    | and prefer the minified bundle for faster load times.
    */
    'cdn_url_min' => env('LARAPEX_CHARTS_CDN', 'https://cdn.jsdelivr.net/npm/apexcharts@latest/dist/apexcharts.min.js'),
];
