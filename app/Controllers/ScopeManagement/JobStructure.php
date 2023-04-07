<?php

namespace App\Controllers\ScopeManagement;

use App\Controllers\BaseController;
use App\Libraries\DataTables;

class JobStructure extends BaseController
{
    public function index(): string
    {
        $data['id_empresa'] = session('empresa');

        $db = db_connect();

        $deptos = $db
            ->table('empresa_departamentos')
            ->select('DISTINCT(nome) AS nome', false)
            ->where('id_empresa', $data['id_empresa'])
            ->orderBy('nome', 'asc')
            ->get()
            ->getResult();

        $data['depto'] = ['' => 'Todos'];
        foreach ($deptos as $depto) {
            $data['depto'][$depto->nome] = $depto->nome;
        }

        $areas = $db
            ->table('empresa_areas a')
            ->select('DISTINCT(a.nome) AS nome', false)
            ->join('empresa_departamentos b', 'b.id = a.id_departamento')
            ->where('b.id_empresa', $data['id_empresa'])
            ->orderBy('nome', 'asc')
            ->get()
            ->getResult();

        $data['area'] = ['' => 'Todas'];
        foreach ($areas as $area) {
            $data['area'][$area->nome] = $area->nome;
        }

        $setores = $db
            ->table('empresa_setores a')
            ->select('DISTINCT(a.nome) AS nome', false)
            ->join('empresa_areas b', 'b.id = a.id_area')
            ->join('empresa_departamentos c', 'c.id = b.id_departamento')
            ->where('c.id_empresa', $data['id_empresa'])
            ->orderBy('nome', 'asc')
            ->get()
            ->getResult();

        $data['setor'] = ['' => 'Todos'];
        foreach ($setores as $setor) {
            $data['setor'][$setor->nome] = $setor->nome;
        }

        $cargos = $db
            ->table('empresa_cargos')
            ->select('DISTINCT(nome) AS nome', false)
            ->where('id_empresa', $data['id_empresa'])
            ->orderBy('nome', 'asc')
            ->get()
            ->getResult();

        $data['cargo'] = ['' => 'Todos'];
        foreach ($cargos as $cargo) {
            $data['cargo'][$cargo->nome] = $cargo->nome;
        }

        $funcoes = $db
            ->table('empresa_funcoes a')
            ->select('DISTINCT(a.nome) AS nome', false)
            ->join('empresa_cargos b', 'b.id = a.id_cargo')
            ->where('b.id_empresa', $data['id_empresa'])
            ->orderBy('nome', 'asc')
            ->get()
            ->getResult();

        $data['funcao'] = ['' => 'Todas'];
        foreach ($funcoes as $funcao) {
            $data['funcao'][$funcao->nome] = $funcao->nome;
        }

        $jobDescriptors = $db
            ->table('job_descriptor')
            ->select('id, versao')
            ->where('id_empresa', $data['id_empresa'])
            ->orderBy('data', 'asc')
            ->get()
            ->getResult();

        $data['versao'] = ['' => 'Todas'];
        foreach ($jobDescriptors as $jobDescriptor) {
            $data['versao'][$jobDescriptor->id] = $jobDescriptor->versao;
        }

        $usuarios = $db
            ->table('usuarios')
            ->select('id, nome')
            ->where('id_empresa', $data['id_empresa'])
            ->where('tipo', 'funcionario')
            ->where('status', 1)
            ->orderBy('nome', 'asc')
            ->get()
            ->getResult();

        $data['respondentes'] = [];
        foreach ($usuarios as $usuario) {
            $data['respondentes'][$usuario->id] = $usuario->nome;
        }

        $cargosReferencia = $db
            ->table('empresa_cargos')
            ->select('id, nome')
            ->where('id_empresa', $data['id_empresa'])
            ->orderBy('nome', 'asc')
            ->get()
            ->getResult();

        $data['cargosReferencia'] = ['' => 'selecione...'] + array_column($cargosReferencia, 'nome', 'id');;

        return view('scope_management/job_structure', $data);
    }

