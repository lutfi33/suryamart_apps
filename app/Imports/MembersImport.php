<?php

namespace App\Imports;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow; // Agar bisa baca baris pertama sebagai judul
class MembersImport implements ToModel, WithHeadingRow
{


    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        // $row['nama_kolom_di_excel'];
        return new User([
            'name'     => $row['nama'],
            'password' => Hash::make($row['whatsapp']), // Password default
            'contact'    => $row['whatsapp'],
            'categories'   => $row['kategori'] ?? 'lainnya',
        ]);
    }
}
