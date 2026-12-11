<?php

namespace App\Enums;

enum RoleEnum:string
{
    case SUPER_ADMIN = 'Super Admin';

    case HELPDESK = 'Helpdesk';

    case PETUGAS = 'Petugas';

    case PEMOHON = 'Pemohon';
}
