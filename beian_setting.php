<?php
!defined("EMLOG_ROOT") && exit("access denied!");

function plugin_setting_view()
{
    $plugin_storage = Storage::getInstance("beian");
    $beian_name = $plugin_storage->getValue("name");
    $beian_icp = $plugin_storage->getValue("icp");
    $beian_ghs = $plugin_storage->getValue("ghs");
    $beian_icp_icon = $plugin_storage->getValue("icp_icon");
    ?>
    <div class="card shadow mb-4 mt-2">
        <div class="card-body">
            <form method="post" id="beian_form" action="./plugin.php?plugin=beian&action=setting">
                <div class="mb-4">
                    <label for="name" class="form-label">版权所有者</label>
                    <input class="form-control" name="name" style="width: 300px" value="<?= $beian_name ?>">
                </div>
                <div class="mb-4">
                    <label for="icp" class="form-label">ICP 备案号</label>
                    <input class="form-control" name="icp" style="width: 300px" value="<?= $beian_icp ?>">
                </div>
                <div class="mb-4">
                    <label for="ghs" class="form-label">网安备案号</label>
                    <input class="form-control" name="ghs" style="width: 300px" value="<?= $beian_ghs ?>">
                </div>
                <div class="mb-4">
                    <label for="icp_icon" class="form-label">ICP 图标</label>
                    <img src="<?= $beian_icp_icon ?>" style="width: 20px; height: 20px;" alt="ICP备案图标">
                    <input class="form-control" name="icp_icon" style="width: 300px" value="<?= $beian_icp_icon ?>">
                </div>
                <div class="mb-4">
                    <label for="name" class="form-label">
                        <input type="submit" class="btn btn-success btn-sm mx-2" value="提交">
                    </label>
                </div>
            </form>
        </div>
    </div>
    <script>
        setTimeout(hideActived, 3600);
        $("#menu_category_ext").addClass("active");
        $("#beian_form").submit(function (event) {
            event.preventDefault();
            submitForm("#beian_form");
        });
    </script>
    <?php
}

function plugin_setting()
{
    $name = Input::postStrVar("name");
    $icp = Input::postStrVar("icp");
    $ghs = Input::postStrVar("ghs");
    $icp_icon = Input::postStrVar("icp_icon");

    $plugin_storage = Storage::getInstance("beian");
    $plugin_storage->setValue("name", $name);
    $plugin_storage->setValue("icp", $icp);
    $plugin_storage->setValue("ghs", $ghs);
    $plugin_storage->setValue("icp_icon", $icp_icon);
    Output::ok();
}