<?php

// Impede que o navegador leia um texto como código
function e(string|int|null $valor): string 
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}

// Proteção contra CSRF (cross-site request forgery)
// Incluir dentro de todo <form>

// Retorna o <input> oculto com o token CSRF
function campo_csrf(): string 
{
    return '<input type="hidden" name="csrf" vaule="' . token_csrf(). '">';
}


//gerar token CRSF 
function token_csrf(): string 
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

//validar token CSRF
Function validar_csrf(): void 
{
    if (!hash_equals(token_csrf(), post('csrf'))) {
        http_response_code(403);
        exit('Requisição invalida. Volte, atualize a pagina e tente novamente.');
    }
}