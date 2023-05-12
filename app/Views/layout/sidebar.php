<?php

use App\Libraries\MenuBuilder;

?>
<aside>
    <div id="sidebar" class="bg-defaulth nav-collapse">

        <!-- sidebar menu start-->

        <div data-simplebar class="leftside-navigation" tabindex="5000" style="width: 240px;">
            <ul class="sidebar-menu" id="nav-accordion">
                <?= new MenuBuilder; ?>
            </ul>
        </div>

        <!-- sidebar menu end-->
        <!---->
        <!--        <div id="ascrail2000" class="nicescroll-rails"-->
        <!--             style="width: 3px; z-index: 1; cursor: default; position: absolute; top: 0px; left: 237px; height: 468px; opacity: 0; display: block;">-->
        <!--            <div-->
        <!--                style="position: relative; top: 0px; float: right; width: 3px; height: 223px; background-color: rgb(31, 181, 173); border: 0px solid rgb(255, 255, 255); background-clip: padding-box; border-radius: 0px;"></div>-->
        <!--        </div>-->
        <!--        <div id="ascrail2000-hr" class="nicescroll-rails"-->
        <!--             style="height: 3px; z-index: 1; top: 465px; left: 0px; position: absolute; cursor: default; display: none; width: 237px; opacity: 0;">-->
        <!--            <div-->
        <!--                style="position: relative; top: 0px; height: 3px; width: 240px; background-color: rgb(31, 181, 173); border: 0px solid rgb(255, 255, 255); background-clip: padding-box; border-radius: 0px;"></div>-->
        <!--        </div>-->
    </div>
</aside>