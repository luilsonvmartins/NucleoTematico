# APAS Sobradinho - Incremento 1

Funcionalidade: cadastro e divulgação de animais (RF01, RF02 e RF04).

## Requisitos
PHP 8.2+ e Composer.

## Instalação
    bash instalar.sh

Manual (qualquer sistema):
1. `composer create-project laravel/laravel apas-sobradinho`
2. Copie o conteúdo de `arquivos/` para dentro de `apas-sobradinho/`, substituindo.
3. Em `apas-sobradinho/`: `php artisan migrate --seed`, `php artisan storage:link`, `php artisan serve`

Abra http://127.0.0.1:8000 (cadastro em /animais/novo).

## Atenção
Ainda não há login: qualquer visitante consegue cadastrar. Use apenas localmente.
