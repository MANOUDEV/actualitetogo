<?php

namespace App\Http\Controllers\Api\Web\Frontoffice;

use App\Http\Controllers\Api\BaseController;
use App\Models\Author;
use App\Models\Category;
use App\Models\Publication;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\View\View;

class OneSlugController extends BaseController
{
    private const CATEGORIES_PER_PAGE = 12;
    private const PUBLICATIONS_PER_PAGE = 12;
    private const MAX_SEARCH_LENGTH = 100;
    private const MAX_PAGE = 10000;
    private const SEARCH_POSTS_PER_PAGE = 12;
    private const SEARCH_POSTS_FEATURED_PER_PAGE = 12;
    private const SEARCH_POST_MAX_LENGTH = 100;
    private const SEARCH_POST_MAX_PAGE = 10000;

    private function about(): View
    {
        $users = User::with('role')
            ->where('is_active', true)
            ->where('role_id', '!=', 3)
            ->orderBy('registered_at', 'asc')
            ->get();

        return view('oneSlugPage.about', compact('users'));
    }

    private function searchPost(Request $request): View|JsonResponse
    {
        $validated = $request->validate([
            'search' => [
                'nullable',
                'string',
                'max:' . self::SEARCH_POST_MAX_LENGTH,
            ],
            'page' => [
                'nullable',
                'integer',
                'min:1',
                'max:' . self::SEARCH_POST_MAX_PAGE,
            ],
        ]);

        $search = trim($validated['search'] ?? '');

        if ($this->isSearchPostLimited($request, $search)) {
            $retryAfter = $this->searchPostRetryAfter($request);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Trop de recherches effectuées. Veuillez patienter avant de réessayer.',
                    'retry_after' => $retryAfter,
                ], 429, [
                    'Retry-After' => (string) $retryAfter,
                ]);
            }

            abort(429);
        }

        $this->registerSearchPost($request, $search);

        $publicationsQuery = Publication::query()
            ->where('status', 'publish')
            ->with([
                'author',
                'coverMedia',
                'publicationType',
            ])
            ->when($search !== '', function ($query) use ($search) {
                $term = '%' . addcslashes($search, '\\%_') . '%';

                $query->where(function ($query) use ($term) {
                    $query->where('title', 'like', $term)
                        ->orWhere('short_title', 'like', $term)
                        ->orWhere('slug', 'like', $term)
                        ->orWhereHas('categories', function ($categoryQuery) use ($term) {
                            $categoryQuery->where('name', 'like', $term)
                                ->orWhere('slug', 'like', $term);
                        })
                        ->orWhereHas('tags', function ($tagQuery) use ($term) {
                            $tagQuery->where('name', 'like', $term)
                                ->orWhere('slug', 'like', $term);
                        })
                        ->orWhereHas('author', function ($authorQuery) use ($term) {
                            $authorQuery->where('author_name', 'like', $term)
                                ->where('is_active', true);
                        });
                });
            })
            ->orderByDesc('published_at')
            ->orderByDesc('id');

        $publications = $publicationsQuery
            ->paginate(
                $search === ''
                    ? self::SEARCH_POSTS_FEATURED_PER_PAGE
                    : self::SEARCH_POSTS_PER_PAGE
            )
            ->withQueryString();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'search' => $search,
                'is_featured' => $search === '',
                'data' => $publications->getCollection()
                    ->map(function ($publication) {
                        return [
                            'title' => $publication->short_title ?: $publication->title,
                            'slug' => $publication->slug,
                            'excerpt' => $publication->excerpt ?: $publication->short_content,
                            'image_url' => $publication->coverMedia?->file_url,
                            'image_alt' => $publication->coverMedia?->alt_text,
                            'author_name' => $publication->author?->author_name,
                            'publication_type' => $publication->publicationType?->name,
                            'published_at' => $publication->published_at
                                ? $publication->published_at->translatedFormat('d M Y')
                                : null,
                            'url' => url('/' . $publication->slug),
                        ];
                    })
                    ->values(),
                'pagination' => [
                    'current_page' => $publications->currentPage(),
                    'last_page' => $publications->lastPage(),
                    'per_page' => $publications->perPage(),
                    'total' => $publications->total(),
                    'next_page_url' => $publications->nextPageUrl(),
                    'previous_page_url' => $publications->previousPageUrl(),
                ],
            ]);
        }

        return view('oneSlugPage.search-post', compact(
            'publications',
            'search'
        ));
    }

    private function isSearchPostLimited(
        Request $request,
        string $search
    ): bool {
        if (!$request->expectsJson() && $search === '') {
            return false;
        }

        $ip = $this->searchPostIp($request);

        $minuteLimit = max(
            1,
            (int) config('authentication.rate_limits.search_post_per_minute', 20)
        );

        $hourLimit = max(
            1,
            (int) config('authentication.rate_limits.search_post_per_hour', 100)
        );

        $minuteKey = 'search-post:minute:' . $ip;
        $hourKey = 'search-post:hour:' . $ip;

        return RateLimiter::tooManyAttempts($minuteKey, $minuteLimit)
            || RateLimiter::tooManyAttempts($hourKey, $hourLimit);
    }

    private function registerSearchPost(
        Request $request,
        string $search
    ): void {
        if (!$request->expectsJson() && $search === '') {
            return;
        }

        $ip = $this->searchPostIp($request);

        RateLimiter::hit('search-post:minute:' . $ip, 60);
        RateLimiter::hit('search-post:hour:' . $ip, 3600);
    }

    private function searchPostRetryAfter(Request $request): int
    {
        $ip = $this->searchPostIp($request);

        return max(
            RateLimiter::availableIn('search-post:minute:' . $ip),
            RateLimiter::availableIn('search-post:hour:' . $ip)
        );
    }

    private function searchPostIp(Request $request): string
    {
        return hash('sha256', $request->ip() ?? 'unknown');
    }

    private function categories(Request $request): View|JsonResponse
    {
        $validated = $request->validate([
            'search' => [
                'nullable',
                'string',
                'max:' . self::MAX_SEARCH_LENGTH,
            ],
            'page' => [
                'nullable',
                'integer',
                'min:1',
                'max:' . self::MAX_PAGE,
            ],
        ]);

        $search = trim($validated['search'] ?? '');

        if ($this->isCategoriesSearchLimited($request, $search)) {
            $retryAfter = $this->categoriesSearchRetryAfter($request);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Trop de recherches effectuées. Veuillez patienter avant de réessayer.',
                    'retry_after' => $retryAfter,
                ], 429, [
                    'Retry-After' => (string) $retryAfter,
                ]);
            }

            abort(429);
        }

        $this->registerCategoriesSearch($request, $search);

        $categories = Category::query()
            ->where('is_active', true)
            ->withCount([
                'publications as publications_count' => function ($query) {
                    $query->where('status', 'publish');
                },
            ])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', '%' . $search . '%')
                        ->orWhere('slug', 'like', '%' . $search . '%');

                    $publicationCount = filter_var(
                        $search,
                        FILTER_VALIDATE_INT,
                        [
                            'options' => [
                                'min_range' => 0,
                            ],
                        ]
                    );

                    if ($publicationCount !== false) {
                        $query->orWhereHas(
                            'publications',
                            function ($publicationQuery) {
                                $publicationQuery->where('status', 'publish');
                            },
                            '=',
                            $publicationCount
                        );
                    }
                });
            })
            ->orderByDesc('publications_count')
            ->orderBy('name', 'asc')
            ->paginate(self::CATEGORIES_PER_PAGE)
            ->withQueryString();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'data' => $categories->getCollection()
                    ->map(function ($category) {
                        return [
                            'name' => $category->name,
                            'slug' => $category->slug,
                            'description' => $category->description,
                            'publications_count' => (int) $category->publications_count,
                            'url' => url('/' . $category->slug),
                        ];
                    })
                    ->values(),
                'pagination' => [
                    'current_page' => $categories->currentPage(),
                    'last_page' => $categories->lastPage(),
                    'per_page' => $categories->perPage(),
                    'total' => $categories->total(),
                    'next_page_url' => $categories->nextPageUrl(),
                    'previous_page_url' => $categories->previousPageUrl(),
                ],
            ]);
        }

        return view('oneSlugPage.categories', compact(
            'categories',
            'search'
        ));
    }

    private function isCategoriesSearchLimited(
        Request $request,
        string $search
    ): bool {
        if (!$request->expectsJson() && $search === '') {
            return false;
        }

        $ip = $this->categoriesSearchIp($request);

        $minuteLimit = max(
            1,
            (int) config(
                'authentication.rate_limits.categories_search_per_minute',
                20
            )
        );

        $hourLimit = max(
            1,
            (int) config(
                'authentication.rate_limits.categories_search_per_hour',
                100
            )
        );

        $minuteKey = 'categories-search:minute:' . $ip;
        $hourKey = 'categories-search:hour:' . $ip;

        return RateLimiter::tooManyAttempts($minuteKey, $minuteLimit)
            || RateLimiter::tooManyAttempts($hourKey, $hourLimit);
    }

    private function registerCategoriesSearch(
        Request $request,
        string $search
    ): void {
        if (!$request->expectsJson() && $search === '') {
            return;
        }

        $ip = $this->categoriesSearchIp($request);

        RateLimiter::hit(
            'categories-search:minute:' . $ip,
            60
        );

        RateLimiter::hit(
            'categories-search:hour:' . $ip,
            3600
        );
    }

    private function categoriesSearchRetryAfter(Request $request): int
    {
        $ip = $this->categoriesSearchIp($request);

        return max(
            RateLimiter::availableIn('categories-search:minute:' . $ip),
            RateLimiter::availableIn('categories-search:hour:' . $ip)
        );
    }

    private function categoriesSearchIp(Request $request): string
    {
        return hash('sha256', $request->ip() ?? 'unknown');
    }

    private function category(string $slug): View
    {
        $category = Category::query()
            ->where('slug', $slug)
            ->where('is_active', true)
            ->withCount([
                'publications as publications_count' => function ($query) {
                    $query->where('status', 'publish');
                },
            ])
            ->firstOrFail();

        $publications = $category->publications()
            ->where('status', 'publish')
            ->with([
                'author',
                'coverMedia',
                'publicationType',
            ])
            ->orderByDesc('published_at')
            ->orderByDesc('publications.id')
            ->paginate(self::PUBLICATIONS_PER_PAGE)
            ->withQueryString();

        return view('oneSlugPage.category', compact(
            'category',
            'publications'
        ));
    }

    private function publicationOrCategory(string $slug): View
    {
        $publication = Publication::query()
            ->where('slug', $slug)
            ->where('status', 'publish')
            ->with([
                'author',
                'coverMedia',
                'publicationType',
                'categories',
                'tags',
            ])
            ->first();

        if ($publication) {
            return $this->publication($publication);
        }

        return $this->category($slug);
    }

    private function publication(Publication $publication): View
    {
        $publication->loadMissing([
            'mediaFiles',
            'coverMedia',
            'author',
            'publicationType',
            'categories',
            'tags',
        ]);

        $previousQuery = Publication::query()
            ->where('status', 'publish')
            ->where('id', '!=', $publication->id);

        $nextQuery = Publication::query()
            ->where('status', 'publish')
            ->where('id', '!=', $publication->id);

        if ($publication->published_at) {
            $previousQuery->where(function ($query) use ($publication) {
                $query->where('published_at', '<', $publication->published_at)
                    ->orWhere(function ($query) use ($publication) {
                        $query->where('published_at', $publication->published_at)
                            ->where('id', '<', $publication->id);
                    })
                    ->orWhereNull('published_at');
            });

            $nextQuery->where(function ($query) use ($publication) {
                $query->where('published_at', '>', $publication->published_at)
                    ->orWhere(function ($query) use ($publication) {
                        $query->where('published_at', $publication->published_at)
                            ->where('id', '>', $publication->id);
                    });
            });
        } else {
            $previousQuery->whereNull('published_at')
                ->where('id', '<', $publication->id);

            $nextQuery->whereNull('published_at')
                ->where('id', '>', $publication->id);
        }

        $previousPublication = $previousQuery
            ->with(['author', 'coverMedia'])
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->first();

        $nextPublication = $nextQuery
            ->with(['author', 'coverMedia'])
            ->orderBy('published_at')
            ->orderBy('id')
            ->first();

        $featuredPublications = Publication::query()
            ->where('status', 'publish')
            ->where('id', '!=', $publication->id)
            ->with(['author', 'coverMedia'])
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit(6)
            ->get();

        $categoryIds = $publication->categories->pluck('id');

        $relatedQuery = Publication::query()
            ->where('status', 'publish')
            ->where('id', '!=', $publication->id);

        if ($categoryIds->isNotEmpty()) {
            $relatedQuery->whereHas('categories', function ($query) use ($categoryIds) {
                $query->whereIn('categories.id', $categoryIds);
            });
        } elseif ($publication->publication_type_id) {
            $relatedQuery->where('publication_type_id', $publication->publication_type_id);
        } else {
            $relatedQuery->whereRaw('1 = 0');
        }

        $relatedPublications = $relatedQuery
            ->with([
                'author',
                'coverMedia',
                'publicationType',
                'categories',
            ])
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit(9)
            ->get();

        $readAlsoPublication = $relatedPublications->first();

        [$contentBeforeReadAlso, $contentAfterReadAlso] = $this->splitPublicationContent(
            $publication->content ?? ''
        );

        return view('oneSlugPage.publication', compact(
            'publication',
            'previousPublication',
            'nextPublication',
            'featuredPublications',
            'relatedPublications',
            'readAlsoPublication',
            'contentBeforeReadAlso',
            'contentAfterReadAlso'
        ));
    }

    private function splitPublicationContent(string $html): array
    {
        $html = trim($html);

        if ($html === '') {
            return ['', ''];
        }

        $totalWords = $this->countPublicationWords($html);

        if ($totalWords < 2) {
            return [$html, ''];
        }

        $targetWords = (int) floor($totalWords / 2);

        $previousLibxmlState = libxml_use_internal_errors(true);

        try {
            $dom = new \DOMDocument('1.0', 'UTF-8');

            $loaded = $dom->loadHTML(
                '<?xml encoding="UTF-8"><div id="publication-content-root">' . $html . '</div>',
                LIBXML_HTML_NOIMPLIED
                    | LIBXML_HTML_NODEFDTD
                    | LIBXML_NONET
            );

            if (!$loaded) {
                return [$html, ''];
            }

            $xpath = new \DOMXPath($dom);
            $root = $xpath->query('//*[@id="publication-content-root"]')->item(0);

            if (!$root) {
                return [$html, ''];
            }

            $contentBefore = '';
            $contentAfter = '';
            $wordsBefore = 0;

            $nodes = [];

            foreach ($root->childNodes as $node) {
                $nodes[] = $node;
            }

            foreach ($nodes as $node) {
                [$beforeNode, $afterNode] = $this->splitPublicationNode(
                    $node,
                    $targetWords,
                    $wordsBefore
                );

                if ($beforeNode !== null) {
                    $contentBefore .= $dom->saveHTML($beforeNode);
                }

                if ($afterNode !== null) {
                    $contentAfter .= $dom->saveHTML($afterNode);
                }
            }

            if (trim($contentBefore) === '' || trim($contentAfter) === '') {
                return [$html, ''];
            }

            return [$contentBefore, $contentAfter];
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previousLibxmlState);
        }
    }

    private function splitPublicationNode(
        \DOMNode $node,
        int $targetWords,
        int &$wordsBefore
    ): array {
        if ($node instanceof \DOMText) {
            $text = $node->nodeValue ?? '';

            preg_match_all(
                '/[\p{L}\p{N}]+(?:[\'’\-][\p{L}\p{N}]+)*/u',
                $text,
                $matches,
                PREG_OFFSET_CAPTURE
            );

            $wordCount = count($matches[0]);
            $remainingWords = $targetWords - $wordsBefore;

            if ($remainingWords <= 0) {
                return [null, $node->cloneNode(true)];
            }

            if ($wordCount === 0) {
                return [
                    $node->cloneNode(true),
                    null,
                ];
            }

            if ($wordCount <= $remainingWords) {
                $wordsBefore += $wordCount;

                return [
                    $node->cloneNode(true),
                    null,
                ];
            }

            $targetMatch = $matches[0][$remainingWords - 1][0];
            $targetOffset = $matches[0][$remainingWords - 1][1];
            $splitOffset = $targetOffset + strlen($targetMatch);

            $beforeText = substr($text, 0, $splitOffset);
            $afterText = substr($text, $splitOffset);

            $wordsBefore = $targetWords;

            return [
                $beforeText !== ''
                    ? $node->ownerDocument->createTextNode($beforeText)
                    : null,
                $afterText !== ''
                    ? $node->ownerDocument->createTextNode($afterText)
                    : null,
            ];
        }

        if ($node instanceof \DOMElement) {
            $beforeElement = $node->cloneNode(false);
            $afterElement = $node->cloneNode(false);

            if (!$node->hasChildNodes()) {
                if ($wordsBefore < $targetWords) {
                    return [$beforeElement, null];
                }

                return [null, $afterElement];
            }

            $children = [];

            foreach ($node->childNodes as $child) {
                $children[] = $child;
            }

            foreach ($children as $child) {
                [$beforeChild, $afterChild] = $this->splitPublicationNode(
                    $child,
                    $targetWords,
                    $wordsBefore
                );

                if ($beforeChild !== null) {
                    $beforeElement->appendChild($beforeChild);
                }

                if ($afterChild !== null) {
                    $afterElement->appendChild($afterChild);
                }
            }

            return [
                $beforeElement->hasChildNodes() ? $beforeElement : null,
                $afterElement->hasChildNodes() ? $afterElement : null,
            ];
        }

        if ($wordsBefore < $targetWords) {
            return [
                $node->cloneNode(true),
                null,
            ];
        }

        return [
            null,
            $node->cloneNode(true),
        ];
    }

    private function countPublicationWords(string $html): int
    {
        $text = html_entity_decode(
            strip_tags($html),
            ENT_QUOTES | ENT_HTML5,
            'UTF-8'
        );

        preg_match_all(
            '/[\p{L}\p{N}]+(?:[\'’\-][\p{L}\p{N}]+)*/u',
            $text,
            $matches
        );

        return count($matches[0]);
    }

    public function show(string $slug): View|JsonResponse
    {
        if ($slug === '' || mb_strlen($slug) > 191) {
            abort(404);
        }

        switch ($slug) {
            case 'a-propos':
                return $this->about();

            case 'all-categories':
                return $this->categories(request());

            case 'infos-pratiques':
                return view('oneSlugPage.practical-information');

            case 'politique-de-confidentialite':
                return view('oneSlugPage.privacy-policy');

            case 'conditions-utilisation':
                return view('oneSlugPage.terms-of-use');

            case 'search-post':
                return $this->searchPost(request());

            default:
                return $this->publicationOrCategory($slug);
        }
    }

    public function author(string $slug): View
    {
        if ($slug === '' || mb_strlen($slug) > 150) {
            abort(404);
        }

        $author = Author::query()
            ->where('slug', $slug)
            ->where('is_active', true)
            ->withCount([
                'publications as publications_count' => function ($query) {
                    $query->where('status', 'publish');
                },
            ])
            ->firstOrFail();

        $publications = $author->publications()
            ->where('status', 'publish')
            ->with([
                'author',
                'coverMedia',
                'publicationType',
            ])
            ->orderByDesc('published_at')
            ->orderByDesc('publications.id')
            ->paginate(self::PUBLICATIONS_PER_PAGE)
            ->withQueryString();

        return view('oneSlugPage.author', compact(
            'author',
            'publications'
        ));
    }

    public function tag(string $slug): View
    {
        if ($slug === '' || mb_strlen($slug) > 150) {
            abort(404);
        }

        $tag = Tag::query()
            ->where('slug', $slug)
            ->where('is_active', true)
            ->withCount([
                'publications as publications_count' => function ($query) {
                    $query->where('status', 'publish');
                },
            ])
            ->firstOrFail();

        $publications = $tag->publications()
            ->where('status', 'publish')
            ->with([
                'author',
                'coverMedia',
                'publicationType',
            ])
            ->orderByDesc('published_at')
            ->orderByDesc('publications.id')
            ->paginate(self::PUBLICATIONS_PER_PAGE)
            ->withQueryString();

        return view('oneSlugPage.tag', compact(
            'tag',
            'publications'
        ));
    }
}
