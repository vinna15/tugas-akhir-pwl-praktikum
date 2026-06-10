<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class StudentsExport implements FromArray, WithHeadings, ShouldAutoSize
{
    public function array(): array
    {
        $data = [];
        $no = 1;

        $students = User::role('mahasiswa')->get();

        foreach ($students as $student) {
            $data[] = [
                $no++,
                $student->npm,
                $student->username,
                $student->first_name,
                $student->last_name,
                $student->email,
            ];
        }

        return $data;
    }

    public function headings(): array
    {
        return [
            'No',
            'NPM',
            'Username',
            'Nama Depan',
            'Nama Belakang',
            'Email',
        ];
    }
}