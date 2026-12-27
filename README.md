# OtakuApex Anime Reference

A lightweight, dependency-free PHP helper for building links to [OtakuApex](https://otakuapex.com/), including anime filler lists, watch orders, release status trackers, and similar-anime recommendations.

Requires PHP 8.0 or later.

## Installation

```bash
composer require otakuapex/anime-reference
```

## Usage

```php
<?php

require __DIR__ . '/vendor/autoload.php';

use OtakuApex\AnimeReference\ReferenceUrl;

echo ReferenceUrl::home();                         // https://otakuapex.com/
echo ReferenceUrl::fillerList();                   // https://otakuapex.com/filler/
echo ReferenceUrl::fillerList('One Piece');        // https://otakuapex.com/filler/one-piece/
echo ReferenceUrl::watchOrder('Attack on Titan');  // https://otakuapex.com/watch-order/attack-on-titan/
echo ReferenceUrl::releaseStatus('Overlord');      // https://otakuapex.com/status/overlord/
echo ReferenceUrl::animeLike('Death Note');        // https://otakuapex.com/anime-like/death-note/

ReferenceUrl::slugify('Pokémon');                  // pokemon
ReferenceUrl::hubs();                              // All hub URLs, keyed by hub name
```

| Section | Method | Hub |
| --- | --- | --- |
| Home | `home()` | [OtakuApex](https://otakuapex.com/) |
| Filler lists | `fillerList(?string $slug = null)` | [Anime filler lists](https://otakuapex.com/filler/) |
| Watch orders | `watchOrder(?string $slug = null)` | [Anime watch orders](https://otakuapex.com/watch-order/) |
| Release status | `releaseStatus(?string $slug = null)` | [Anime release status](https://otakuapex.com/status/) |
| Similar anime | `animeLike(?string $slug = null)` | [Similar anime](https://otakuapex.com/anime-like/) |

## Slugs

Passing no slug, or `null`, returns the hub URL. Otherwise, the input is lowercased and converted to a slug containing only `a-z`, `0-9`, and single hyphens. Common Latin accents are transliterated, and apostrophes are removed.

If a supplied slug contains no usable characters, the URL methods throw an `InvalidArgumentException`. Use the romanized title or the slug shown on OtakuApex for titles written in other scripts.

The library builds URLs locally and does not check whether a specific anime page exists. Not every anime is available in every section; browse the relevant hub on [OtakuApex](https://otakuapex.com/) to find the correct slug.

## License

MIT. See [LICENSE](LICENSE).
