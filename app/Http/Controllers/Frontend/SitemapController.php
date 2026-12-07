<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\Exam;
use App\Models\Training;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $urls = [
            ['loc' => route('home'), 'priority' => '1.0', 'changefreq' => 'daily'],
            ['loc' => route('certificates.index'), 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['loc' => route('exams.index'), 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['loc' => route('trainings.index'), 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['loc' => route('guide'), 'priority' => '0.5', 'changefreq' => 'monthly'],
        ];

        foreach (Certificate::active()->ordered()->get() as $certificate) {
            $urls[] = ['loc' => route('certificates.show', $certificate), 'lastmod' => $certificate->updated_at, 'priority' => '0.7', 'changefreq' => 'weekly'];
        }

        foreach (Training::active()->ordered()->get() as $training) {
            $urls[] = ['loc' => route('trainings.show', $training), 'lastmod' => $training->updated_at, 'priority' => '0.7', 'changefreq' => 'weekly'];
        }

        $exams = Exam::active()->ordered()->with(['questions' => fn ($q) => $q->select('id', 'exam_id', 'question', 'updated_at')])->get();

        foreach ($exams as $exam) {
            $urls[] = ['loc' => route('exams.show', $exam), 'lastmod' => $exam->updated_at, 'priority' => '0.9', 'changefreq' => 'weekly'];

            if ($exam->questions->isEmpty()) {
                continue;
            }

            $urls[] = ['loc' => route('exams.dumps', $exam), 'lastmod' => $exam->questions->max('updated_at'), 'priority' => '0.8', 'changefreq' => 'weekly'];

            foreach ($exam->questions as $question) {
                $urls[] = ['loc' => $question->url($exam), 'lastmod' => $question->updated_at, 'priority' => '0.6', 'changefreq' => 'monthly'];
            }
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";
        foreach ($urls as $url) {
            $xml .= '  <url><loc>'.e($url['loc']).'</loc>';
            if (! empty($url['lastmod'])) {
                $xml .= '<lastmod>'.$url['lastmod']->toAtomString().'</lastmod>';
            }
            $xml .= '<changefreq>'.$url['changefreq'].'</changefreq><priority>'.$url['priority'].'</priority></url>'."\n";
        }
        $xml .= '</urlset>'."\n";

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function robots(): Response
    {
        $lines = [
            'User-agent: *',
            'Disallow: /admin',
            'Disallow: /checkout',
            'Disallow: /login',
            'Disallow: /register',
            '',
            'Sitemap: '.route('sitemap'),
        ];

        return response(implode("\n", $lines)."\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
