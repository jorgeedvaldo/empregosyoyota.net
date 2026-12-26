<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use App\Models\Job;
use App\Services\DatabaseFallbackCache;
use App\Exceptions\DatabaseUnavailableException;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;


class JobController extends Controller
{
    private function getCountryIdFromCode($country)
    {
        $countries = [
            'ao' => 1,
            'br' => 2,
            'mz' => 3,
            'int' => 4,
            'pt' => 5,
        ];

        return $countries[$country] ?? null;
    }

    public function index(Request $request)
    {
        // First page is served from cache to avoid hitting the database
        if ($request->get('page', 1) == 1) {
            $perPage = 30;
            $cachedJobs = Job::getCachedLatest();

            $jobs = new LengthAwarePaginator(
                $cachedJobs->slice(0, $perPage)->values(),
                Job::getCachedCount(),
                $perPage,
                1,
                ['path' => $request->url(), 'query' => $request->query()]
            );
        } else {
            $jobs = Job::where('country_id', 1)->orderByRaw('id DESC')->paginate(30);
        }

        $categories = Category::getCachedAll();
        return view('jobs', compact('jobs', 'categories'));
    }

    private function getCountryName($country)
    {
        $names = [
            'ao' => 'Angola',
            'br' => 'Brasil',
            'mz' => 'Moçambique',
            'int' => 'Internacional / Remoto',
            'pt' => 'Portugal',
        ];

        return $names[$country] ?? null;
    }

    public function getByCountry($country)
    {
        $countryId = $this->getCountryIdFromCode($country);

        if (!$countryId) {
            abort(404);
        }

        $jobs = Job::where('country_id', $countryId)
            ->orderByRaw('id DESC')
            ->paginate(30);

        $categories = Category::getCachedAll();

        $title = __('Vagas de Emprego :country', ['country' => __($this->getCountryName($country))]);

        return view('jobs', compact('jobs', 'categories', 'country', 'title'));
    }

    public function vagasAngola()
    {
        // Landing SEO. Reaproveita o cache das ultimas vagas de Angola.
        $jobs = Job::getCachedLatest();
        $categories = Category::getCachedAll();

        // Interligacao das provincias de Angola (a partir de config/landings.php)
        $cidadesLinks = [];
        foreach (config('landings') as $c) {
            if (($c['type'] ?? null) === 'city' && ($c['country_id'] ?? null) == 1) {
                $cidadesLinks[] = ['name' => $c['name'], 'url' => url($c['slug'])];
            }
        }

        return view('vagas-de-emprego-em-angola', compact('jobs', 'categories', 'cidadesLinks'));
    }

    public function getById($id)
    {
        try {
            $job = Job::findPublicById($id);

            if (! $job) {
                abort(404);
            }

            $LastArticles = Article::getCachedLatest();
            $LastJobs = Job::getCachedLatest()->reject(function ($value) use ($id) {
                return $value->id == $id;
            })->values();

            $categories = Category::getCachedAll();

            return view('job', compact('job', 'categories', 'LastArticles', 'LastJobs'));
        } catch (DatabaseUnavailableException $e) {
            // MySQL em baixo nao e "pagina inexistente": deixa seguir para
            // o Handler, que responde 503.
            throw $e;
        } catch (Exception $ex) {
            abort(404);
        }
    }

    public function getByCategoryId($id)
    {
        try {
            $categories = Category::getCachedAll();

            $category = Category::with(['jobs' => function ($query) {
                $query->where('country_id', 1)->orderByRaw('id DESC');
            }])->where('id', $id)->firstOrFail();

            $categoryJobs = $category->jobs;
            return view('category', compact('category', 'categoryJobs', 'categories'));
        } catch (DatabaseUnavailableException $e) {
            // MySQL em baixo nao e "pagina inexistente": deixa seguir para
            // o Handler, que responde 503. (Esta pagina nao tem copia de
            // emergencia — nao e uma das listadas em Fase B/E.)
            throw $e;
        } catch (Exception $ex) {
            abort(404);
        }
    }

    public function getBySlug($slug)
    {
        try {
            $job = Job::findPublicBySlug($slug);

            if (! $job) {
                abort(404);
            }

            $LastArticles = Article::getCachedLatest();
            $LastJobs = Job::getCachedLatest()->reject(function ($value) use ($slug) {
                return $value->slug === $slug;
            })->values();

            $categories = Category::getCachedAll();

            return view('job', compact('job', 'categories', 'LastArticles', 'LastJobs'));
        } catch (DatabaseUnavailableException $e) {
            // MySQL em baixo nao e "pagina inexistente": deixa seguir para
            // o Handler, que responde 503.
            throw $e;
        } catch (Exception $ex) {
            abort(404);
        }
    }

