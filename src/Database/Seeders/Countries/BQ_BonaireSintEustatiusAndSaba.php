<?php

namespace Lwwcas\LaravelCountries\Database\Seeders\Countries;

use Lwwcas\LaravelCountries\Abstract\CountrySeeder;
use Lwwcas\LaravelCountries\Database\Seeders\Builder;

class BQ_BonaireSintEustatiusAndSaba extends CountrySeeder
{
    public ?string $region = 'americas';

    public function run()
    {
        $this->name = 'Bonaire, Sint Eustatius and Saba';
        $this->official_name = 'Bonaire, Sint Eustatius and Saba';
        $this->iso_alpha_2 = 'BQ';
        $this->iso_alpha_3 = 'BES';
        $this->iso_numeric = '535';
        $this->international_phone = '599';
        $this->languages = ['nl', 'pap', 'en'];

        // IANA lists .bq as eligible, but it is undelegated.
        $this->tld = ['.bq'];

        // Cable.co.uk and M-Lab Worldwide Broadband Speed League, 2024.
        $this->internet_speed = [
            'average_speed_fixed' => '25.86 Mbps',
        ];

        // DataReportal Digital 2027 estimate.
        $this->internet_penetration = '59.6%';
        $this->cybersecurity_agency = 'National Cyber Security Centre (NCSC Netherlands)';
        $this->wmo = null;
        $this->geoname_id = '7626844';

        // https://www.uscurrency.gov/denominations
        $this->currency = [
            'name' => 'US dollar',
            'code' => 'USD',
            'symbol' => '$',
            'main_unit' => 'dollar',
            'sub_unit' => 'cent',
            'sub_unit_to_unit' => 100,
            'banknotes' => ['1', '2', '5', '10', '20', '50', '100'],
            'coins_main' => ['1'],
            'coins_sub' => ['1', '5', '10', '25', '50'],
        ];

        // Statistics Netherlands, 1 January 2026.
        $this->population = 33229;
        $this->area = 322;
        $this->capital = 'Kralendijk / Oranjestad /  The Bottom';
        $this->timezones = [
            [
                'timezone_id' => 'America/Kralendijk',
                'standard_time' => 'UTC-4',
            ],
        ];

        $this->international_organizations = [
            'Overseas Countries and Territories Association (OCTA, municipalities are individual members)',
        ];

        // Statistics Netherlands: USD 941 million in 2024, rounded to whole billions.
        $this->gdp = 1;
        $this->religions = ['Roman Catholicism', 'Protestant Christianity', 'No religious affiliation'];
        $this->government = 'Three special municipalities of the Netherlands';
        $this->national_sport = null;
        $this->borders = [];

        $this->emoji = [
            'img' => '🇧🇶',
            'uCode' => 'U+1F1E7 U+1F1F6',
            'html' => '&#x1F1E7;&#x1F1F6;',
            'css' => '\1F1E7\1F1F6',
            'decimal' => '&#127463;&#127478;',
            'utf8' => '🇧🇶',
            'utf16' => '\uD83C\uDDE7\uD83C\uDDF6',
            'shortcode' => ':flag-bq:',
            'hex' => '&#x1F1E7;&#x1F1F6;',
        ];

        // The combined BQ entry uses the Dutch tricolor. Each municipality has its own flag.
        // Digital colors follow the Wikimedia Commons Dutch flag SVG; Pantone codes follow Dutch Defence protocol.
        $this->flag_colors = [
            [
                'name' => 'Red',
                'web_name' => 'red',
                'hex' => '#AE1C28',
                'rgb' => '174,28,40',
                'cmyk' => '0,84,77,32',
                'hsl' => '355°,72%,40%',
                'hsv' => '355°,84%,68%',
                'pantone' => '186 C',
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
                'pantone' => '11-4001 TCX',
                'contrast' => '#000000',
            ],
            [
                'name' => 'Blue',
                'web_name' => 'blue',
                'hex' => '#21468B',
                'rgb' => '33,70,139',
                'cmyk' => '76,50,0,45',
                'hsl' => '219°,62%,34%',
                'hsv' => '219°,76%,55%',
                'pantone' => '2738 C',
                'contrast' => '#FFFFFF',
            ],
        ];

        // Reference point from the IANA time zone database.
        $this->coordinates = [
            'latitude' => '12.150833',
            'longitude' => '-68.276667',
            'dd' => '12.150833° N, 68.276667° W',
            'dms' => '12°9\'3" N, 68°16\'36" W',
            'dm' => '12°9.050\' N, 68°16.600\' W',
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
                "properties": {"cca2": "bq"},
                "geometry": {
                    "type": "MultiPolygon",
                    "coordinates": [
                        [[[-68.211537, 12.228095], [-68.22053, 12.231147], [-68.252512, 12.235541], [-68.314849, 12.264838], [-68.331899, 12.269029], [-68.340443, 12.27497], [-68.36148, 12.302191], [-68.376617, 12.310045], [-68.390452, 12.310207], [-68.400054, 12.304389], [-68.406484, 12.294623], [-68.410756, 12.282701], [-68.40331, 12.276516], [-68.417388, 12.257025], [-68.410715, 12.240302], [-68.391835, 12.227769], [-68.369781, 12.221259], [-68.321278, 12.213853], [-68.302561, 12.202948], [-68.287262, 12.180325], [-68.282216, 12.159898], [-68.282826, 12.139594], [-68.287262, 12.108303], [-68.28539, 12.090074], [-68.280629, 12.072211], [-68.259674, 12.028062], [-68.254221, 12.023627], [-68.242543, 12.02204], [-68.237294, 12.026801], [-68.231842, 12.037991], [-68.227528, 12.050727], [-68.225819, 12.060248], [-68.228342, 12.069973], [-68.238352, 12.095771], [-68.23884, 12.10456], [-68.232167, 12.110745], [-68.213938, 12.111802], [-68.205312, 12.118232], [-68.203603, 12.137763], [-68.210846, 12.19009], [-68.201568, 12.200832], [-68.190012, 12.20482], [-68.194203, 12.213935], [-68.204661, 12.223212], [-68.211537, 12.228095]]],
                        [[[-62.997141, 17.525621], [-62.9947, 17.492133], [-62.981086, 17.467724], [-62.958723, 17.464571], [-62.948904, 17.472375], [-62.945065, 17.485384], [-62.965257, 17.498916], [-62.977254, 17.504137], [-62.983797, 17.517683], [-62.997141, 17.525621]]],
                        [[[-63.238433, 17.646918], [-63.248931, 17.640367], [-63.251332, 17.623765], [-63.238393, 17.614691], [-63.229482, 17.618232], [-63.223704, 17.629218], [-63.230295, 17.64232], [-63.238433, 17.646918]]]
                    ]
                }
            }]
        }
        GEOJSON;
    }
}
