<?php

namespace Components\Views\Structuress;

use Viewi\BaseComponent;

class Structuress extends BaseComponent
{
    public string $groups = '<select class="form-select"><option value="">Aaa</option></select>';
    public array $units = [];
    public array $departments = [];
    public array $areas = [];
    public array $sectors = [];

    public function setGroups(string $value): void
    {
        $this->groups = form_dropdown('', ['' => 'Todos']);
    }
}
