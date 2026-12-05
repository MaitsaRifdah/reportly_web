<?php

return [
    /*
    | Pengaturan peta interaktif (Leaflet) - dibatasi untuk Kota Makassar.
    | Pusat peta: sekitar Lapangan Karebosi / pusat kota.
    */
    'peta' => [
        'center' => [-5.1477, 119.4327],
        'zoom' => 12,
        'bounds' => [
            'south' => -5.25,
            'west' => 119.32,
            'north' => -5.03,
            'east' => 119.58,
        ],
    ],
];
