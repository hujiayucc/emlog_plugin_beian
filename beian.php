<?php
/*
Plugin Name: 备案信息
Version: 1.1
Plugin URL: https://www.emlog.net/plugin/detail/970
Description: 在底部添加ICP和公安备案信息
Author: hujiayucc
Author URL: https://www.emlog.net/author/index/1199
*/

!defined('EMLOG_ROOT') && exit('access denied!');

function style()
{
    ?>
    <style>
        .footer-bottom {
            border-top: 1px solid rgba(0, 170, 255, 0.1);
            text-align: center;
        }

        .footer-bottom p {
            color: #708090;
            margin: 0;
            font-size: 0.9rem;
        }

        .icp-info {
            margin-top: 0.5rem;
            font-size: 0.8rem;
            color: #708090;
        }

        .beian-icon {
            width: 16px;
            height: 16px;
            vertical-align: middle;
            margin: 0 4px;
        }

        .icp-link {
            color: #708090;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .icp-link:hover {
            color: #00aaff;
            text-decoration: none;
        }

        /* 小屏幕设备上的备案信息布局 */
        @media (max-width: 768px) {
            .icp-info .separator {
                display: none;
            }

            .icp-info {
                display: flex;
                flex-direction: column;
                gap: 0.5rem;
                align-items: center;
            }

            .icp-info .icp-item,
            .icp-info .gongan-item {
                display: flex;
                align-items: center;
                gap: 0.5rem;
            }
        }
    </style>
    <?php
}

function beian()
{
    $plugin_storage = Storage::getInstance('beian');
    $beian_name = $plugin_storage->getValue('name');
    $beian_icp = $plugin_storage->getValue('icp');
    $beian_ghs = $plugin_storage->getValue('ghs');
    preg_match_all('/\d+/', $beian_ghs, $matches);
    $beian_code = $matches[0][0];
    $beian_icp_icon = $plugin_storage->getValue('icp_icon')
    ?>
    <div class='footer-bottom'>
        <p>&copy; 2025 <?= $beian_name ?> 版权所有</p>
        <p class='icp-info'>
         <span class='icp-item'>
           <img src='<?= $beian_icp_icon ?>' alt='ICP备案图标' class='beian-icon'>
           <a href='https://beian.miit.gov.cn/' target='_blank' class='icp-link'><?= $beian_icp ?></a>
         </span>
            <span class='separator'> | </span>
            <span class='gongan-item'>
           <img src='/content/plugins/beian/ghs.png' alt='公安备案图标' class='beian-icon'>
           <a href='https://beian.mps.gov.cn/#/query/webSearch?code=<?= $beian_code ?>' target='_blank' class='icp-link'><?= $beian_ghs ?></a>
         </span>
        </p>
    </div>
    <?php
}

addAction('index_head', 'style');
addAction('index_footer', 'beian');