<?php
/**
 * @var string $id ;
 * @var string $size ;
 * @var string $title ;
 * @var bool $close ;
 * @var string $body ;
 * @var bool $footer ;
 * @var string $cancel ;
 * @var string $save ;
 */
?>
<div class="modal fade" id="<?= $id ?>" tabindex="-1">
    <div class="modal-dialog <?= $size ?>">
        <div class="modal-content">
            <div class="modal-header text-center">
                <h4 class="modal-title w-100"><?= $title ?></h4>
                <?php if ($close): ?>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                <?php endif; ?>
            </div>
            <div class="modal-body">
                <?= $body ?>
            </div>
            <?php if ($footer): ?>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><?= $cancel ?></button>
                    <button type="button" class="btn btn-success"><?= $save ?></button>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