    public function updateFilters(): bool|string
    {
        $data['id_empresa'] = session('empresa');
        $get = $this->request->getGet();

        $db = db_connect();

        $qb = $db
            ->table('empresa_areas a')
            ->select('DISTINCT(a.nome) AS nome')
            ->join('empresa_departamentos b', 'b.id = a.id_departamento')
            ->where('b.id_empresa', $data['id_empresa']);
        if (!empty($get['depto'])) {
            $qb->where('b.nome', $get['depto']);
        }
        $areas = $qb
            ->orderBy('a.nome', 'asc')
            ->get()
            ->getResult();

        $option['area'] = ['' => 'Todas'];
        foreach ($areas as $area) {
            $option['area'][$area->nome] = $area->nome;
        }

        $qb = $db
            ->table('empresa_setores a')
            ->select('DISTINCT(a.nome) AS nome')
            ->join('empresa_areas b', 'b.id = a.id_area')
            ->join('empresa_departamentos c', 'c.id = b.id_departamento')
            ->where('c.id_empresa', $data['id_empresa']);
        if (!empty($get['depto'])) {
            $qb->where('c.nome', $get['depto']);
        }
        if (!empty($get['area'])) {
            $qb->where('b.nome', $get['area']);
        }
        $setores = $qb
            ->orderBy('a.nome', 'asc')
            ->get()
            ->getResult();

        foreach ($setores as $setor) {
            $option['setor'][$setor->nome] = $setor->nome;
        }

        $qb = $db
            ->table('empresa_funcoes a')
            ->select('DISTINCT(a.nome) AS nome')
            ->join('empresa_cargos b', 'b.id = a.id_cargo')
            ->where('b.id_empresa', $data['id_empresa']);
        if ($get['cargo']) {
            $qb->where('b.nome', $get['cargo']);
        }
        $funcoes = $qb
            ->orderBy('a.nome', 'asc')
            ->get()
            ->getResult();

        $option['funcao'] = ['' => 'Todas'];
        foreach ($funcoes as $funcao) {
            $option['funcao'][$funcao->nome] = $funcao->nome;
        }

        $qb = $db
            ->table('job_descriptor a')
            ->select('a.id, a.versao')
            ->join('empresa_cargos b', 'b.id = a.id_cargo')
            ->join('empresa_funcoes c', 'c.id = a.id_funcao')
            ->where('a.id_empresa', $data['id_empresa']);
        if ($get['cargo']) {
            $qb->where('b.nome', $get['cargo']);
        }
        if ($get['funcao']) {
            $qb->where('c.nome', $get['funcao']);
        }
        $jobDescriptors = $qb
            ->orderBy('a.data', 'asc')
            ->get()
            ->getResult();

        $option['versao'] = ['' => 'Todas'];
        foreach ($jobDescriptors as $jobDescriptor) {
            $option['versao'][$jobDescriptor->id] = $jobDescriptor->versao;
        }

        $data['funcao'] = form_dropdown('funcao', $option['funcao'], $get['funcao'], 'onchange="updateFilters()" class="form-control input-sm"');
        $data['versao'] = form_dropdown('versao', $option['versao'], $get['versao'], 'onchange="updateFilters()" class="form-control input-sm"');

        return json_encode($data);
    }

