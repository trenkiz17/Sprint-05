# FalaQ · Perguntas para eventos

Aplicação acadêmica em Laravel 12 para organizar eventos e receber perguntas dos participantes. A página de cada evento mostra dez perguntas por vez, da mais recente à mais antiga.

## Executar localmente

Use PHP 8.2 ou superior, Composer, Node.js e o driver SQLite. Na raiz de uma cópia nova, configure um banco local vazio.

```sh
composer install
cp .env.example .env
php artisan key:generate
php -r "if (!file_exists('database/database.sqlite')) touch('database/database.sqlite');"
php artisan migrate --seed
npm ci
npm run build
php artisan serve
```

## Como conferir a paginação

Abra um evento com mais de dez perguntas, avance à segunda página e volte à primeira. Confira o evento, a ordem de criação e se as perguntas não se repetem entre páginas. Em caso de empate de horário, o identificador maior aparece primeiro.

## Busca nas salas

Pesquise um título na página de eventos ou procure uma palavra nas perguntas de uma sala. O filtro é conservado ao avançar e voltar nas páginas. **Limpar** retorna à lista completa. Cada página mostra até 12 eventos ou 10 perguntas.

[Controlador de eventos](app/Http/Controllers/EventoController.php) · [Página de perguntas](resources/views/eventos/show.blade.php) · [Rotas](routes/web.php)
