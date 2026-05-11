<?php

namespace App\Config;

enum EnumStatus: string
{
    case Draft = 'draft';
    case Pending_payment = 'pending_payment';
    case Paid = 'paid';

    public function getOrder(): int {
        return match($this){
            self::Draft => 1,
            self::Pending_payment => 2,
            self::Paid => 3,
        };
    }
}