<?php

return [
    'required' => 'Izpolni polje :attribute.',
    'string' => 'Vnesi besedilo.',
    'integer' => 'Vnesi celo število.',
    'numeric' => 'Vnesi število.',
    'decimal' => 'Uporabi največ dve decimalni mesti.',
    'between' => ['numeric' => 'Vrednost mora biti med :min in :max.'],
    'max' => ['string' => 'Vnesi največ :max znakov.'],
    'unique' => 'Vrednost v polju :attribute že obstaja.',
    'exists' => 'Izbrano vozilo ne obstaja.',
    'in' => 'Izberi eno od ponujenih možnosti.',
    'date_format' => 'Vnesi veljaven datum.',
    'after_or_equal' => 'Najzgodnejši dovoljeni datum je 1. 1. 1900.',
    'before_or_equal' => 'Datum servisa ne sme biti v prihodnosti.',
    'attributes' => [
        'call_sign' => 'Oznaka vozila', 'name' => 'Znamka in model',
        'registration' => 'Registrska oznaka', 'year' => 'Letnik', 'status' => 'Stanje',
        'vehicle_id' => 'Vozilo', 'title' => 'Opis posega', 'serviced_at' => 'Datum servisa',
        'cost' => 'Strošek', 'workshop' => 'Izvajalec', 'notes' => 'Opombe',
    ],
];
