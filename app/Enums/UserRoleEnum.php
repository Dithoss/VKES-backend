<?php

namespace App\Enums;

enum UserRoleEnum: string
{
    case ADMIN = "Admin";
    case MEMBER = "Member";
    case KARYAWAN = "Karyawan";
    case MAHASISWA = "Mahasiswa";

    public static function getAuthorizedRoles(): string
    {
        return implode(
            '|',
            [
                self::ADMIN->value,
                self::KARYAWAN->value,
                self::MAHASISWA->value,
            ]
        );
    }
}
