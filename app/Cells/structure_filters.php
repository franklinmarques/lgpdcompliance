<?php
/**
 * @var array $groups
 * @var array $units
 * @var array $departments
 * @var array $areas
 * @var array $sectors
 */
?>
<div>
    <form id="busca" class="row align-items-end g-3 mt-3 mb-4">
        <?php if ($groups): ?>
            <div class="col">
                <label for="department" class="form-label">Filtrar por grupo</label>
                <?= form_dropdown('group', $groups, '', 'id="group" onchange="updateFilters(this)" class="form-select"'); ?>
            </div>
        <?php endif;
        if ($units): ?>
            <div class="col">
                <label for="area" class="form-label">Filtrar por unidade</label>
                <?= form_dropdown('unit', $units, '', 'id="unit" onchange="updateFilters(this)" class="form-select"'); ?>
            </div>
        <?php endif;
        if ($departments): ?>
            <div class="col">
                <label for="department" class="form-label">Filtrar por departamento</label>
                <?= form_dropdown('department', $departments, '', 'id="department" onchange="updateFilters(this)" class="form-select"'); ?>
            </div>
        <?php endif;
        if ($areas): ?>
            <div class="col">
                <label for="area" class="form-label">Filtrar por área</label>
                <?= form_dropdown('area', $areas, '', 'id="area" onchange="updateFilters(this)" class="form-select"'); ?>
            </div>
        <?php endif;
        if ($sectors): ?>
            <div class="col">
                <label for="area" class="form-label">Filtrar por setor</label>
                <?= form_dropdown('sector', $sectors, '', 'id="sector" onchange="updateFilters(this)" class="form-select"'); ?>
            </div>
        <?php endif; ?>
        <div class="col-auto">
            <button type="button" id="clearFilter" onclick="$('#busca')[0].reset()" class="btn btn-secondary">Limpar
            </button>
        </div>
    </form>
</div>

<script>

</script>
