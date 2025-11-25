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

namespace Ical\Enum;

use Ical\Exceptions\IcalendarException;

enum StatusEnum: string
{
    case TENTATIVE = 'TENTATIVE';
    case CONFIRMED = 'CONFIRMED';
    case CANCELLED = 'CANCELLED';

    /**
     * @throws IcalendarException
     */
    public static function fromName(string $name): string
    {
        foreach (self::cases() as $status) {
            if ($name === $status->name) {
                return $status->value;
            }
        }
        throw new IcalendarException("'$name' is not a valid backing value for enum ".self::class);
    }
}
