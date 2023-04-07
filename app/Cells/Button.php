<?php

namespace App\Cells;

class Button
{
    public function edit($onclick = '', $title = '', $content = ''): string
    {
        return form_button([
            'title' => $title,
            'onclick' => $onclick,
            'type' => 'button',
            'class' => 'btn btn-sm btn-primary',
            'content' => $content,
        ]);
    }
}