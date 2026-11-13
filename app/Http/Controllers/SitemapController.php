<?php
namespace App\Http\Controllers;
use App\Models\Destination;
use App\Models\Event;
use App\Models\Page;
use App\Models\Post;
use Illuminate\Http\Response;
class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $urls = collect([
            ['loc' => route('home'), 'priority' => '1.0'],
            ['loc' => route('destinations.index'), 'priority' => '0.9'],
            ['loc' => route('experiences.index'), 'priority' => '0.8'],
            ['loc' => route('itineraries.index'), 'priority' => '0.8'],
            ['loc' => route('posts.index'), 'priority' => '0.7'],
            ['loc' => route('events.index'), 'priority' => '0.7'],
            ['loc' => route('gallery.index'), 'priority' => '0.6'],
            ['loc' => route('faqs.index'), 'priority' => '0.6'],
            ['loc' => route('contact.show'), 'priority' => '0.6'],
        ])
            ->merge(Destination::query()->published()->get()->map(fn (Destination $destination): array => [
                'loc' => route('destinations.show', $destination),
                'lastmod' => $destination->updated_at?->toAtomString(),
                'priority' => '0.8',
            ]))
            ->merge(Post::query()->where('is_published', true)->get()->map(fn (Post $post): array => [
                'loc' => route('posts.show', $post),
                'lastmod' => $post->updated_at?->toAtomString(),
                'priority' => '0.6',
            ]))
            ->merge(Page::query()->where('is_published', true)->get()->map(fn (Page $page): array => [
                'loc' => route('pages.show', $page),
                'lastmod' => $page->updated_at?->toAtomString(),
                'priority' => '0.5',
            ]))
            ->merge(Event::query()->where('is_published', true)->get()->map(fn (): array => [
                'loc' => route('events.index'),
                'priority' => '0.5',
            ]))
            ->unique('loc');

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'
            .'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

        foreach ($urls as $url) {
            $xml .= '<url><loc>'.e($url['loc']).'</loc>';

            if (filled($url['lastmod'] ?? null)) {
                $xml .= '<lastmod>'.e($url['lastmod']).'</lastmod>';
            }

            $xml .= '<priority>'.e($url['priority']).'</priority></url>';
        }

        $xml .= '</urlset>';

        return response($xml, 200, ['Content-Type' => 'application/xml']);
    }
}
