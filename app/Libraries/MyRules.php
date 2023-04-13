<?php

namespace App\Libraries;

use CodeIgniter\I18n\Time;
use Config\Services;
use DateTime;
use Exception;

class MyRules
{

    public function valid_cpf(?string $str): bool
    {
        if (strlen($str) == 0) {
            return true;
        }
        $format1 = preg_match('/^\d{3}\.?\d{3}\.?\d{3}-?\d{2}$/', $str);
        $format2 = preg_match('/^\d{2}\.?\d{3}\.?\d{3}\.\d-?\d{2}$/', $str);
        if (!$format1 && !$format2) {
            return false;
        }
        $cpf = preg_replace('/[^0-9]/i', '', $str);
        if (preg_match('/(\d)\1{10}/', $cpf)) {
            return false;
        }
        for ($checkDigit = 9; $checkDigit < 11; $checkDigit++) {
            for ($sumDigits = 0, $digit = 0; $digit < $checkDigit; $digit++) {
                $sumDigits += $cpf[$digit] * (($checkDigit + 1) - $digit);
            }
            if ($cpf[$digit] != ((10 * $sumDigits) % 11) % 10) {
                return false;
            }
        }
        return true;
    }

    public function valid_cnpj(?string $str): bool
    {
        if (strlen($str) == 0) {
            return true;
        }
        if (!preg_match('/^\d{2}\.?\d{3}\.?\d{3}\/?\d{4}-?\d{2}$/', $str)) {
            return false;
        }
        $cnpj = preg_replace('/[^0-9]/i', '', $str);
        if (preg_match('/(\d)\1{13}/', $cnpj)) {
            return false;
        }
        $weights = [5, 4, 3, 2, 9, 8, 7, 6, 5, 4, 3, 2];
        $sumDigits = 0;
        foreach ($weights as $digit => $weight) {
            $sumDigits += $weight * $cnpj[$digit];
        }
        $rest1 = ($sumDigits % 11);
        $result = strval($rest1 < 2 ? 0 : 11 - $rest1);
        $sumDigits = 0;
        array_unshift($weights, 6);
        foreach ($weights as $digit => $weight) {
            $sumDigits += $weight * $cnpj[$digit];
        }
        $rest2 = ($sumDigits % 11);
        $result .= ($rest2 < 2 ? 0 : 11 - $rest2);
        return $result == substr($cnpj, -2);
    }

    public function valid_rg(?string $str): bool
    {
        if (strlen($str) == 0) {
            return true;
        }
        return preg_match('/^\d{2}\.?\d{3}\.?\d{3}-?\d$/', $str) !== false;
    }

    public function valid_pis(?string $str): bool
    {
        if (strlen($str) == 0) {
            return true;
        }
        if (!preg_match('/^\d{3}\.?\d{5}\.?\d{2}-?\d$/', $str)) {
            return false;
        }
        $pis = preg_replace('/[^0-9]/i', '', $str);
        $weights = [3, 2, 9, 8, 7, 6, 5, 4, 3, 2];
        $sumDigits = 0;
        foreach ($weights as $digit => $weight) {
            $sumDigits += $weight * $pis[$digit];
        }
        $result = 11 - ($sumDigits % 11);
        if ($result === 10 || $result === 11) {
            $result = 0;
        }
        return $result == $pis[-1];
    }

    public function valid_cep(?string $str): bool
    {
        if (strlen($str) == 0) {
            return true;
        }
        if (!preg_match('/^\d{5}-?\d{3}/', $str)) {
            return false;
        }
        $str = preg_replace('/\D/', '', $str);
        $client = Services::curlrequest();
        $response = $client->get('https://viacep.com.br/ws/' . $str . '/json/', ['http_errors' => false]);
        $body = json_decode($response->getBody());
        return !($response->getStatusCode() >= 400 or $body->erro ?? false);
    }

    /**
     * @throws Exception
     */
    public function older_than($str, string $field, array $data): bool
    {
        [$date1, $date2] = $this->castDateTimes($str, $field, $data);
        if (is_bool($date1) or is_bool($date2)) {
            return $date1 !== false and $date2 !== false;
        }
        return $date1->isBefore($date2);
    }

    /**
     * @throws Exception
     */
    public function older_than_equal_to($str, string $field, array $data): bool
    {
        [$date1, $date2] = $this->castDateTimes($str, $field, $data);
        if (is_bool($date1) or is_bool($date2)) {
            return $date1 !== false and $date2 !== false;
        }
        return $date1->isBefore($date2) or $date1->equals($date2);
    }

    /**
     * @throws Exception
     */
    public function younger_than($str, string $field, array $data): bool
    {
        [$date1, $date2] = $this->castDateTimes($str, $field, $data);
        if (is_bool($date1) or is_bool($date2)) {
            return $date1 !== false and $date2 !== false;
        }
        return $date1->isAfter($date2);
    }

    /**
     * @throws Exception
     */
    public function younger_than_equal_to($str, string $field, array $data): bool
    {
        [$date1, $date2] = $this->castDateTimes($str, $field, $data);
        if (is_bool($date1) or is_bool($date2)) {
            return $date1 !== false and $date2 !== false;
        }
        return $date1->isAfter($date2) or $date1->equals($date2);
    }

    /**
     * @throws Exception
     */
    private function castDateTimes($str, string $field, array $data): array
    {
        [$field, $format, $fieldFormat] = array_pad(explode(',', $field), 3, null);
        if (!array_key_exists($field, $data)) {
            return [strlen($str) == 0, false];
        }
        if (strlen($str) == 0 or strlen($data[$field]) == 0) {
            return [true, true];
        }
        $result = [false, false];
        $dateTime1 = DateTime::createFromFormat($format ?: 'Y-m-d', $str);
        $errors1 = DateTime::getLastErrors();
        if ($dateTime1 !== false && empty($errors1['warning_count']) && empty($errors1['error_count'])) {
            $result[0] = Time::createFromInstance($dateTime1);
        }
        $dateTime2 = DateTime::createFromFormat($fieldFormat ?: 'Y-m-d', $data[$field]);
        $errors2 = DateTime::getLastErrors();
        if ($dateTime2 !== false && empty($errors2['warning_count']) && empty($errors2['error_count'])) {
            $result[1] = Time::createFromInstance($dateTime2);
        }
        return $result;
    }
}