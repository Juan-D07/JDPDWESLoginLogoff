<?php

interface UsuarioDB{
    public function validarUsuario(string $codUsuario, string $password):string;
    
}