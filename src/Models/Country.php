<?php

namespace Apex\Locale\Models;

/**
 * An ISO 3166-1 country (LC1/002), moved from TBX's AT/002.
 *
 * Everything that references a country stores `iso2`, never `id`.
 * `cash_rounding` overrides the currency's cash step for cash taken here (LC1 D3).
 * `eu_member` marks the EU member states, for VAT treatment (LC2/001).
 */
class Country extends Model
{
    protected $fillable = ['iso2', 'iso3', 'name', 'sort_order', 'cash_rounding', 'eu_member'];

    protected $casts = [
        'sort_order' => 'integer',
        'cash_rounding' => 'integer',
        'eu_member' => 'boolean',
    ];

    /** Whether the country (by ISO-2) is an EU member state. Unknown or removed codes are not. */
    public static function isEuMember(?string $iso2): bool
    {
        return $iso2 !== null && static::query()->where('iso2', strtoupper($iso2))->where('eu_member', true)->exists();
    }

    /**
     * The ISO-2 codes of the EU member states, for a caller classifying many rows at once.
     *
     * @return list<string>
     */
    public static function euMembers(): array
    {
        return static::query()->where('eu_member', true)->orderBy('iso2')->pluck('iso2')->all();
    }

    /**
     * Chooser options, in the chooser's order: the default country first (`sort_order` 0),
     * then by name.
     *
     * @return list<array{value: string, label: string}>
     */
    public static function options(): array
    {
        return static::query()
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get(['iso2', 'name'])
            ->map(fn (self $c) => ['value' => $c->iso2, 'label' => $c->name])
            ->all();
    }
}
