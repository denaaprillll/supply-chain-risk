<?php

namespace App\Services;

use App\Models\Country;
use App\Models\Port;
use League\Csv\Reader;

class PortImportService
{
    public function import(): int
    {
        $csv = Reader::from(
            storage_path('app/ports/updatedpub150.csv'),
            'r'
        );

        $csv->setHeaderOffset(0);

        $count = 0;

        foreach ($csv->getRecords() as $row) {

            $country = Country::where(
                'name',
                trim($row['Country Code'])
            )->first();

            if (!$country) {
                continue;
            }

            Port::updateOrCreate(

                [
                    'country_id' => $country->id,
                    'name' => trim($row['Main Port Name']),
                ],

                [
                    'city' => trim($row['Region Name']),
                    'latitude' => (float) $row['Latitude'],
                    'longitude' => (float) $row['Longitude'],
                    'type' => trim($row['Harbor Type']),
                ]

            );

            $count++;
        }

        return $count;
    }
}