<?php
namespace App\Imports;

use Maatwebsite\Excel\Concerns\ToArray;

class YourDataImport implements ToArray
{
    public $importedData = [];

    public function array(array $array)
    {
        // Save the data to a public property for access after import
        $this->importedData = $array;
    }
}

// namespace App\Imports;

// use Maatwebsite\Excel\Concerns\ToCollection;
// use Illuminate\Support\Collection;

// class YourDataImport implements ToCollection
// {
//     public function collection(Collection $rows)
//     {
//         foreach ($rows as $row) {
//             // Example: just dump data
//             \Log::info('Row:', $row->toArray());

//             // Example operation
//             // echo $row[0] . ' - ' . $row[1];
//         }
//     }
// }
