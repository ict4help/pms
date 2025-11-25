<?php

declare(strict_types=1);

/**
 * Copyright (C) 2014 luc Sanchez.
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
 * MA 02110-1301 USA
 */

namespace Ical;

use Ical\Enum\CalendarTypeEnum;
use Ical\Enum\StatusEnum;
use Ical\Enum\TransparencyEnum;
use Ical\Exceptions\IcalendarException;

class Ical
{
    private string $name = '';

    private string $timezoneICal = 'Europe/Paris';

    private string $dateStart = '';

    private string $summary = '';

    private string $dateStamp = '';

    private string $dateEnd = '';

    private string $filename = '';

    private string $address = '';

    private string $description = '';

    private bool $alarm = false;

    private bool $repeat = false;

    private bool|string $organizer = false;

    private int $sequence = 1;

    private string $status = '';
    private CalendarTypeEnum $calendarType = CalendarTypeEnum::GREGORIAN;

    private TransparencyEnum $transparency = TransparencyEnum::OPAQUE;

    private ?int $alarmMinutesBefore = null;

    private ?int $alarmRepeatCount = null;

    private ?int $alarmRepeatIntervalMinutes = null;

    private bool $includeVtimezone = true;

    private string $vtimezoneTzid = '';

    private string $vtimezoneStandardTzname = '';

    private string $vtimezoneStandardTzoffsetfrom = '';

    private string $vtimezoneStandardTzoffsetto = '';

    private string $vtimezoneStandardRrule = '';

    private string $vtimezoneStandardDtstart = '';

    private string $vtimezoneDaylightTzname = '';

    private string $vtimezoneDaylightTzoffsetfrom = '';

    private string $vtimezoneDaylightTzoffsetto = '';

    private string $vtimezoneDaylightRrule = '';

    private string $vtimezoneDaylightDtstart = '';

    public function getName(): string
    {
        return $this->name;
    }

    public function getTimezoneICal(): string
    {
        return $this->timezoneICal;
    }

    public function getDateStart(): string
    {
        return $this->dateStart;
    }

    public function getDateStamp(): string
    {
        return $this->dateStamp;
    }

    public function getSummary(): string
    {
        return $this->summary;
    }

    public function getDateEnd(): string
    {
        return $this->dateEnd;
    }

    public function getFilename(): string
    {
        return $this->filename;
    }

