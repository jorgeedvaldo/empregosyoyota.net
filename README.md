# Empregos Yoyota

Código do portal [empregosyoyota.net](https://empregosyoyota.net): vagas de emprego (Angola, Brasil, Moçambique e Portugal), artigos, modelos de currículo e um painel de administração. Feito em Laravel e pensado para correr num alojamento partilhado (cPanel), com limites estritos de ligações MySQL e de inodes.

## Stack

| Peça | Versão / pacote |
| --- | --- |
| PHP | 8.0.2 ou superior (a produção usa 8.1) |
| Framework | Laravel 9 |
| Painel de administração | Filament 2 (em `/admin`) |
| Base de dados | MySQL |
| Pesquisa | Laravel Scout + TNTSearch (índice em ficheiro, sem serviço externo) |
| Autenticação da API | Laravel Sanctum (só para `/api/user`) |
| Imagens | Intervention Image |
| Cache e sessões | Ficheiros (`CACHE_DRIVER=file`, `SESSION_DRIVER=file`) |

## O que o site tem

- **Vagas** (`/empregos`, `/empregos/{slug}`, `/{pais}/empregos`, `/categories/{id}`) e **pesquisa** (`/pesquisar`).
- **Artigos** (`/articles`, `/articles/{slug}`) e **modelos de currículo** (`/modelos-de-curriculos`).
- **Landings de SEO** por país e cidade, geradas a partir de `config/landings.php` (cada entrada cria a rota, a página e a entrada no sitemap).
- **Sitemaps** (`/sitemap.xml` e ficheiros por tipo) e **feed RSS** (`/feed`).
- **Ferramentas** de OCR e quiz, biblioteca de documentos legais, cartões de parceiros e o cartão "Siga no Google Notícias" no início das vagas e dos artigos.
- **Painel `/admin`** com vagas, artigos, categorias, currículos, rascunhos, utilizadores e a opção de ligar/desligar os anúncios AdSense.

## Instalação para desenvolvimento

```bash
cp .env.example .env          # preencher DB_* e o resto
composer install
php artisan key:generate
php artisan migrate
php artisan storage:link
php artisan serve
```

Para o painel é preciso um utilizador (`php artisan make:filament-user`). Se a base de dados já tiver vagas, indexe-as para a pesquisa:

```bash
php artisan scout:import "App\Models\Job"
```

Os assets do front-end usam Vite (`npm install` e `npm run build`).

### Testes

```bash
php artisan test
```

Os testes de resiliência e da API usam SQLite temporário, por isso não tocam na base de dados real.

## API

Prefixo `/api`, respostas em JSON.

| Método | Rota | O que faz |
| --- | --- | --- |
| GET | `/api/jobs` | Vagas de Angola, 50 por página |
| GET | `/api/jobs/{id}` | Uma vaga |
| GET | `/api/jobs/all` | Todas as vagas, sem paginação |
| POST | `/api/job/create` | Cria uma vaga como **rascunho** (tabela `drafts`) |
| POST | `/api/category_job/create` | Associa categorias a uma vaga |
| POST | `/api/jobs/upload-image` | Envia a imagem de uma vaga |
| POST | `/api/article/create` | Cria um artigo |
| POST ou PUT | `/api/article/update/{id ou slug}` | Edita um artigo |
| POST | `/api/articles/upload-image` | Envia a imagem de um artigo |

### Editar um artigo

O identificador pode ser o `id` numérico ou o `slug`. Só se alteram os campos enviados; os outros ficam como estão, e o `slug` nunca muda ao editar (o URL do artigo mantém-se estável).

```bash
curl -X POST https://empregosyoyota.net/api/article/update/como-fazer-um-cv \
  -H "Content-Type: application/json" \
  -d '{"title": "Como fazer um CV em 2026"}'
```

Campos aceites: `title`, `description`, `photo`, `country_id`. Devolve 404 se o artigo não existir e 422 se a validação falhar.

> **Atenção:** as rotas de escrita da API não têm autenticação no código. Convém restringi-las no servidor ou acrescentar uma chave antes de as expor a terceiros.

## Tolerância a falhas do MySQL

O alojamento limita o utilizador a 30 ligações simultâneas. Quando o limite é atingido, as páginas públicas continuam a abrir com os últimos dados conhecidos em vez de dar erro 500. Funciona em três camadas:

1. **Cache de dados** (`DatabaseFallbackCache`): um conjunto fixo de chaves (últimas vagas, categorias, contagens, feed), cada uma com cópia normal e cópia de emergência.
2. **Snapshot de emergência** (`EmergencySnapshotService`): um único ficheiro comprimido, `storage/app/emergency/public_backup.json.gz`, com as vagas e artigos mais recentes. É atualizado a cada gravação, depois do commit, e não precisa de cron.
3. **Disjuntor** (`DatabaseCircuitBreaker`): depois de algumas falhas seguidas, os pedidos deixam de tentar ligar-se ao MySQL durante um período e só uma sonda periódica verifica a recuperação.

Se não houver mesmo nada guardado, aparece uma página de indisponibilidade com HTTP 503.

Comandos úteis:

```bash
php artisan resilience:status                # estado do disjuntor, da cache e do snapshot
php artisan resilience:snapshot:rebuild      # reconstrói o snapshot a partir do MySQL (manual)
php artisan resilience:cleanup-legacy        # relata (e, se pedido, remove) ficheiros do antigo cache por URL
```

Variáveis de ambiente opcionais estão comentadas em `.env.example` (`RESILIENCE_*`). A explicação completa está em [`docs/resiliencia-mysql.md`](docs/resiliencia-mysql.md).

## Publicação

Um push para a `main` dispara o workflow `.github/workflows/publicar.yml`, que liga-se por SSH ao alojamento e faz `git pull`. Não instala dependências, não corre migrações e não mexe em caches: esses passos continuam a ser feitos à mão quando são necessários. Depois de publicar, o script indica o que falta fazer (por exemplo `composer install`, `php artisan migrate --force` ou `php artisan config:clear`). Detalhes em [`deploy/README.md`](deploy/README.md).

## Estrutura

```text
app/Http/Controllers/        páginas públicas; api/ tem os endpoints JSON
app/Filament/                painel de administração
app/Services/                cache de dados, snapshot de emergência, disjuntor
app/Console/Commands/        comandos artisan do projeto
config/landings.php          landings de SEO por país e cidade
config/resilience.php        configuração da tolerância a falhas
docs/                        documentação técnica
deploy/                      publicação na hospedagem
tests/                       testes (Feature e Unit)
```

## Licença

O código do projeto segue a licença MIT do Laravel. As respostas da API incluem a atribuição ao autor, Edivaldo Jorge.
