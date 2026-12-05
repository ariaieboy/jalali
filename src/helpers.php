<?php

declare(strict_types=1);
use Ariaieboy\Jalali\Jalali;

if (! function_exists('jalali')) {

    function jalali(string $str): Jalali
    {
        return Jalali::forge($str);
    }
}
