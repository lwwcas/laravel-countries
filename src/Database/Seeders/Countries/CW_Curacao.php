<?php

namespace Lwwcas\LaravelCountries\Database\Seeders\Countries;

use Lwwcas\LaravelCountries\Abstract\CountrySeeder;
use Lwwcas\LaravelCountries\Database\Seeders\Builder;

class CW_Curacao extends CountrySeeder
{
    public ?string $region = 'americas';

    public function run()
    {
        $this->name = 'Curaçao';
        $this->official_name = 'Curaçao';
        $this->iso_alpha_2 = 'CW';
        $this->iso_alpha_3 = 'CUW';
        $this->iso_numeric = '531';
        $this->international_phone = '599';
        $this->languages = ['nl', 'pap', 'en'];

        $this->tld = ['.cw'];

        // Regulatory Authority of Curaçao, end of 2024.
        $this->internet_speed = [
            'average_speed_fixed' => '87.20 Mbps',
            'average_speed_mobile' => '>50 Mbps',
        ];

        // DataReportal Digital 2027 estimate.
        $this->internet_penetration = '68.1%';
        $this->cybersecurity_agency = 'Caribbean Cyber Emergency Response Team (CARICERT)';
        $this->wmo = 'CSM';
        $this->geoname_id = '7626836';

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

        // Central Bureau of Statistics Curaçao, 30 June 2026.
        $this->population = 159824;
        $this->area = 444;
        $this->capital = 'Willemstad';
        $this->timezones = [
            [
                'timezone_id' => 'America/Curacao',
                'standard_time' => 'UTC-4',
            ],
        ];

        $this->international_organizations = [
            'Caribbean Community (CARICOM, associate member)',
            'United Nations Educational, Scientific and Cultural Organization (UNESCO, associate member)',
            'World Meteorological Organization (WMO, joint member with Sint Maarten)',
            'Overseas Countries and Territories Association (OCTA)',
        ];

        // IMF Article IV 2025 report: USD 3.561 billion in 2024, rounded to whole billions.
        $this->gdp = 4;
        $this->religions = ['Roman Catholicism', 'Protestant Christianity', 'No religious affiliation'];
        $this->government = 'Parliamentary democracy within the constitutional monarchy of the Kingdom of the Netherlands';
        $this->national_sport = 'Baseball';
        $this->borders = [];

        $this->emoji = [
            'img' => '🇨🇼',
            'uCode' => 'U+1F1E8 U+1F1FC',
            'html' => '&#x1F1E8;&#x1F1FC;',
            'css' => '\1F1E8\1F1FC',
            'decimal' => '&#127464;&#127484;',
            'utf8' => '🇨🇼',
            'utf16' => '\uD83C\uDDE8\uD83C\uDDFC',
            'shortcode' => ':flag-cw:',
            'hex' => '&#x1F1E8;&#x1F1FC;',
        ];

        // Digital equivalents for the flag's main colors.
        $this->flag_colors = [
            [
                'name' => 'Blue',
                'web_name' => 'blue',
                'hex' => '#002B7F',
                'rgb' => '0,43,127',
                'cmyk' => '100,66,0,50',
                'hsl' => '220°,100%,25%',
                'hsv' => '220°,100%,50%',
                'pantone' => 'Pantone 280',
                'contrast' => '#FFFFFF',
            ],
            [
                'name' => 'Yellow',
                'web_name' => 'yellow',
                'hex' => '#F9E814',
                'rgb' => '249,232,20',
                'cmyk' => '0,7,92,2',
                'hsl' => '56°,95%,53%',
                'hsv' => '56°,92%,98%',
                'pantone' => 'Pantone 102',
                'contrast' => '#000000',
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
        ];

        // Reference point from the IANA time zone database.
        $this->coordinates = [
            'latitude' => '12.183333',
            'longitude' => '-69.000000',
            'dd' => '12.183333° N, 69.000000° W',
            'dms' => '12°11\'0" N, 69°0\'0" W',
            'dm' => '12°11.000\' N, 69°0.000\' W',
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
                "properties": {"cca2": "cw"},
                "geometry": {
                    "type": "MultiPolygon",
                    "coordinates": [
                        [[[-68.780751, 12.097805], [-68.804026, 12.117011], [-68.811838, 12.12934], [-68.814809, 12.149604], [-68.82079, 12.16234], [-68.835276, 12.171047], [-68.961293, 12.201361], [-69.004018, 12.221666], [-69.040761, 12.256049], [-69.049957, 12.276109], [-69.060414, 12.322577], [-69.071523, 12.341376], [-69.089589, 12.356879], [-69.107777, 12.367825], [-69.150624, 12.385728], [-69.156239, 12.390611], [-69.161204, 12.391506], [-69.166127, 12.387844], [-69.171742, 12.378892], [-69.163808, 12.361884], [-69.161977, 12.342841], [-69.164296, 12.306952], [-69.159535, 12.293362], [-69.148101, 12.28441], [-69.134389, 12.27733], [-69.12267, 12.269029], [-69.091908, 12.219875], [-69.078603, 12.20425], [-69.062896, 12.198432], [-69.043609, 12.196682], [-69.027211, 12.19009], [-69.020253, 12.169745], [-69.007436, 12.148179], [-68.977773, 12.124579], [-68.944732, 12.105618], [-68.893422, 12.090522], [-68.841176, 12.055487], [-68.814809, 12.043158], [-68.794749, 12.041327], [-68.769846, 12.042914], [-68.748647, 12.047024], [-68.739735, 12.053046], [-68.745229, 12.062242], [-68.780751, 12.097805]]]
                    ]
                }
            }]
        }
        GEOJSON;
    }
}
