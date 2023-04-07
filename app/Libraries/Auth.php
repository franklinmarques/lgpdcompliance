<?php

namespace App\Libraries;

use App\Entities\AuthEntityInterface;
use App\Entities\User;
use App\Enums\UserStatusEnum;
use App\Models\SystemAccessModel;
use App\Models\TemporaryFileModel;
use App\Models\AuthModel;
use App\Models\AuthModelInterface;
use App\Models\UserModel;
use CodeIgniter\HTTP\RedirectResponse;
use Config\Services;
use ReflectionException;

class Auth
{
    private static string $salt = '@#d13g0tr1nd4d3!';
    public readonly AuthEntityInterface|null $user;
    public readonly User|null $company;
    public readonly User|null $system;
    private string $error;

    /**
     * @throws ReflectionException
     */
    public function __construct(array $credentials = [])
    {
        if ($credentials) {
            $email = $credentials['email'] ?? null;
            $password = $this->encryptPassword($credentials['password']);
            $this->user = AuthModel::factory($email, $password);
        } elseif (session()->has('logado')) {
            $this->user = AuthModel::getLoggedUser();
        } else {
            $this->user = null;
            return;
        }
        $this->company = AuthModel::company($this->user);
        $this->system = (new UserModel)->where('email', env('app.mail.admin'))->first();
    }

    public function encryptPassword($humanPassword = ''): ?string
    {
        return strlen($humanPassword) > 0 ? md5(self::$salt . $humanPassword) : null;
    }

    public function check(): bool
    {
        return session()->has('logged');
    }

    public function guest(): bool
    {
        return !$this->check();
    }

    public function user(): AuthEntityInterface|array|null
    {
        return $this->user;
    }

    public function id()
    {
        return $this->user->id ?? null;
    }

    public function validate(?string $email = null, ?string $password = null): bool
    {
        return true;
    }

    public function hasUser(): bool
    {
        return !is_null($this->user);
    }

    public function attempt(array $credentials = [], $remember = false): bool
    {
        return true;
    }

    public function once(array $credentials = [])
    {

    }

    /**
     * @throws ReflectionException
     */
    public function login(): bool
    {
        if (!$this->user) {
            $this->error = 'Nome de usuário/senha inválidos';
            return false;
        }
        if (!$this->company) {
            $this->error = 'Empresa não encontrada';
            return false;
        }
        if ($this->user->status == UserStatusEnum::DESLIGADO || $this->company->status == UserStatusEnum::DESLIGADO) {
            if ($this->user->id_empresa) {
                $this->error = 'Acesso inativo temporariamente.<br/>Favor contatar o gestor da plataforma.<br/>E-mail: <a href="' . $this->company->email . '">' . $this->company->email . '</a>';
            } else {
                $emailContact = env('app.mail.contact');
                $this->error = 'Acesso inativo temporariamente.<br/>Favor contatar o administrador da plataforma.<br/>E-mail: <a href="' . $emailContact . '">' . $emailContact . '</a>';
            }
            return false;
        }
        if ($this->user->id_empresa) {
            $this->user->cabecalho = $this->company->cabecalho;
            $this->user->logomarca = $this->company->foto;
            $this->user->url = $this->company->url;

            if (strlen($this->user->foto) == 0) {
                $this->user->cabecalho = $this->system->cabecalho;
                $this->user->logomarca = $this->system->foto;
            }
        } else {
            if ($this->user->tipo === 'administrador') {
                $this->user->id_empresa = $this->system->id;
            } else {
                $this->user->id_empresa = $this->company->id;
            }
            $this->user->logomarca = $this->user->foto;
        }
        $ultimoLog = $this->getLastLog($this->user);
        $this->createSession();
        $this->createLog($ultimoLog);
        $this->clearTempFiles();
        return true;
    }

    public function loginUsingId($id, $remember = false)
    {

    }

    public function onceUsingId($id)
    {

    }

    public function viaRemember()
    {

    }

    /**
     * @throws ReflectionException
     */
    public function logout(): RedirectResponse
    {
        $url = session()->get('url');
        $this->finalizeLog();
        $this->clearTempFiles();
        $this->destroySession();
        return redirect()->to(site_url('login'));
    }

    public function errors(): string
    {
        return $this->error;
    }