    public function list(): bool|string
    {
        parse_str($this->request->getPost('busca'), $busca);

        $db = db_connect();
        $qb = $db
            ->table('empresa_cargos a')
            ->select('a.nome AS cargo, b.nome AS funcao', false)
            ->select(["CONCAT(a.familia_cbo, '-', b.ocupacao_cbo) AS cbo"], false)
            ->select('c.id, c.versao, c.data, a.id AS id_cargo, b.id AS id_funcao', false)
            ->join('empresa_funcoes b', 'b.id_cargo = a.id', '', false)
            ->join('job_descriptor c', 'c.id_cargo = a.id AND c.id_funcao = b.id', 'left', false)
            ->where('a.id_empresa', session('empresa'));
        if (!empty($busca['cargo'])) {
            $qb->where('a.nome', $busca['cargo']);
        }
        if (!empty($busca['funcao'])) {
            $qb->where('b.nome', $busca['funcao']);
        }
        if (!empty($busca['versao'])) {
            $qb->where('c.id', $busca['versao']);
        }
        $sql = $qb
            ->orderBy('a.nome', 'asc')
            ->orderBy('b.nome', 'asc')
            ->getCompiledSelect();
        $output = (new DataTables)->query($sql);

        $data = [];
        foreach ($output->data as $row) {
            if ($row->id) {
                $acoes = '<button class="btn btn-sm btn-primary" onclick="editVersao(\'' . url_to('job_structure.edit', $row->id) . '\')" title="Editar versão de cargo/função"><i class="fa fa-pencil"></i></button>
                          <button class="btn btn-sm btn-danger" onclick="deleteVersao(\'' . url_to('job_structure.delete', $row->id) . '\')" title="Excluir versão de cargo/função"><i class="fa fa-trash"></i></button>
                          <button class="btn btn-sm btn-primary" onclick="editRespondentes(\'' . url_to('job_structure.edit_respondents', $row->id) . '\')" title="Respondentes">Respondentes</button>
                          <a class="btn btn-sm btn-default" href="' . site_url('job_descriptor/relatorio/' . $row->id) . '" title="Visualizar"><i class="fa fa-list-alt"></i> Visualizar</a>';
            } else {
                $acoes = '<button class="btn btn-sm btn-primary disabled" title="Editar versão de cargo/função"><i class="fa fa-pencil"></i></button>
                          <button class="btn btn-sm btn-danger disabled" title="Excluir versão de cargo/função"><i class="fa fa-trash"></i></button>
                          <button class="btn btn-sm btn-primary disabled" title="Respondentes">Respondentes</button>
                          <button class="btn btn-sm btn-default disabled" title="Visualizar"><i class="fa fa-list-alt"></i> Visualizar</button>';
            }
            $data[] = [
                $row->cargo,
                $row->funcao,
                $row->cbo,
                '<button class="btn btn-sm btn-primary" onclick="addVersao(\'' . $row->id_cargo . '\', \'' . $row->id_funcao . '\')" title="Adicionar versão de cargo/função"><i class="glyphicon glyphicon-plus"></i> Versão</button>',
                $row->versao,
                $acoes,
            ];
        }
        $output->data = $data;

        return json_encode($output);
    }

    public function previousVersion(): bool|string
    {
        $row = db_connect()
            ->table('job_descriptor')
            ->where('id', $this->request->getGet('id_versao_referencia'))
            ->orderBy('data', 'desc')
            ->get(1)
            ->getRow();

        $data = [];
        if ($row) {
            $estruturas = $this->getArr($row);
            $data = [
                'id_versao_anterior' => null,
                'estruturas' => array_keys(array_filter($estruturas)),
                'campo_livre1' => $row->campo_livre1,
                'campo_livre2' => $row->campo_livre2,
                'campo_livre3' => $row->campo_livre3,
                'campo_livre4' => $row->campo_livre4,
                'campo_livre5' => $row->campo_livre5,
            ];
            $copiarEstrutura = $this->request->getGet('copiar_estrutura');
            if ($copiarEstrutura) {
                $data['id_versao_anterior'] = $row->id;
            }
        }

        return json_encode($data);
    }

