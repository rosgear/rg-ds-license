<?php
/**
 * Этот файл является частью виджета информационной панели (Dashboard).
 * 
 * Файл конфигурации установки виджета.
 * 
 * @link https://rosgear.ru/
 * @copyright Copyright (c) 2015 RosGear
 * @license https://rosgear.ru/license/
 */

return [
    'use'         => BACKEND,
    'id'          => 'rg.ds.license',
    'category'    => 'dashboard',
    'name'        => 'License',
    'description' => 'Web application edition license key',
    'namespace'   => 'Rg\Dashboard\License',
    'path'        => '/rg/rg.ds.license',
    'locales'     => ['ru_RU', 'en_GB'],
    'events'      => [],
    'required'    => [
        ['php', 'version' => '8.2'],
        ['app', 'code' => 'RG Workspace'],
        ['app', 'code' => 'RG CMS'],
        ['app', 'code' => 'RG CRM'],
        ['module', 'id' => 'rg.be.dashboard']
    ]
];
