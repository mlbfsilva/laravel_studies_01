<?php

namespace App\Http\Controllers;

abstract class Controller
{
    public function cleanUpperCaseString($string)
    {
        //remover os espaços em branco no iício e fim de uma string
        // converter a string para uppercase (maiúscukas)
        return strtoupper(trim($string)); 
    }
}