    public function addVersion(): bool|string
    {
        $db = db_connect();

        $funcoes = $db
            ->table('empresa_funcoes')
            ->select('id, nome')
            ->where('id_cargo', $this->request->getGet('id_cargo'))
            ->orderBy('nome', 'asc')
            ->get()
            ->getResult();

        $funcoes = ['' => 'selecione...'] + array_column($funcoes, 'nome', 'id');

        $versoes = $db
            ->table('job_descriptor a')
            ->select('a.id, a.versao')
            ->where('a.id_empresa', session('empresa'))
            ->where('a.id_cargo', $this->request->getGet('id_cargo'))
            ->where('a.id_funcao', $this->request->getGet('id_funcao'))
            ->orderBy('a.versao', 'asc')
            ->get()
            ->getResult();

        $versoes = ['' => 'selecione...'] + array_column($versoes, 'versao', 'id');

        $data = [
            'funcao_referencia' => form_dropdown('', $funcoes, $this->request->getGet('id_funcao')),
            'versao_referencia' => form_dropdown('', $versoes, ''),
        ];

        return json_encode($data);
    }

    public function assembleReferenceFunctions(): bool|string
    {
        $funcoes = $this->db
            ->table('empresa_funcoes')
            ->select('id, nome')
            ->where('id_cargo', $this->request->getGet('id_cargo'))
            ->orderBy('nome', 'asc')
            ->get()
            ->getResult();

        $funcoes = ['' => 'selecione...'] + array_column($funcoes, 'nome', 'id');

        $data['funcao_referencia'] = form_dropdown('', $funcoes, '');

        return json_encode($data);
    }

    public function assembleReferenceVersions(): bool|string
    {
        $db = db_connect();
//        $db->protectIdentifiers = false;
        $versoes = $db
            ->table('job_descriptor a')
            ->select('a.id, a.versao')
            ->join('job_descriptor b', 'a.id != b.id AND a.id_empresa = b.id_empresa AND b.id_cargo = a.id_cargo AND b.id_funcao = a.id_funcao', 'left')
            ->where('a.id_empresa', session('empresa'))
            ->where('a.id_cargo', $this->request->getGet('id_cargo'))
            ->where('a.id_funcao', $this->request->getGet('id_funcao'))
            ->orderBy('a.versao', 'asc')
            ->get()
            ->getResult();

        $versoes = ['' => 'selecione...'] + array_column($versoes, 'versao', 'id');

        $data['versao_referencia'] = form_dropdown('', $versoes, '');

        return json_encode($data);
    }

    public function edit(int $id): bool|string
    {
        $db = db_connect();
        $row = $db
            ->table('job_descriptor')
            ->getWhere(['id' => $id])
            ->getRow();

        $estruturas = $row ? $this->getArr($row) : [];

        $versoes = $db
            ->table('job_descriptor a')
            ->select('a.id, a.versao')
            ->join('job_descriptor b', 'a.id != b.id AND a.id_empresa = b.id_empresa AND b.id_cargo = a.id_cargo AND b.id_funcao = a.id_funcao')
            ->where('b.id', $id)
            ->orderBy('a.versao', 'asc')
            ->get()
            ->getResult();

        $versoes = ['' => 'selecione...'] + array_column($versoes, 'versao', 'id');

        $data = [
            'id' => $row->id,
            'id_empresa' => $row->id_empresa,
            'id_cargo' => $row->id_cargo,
            'id_funcao' => $row->id_funcao,
            'versao' => $row->versao,
            'versao_homologada' => $row->versao_homologada,
            'estruturas' => array_keys(array_filter($estruturas)),
            'campo_livre1' => $row->campo_livre1,
            'campo_livre2' => $row->campo_livre2,
            'campo_livre3' => $row->campo_livre3,
            'campo_livre4' => $row->campo_livre4,
            'campo_livre5' => $row->campo_livre5,
            'versao_referencia' => form_dropdown('', $versoes, ''),
        ];

        return json_encode($data);
    }

