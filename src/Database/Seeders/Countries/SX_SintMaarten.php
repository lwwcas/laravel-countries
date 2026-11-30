<?php

namespace Lwwcas\LaravelCountries\Database\Seeders\Countries;

use Lwwcas\LaravelCountries\Abstract\CountrySeeder;
use Lwwcas\LaravelCountries\Database\Seeders\Builder;

class SX_SintMaarten extends CountrySeeder
{
    public ?string $region = 'americas';

    public function run()
    {
        $this->name = 'Sint Maarten';
        $this->official_name = 'Sint Maarten';
        $this->iso_alpha_2 = 'SX';
        $this->iso_alpha_3 = 'SXM';
        $this->iso_numeric = '534';
        $this->international_phone = '1-721';
        $this->languages = ['nl', 'en'];

        $this->tld = ['.sx'];

        // Cable.co.uk and M-Lab Worldwide Broadband Speed League, 2024.
        $this->internet_speed = [
            'average_speed_fixed' => '18.17 Mbps',
        ];

        // DataReportal Digital 2027 estimate.
        $this->internet_penetration = '72.9%';
        $this->cybersecurity_agency = null;
        $this->wmo = 'CSM';
        $this->geoname_id = '7609695';

        // https://www.centralbank.cw/functions/banknotes-coins/caribbean-guilder/frequently-asked-questions
        $this->currency = [
            'name' => 'Caribbean guilder',
            'code' => 'XCG',
            'symbol' => 'Cg',
            'main_unit' => 'guilder',
            'sub_unit' => 'cent',
            'sub_unit_to_unit' => 100,
            'banknotes' => ['10', '20', '50', '100', '200'],
            'coins_main' => ['1', '5'],
            'coins_sub' => ['1', '5', '10', '25', '50'],
        ];

        // Sint Maarten Department of Statistics estimate for 1 January 2025.
        $this->population = 42449;
        $this->area = 34;
        $this->capital = 'Philipsburg';
        $this->timezones = [
            [
                'timezone_id' => 'America/Lower_Princes',
                'standard_time' => 'UTC-4',
            ],
        ];

        $this->international_organizations = [
            'United Nations Educational, Scientific and Cultural Organization (UNESCO, associate member)',
            'World Meteorological Organization (WMO, joint member with Curaçao)',
            'Overseas Countries and Territories Association (OCTA)',
        ];

        // IMF Article IV 2025 report: USD 1.670 billion in 2024, rounded to whole billions.
        $this->gdp = 2;
        $this->religions = ['Roman Catholicism', 'Pentecostalism', 'Methodism', 'Baptist Christianity'];
        $this->government = 'Parliamentary democracy within the constitutional monarchy of the Kingdom of the Netherlands';
        $this->national_sport = null;
        $this->borders = [
            ['name' => 'Saint Martin', 'iso_alpha_2' => 'MF'],
        ];

        $this->emoji = [
            'img' => '🇸🇽',
            'uCode' => 'U+1F1F8 U+1F1FD',
            'html' => '&#x1F1F8;&#x1F1FD;',
            'css' => '\1F1F8\1F1FD',
            'decimal' => '&#127480;&#127485;',
            'utf8' => '🇸🇽',
            'utf16' => '\uD83C\uDDF8\uD83C\uDDFD',
            'shortcode' => ':flag-sx:',
            'hex' => '&#x1F1F8;&#x1F1FD;',
        ];

        // Digital equivalents for the flag's main colors.
        $this->flag_colors = [
            [
                'name' => 'Red',
                'web_name' => 'red',
                'hex' => '#DC1016',
                'rgb' => '220,16,22',
                'cmyk' => '0,93,90,14',
                'hsl' => '358°,86%,46%',
                'hsv' => '358°,93%,86%',
                'pantone' => 'Pantone 485 C',
                'contrast' => '#FFFFFF',
            ],
            [
                'name' => 'White',
                'web_name' => 'white',
                'hex' => '#FFFFFF',
                'rgb' => '255,255,255',
                'cmyk' => '0,0,0,0',
                'hsl' => '0°,0%,100%',
                'hsv' => '0°,0%,100%',
                'pantone' => 'White',
                'contrast' => '#000000',
            ],
            [
                'name' => 'Blue',
                'web_name' => 'blue',
                'hex' => '#002688',
                'rgb' => '0,38,136',
                'cmyk' => '100,72,0,47',
                'hsl' => '223°,100%,27%',
                'hsv' => '223°,100%,53%',
                'pantone' => 'Pantone Dark Blue C',
                'contrast' => '#FFFFFF',
            ],
        ];

        // Reference point from the IANA time zone database.
        $this->coordinates = [
            'latitude' => '18.051389',
            'longitude' => '-63.047222',
            'dd' => '18.051389° N, 63.047222° W',
            'dms' => '18°3\'5" N, 63°2\'50" W',
            'dm' => '18°3.083\' N, 63°2.833\' W',
        ];

        $this->geographical = json_decode($this->geographical(), true, 512, JSON_THROW_ON_ERROR);

        Builder::country($this);
    }

    public function geographical(): string
    {
        // Natural Earth 1:10m Admin 0 map units (public domain).
        return <<<'GEOJSON'
        {
            "type": "FeatureCollection",
            "features": [{
                "type": "Feature",
                "properties": {"cca2": "sx"},
                "geometry": {
                    "type": "MultiPolygon",
                    "coordinates": [
                        [[[-63.107004, 18.06212], [-63.107004, 18.059475], [-63.118886, 18.0515], [-63.112172, 18.043036], [-63.097646, 18.035956], [-63.030629, 18.01911], [-63.017569, 18.033391], [-63.085886, 18.058511], [-63.107004, 18.06212]]]
                    ]
                }
            }]
        }
        GEOJSON;
    }
}
