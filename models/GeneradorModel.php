<?php
class GeneradorModel {
    private const MINUSCULAS  = 'abcdefghijklmnopqrstuvwxyz';
    private const MAYUSCULAS  = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    private const NUMEROS     = '0123456789';
    private const SIMBOLOS    = '!@#$%^&*()_+-=[]{}|;:,.<>?';

    public function generar(int $longitud, bool $mayus, bool $nums, bool $simbolos): array {
        $chars = self::MINUSCULAS;
        if ($mayus)    $chars .= self::MAYUSCULAS;
        if ($nums)     $chars .= self::NUMEROS;
        if ($simbolos) $chars .= self::SIMBOLOS;

        $password = '';
        $max = strlen($chars) - 1;
        for ($i = 0; $i < $longitud; $i++) {
            $password .= $chars[random_int(0, $max)];
        }

        return [
            'password'  => $password,
            'longitud'  => $longitud,
            'fortaleza' => $this->evalFortaleza($longitud, $mayus, $nums, $simbolos),
        ];
    }

    private function evalFortaleza(int $lon, bool $mayus, bool $nums, bool $sim): string {
        $score = 0;
        if ($lon >= 8)  $score++;
        if ($lon >= 12) $score++;
        if ($lon >= 16) $score++;
        if ($mayus)     $score++;
        if ($nums)      $score++;
        if ($sim)       $score++;

        return match(true) {
            $score <= 2 => 'débil',
            $score <= 4 => 'media',
            default     => 'fuerte',
        };
    }
}