    public function editRespondents(int $id): bool|string
    {
        $db = db_connect();
        $row = $db
            ->table('job_descriptor')
            ->getWhere(['id' => $id])
            ->getRow();

        $data['id_descritor'] = $row->id;

        $respondentes = $db
            ->table('job_descriptor_respondentes')
            ->getWhere(['id_descritor' => $row->id])
            ->getResult();

        $data['id_usuario'] = [];
        foreach ($respondentes as $respondente) {
            $data['id_usuario'][] = $respondente->id_usuario;
        }

        return json_encode($data);
    }

    public function create()
    {
        $data = $this->request->getPost();
        if (strlen($data['versao']) == 0) {
            exit(json_encode(['erro' => 'O nome da versão é obrigatório']));
        }
        if (empty($data['id_empresa'])) {
            $data['id_empresa'] = session('empresa');
        }
        $estruturas = $data['estruturas'] ?? [];
        unset($data['id'], $data['estruturas']);

        foreach ($estruturas as $estrutura) {
            $data[$estrutura] = 1;
        }

        $status = db_connect()->table('job_descriptor')->insert($data);

        return json_encode(['status' => $status !== false]);
    }

    public function update()
    {
        $data = $this->request->getPost();
        if (strlen($data['versao']) == 0) {
            exit(json_encode(['erro' => 'O nome da versão é obrigatório']));
        }
        if (empty($data['id_empresa'])) {
            $data['id_empresa'] = session('empresa');
        }
        if (empty($data['versao_homologada'])) {
            $data['versao_homologada'] = null;
        }
        $id = $data['id'];
        $estrutura = isset($data['estruturas']) ? array_combine($data['estruturas'], $data['estruturas']) : [];
        unset($data['id'], $data['estruturas']);

        $data['sumario'] = !empty($estrutura['sumario']);
        $data['formacao_experiencia'] = !empty($estrutura['formacao_experiencia']);
        $data['condicoes_gerais_exercicio'] = !empty($estrutura['condicoes_gerais_exercicio']);
        $data['codigo_internacional_ciuo88'] = !empty($estrutura['codigo_internacional_ciuo88']);
        $data['notas'] = !empty($estrutura['notas']);
        $data['recursos_trabalho'] = !empty($estrutura['recursos_trabalho']);
        $data['atividades'] = !empty($estrutura['atividades']);
        $data['responsabilidades'] = !empty($estrutura['responsabilidades']);
        $data['conhecimentos_habilidades'] = !empty($estrutura['conhecimentos_habilidades']);
        $data['habilidades_basicas'] = !empty($estrutura['habilidades_basicas']);
        $data['habilidades_intermediarias'] = !empty($estrutura['habilidades_intermediarias']);
        $data['habilidades_avancadas'] = !empty($estrutura['habilidades_avancadas']);
        $data['ambiente_trabalho'] = !empty($estrutura['ambiente_trabalho']);
        $data['condicoes_trabalho'] = !empty($estrutura['condicoes_trabalho']);
        $data['esforcos_fisicos'] = !empty($estrutura['esforcos_fisicos']);
        $data['grau_autonomia'] = !empty($estrutura['grau_autonomia']);
        $data['grau_complexidade'] = !empty($estrutura['grau_complexidade']);
        $data['grau_iniciativa'] = !empty($estrutura['grau_iniciativa']);
        $data['competencias_tecnicas'] = !empty($estrutura['competencias_tecnicas']);
        $data['competencias_comportamentais'] = !empty($estrutura['competencias_comportamentais']);
        $data['tempo_experiencia'] = !empty($estrutura['tempo_experiencia']);
        $data['formacao_minima'] = !empty($estrutura['formacao_minima']);
        $data['formacao_plena'] = !empty($estrutura['formacao_plena']);
        $data['esforcos_mentais'] = !empty($estrutura['esforcos_mentais']);
        $data['grau_pressao'] = !empty($estrutura['grau_pressao']);

        if (strlen($data['campo_livre1']) == 0) {
            $data['campo_livre1'] = null;
        }
        if (strlen($data['campo_livre2']) == 0) {
            $data['campo_livre2'] = null;
        }
        if (strlen($data['campo_livre3']) == 0) {
            $data['campo_livre3'] = null;
        }
        if (strlen($data['campo_livre4']) == 0) {
            $data['campo_livre4'] = null;
        }
        if (strlen($data['campo_livre5']) == 0) {
            $data['campo_livre5'] = null;
        }

        $status = db_connect()->table('job_descriptor')->update($data, ['id' => $id]);

        return json_encode(['status' => $status !== false]);
    }

