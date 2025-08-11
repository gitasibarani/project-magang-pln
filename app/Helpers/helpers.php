<?php

use Illuminate\Support\Facades\Request;

if (! function_exists('setActive')) {

    /**
     * setActive
     *
     * @param  mixed $path
     * @return void
     */
    function setActive($path)
    {
        return Request::is($path . '*') ? ' active' :  '';
    }
}

function getPageTitle()
{
    $segment = request()->segment(2) ?? request()->segment(1);
    return strtoupper(str_replace('-', ' ', $segment));
}

if (! function_exists('setShow')) {

    /**
     * setActive
     *
     * @param  mixed $path
     * @return void
     */
    function setShow($path)
    {
        return Request::is($path . '*') ? ' show' :  '';
    }
}

if (! function_exists('TanggalID')) {

    /**
     * TanggalID
     *
     * @param  mixed $tanggal
     * @return void
     */
    function TanggalID($tanggal)
    {
        $value = Carbon\Carbon::parse($tanggal);
        $parse = $value->locale('id');
        return $parse->translatedFormat('l, d F Y');
    }
}
