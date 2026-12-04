<?php

// Content of the ACE Interactive Journey. The data lives in JSON files so it can be edited without touching the views.
return [
    'roles' => json_decode(file_get_contents(resource_path('data/roles.json')), true),
    'icons' => json_decode(file_get_contents(resource_path('js/icons.json')), true),
    'knowledgebase_url' => 'https://help.blazetech.my/',
];