    public function saveRespondents(): bool|string
    {
        $idDescritor = $this->request->getPost('id_descritor');
        $idUsuarios = $this->request->getPost('id_usuario');
        if (empty($idUsuarios)) {
            $idUsuarios = [];
        }

        $db = db_connect();
//        $db->protectIdentifiers = false;

        $db->transStart();

        $db->table('job_descriptor_respondentes')
            ->where('id_descritor', $idDescritor)
            ->whereNotIn('id_usuario', $idUsuarios + [0])
            ->delete();

        $respondentes = $db
            ->table('job_descriptor_respondentes')
            ->select('id_usuario')
            ->where('id_descritor', $idDescritor)
            ->get()
            ->getResult();

        $usuariosExistentes = array_column($respondentes, 'id_usuario');

        $consolidados = $db
            ->table('job_descriptor a')
            ->select('a.id_versao_anterior, c.*', false)
            ->join('job_descriptor b', 'b.id = a.id_versao_anterior')
            ->join('job_descriptor_consolidados c', 'c.id_descritor = b.id')
            ->where('a.id', $idDescritor)
            ->get()
            ->getRowArray();

        if (empty($consolidados)) {
            $consolidados = [];
        }

        if (!empty($consolidados['id_versao_anterior'])) {
            $jobDescriptor = $db
                ->table('job_descriptor')
                ->getWhere(['id' => $consolidados['id_versao_anterior']])
                ->getRowArray();

            unset($consolidados['id_versao_anterior'], $consolidados['id_descritor']);
            $consolidados = array_intersect_key($consolidados, array_filter($jobDescriptor));
        }

        $data = [];
        foreach ($idUsuarios as $idUsuario) {
            if (!in_array($idUsuario, $usuariosExistentes)) {
                $data[] = array_merge(['id_descritor' => $idDescritor, 'id_usuario' => $idUsuario], $consolidados);
            }
        }

        if ($data) {
            $db->table('job_descriptor_respondentes')->insertBatch($data);
        }

        $db->transComplete();

        $status = $db->transStatus();

        return json_encode(['status' => $status !== false]);
    }

    public function delete(int $id): bool|string
    {
        $status = db_connect()->table('job_descriptor')->delete(['id' => $id]);

        return json_encode(['status' => $status !== false]);
    }

