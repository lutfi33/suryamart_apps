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
            'id_voucher'  => $row['id_voucher'] ?? null,
            'name'     => $row['nama'],
            'email'    => $row['email'],
            'contact'    => $row['whatsapp'],
            'categories'   => $row['kategori'] ?? 'lainnya',
            'role'   => 'users',
            'password' => Hash::make($row['whatsapp']), // Password default
        ]);
    }
}
