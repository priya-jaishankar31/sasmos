<?php
namespace App\Exports;

use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;

class VendorAsnExport implements FromCollection
{
    protected $pono;


    public function __construct($pono, $userid)
    {
        $this->pono = $pono;

    }

    public function collection()
    {
        return DB::table('asn')
            ->where('pono', $this->pono)

            ->get();
    }
}