    private function createSession(): void
    {
        session()->set([
            'id' => $this->user->id,
            'empresa' => $this->user->id_empresa,
            'nome' => $this->user->nome,
            'tipo' => $this->user->tipo,
            'url' => $this->user->url,
            'nivel' => $this->user->nivel_acesso,
            'email' => $this->user->email,
            'cabecalho' => $this->user->cabecalho,
            'logomarca' => $this->user->logomarca,
            'foto' => $this->user->foto,
            'foto_descricao' => $this->user->foto_descricao ?? null,
            'depto' => $this->user->id_depto ?? null,
            'area' => $this->user->id_area ?? null,
            'setor' => $this->user->id_setor ?? null,
            'cargo' => $this->user->id_cargo ?? null,
            'funcao' => $this->user->id_funcao ?? null,
            'logado' => true,
            'id_log' => null,
            'hash_acesso' => $this->user->hash_acesso ? json_encode($this->user->hash_acesso, true) : [],
            'KCFINDER' => [
                'disabled' => false,
                'uploadURL' => "upload/{$this->user->id}",
                'uploadDir' => '',
            ],
        ]);
        session()->setFlashdata('scheduler', true);
        session()->setFlashdata('recolher_menu', $this->user->recolher_menu ?? null);
        session()->setFlashdata('pagina_inicial', $this->user->pagina_inicial ?? null);
    }

    public function updateSession($data): void
    {
        if (session()->has('logado')) {
            session()->set([
                'nome' => $data->nome,
                'tipo' => $data->tipo,
                'nivel' => $data->nivel_acesso,
                'email' => $data->email,
                'cabecalho' => $data->cabecalho,
                'logomarca' => $data->logomarca,
                'foto' => $data->foto,
                'foto_descricao' => $data->foto_descricao ?? null,
                'depto' => $data->id_depto ?? null,
                'area' => $data->id_area ?? null,
                'setor' => $data->id_setor ?? null,
                'cargo' => $data->id_cargo ?? null,
                'funcao' => $data->id_funcao ?? null,
                'hash_acesso' => $data->hash_acesso ? json_decode($data->hash_acesso, true) : [],
            ]);
        }
    }

    public function destroySession(): void
    {
        session()->has('logado') ? session()->destroy() : session()->stop();
    }

    public function getLastLog($oldData)
    {
        $request = Services::request();
        $idUsuario = $oldData->id ?? null;
        if (session()->has('logado')) {
            return (new SystemAccessModel)
                ->select('id, id_usuario, endereco_ip, agente_usuario')
                ->where('id_usuario', $idUsuario)
                ->where('endereco_ip', $request->getIPAddress())
                ->where('agente_usuario', $request->getUserAgent())
                ->orderBy('id', 'desc')
                ->first()
                ->toArray();
        }
        return [
            'id' => null,
            'id_usuario' => $idUsuario,
            'endereco_ip' => null,
            'agente_usuario' => null,
        ];
    }

    /**
     * @throws ReflectionException
     */
    public function createLog(array $oldData = []): void
    {
        $request = Services::request();
        $data = [
            'id_usuario' => session('id'),
            'tipo' => session('tipo'),
            'data_acesso' => date('Y-m-d H:i:s'),
            'endereco_ip' => $request->getIPAddress(),
            'agente_usuario' => $request->getUserAgent(),
            'id_sessao' => session_id(),
        ];
        $acessoSistemaModel = new SystemAccessModel;
        if ($data['id_usuario'] == $oldData['id_usuario'] and
            $data['endereco_ip'] == $oldData['endereco_ip'] and
            $data['agente_usuario'] == $oldData['agente_usuario']) {

            $oldData['data_acesso'] = $data['data_acesso'];
            $oldData['data_atualizacao'] = null;
            $oldData['data_saida'] = null;
            $oldData['id_sessao'] = $data['id_sessao'];
            $acessoSistemaModel->update($data['id_usuario'], $oldData);
            session()->set('id_log', $oldData['id']);
        } else {
            $lastInsertId = $acessoSistemaModel->insert($data);
            session()->set('id_log', $lastInsertId);
        }
    }

    /**
     * @throws ReflectionException
     */
    public function finalizeLog(): void
    {
        $acessoSistemaModel = new SystemAccessModel;
        $acessoSistema = $acessoSistemaModel
            ->select('id')
            ->where('id_usuario', session('id'))
            ->orderBy('id', 'desc')
            ->first();
        if ($acessoSistema) {
            $acessoSistemaModel->update($acessoSistema->id, ['data_saida' => date('Y-m-d H:i:s')]);
        }
    }

    public function clearTempFiles(): void
    {
        if (session()->has('logado') and session('tipo') !== 'candidato') {
            $arquivoTempModel = new TemporaryFileModel;
            $arquivoTemp = $arquivoTempModel->where('id_usuario', session('id'))->first();
            if ($arquivoTemp) {
                $arquivoTempModel->delete($arquivoTemp->id);
            }
        }
    }
}