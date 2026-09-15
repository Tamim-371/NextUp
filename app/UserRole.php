<?php

namespace App;

enum UserRole: string
{
    case Customer = 'customer';
    case Barber = 'barber';
    case Administrator = 'administrator';
}
