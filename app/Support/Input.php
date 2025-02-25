<?php

namespace App\Support;

use Illuminate\Support\Facades\Request;

class Input
{
    public static function get($key = null, $default = null)
    {
        return Request::input($key, $default);
    }

    public static function all()
    {
        return Request::all();
    }

    public static function only($keys)
    {
        return Request::only($keys);
    }

    public static function except($keys)
    {
        return Request::except($keys);
    }

    public static function has($key)
    {
        return Request::has($key);
    }

    public static function filled($key)
    {
        return Request::filled($key);
    }

    public static function missing($key)
    {
        return Request::missing($key);
    }

    public static function boolean($key, $default = false)
    {
        return Request::boolean($key, $default);
    }

    public static function json($key = null, $default = null)
    {
        return Request::json($key, $default);
    }

    public static function query($key = null, $default = null)
    {
        return Request::query($key, $default);
    }

    public static function flash()
    {
        Request::flash();
    }

    public static function flashOnly($keys)
    {
        Request::flashOnly($keys);
    }

    public static function flashExcept($keys)
    {
        Request::flashExcept($keys);
    }

    public static function old($key = null, $default = null)
    {
        return old($key, $default);
    }
}
