<?php

namespace App\Cells;

use CodeIgniter\View\Cells\Cell;

class Modal extends Cell
{
    public string $id;
    public string $size = '';
    public string $title = '';
    public bool $close = true;
    public string $body;
    public bool $footer = true;
    public string $cancel = 'Cancelar';
    public string $save = 'Salvar';
}
