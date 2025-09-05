<?php
!defined('EMLOG_ROOT') && exit('access denied!');

function callback_init()
{
    $plugin_storage = Storage::getInstance('beian');
    $beian_name = $plugin_storage->getValue("name");
    $beian_icp = $plugin_storage->getValue("icp");
    $beian_ghs = $plugin_storage->getValue("ghs");
    $beian_icp_icon = $plugin_storage->getValue("icp_icon");
    if (empty($beian_name)) $plugin_storage->setValue('name', '版权所有名');
    if (empty($beian_icp)) $plugin_storage->setValue('icp', 'ICP备123号');
    if (empty($beian_ghs)) $plugin_storage->setValue('ghs', '公网安备123号');
    if (empty($beian_icp_icon)) $plugin_storage->setValue('icp_icon', '/content/plugins/beian/preview.jpg');
}