    public function getBySlugAMP($slug)
    {
        try {
            $job = Job::with('categories')->where('country_id', 1)->where('slug', $slug)->firstOrFail();

            return view('amp.job', compact('job'));
        } catch (DatabaseUnavailableException $e) {
            // MySQL em baixo nao e "pagina inexistente": deixa seguir para
            // o Handler, que responde 503.
            throw $e;
        } catch (Exception $ex) {
            abort(404);
        }
    }

    /**
     * Quantos ids o indice de texto (TNTSearch) devolve, no maximo, por
     * pesquisa quando SEARCH_DRIVER=tntsearch.
     */
    const SEARCH_MATCH_LIMIT = 1000;

    public function search(Request $request)
    {
        $query = trim((string) $request->input('query'));
        $location = trim((string) $request->input('location'));
        $perPage = 30;

        // A lista so mostra titulo, empresa, provincia e data: nao carrega
        // as descricoes (podem ser grandes) para as 30 vagas da pagina.
        $jobs = Job::query()->select(['id', 'title', 'slug', 'company', 'province', 'created_at']);

        if ($query !== '') {
            if (config('search.driver') === 'tntsearch') {
                // O indice so diz quais correspondem; a ordem e a data.
                $jobs->whereIn('id', Job::search($query)->take(self::SEARCH_MATCH_LIMIT)->keys());
            } else {
                $this->whereMatchesQuery($jobs, $query);
            }
        }

        if ($location !== '') {
            $jobs->where('province', 'LIKE', '%' . $this->escapeLike($location) . '%');
        }

        // Sempre da vaga mais recente para a mais antiga.
        $jobs = $jobs->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate($perPage)
            ->withQueryString();

        $categories = Category::getCachedAll();

        return view('search', compact('categories', 'jobs', 'query', 'location'));
    }

    /**
     * Cada palavra do termo tem de aparecer no titulo, na empresa, na
     * provincia ou na descricao.
     */
    private function whereMatchesQuery($builder, string $query): void
    {
        foreach ($this->searchTerms($query) as $term) {
            $like = '%' . $this->escapeLike($term) . '%';

            $builder->where(function ($q) use ($like) {
                $q->where('title', 'LIKE', $like)
                    ->orWhere('company', 'LIKE', $like)
                    ->orWhere('province', 'LIKE', $like)
                    ->orWhere('description', 'LIKE', $like);
            });
        }
    }

    /**
     * Palavras do termo de pesquisa, sem as de ligacao ("de", "para"...).
     * Se sobrar nada (ex.: "C#" ou so palavras de ligacao), usa o termo
     * inteiro tal como foi escrito.
     */
    private function searchTerms(string $query): array
    {
        $words = preg_split('/[^\p{L}\p{N}]+/u', mb_strtolower($query), -1, PREG_SPLIT_NO_EMPTY);
        $stop = config('search.stopwords', []);

        $terms = array_values(array_unique(array_filter($words, function ($w) use ($stop) {
            return mb_strlen($w) >= 2 && ! in_array($w, $stop, true);
        })));

        if ($terms === []) {
            return [mb_strtolower($query)];
        }

        return array_slice($terms, 0, (int) config('search.max_terms', 6));
    }

    /** Escapa % _ e \ para o LIKE tratar o texto do utilizador literalmente. */
    private function escapeLike(string $value): string
    {
        return str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $value);
    }

    public function feedGenerator()
    {
        // Feed com vagas (Angola, Brasil e Mocambique) e artigos, ordenados
        // por data. Em cache 30 min (invalidado ao criar/editar vaga ou artigo).
        $items = app(DatabaseFallbackCache::class)->remember('rss_feed_items', 1800, function () {
            $jobs = Job::orderByRaw('id DESC')->limit(500)->get()->map(function ($job) {
                return [
                    'title' => $job->title,
                    'url' => url('/empregos/' . $job->slug),
                    'description' => $job->description,
                    'pubDate' => optional($job->created_at)->format(DATE_ATOM),
                    'sort' => optional($job->created_at)->timestamp ?? 0,
                    'guid' => url('/empregos/' . $job->slug),
                    'categories' => ['Emprego'],
                ];
            });

            $articles = Article::where('country_id', 1)->orderByRaw('id DESC')->limit(300)->get()->map(function ($article) {
                return [
                    'title' => $article->title,
                    'url' => url('/articles/' . $article->slug),
                    'description' => $article->description,
                    'pubDate' => optional($article->created_at)->format(DATE_ATOM),
                    'sort' => optional($article->created_at)->timestamp ?? 0,
                    'guid' => url('/articles/' . $article->slug),
                    'categories' => ['Artigo'],
                ];
            });

            return $jobs->concat($articles)->sortByDesc('sort')->take(500)->values();
        });

        return response()->view('xml.feed', compact('items'))->header('Content-Type', 'text/xml');
    }
}
