<?php

namespace App\Controllers\ManagementCommittees;

use App\Controllers\BaseController;

class ComplianceCommittees extends BaseController
{
    public function index(): string
    {
        $data = ['standards' => ['' => 'selecione...'], 'departments' => ['' => 'selecione...']];
        return view('management_committees/compliance_committees', $data);
    }

    public function listMeetings(): bool|string
    {
        return json_encode([
            'draw' => $this->request->getPost('draw'),
            'recordsTotal' => 0,
            'recordsFiltered' => 0,
            'data' => [],
        ]);
    }

    public function listReports(): bool|string
    {
        return json_encode([
            'draw' => $this->request->getPost('draw'),
            'recordsTotal' => 0,
            'recordsFiltered' => 0,
            'data' => [],
        ]);
    }
}
