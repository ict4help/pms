<?php

/**
 * Copyright (C) 2025 luc Sanchez.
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

namespace Ical\Enum;

enum CalendarTypeEnum: string
{
    case GREGORIAN = 'GREGORIAN';
    case HEBREW = 'HEBREW';
    case CHINESE = 'CHINESE';
    case ISLAMIC = 'ISLAMIC';
    case JULIAN = 'JULIAN';
    case PERSIAN = 'PERSIAN';

    public function fromName(string $name): string
    {
        foreach (self::cases() as $calendarType) {
            if ($name === $calendarType->name) {
                return $calendarType->value;
            }
        }
        throw new \InvalidArgumentException("'$name' is not a valid backing value for enum ".self::class);
    }
}