    public function report(bool $pdf = false): string
    {
        $id = $this->uri->rsegment(3, 0);
        if ($pdf !== true) {
            $pdf = false;
        }

        $data = ['is_pdf' => $pdf];

        $db = db_connect();
        $db->protectIdentifiers = false;

        $data['empresa'] = $db
            ->table('usuarios')
            ->select('foto, foto_descricao')
            ->where('id', session('empresa'))
            ->get()
            ->getRow();

        $data['jobDescriptor'] = $db
            ->table('job_descriptor a')
            ->select('a.*, c.nome AS cargo, d.nome AS funcao', false)
            ->select(["IFNULL(CONCAT(c.familia_cbo, '-', d.ocupacao_cbo), '--') AS cbo"], false)
            ->join('empresa_cargos c', 'c.id = a.id_cargo')
            ->join('empresa_funcoes d', 'd.id = a.id_funcao')
            ->where('a.id', $id)
            ->get()
            ->getRow();

        $respondentes = $db
            ->table('job_descriptor_respondentes a')
            ->select('a.*, b.nome')
            ->join('usuarios b', 'b.id = a.id_usuario')
            ->where('a.id_descritor', $id)
            ->orderBy('b.nome', 'asc')
            ->get()
            ->getResult();

        $data['usuarios'] = ['Agrupados' => ['' => 'Consolidado (sem edição)', 'consolidado' => 'Consolidado (com edição)']];

        foreach ($respondentes as $respondente) {
            $data['usuarios']['Individuais'][$respondente->id] = $respondente->nome;
        }

        $data['estruturas'] = [
            'sumario' => 'Descrição sumária',
            'formacao_experiencia' => 'Formação e experiência',
            'condicoes_gerais_exercicio' => 'Condições gerais de exercício',
            'codigo_internacional_ciuo88' => 'Código Internacional CIUO88',
            'notas' => 'Notas',
            'recursos_trabalho' => 'Recursos de trabalho',
            'atividades' => 'Atribuições e atividades',
            'responsabilidades' => 'Responsabilidades',
            'conhecimentos_habilidades' => 'Conhecimentos e habilidades',
            'habilidades_basicas' => 'Conhecimentos e habilidades - Básicas',
            'habilidades_intermediarias' => 'Conhecimentos e habilidades - Intermediárias',
            'habilidades_avancadas' => 'Conhecimentos e habilidades - Avançadas',
            'ambiente_trabalho' => 'Especificações gerais - Ambiente de trabalho',
            'condicoes_trabalho' => 'Especificações gerais - Condições de trabalho',
            'esforcos_fisicos' => 'Especificações gerais - Esforços físicos',
            'grau_autonomia' => 'Especificações gerais - Grau de autonomia',
            'grau_complexidade' => 'Especificações gerais - Grau de complexidade',
            'grau_iniciativa' => 'Especificações gerais - Grau de iniciativa',
            'competencias_tecnicas' => 'Competências Técnicas',
            'competencias_comportamentais' => 'Competências Comportamentais',
            'tempo_experiencia' => 'Tempo de experiência no cargo/função',
            'formacao_minima' => 'Formação/escolaridade mínima',
            'formacao_plena' => 'Formação/escolaridade para exercício pleno',
            'esforcos_mentais' => 'Esforços mentais',
            'grau_pressao' => 'Grau de pressão/estresse',
            'campo_livre1' => $data['jobDescriptor']->campo_livre1,
            'campo_livre2' => $data['jobDescriptor']->campo_livre2,
            'campo_livre3' => $data['jobDescriptor']->campo_livre3,
            'campo_livre4' => $data['jobDescriptor']->campo_livre4,
            'campo_livre5' => $data['jobDescriptor']->campo_livre5,
        ];

        $estruturas = array_intersect_key(array_filter((array)$data['jobDescriptor'], function ($v, $k) {
            $matches = str_contains($k, 'campo_livre');
            return ($matches and strlen($v) > 0 or !$matches and $v === '1');
        }, ARRAY_FILTER_USE_BOTH), $data['estruturas']);

        $data['estruturas'] = array_intersect_key($data['estruturas'], $estruturas);
        $data['consolidado'] = [];

        $consolidados = $db
            ->table('job_descriptor_consolidados')
            ->getWhere(['id_descritor' => $id])
            ->getRowArray();

        $data['id_consolidado'] = $consolidados['id_descritor'] ?? null;

        foreach (array_keys($estruturas) as $estrutura) {
            $data['consolidado'][$estrutura] = $consolidados[$estrutura] ?? null;
            foreach ($respondentes as $respondente) {
                $data['respondentes'][$estrutura][$respondente->id] = $respondente->$estrutura;
            }
        }

        return view('job_descriptor_pdf', $data);
    }

    /**
     * @param object $row
     * @return array
     */
    private function getArr(object $row): array
    {
        $keys = array_keys(get_object_vars($row));
        return array_combine($keys, $keys);
    }
}
