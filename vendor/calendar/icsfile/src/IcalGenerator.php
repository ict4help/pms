<?php

/**
 * Copyright (C) 2025 Luc Sanchez.
 *
 * This library is free software; you can redistribute it and/or
 * modify it under the terms of the GNU Lesser General Public
 * License as published by the Free Software Foundation; either
 * version 2.1 of the License, or (at your option) any later version.
 *
 * This library is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the GNU
 * Lesser General Public License for more details.
 *
 * You should have received a copy of the GNU Lesser General Public
 * License along with this library; if not, write to the Free Software
 * Foundation, Inc., 51 Franklin Street, Fifth Floor, Boston,
 * MA 02110-1301  USA
 */

declare(strict_types=1);

namespace Ical;

use Ical\Enum\TransparencyEnum;

class IcalGenerator
{
    /**
     * Generate ICAL string from Ical object
     */
    public static function generate(Ical $ical, ?string $uid = null): string
    {
        $iCal = [];
        $iCal[] = 'BEGIN:VCALENDAR';
        $iCal[] = 'VERSION:2.0';
        $iCal[] = 'PRODID:' . self::escapeString($ical->getName());
        if ($ical->getTransparency() instanceof TransparencyEnum) {
            $iCal[] = 'TRANSP:' . $ical->getTransparency()->value;
        }
        $iCal[] = 'CALSCALE:' . $ical->getCalendarType()->value;

        if ($ical->getIncludeVtimeZone()
            && '' !== $ical->getVtimezoneTzid()
            && '' !== $ical->getVtimezoneStandardDtstart()
            && '' !== $ical->getVtimezoneDaylightDtstart()
        ) {
            $iCal = array_merge($iCal, self::buildVtimezone($ical));
        }

        // --- VEVENT ---
        $iCal[] = 'BEGIN:VEVENT';
        $iCal[] = self::formatDateLine('DTSTART', $ical->getDateStart(), $ical->getTimezoneICal());
        $iCal[] = self::formatDateLine('DTEND', $ical->getDateEnd(), $ical->getTimezoneICal());
        $iCal[] = self::formatDateLine('DTSTAMP', $ical->getDateStamp(), $ical->getTimezoneICal(), true);
        $iCal[] = 'SUMMARY:' . self::escapeString($ical->getSummary());

        $uid ??= uniqid('', true);
        $iCal[] = 'UID:' . $uid;
        if ($ical->getOrganizer()) {
            $iCal[] = 'ORGANIZER:MAILTO:' . $ical->getOrganizer();
        }
        if ('' !== $ical->getAddress()) {
            $iCal[] = 'LOCATION:' . self::escapeString($ical->getAddress());
        }
        if ('' !== $ical->getDescription()) {
            $iCal[] = 'DESCRIPTION:' . self::escapeString($ical->getDescription());
        }
        $iCal[] = 'SEQUENCE:' . $ical->getSequence();
        if ('' !== $ical->getStatus()) {
            $iCal[] = 'STATUS:' . $ical->getStatus();
        }
        if ($ical->getAlarm() || null !== $ical->getAlarmMinutesBefore()) {
            $iCal = array_merge($iCal, self::buildValarm($ical));
        }
        $iCal[] = 'END:VEVENT';
        $iCal[] = 'END:VCALENDAR';

        return implode("\n", $iCal) . "\n";
    }

    private static function formatDateLine(
        string $field,
        \DateTimeInterface|string $date,
        string $timezoneICal,
        bool $forceUTC = false
    ): string {
        if (\is_string($date) && 1 === preg_match('/^\d{8}T\d{6}Z$/', $date)) {
            return \sprintf('%s:%s', $field, $date);
        }
        if (\is_string($date)) {
            try {
                $date = new \DateTimeImmutable($date, new \DateTimeZone($timezoneICal));
            } catch (\Throwable) {
                return \sprintf('%s:%s', $field, $date);
            }
        }
        $isUTC = $forceUTC || 'UTC' === $date->getTimezone()->getName();
        $formatted = $date->format($isUTC ? 'Ymd\THis\Z' : 'Ymd\THis');
        if ($isUTC) {
            return \sprintf('%s:%s', $field, $formatted);
        }
        return \sprintf('%s;TZID=%s:%s', $field, $timezoneICal, $formatted);
    }

    /**
    * Build the VTIMEZONE section of the ICS file.
    * @return string[]
    */
    private static function buildVtimezone(Ical $ical): array
    {
        return [
            'BEGIN:VTIMEZONE',
            'TZID:' . self::escapeString($ical->getVtimezoneTzid()),
            'BEGIN:STANDARD',
            'DTSTART:' . $ical->getVtimezoneStandardDtstart(),
            'RRULE:' . $ical->getVtimezoneStandardRrule(),
            'TZOFFSETFROM:' . $ical->getVtimezoneStandardTzoffsetfrom(),
            'TZOFFSETTO:' . $ical->getVtimezoneStandardTzoffsetto(),
            'TZNAME:' . $ical->getVtimezoneStandardTzname(),
            'END:STANDARD',
            'BEGIN:DAYLIGHT',
            'DTSTART:' . $ical->getVtimezoneDaylightDtstart(),
            'RRULE:' . $ical->getVtimezoneDaylightRrule(),
            'TZOFFSETFROM:' . $ical->getVtimezoneDaylightTzoffsetfrom(),
            'TZOFFSETTO:' . $ical->getVtimezoneDaylightTzoffsetto(),
            'TZNAME:' . $ical->getVtimezoneDaylightTzname(),
            'END:DAYLIGHT',
            'END:VTIMEZONE',
        ];
    }

    /**
     * Build the VALARM section of the ICS file.
     * @return string[]
     */
    private static function buildValarm(Ical $ical): array
    {
        $lines = [
            'BEGIN:VALARM',
            'ACTION:DISPLAY',
            'DESCRIPTION:Reminder',
        ];

        $minutes = $ical->getAlarmMinutesBefore() ?? 15;
        $lines[] = 'TRIGGER:-PT' . $minutes . 'M';

        if ($ical->getAlarmRepeatCount() > 0) {
            $lines[] = 'REPEAT:' . $ical->getAlarmRepeatCount();
            $interval = $ical->getAlarmRepeatIntervalMinutes() ?? 5;
            $lines[] = 'DURATION:PT' . $interval . 'M';
        }

        $lines[] = 'END:VALARM';

        return $lines;
    }

    private static function escapeString(string $string): string
    {
        return addcslashes($string, ',;\\');
    }
}
