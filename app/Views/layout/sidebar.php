<?php

use Config\Services;

?>
<aside>
    <div id="sidebar" class="bg-defaulth nav-collapse">

        <!-- sidebar menu start-->

        <div data-simplebar class="leftside-navigation" tabindex="5000" style="width: 240px;">
            <ul class="sidebar-menu" id="nav-accordion">
                <?= Services::menu() ?>
            </ul>
        </div>

        <!-- sidebar menu end-->
        
    </div>
</aside>