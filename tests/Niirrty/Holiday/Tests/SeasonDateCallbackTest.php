<?php
/**
 * @author         Ni Irrty <niirrty+code@gmail.com>
 * @copyright      © 2017-2026, Ni Irrty
 * @license        MIT
 * @since          2018-05-11
 * @version        2.1.0
 */


namespace Niirrty\Holiday\Tests;


use Niirrty\ArgumentException;
use Niirrty\Holiday\Callbacks\Enums\Hemisphere;
use Niirrty\Holiday\Callbacks\Enums\SeasonType;
use Niirrty\Holiday\Callbacks\SeasonDateCallback;
use PHPUnit\Framework\TestCase;


class SeasonDateCallbackTest extends TestCase
{


   public function test_calculate()
   {

      $cbNorth = new SeasonDateCallback(
         SeasonType::Winter,
         Hemisphere::North
      );
      $cbSouth = new SeasonDateCallback(
         SeasonType::Winter,
         Hemisphere::South
      );

      $this->assertSame( '1969-12-22', $cbNorth->calculate( 1969 )->format( 'Y-m-d' ) );
      $this->assertSame( '1969-06-21', $cbSouth->calculate( 1969 )->format( 'Y-m-d' ) );
      $this->assertSame( '1569-06-21', $cbSouth->calculate( 1569 )->format( 'Y-m-d' ) );

   }


}
