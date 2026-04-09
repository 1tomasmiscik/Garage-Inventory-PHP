<?php

namespace Database\Seeders;

use App\Models\Car;
use App\Models\Part;
use Illuminate\Database\Seeder;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $brands = ['BMW','AUDI','FORD','DACIA','SKODA','TOYOTA'];
        $partNames = ['Engine', 'Gearbox', 'Radiator', 'Alternator', 'Brake Disc', 'Fuel Pump', 'Turbocharger'];

        // Keep generated values unique for this seed run
        $usedRegNums = [];
        $usedSerials = [];

        $genRegNum = function () use (&$usedRegNums): string {
            $attempts = 0;
            do {
                $left = chr(random_int(65, 90)) . chr(random_int(65, 90)); // A-Z
                $mid  = str_pad((string) random_int(0, 999), 3, '0', STR_PAD_LEFT);
                $right = chr(random_int(65, 90)) . chr(random_int(65, 90)); // A-Z
                $reg = "{$left}-{$mid}-{$right}";
                $attempts++;
            } while (isset($usedRegNums[$reg]) && $attempts < 1000);

            $usedRegNums[$reg] = true;
            return $reg;
        };

        $genSerial = function () use (&$usedSerials): string {
            $attempts = 0;
            do {
                $digits = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
                $sn = "SN-{$digits}";
                $attempts++;
            } while (isset($usedSerials[$sn]) && $attempts < 1000);

            $usedSerials[$sn] = true;
            return $sn;
        };

        // Create 10 cars with 2-6 parts each
        for ($i = 0; $i < 10; $i++) {
            $isRegistered = (bool) random_int(0, 1);

            $car = Car::create([
                'name' => $brands[array_rand($brands)],
                'is_registered' => $isRegistered,
                'registration_number' => $isRegistered ? $genRegNum() : null,
            ]);

            $partsCount = random_int(2, 6);
            for ($j = 0; $j < $partsCount; $j++) {
                Part::create([
                    'name' => $partNames[array_rand($partNames)], // starts with uppercase, no "Part" word
                    'serialnumber' => $genSerial(),               // SN-XXXXXX with 6 digits
                    'car_id' => $car->id,
                ]);
            }
        }
    }
}