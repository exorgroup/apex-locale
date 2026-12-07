<?php

/**
 * The European Union's member states (27, since the United Kingdom left on 2020-01-31), by ISO-2.
 * Read by the `eu_member` migration and by `CountrySeeder`. Membership is CURRENT, not dated: a
 * change is a new migration that flips the flag, and an operator may flip it too.
 *
 * Used for VAT treatment (intra-EU reverse charge, the OSS return), never for anything legal.
 *
 * @return list<string>
 */
return [
    'AT', 'BE', 'BG', 'HR', 'CY', 'CZ', 'DK', 'EE', 'FI', 'FR', 'DE', 'GR', 'HU', 'IE',
    'IT', 'LV', 'LT', 'LU', 'MT', 'NL', 'PL', 'PT', 'RO', 'SK', 'SI', 'ES', 'SE',
];
