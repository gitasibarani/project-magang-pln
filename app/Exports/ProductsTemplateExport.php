<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ProductsTemplateExport implements FromArray, WithHeadings
{
    public function array(): array
    {
        // example row (empty) to help users see format; can be removed
        return [
            [
                'name' => '',
                'category_id' => '',
                'expiration_date' => '',
                'status' => '',
                'price' => '',
            ],
        ];
    }

    public function headings(): array
    {
        return [
            'name',
            'category_id',
            'expiration_date',
            'status',
            'price',
        ];
    }
}
