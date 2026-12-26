<?php

/*
|--------------------------------------------------------------------------
| Vagas "Internacional / Remoto" (country_id = 4)
|--------------------------------------------------------------------------
|
| Estas vagas nao pertencem a um unico pais. No JSON-LD (JobPosting) da
| pagina da vaga, cada pais desta lista aparece duas vezes:
|
|   - em "applicantLocationRequirements" (de onde se aceitam candidatos)
|   - em "jobLocation" (como Place com PostalAddress.addressCountry)
|
| Os valores sao codigos de pais ISO 3166-1 alpha-2 (XK = Kosovo, que o
| Google aceita embora nao seja um codigo ISO oficial). Para acrescentar
| ou retirar um pais basta mexer nesta lista.
|
*/

return [

    'country_id' => 4,

    // Codigo usado nos URLs: /int/empregos
    'code' => 'int',

    'name' => 'Internacional / Remoto',

    'countries' => [
        'RW', 'SO', 'YE', 'IQ', 'SA', 'IR', 'CY', 'TZ', 'SY', 'KE', 'CD', 'DJ',
        'UG', 'CF', 'SC', 'JO', 'LB', 'KW', 'OM', 'QA', 'BH', 'AE', 'IL', 'TR',
        'ET', 'ER', 'EG', 'SD', 'GR', 'BI', 'EE', 'LV', 'AZ', 'LT', 'SJ', 'GE',
        'MD', 'BY', 'FI', 'UA', 'MK', 'HU', 'BG', 'AL', 'PL', 'RO', 'XK', 'ZW',
        'ZM', 'KM', 'MW', 'LS', 'BW', 'MU', 'SZ', 'RE', 'ZA', 'YT', 'MZ', 'MG',
        'LY', 'CM', 'SN', 'CG', 'PT', 'LR', 'CI', 'GH', 'GQ', 'NG', 'BF', 'TG',
        'GW', 'MR', 'BJ', 'GA', 'SL', 'ST', 'GI', 'GM', 'GN', 'TD', 'NE', 'ML',
        'EH', 'TN', 'ES', 'MA', 'MT', 'DZ', 'FO', 'DK', 'IS', 'GB', 'CH', 'SE',
        'NL', 'AT', 'BE', 'DE', 'LU', 'IE', 'MC', 'FR', 'AD', 'LI', 'JE', 'IM',
        'GG', 'SK', 'CZ', 'NO', 'VA', 'SM', 'IT', 'SI', 'ME', 'HR', 'BA', 'AO',
        'NA', 'SH', 'CV', 'PS', 'RS', 'US', 'SS',
    ],

];
