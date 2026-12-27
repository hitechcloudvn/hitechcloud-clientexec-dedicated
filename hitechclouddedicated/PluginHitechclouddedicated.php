<?php

/**
 * HiTechCloud Dedicated Server & Colocation for ClientExec — generated from hitechcloud/clientexec-core 0.1.0.
 */
if (!class_exists('ServerPlugin')) {
    require_once 'modules/admin/models/ServerPlugin.php';
}
require_once __DIR__ . '/vendor/autoload.php';

class PluginHitechclouddedicated extends \HiTechCloud\ClientExec\BaseServerPlugin
{
    public const GROUP = 'dedicated';
    public const TITLE = 'Dedicated Server & Colocation';
}
