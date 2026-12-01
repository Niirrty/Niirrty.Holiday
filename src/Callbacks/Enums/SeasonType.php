<?php
/**
 * @author         Ni Irrty <niirrty+code@gmail.com>
 * @copyright      © 2017-2026, Ni Irrty
 * @license        MIT
 * @since          2026-12-01
 * @version        2.1.0
 */


declare( strict_types=1 );


namespace Niirrty\Holiday\Callbacks\Enums;

enum SeasonType : string
{
    case Spring = 'spring';
    case Summer = 'summer';
    case Autumn = 'autumn';
    case Winter = 'winter';
}