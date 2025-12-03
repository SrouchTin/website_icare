<?php

namespace App\Exports;

use App\Models\facebook_signup;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
class facebook_signup_export implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return facebook_signup::select(['id', 'name', 'age', 'company', 'phone', 'address', 'date'])->get();
    }

    public function headings() :array
    {
        {
            return [
                'id',
                'name',
                'age',
                'company',
                'id',
                'address',
                'date',
            ];
        }
    }
}
