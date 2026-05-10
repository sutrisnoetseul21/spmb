<?php

namespace App\Traits;

use Illuminate\Support\Facades\Session;

trait HasMathCaptcha
{
    protected function generateMathCaptcha()
    {
        $num1 = rand(1, 10);
        $num2 = rand(1, 10);
        $operators = ['+', '-', '*'];
        $operator = $operators[array_rand($operators)];

        switch ($operator) {
            case '+':
                $answer = $num1 + $num2;
                break;
            case '-':
                // Ensure positive result for simplicity
                if ($num1 < $num2) {
                    $temp = $num1;
                    $num1 = $num2;
                    $num2 = $temp;
                }
                $answer = $num1 - $num2;
                break;
            case '*':
                $answer = $num1 * $num2;
                break;
        }

        Session::put('math_captcha_answer', $answer);

        return "{$num1} {$operator} {$num2} = ?";
    }

    protected function verifyMathCaptcha($input)
    {
        $answer = Session::get('math_captcha_answer');
        Session::forget('math_captcha_answer');

        return $input !== null && (int)$input === (int)$answer;
    }
}
