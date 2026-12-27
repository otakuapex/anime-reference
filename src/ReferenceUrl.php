<?php

declare(strict_types=1);

namespace OtakuApex\AnimeReference;

use InvalidArgumentException;

/**
 * Builds links to the anime reference pages on https://otakuapex.com/.
 */
final class ReferenceUrl
{
    private const BASE_URL = 'https://otakuapex.com/';

    private const HUBS = [
        'home' => self::BASE_URL,
        'filler' => self::BASE_URL . 'filler/',
        'watch-order' => self::BASE_URL . 'watch-order/',
        'status' => self::BASE_URL . 'status/',
        'anime-like' => self::BASE_URL . 'anime-like/',
    ];

    /**
     * Common Latin accented characters, grouped by their ASCII replacement.
     *
     * @var array<string, string>
     */
    private const ACCENT_GROUPS = [
        'a' => 'àáâãäåāÀÁÂÃÄÅĀ',
        'ae' => 'æÆ',
        'c' => 'çčćÇČĆ',
        'e' => 'èéêëēěÈÉÊËĒĚ',
        'i' => 'ìíîïīÌÍÎÏĪ',
        'l' => 'łŁ',
        'n' => 'ñńňÑŃŇ',
        'o' => 'òóôõöøōÒÓÔÕÖØŌ',
        'oe' => 'œŒ',
        's' => 'šśŠŚ',
        'ss' => 'ß',
        'u' => 'ùúûüūůÙÚÛÜŪŮ',
        'y' => 'ýÿÝŸ',
        'z' => 'žźżŽŹŻ',
    ];

    public static function home(): string
    {
        return self::BASE_URL;
    }

    /**
     * @return array<string, string> All hub URLs, keyed by hub name.
     */
    public static function hubs(): array
    {
        return self::HUBS;
    }

    /**
     * @throws InvalidArgumentException If a non-null slug contains no usable characters.
     */
    public static function fillerList(?string $slug = null): string
    {
        return self::build('filler', $slug);
    }

    /**
     * @throws InvalidArgumentException If a non-null slug contains no usable characters.
     */
    public static function watchOrder(?string $slug = null): string
    {
        return self::build('watch-order', $slug);
    }

    /**
     * @throws InvalidArgumentException If a non-null slug contains no usable characters.
     */
    public static function releaseStatus(?string $slug = null): string
    {
        return self::build('status', $slug);
    }

    /**
     * @throws InvalidArgumentException If a non-null slug contains no usable characters.
     */
    public static function animeLike(?string $slug = null): string
    {
        return self::build('anime-like', $slug);
    }

    /**
     * Converts a title into a lowercase ASCII slug separated by single hyphens.
     *
     * Common Latin accents are transliterated. Other non-ASCII characters are
     * treated as separators. Returns an empty string if nothing usable remains.
     */
    public static function slugify(string $value): string
    {
        $replacements = [];
        foreach (self::ACCENT_GROUPS as $ascii => $characters) {
            $parts = preg_split('//u', $characters, -1, PREG_SPLIT_NO_EMPTY);
            foreach ($parts === false ? [] : $parts as $character) {
                $replacements[$character] = $ascii;
            }
        }

        $value = strtolower(strtr($value, $replacements));
        $value = str_replace(["'", "’"], '', $value);
        $slug = preg_replace('/[^a-z0-9]+/', '-', $value);

        return trim($slug ?? '', '-');
    }

    /**
     * @throws InvalidArgumentException
     */
    private static function build(string $hub, ?string $slug): string
    {
        $base = self::HUBS[$hub];
        if ($slug === null) {
            return $base;
        }

        $normalized = self::slugify($slug);
        if ($normalized === '') {
            throw new InvalidArgumentException('The slug must contain at least one usable letter or digit.');
        }

        return $base . $normalized . '/';
    }
}
