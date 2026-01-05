<?php

class RoomsModel
{
    private $peminjamanTerbaru = [
        [
            'room' => "C3.1",
            'place' => "Kampus Plaosan",
            'name' => "hasan JMK",
            'time' => "07.30-12.30 WIB",
            'activity' => "Seminar",
            'status' => 'Tersedia',
        ],
        [
            'room' => "C3.2",
            'place' => "Kampus Plaosan",
            'name' => "hasan JMK",
            'time' => "07.30-12.30 WIB",
            'activity' => "Seminar",
            'status' => 'Tersedia',
        ],
        [
            'room' => "C3.3",
            'place' => "Kampus Plaosan",
            'name' => "hasan JMK",
            'time' => "07.30-12.30 WIB",
            'activity' => "Seminar",
            'status' => 'Tersedia',
        ],

    ];

    public function peminjamanTerbaru()
    {
        return $this->peminjamanTerbaru;
    }
}
