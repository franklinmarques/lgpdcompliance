<?php

namespace App\Models;

use App\Entities\AuthEntityInterface;
use App\Entities\Candidate;
use App\Entities\EadClient;
use App\Entities\UserRecruitment;
use App\Entities\User;
use App\Libraries\Auth;
use CodeIgniter\Model;
use JetBrains\PhpStorm\ArrayShape;
use JetBrains\PhpStorm\ExpectedValues;
use ReflectionException;

class AuthModel extends Model
{
    protected $afterUpdate = ['updateSession'];
    /**
     * @var mixed|null
     */
    private mixed $errors = null;

    protected function updateSession(#[ArrayShape([
        'id' => 'int',
        'data' => 'array',
        'result' => 'bool'
    ])] array $data = []): array
    {
        $auth = new Auth;
        if (is_a($auth->user, static::class) and $data['id'] == $auth->user->id) {
            $auth->updateSession($data['data']);
        }
        return $data;
    }

    public static function factory(?string $email = null, ?string $password = null): object|array|null
    {
        if ($row = (new UserModel)->getByCredentials($email, $password)) {
            return $row;
        }
        if ($row = (new UserRecruitmentModel)->getByCredentials($email, $password)) {
            return $row;
        }
        if ($row = (new EadClientModel)->getByCredentials($email, $password)) {
            return $row;
        }
        if ($row = (new CandidateModel)->getByCredentials($email, $password)) {
            return $row;
        }
        return null;
    }

    public static function getLoggedUser(): object|array|null
    {
        if ($row = (new UserModel)->getBySession()) {
            return $row;
        }
        if ($row = (new UserRecruitmentModel)->getBySession()) {
            return $row;
        }
        if ($row = (new EadClientModel)->getBySession()) {
            return $row;
        }
        if ($row = (new CandidateModel)->getBySession()) {
            return $row;
        }
        return null;
    }

    public static function company(?AuthEntityInterface $authEntity = null): array|User|null
    {
        if (is_null($authEntity)) {
            return null;
        }
        return match (get_class($authEntity)) {
            User::class => (new UserModel)->getCompany($authEntity),
            UserRecruitment::class => (new UserRecruitmentModel)->getCompany($authEntity),
            EadClient::class => (new EadClientModel)->getCompany($authEntity),
            Candidate::class => (new CandidateModel)->getCompany($authEntity),
            default => null,
        };
    }

    public function getCompany(#[ExpectedValues([
        Candidate::class,
        EadClient::class,
        UserRecruitment::class,
        User::class
    ])] AuthEntityInterface $authEntity): array|User|null
    {
        return (new UserModel)->find($authEntity->id_empresa);
    }

    public function validate(#[ExpectedValues([
        Candidate::class,
        EadClient::class,
        UserRecruitment::class,
        User::class
    ])] $data): bool
    {
        if (self::class !== static::class) {
            return parent::validate($data);
        }
        if (is_null($model = $this->getInstance($data))) {
            return false;
        }
        if (empty($changedData = $data->toArray(true))) {
            return true;
        }
        return $model->validate($changedData);
    }

    /**
     * @throws ReflectionException
     */
    public function save(#[ExpectedValues([
        Candidate::class,
        EadClient::class,
        UserRecruitment::class,
        User::class
    ])] $data): bool
    {
        if (self::class !== static::class) {
            return parent::save($data);
        }
        if (is_null($model = $this->getInstance($data))) {
            return false;
        }
        if (empty($changedData = $data->toArray(true))) {
            return true;
        }
        return $model->update($data->id, $changedData);
    }

    private function getInstance($data): UserModel|EadClientModel|CandidateModel|UserRecruitmentModel|null
    {
        $model = match (get_class($data)) {
            User::class => new UserModel,
            UserRecruitment::class => new UserRecruitmentModel,
            EadClient::class => new EadClientModel,
            Candidate::class => new CandidateModel,
            default => null,
        };
        if (!is_null($model)) {
            $this->validation = $model->validation;
            if ($this->validationRules) {
                $model->cleanValidationRules = $this->cleanValidationRules;
                $model->skipValidation = $this->skipValidation;
                $model->validationRules = $this->validationRules;
                $model->validationMessages = $this->validationMessages;
            }
        }
        return $model;
    }
}
