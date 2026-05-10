<?php

namespace App\Traits;

use Illuminate\Support\Facades\Session;

trait HasMathCaptcha
{
    protected function generateMathCaptcha()
    {
        // If question already exists in session, return it (to prevent mismatch on re-renders)
        if (session()->has('math_captcha_question') && session()->has('math_captcha_answer')) {
            return session('math_captcha_question');
        }

        $num1 = rand(1, 10);
        $num2 = rand(1, 10);
        $operators = ['+', '-', '*'];
        $operator = $operators[array_rand($operators)];

        switch ($operator) {
            case '+':
                $answer = $num1 + $num2;
                break;
            case '-':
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

        $question = "{$num1} {$operator} {$num2} = ?";
        
        session()->put('math_captcha_answer', $answer);
        session()->put('math_captcha_question', $question);
        session()->save(); // Force save session

        return $question;
    }

    protected function verifyMathCaptcha($input)
    {
        $answer = session('math_captcha_answer');
        
        // Always forget after verification attempt to prevent replay
        session()->forget(['math_captcha_answer', 'math_captcha_question']);
        session()->save();

        return $input !== null && trim($input) !== '' && (int)$input === (int)$answer;
    }
}
