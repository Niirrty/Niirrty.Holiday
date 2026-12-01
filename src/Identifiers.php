<?php
/**
 * @author         Ni Irrty <niirrty+code@gmail.com>
 * @copyright      © 2017-2026, Ni Irrty
 * @package        Niirrty\Web
 * @since          2017-12-03
 * @version        2.1.0
 */


namespace Niirrty\Holiday;


/**
 * Define most used known (often christian) holiday names
 *
 * @package Niirrty\Holiday
 */
enum Identifiers : string
{


    /**
     * The new years day (yyyy-01-01)
     */
    case NewYear = 'New Year';
    /**
     * Epiphany (Holy 3 kings) (yyyy-01-06)
     */
    case Epiphany = 'Epiphany (Holy 3 kings)';
    /**
     * Good Friday (Easter sunday - 2 days)
     */
    case GoodFriday = 'Good Friday';
    /**
     * Easter sunday
     */
    case EasterSunday = 'Easter Sunday';
    /**
     * Easter Monday (Easter sunday + 1 day)
     */
    case EasterMonday = 'Easter Monday';
    /**
     * Labor Day / Day of work
     */
    case LaborDay = 'Labor Day';
    /**
     * Ascension of Christ (Easter sunday + 39 days)
     */
    case Ascension = 'Ascension of Christ';
    /**
     * Whit Sunday (Easter sunday + 49 days)
     */
    case WhitSunday = 'Whit Sunday';
    /**
     * Whit Monday (Easter sunday + 50 days)
     */
    case WithMonday = 'Whit Monday';
    /**
     * Corpus Christi (Easter sunday + 60 days)
     */
    case CorpusChristi = 'Corpus Christi';
    /**
     * Assumption Day (yyyy-08-15)
     */
    case Assumption = 'Assumption Day';
    /**
     * Reformation Day
     */
    case ReformationDay = 'Reformation Day';
    /**
     * All Saints' Day (yyyy-11-01)
     */
    case AllSaints = 'All Saints\' Day';
    /**
     * Repentance Day - The wednesday before 11-23 (min: 11-16, max: 11-22)
     */
    case RepentanceDay = 'Repentance Day';
    /**
     * 12-24 : Holy Evening
     */
    case HolyEvening = 'Holy Evening';
    /**
     * 12-25 : Christmas Day
     */
    case ChristmasDay = 'Christmas Day';
    /**
     * 12-26 : Boxing Day
     */
    case BoxingDay = 'Boxing Day';
    /**
     * National Day
     */
    case NationalDay = 'National Day';
    /**
     * Liberation Day
     */
    case LiberationDay = 'Liberation Day';
    /**
     * Day of the victory
     */
    case DayOfVictory = 'Day of the victory';
    /**
     * The Saint Patrick's Day
     */
    case SaintPatricksDay = 'Saint Patrick\'s Day';

    case ValentinesDay = 'Valentine\'s Day';

    case Carnival = 'Carnival';

    case EarlySpringMeteo = 'Early spring - meteorological';

    case EarlySpring = 'Early spring';

    case EquinoxMarch = 'Equinox March';

    case EquinoxSeptember = 'Equinox September';

}

