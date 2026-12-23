<?php

namespace App\Http\Controllers\skklweb;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Traits\HelperMonthTrait;
use App\Models\skklweb\LinkUtube;
use App\Models\skklweb\Presbiters;
use App\Http\Controllers\Controller;

class WebSkklController extends Controller
{
    use HelperMonthTrait;

    public function index()
    {
        $linkUtube      = LinkUtube::first();
        $posts          = $this->getWordPressPosts();

        $tgl            = $linkUtube && $linkUtube->tanggal ? Carbon::parse($linkUtube->tanggal) : null;
        $formatMonth    = $tgl ? $this->cekMonth()['list_month'][(int)$tgl->format('m')]['day'] : null;
        $formatDate     = $tgl ? $tgl->format('d') . ' ' . $formatMonth . ' ' . $tgl->format('Y') : null;

        return view('skklweb.index', [
            'linkUtube'     => $linkUtube,
            'tgl'           => $tgl,
            'formatMonth'   => $formatMonth,
            'tahun'         => $tgl ? $tgl->format('Y') : null,
            'formatDate'    => $formatDate,
            'posts'         => $posts,
        ]);
    }

    protected function getWordPressPosts(): array
    {
        #$baseUrl = rtrim(env('WORDPRESS_SITE_URL', 'http://localhost:8888/wp-skkl'), '/');
        $baseUrl = rtrim((string) config('services.wordpress.site_url'), '/');

        try {
            $response = Http::timeout(10)->get($baseUrl . '/wp-json/wp/v2/posts?_embed&per_page=3');

            if (! $response->successful()) {
                return [];
            }

            $posts = $response->json();

            if (! is_array($posts)) {
                return [];
            }

            $posts = collect($posts)
                ->filter(fn ($post) => is_array($post))
                ->sortByDesc(function ($post) {
                    $date = $post['date'] ?? $post['modified'] ?? null;

                    if (! empty($date)) {
                        return strtotime($date);
                    }

                    return (int) ($post['id'] ?? 0);
                })
                ->take(3)
                ->values();

            return $posts->map(function ($post) use ($baseUrl) {
                $title = html_entity_decode(strip_tags($post['title']['rendered'] ?? 'Artikel Gereja'), ENT_QUOTES, 'UTF-8');
                $content = $post['excerpt']['rendered'] ?? ($post['content']['rendered'] ?? '');
                $excerpt = preg_replace('/\s+/', ' ', strip_tags($content));
                $excerpt = trim((string) $excerpt);
                $excerpt = mb_strlen($excerpt) > 150 ? mb_substr($excerpt, 0, 147) . '...' : $excerpt;

                $featuredImage = data_get($post, '_embedded.wp:featuredmedia.0.source_url')
                    ?: data_get($post, 'featured_media_url')
                    ?: url('assets_skklweb/img/gpib-sangkakala-setelah-renovasi.jpg');

                $postLink = $post['link'] ?? null;
                $fallbackLink = ! empty($post['id'])
                    ? $baseUrl . '/?p=' . (int) $post['id']
                    : $baseUrl;

                return [
                    'id' => $post['id'] ?? null,
                    'title' => $title,
                    'excerpt' => $excerpt,
                    'link' => $postLink ?: $fallbackLink,
                    'read_more_link' => $postLink ?: $fallbackLink,
                    'featured_image' => $featuredImage,
                    'date' => $post['date'] ?? null,
                    'category_label' => 'Artikel',
                    'category_class' => 'bg-primary-subtle text-primary',
                ];
            })->all();
        } catch (\Throwable $e) {
            return [];
        }
    }

    public function diaken()
    {
        $presbiters     = Presbiters::activediaken()->get();
        return view('skklweb.diaken', [
            'presbiters'    => $presbiters,
        ]);
    }

    public function penatua()
    {
        $presbiters     = Presbiters::activemajelis()->get();

        return view('skklweb.penatua', [
            'presbiters'    => $presbiters,
        ]);
    }

    public function komisiIl()
    {
        $presbiters     = Presbiters::activeil()->get();

        return view('skklweb.komisi_il', [
            'presbiters'    => $presbiters,
        ]);
    }

    public function pelkat(string $slug)
    {
        $allowed = ['pa', 'pt', 'gp', 'pkp', 'pkb', 'pklu'];
        abort_unless(in_array($slug, $allowed), 404);

        // $presbiters = Presbiters::activeil()->get();

        return view("skklweb.pelkat_{$slug}", [
            // 'presbiters' => $presbiters,
        ]);
    }

    public function komisi(string $slug)
    {
        $allowed = ['tpg', 'germasa', 'ppsdi', 'pelkes', 'il', 'peg'];
        abort_unless(in_array($slug, $allowed), 404);

        // $presbiters = Presbiters::activeil()->get();

        return view("skklweb.komisi_{$slug}", [
            // 'presbiters' => $presbiters,
        ]);
    }

    /* public function pelkatPt()
    {
        #$presbiters     = Presbiters::activeil()->get();

        return view('skklweb.pelkat_pt', [
            #'presbiters'    => $presbiters,
        ]);
    } */
}