    public function getAddress(): string
    {
        return $this->address;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getAlarm(): bool
    {
        return $this->alarm;
    }

    public function getRepeat(): bool
    {
        return $this->repeat;
    }

    public function getOrganizer(): bool|string
    {
        return $this->organizer;
    }

    public function getSequence(): int
    {
        return $this->sequence;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getCalendarType(): CalendarTypeEnum
    {
        return $this->calendarType;
    }

    public function getTransparency(): ?TransparencyEnum
    {
        return $this->transparency;
    }

    public function getAlarmMinutesBefore(): ?int
    {
        return $this->alarmMinutesBefore;
    }

    public function getAlarmRepeatCount(): ?int
    {
        return $this->alarmRepeatCount;
    }

    public function getAlarmRepeatIntervalMinutes(): ?int
    {
        return $this->alarmRepeatIntervalMinutes;
    }

    public function setName(string $name): self
    {
        $this->name = $name;

        return $this;
    }

    public function setTimezoneICal(string $timezoneICal): self
    {
        $this->timezoneICal = $timezoneICal;

        return $this;
    }

    public function setDateStart(\DateTimeInterface $dateStart, bool $isDateUTC = true, bool $normalizeToUTC = true): self
    {
        $this->dateStart = $this->dateToCal($dateStart, $isDateUTC, $normalizeToUTC);

        return $this;
    }

    public function setDateStamp(\DateTimeInterface $dateStamp, bool $isDateUTC = true, bool $normalizeToUTC = true): self
    {
        $this->dateStamp = $this->dateToCal($dateStamp, $isDateUTC, $normalizeToUTC);

        return $this;
    }

    public function setSummary(string $summary): self
    {
        $this->summary = $summary;

        return $this;
    }

    public function setDateEnd(\DateTimeInterface $dateEnd, bool $isDateUTC = true, bool $normalizeToUTC = true): self
    {
        $this->dateEnd = $this->dateToCal($dateEnd, $isDateUTC, $normalizeToUTC);

        return $this;
    }

    public function setFilename(string $filename): self
    {
        $this->filename = $filename;

        return $this;
    }

    public function setAddress(string $address): self
    {
        $this->address = $address;

        return $this;
    }

    public function setDescription(string $description): self
    {
        $this->description = $description;

        return $this;
    }

    public function setAlarm(bool $alarm): self
    {
        $this->alarm = $alarm;

        return $this;
    }

    public function setRepeat(bool $repeat): self
    {
        $this->repeat = $repeat;

        return $this;
    }

    public function setTransparency(?TransparencyEnum $transparency): self
    {
        if (!$transparency instanceof TransparencyEnum) {
            $this->transparency = TransparencyEnum::OPAQUE;
            return $this;
        }
        $this->transparency = $transparency;

        return $this;
    }

    /**
     * Configure alarm: minutes before the event.
     * Also sets alarm to true for convenience.
     */
    public function setAlarmMinutesBefore(int $minutes): self
    {
        if ($minutes < 0) {
            $minutes = 0;
        }
        $this->alarm = true;
        $this->alarmMinutesBefore = $minutes;

        return $this;
    }

    /**
     * Configure alarm repetition count and optional interval (minutes).
     * Note: ICS REPEAT should be accompanied by DURATION; interval controls DURATION.
     */
    public function setAlarmRepeat(int $repeatCount, ?int $intervalMinutes = null): self
    {
        if ($repeatCount < 0) {
            $repeatCount = 0;
        }
        $this->alarmRepeatCount = $repeatCount;
        $this->alarmRepeatIntervalMinutes = null === $intervalMinutes ? null : max(0, $intervalMinutes);

        return $this;
    }

    /**
     * @throws IcalendarException
     */
    public function setOrganizer(string $organizer): self
    {
        if (false === filter_var($organizer, FILTER_VALIDATE_EMAIL)) {
            throw new IcalendarException(__METHOD__.' --> Email is empty or invalid !', 500);
        }

        $this->organizer = $organizer;

        return $this;
    }

    /**
     * Number of updates, the first update is at 1.
     */
    public function setSequence(int $review): self
    {
        $this->sequence = $review;

        return $this;
    }

    /**
     * @throws IcalendarException
     */
    public function setStatus(string $status): self
    {
        $this->status = StatusEnum::fromName($status);

        return $this;
    }

    public function setCalendarType(?CalendarTypeEnum $calendarTypeEnum): self
    {
        if (!$calendarTypeEnum instanceof CalendarTypeEnum) {
            $calendarTypeEnum = CalendarTypeEnum::GREGORIAN;
        }

        $this->calendarType = $calendarTypeEnum;

        return $this;
    }

    public function getICAL(?string $uid = null): string
    {
        return IcalGenerator::generate($this, $uid);
    }

    public function addHeader(): void
    {
        header('Content-type: text/calendar; charset=utf-8');
        header('Content-Disposition: attachment; filename='.$this->getFilename().'.ics');
    }

    public function setIncludeVtimezone(bool $include): self
    {
        $this->includeVtimezone = $include;
        return $this;
    }

    public function getIncludeVtimeZone(): bool
    {
        return $this->includeVtimezone;
    }

    public function setVtimezoneTzid(string $value): self
    {
        $this->vtimezoneTzid = $value;

        return $this;
    }

    public function getVtimezoneTzid(): string
    {
        return $this->vtimezoneTzid;
    }

    public function setVtimezoneStandardTzname(string $value): self
    {
        $this->vtimezoneStandardTzname = $value;

        return $this;
    }

    public function getVtimezoneStandardTzname(): string
    {
        return $this->vtimezoneStandardTzname;
    }

    public function setVtimezoneStandardTzoffsetfrom(string $value): self
    {
        $this->vtimezoneStandardTzoffsetfrom = $value;

        return $this;
    }

    public function getVtimezoneStandardTzoffsetfrom(): string
    {
        return $this->vtimezoneStandardTzoffsetfrom;
    }

    public function setVtimezoneStandardTzoffsetto(string $value): self
    {
        $this->vtimezoneStandardTzoffsetto = $value;

        return $this;
    }

    public function getVtimezoneStandardTzoffsetto(): string
    {
        return $this->vtimezoneStandardTzoffsetto;
    }

    public function setVtimezoneStandardRrule(string $value): self
    {
        $this->vtimezoneStandardRrule = $value;

        return $this;
    }

    public function getVtimezoneStandardRrule(): string
    {
        return $this->vtimezoneStandardRrule;
    }

    public function setVtimezoneStandardDtstart(string $value): self
    {
        $this->vtimezoneStandardDtstart = $value;

        return $this;
    }

    public function getVtimezoneStandardDtstart(): string
    {
        return $this->vtimezoneStandardDtstart;
    }

    public function setVtimezoneDaylightTzname(string $value): self
    {
        $this->vtimezoneDaylightTzname = $value;

        return $this;
    }

    public function getVtimezoneDaylightTzname(): string
    {
        return $this->vtimezoneDaylightTzname;
    }

    public function setVtimezoneDaylightTzoffsetfrom(string $value): self
    {
        $this->vtimezoneDaylightTzoffsetfrom = $value;

        return $this;
    }

    public function getVtimezoneDaylightTzoffsetfrom(): string
    {
        return $this->vtimezoneDaylightTzoffsetfrom;
    }

    public function setVtimezoneDaylightTzoffsetto(string $value): self
    {
        $this->vtimezoneDaylightTzoffsetto = $value;

        return $this;
    }

    public function getVtimezoneDaylightTzoffsetto(): string
    {
        return $this->vtimezoneDaylightTzoffsetto;
    }

    public function setVtimezoneDaylightRrule(string $value): self
    {
        $this->vtimezoneDaylightRrule = $value;

        return $this;
    }

    public function getVtimezoneDaylightRrule(): string
    {
        return $this->vtimezoneDaylightRrule;
    }

    public function setVtimezoneDaylightDtstart(string $value): self
    {
        $this->vtimezoneDaylightDtstart = $value;

        return $this;
    }

    public function getVtimezoneDaylightDtstart(): string
    {
        return $this->vtimezoneDaylightDtstart;
    }

    private function dateToCal(
        \DateTimeInterface $timestamp,
        bool $isDateUTC = false,
        bool $normalizeToUTC = false
    ): string {
        if (!$timestamp instanceof \DateTimeImmutable) {
            $timestamp = \DateTimeImmutable::createFromInterface($timestamp);
        }

        $icalTz = new \DateTimeZone($this->timezoneICal);

        $tzName = $timestamp->getTimezone()->getName();

        if (!\in_array($tzName, ['UTC', 'Z', '+00:00', $icalTz->getName()], true)) {
            $timestamp = new \DateTimeImmutable($timestamp->format('Y-m-d H:i:s'), $icalTz);
        }

        if ($normalizeToUTC) {
            return $timestamp
                ->setTimezone(new \DateTimeZone('UTC'))
                ->format('Ymd\THis\Z');
        }

        if ($isDateUTC) {
            return $timestamp
                ->setTimezone(new \DateTimeZone('UTC'))
                ->format('Ymd\THis\Z');
        }

        return $timestamp->setTimezone($icalTz)->format('Ymd\THis');
    }


}
