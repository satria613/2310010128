<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Hello_model extends CI_Model
{

    public function hello_nim()
    {
        return "Hello Perkenalkan saya 2310010128";  
    }

    public function hello_mvc()
    {
        return "ini menggunakan MVC buatan 2310010128";
    }
}