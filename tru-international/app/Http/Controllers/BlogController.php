<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Carbon;

use App\Models\User;

class BlogController extends Controller
{
    public function blogCategoryPage($slug = null)
    {
        // Assuming $slug is the category slug
        $categoryTitle = $slug ? ucfirst(str_replace('-', ' ', $slug)) . ' - Blog' : 'Blog Category';
        $categoryDescription = "Explore articles under the {$categoryTitle} category.";

           return getCustomView('pages.blogCategory', $categoryTitle, $categoryDescription)
        ->with([
            'canonical' => url()->current(),
            'ogTitle' => $categoryTitle,
            'ogDescription' => $categoryDescription,
            'ogUrl' => url()->current(),
            'ogType' => 'website',
            'slug' => $slug
        ]);

    }

public function blog()
{
    $url = 'https://blog.tradersunited.org/wp-json/wp/v2/posts?per_page=20&_embed=true&_fields=id,date,date_gmt,guid,modified,modified_gmt,slug,status,type,link,title,excerpt,author,featured_media,comment_status,ping_status,sticky,template,format,meta,categories,tags,class_list,_links,_embedded';
    $response = Http::get($url);
    $allPosts = $response->successful() ? $response->json() : [];

    $currentYear = now()->year;

    $cleanText = function ($text) use ($currentYear) {
        if (!$text) return $text;
        $text = str_replace('[TRU_current_year]', $currentYear, $text);
        $text = str_replace('&nbsp;', ' ', $text);
        $text = html_entity_decode($text, ENT_QUOTES, 'UTF-8');
        return trim($text);
    };

    $allPosts = array_map(function ($post) use ($cleanText) {

        if (isset($post['title']['rendered'])) {
            $post['title']['rendered'] = $cleanText($post['title']['rendered']);
        }

        if (isset($post['excerpt']['rendered'])) {
            $post['excerpt']['rendered'] = $cleanText($post['excerpt']['rendered']);
        }

        if (isset($post['content']['rendered'])) {
            $post['content']['rendered'] = $cleanText($post['content']['rendered']);
        }

        return $post;

    }, $allPosts);

    $postsWithImage = array_filter($allPosts, function ($post) {
        return isset($post['_embedded']['wp:featuredmedia'][0]['source_url']) 
            && !empty($post['_embedded']['wp:featuredmedia'][0]['source_url']);
    });

    $heroPosts = array_slice($postsWithImage, 0, 3);
    $recentPosts = array_slice($postsWithImage, 3, 7);
    $morePosts = array_slice($postsWithImage, 10);

    $title = "TRU Insights - Trading Blogs and Resources";
    $meta_description = "Turn trading insights into profits! Explore TRU Insight and learn effective techniques, strategies, and valuable content to help you be a profitable trader.";

return getCustomView('pages/blog-v3', $title, $meta_description)
        ->with([
            'heroPosts' => $heroPosts,
            'recentPosts' => $recentPosts,
            'morePosts' => $morePosts,
            'canonical' => url()->current(),
            'ogTitle' => $title,
            'ogDescription' => $meta_description,
            'ogUrl' => url()->current(),
            'ogType' => 'website',
        ]);
}


 public function blogCompanies($slug = null)
{
 
    $post = $this->fetchPostBySlug($slug);
    if (!$post) {
        return redirect('/blog');
    }

    $url = "https://blog.tradersunited.org/{$slug}/";
    $title = str_replace('[TRU_current_year]', now()->year, $post['title']['rendered']);
    $title = str_replace('[TRU_current_year]', now()->year, $post['title']['rendered']);
    $title = html_entity_decode($title);
    $content = str_replace('[TRU_current_year]', now()->year, $post['content']['rendered']);

    $originalBase = 'https://blog.tradersunited.org';
    $testBase = rtrim(request()->getSchemeAndHttpHost(), '/') . '/blog';

    $content = preg_replace_callback(
        '#<a\s+([^>]*?)href=["\']https?://blog\.tradersunited\.org(/[^"\']*)["\']#i',
        function ($matches) use ($testBase) {
            $attributes = $matches[1]; 
            $path = rtrim($matches[2], '/'); 
            return '<a ' . $attributes . 'href="' . $testBase . $path . '"';
        },
        $content
    );

    [$content, $faqContent] = $this->extractFaqSection($content);

    $date = \Carbon\Carbon::parse($post['date'])->format('F d, Y');
    $author = $post['_embedded']['author'][0]['name'] ?? 'Unknown';
    $featuredImage = $post['_embedded']['wp:featuredmedia'][0]['source_url'] ?? '';
    $meta_description = $this->fetchMetaDescriptionFromUrl($url)
        ?? "Turn trading insights into profits! Explore TRU Insight and learn effective techniques, strategies, and valuable content to help you be a profitable trader.";

    $faqContent22 = $this->extractFAQtootther($faqContent);
    $continueContent22 = $this->continuestocontent($faqContent);
    $blogBack = $this->generateBlogBack($slug, $post['class_list']);

    return getCustomView('pages/blogCompanyArticles', $title, $meta_description)
        ->with([
            'slug' => $slug,
            'content' => $content,
            'blogBack' => $blogBack,
            'faqContent22' => $faqContent22,
            'continueContent22' => $continueContent22,
            'date' => $date,
            'author' => $author,
            'featuredImage' => $featuredImage,
            'post' => $post,
            'canonical' => $url,
            'ogTitle' => $title,
            'ogDescription' => $meta_description,
            'ogUrl' => $url,
            'ogType' => 'article',
        ]);
}
 
    private function generateBlogBack($slug, $classList)
    {
        $displayTitle = implode(' ', array_map(function ($w) {
            return ucfirst($w);
        }, explode('-', $slug)));
        $firstCategory = $classList[7] ?? '';
        $firstCategory = str_replace('category-', '', $firstCategory);
        $displayCategory = ucwords(str_replace('-', ' ', $firstCategory));
        return [
            'categorySlug' => $firstCategory,
            'categoryName' => $displayCategory,
            'title' => $displayTitle
        ];
    }
    private function continuestocontent($html)
    {
        if (!$html)
            return null;
        $html = preg_replace([
            '/<p[^>]*>(\s|&nbsp;)*(Frequently Asked Questions|You may also be asking)(\s|&nbsp;)*<\/p>/i',
            '/<a[^>]*class="toc-anchor"[^>]*><\/a>/i',
            '/<p>(\s|&nbsp;)*<\/p>/i'
        ], '', $html);
        $possibleEndings = [
            'Conclusion',
            'Summary',
            'Final Thoughts',
            'Final Verdict',
            'Bottom Line',
            'Takeaway',
            'In Conclusion',
            'Overall',
            'Wrapping Up',
            'The Verdict'
        ];

        $pos = false;

        foreach ($possibleEndings as $word) {
            $pattern = '/<h2[^>]*>\s*(<strong>)?' . preg_quote($word, '/') . '.*?<\/h2>/i';
            if (preg_match($pattern, $html, $match, PREG_OFFSET_CAPTURE)) {
                $pos = $match[0][1];
                break;
            }
        }
        if ($pos !== false) {
            $cleaned = substr($html, $pos);
        } else {
            $cleaned = $html;
        }
        $cleaned = preg_replace('/<div[^>]*class="wp-block-spacer"[^>]*>.*?<\/div>/is', '', $cleaned);
        libxml_use_internal_errors(true);
        $dom = new \DOMDocument();
        $dom->loadHTML('<?xml encoding="utf-8" ?>' . $cleaned, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();
        $fixedHtml = $dom->saveHTML();
        $fixedHtml = preg_replace('/<p>(\s|&nbsp;)*<\/p>/', '', $fixedHtml);
        return trim($fixedHtml);
    }



    private function extractFAQtootther($html)
    {
        $faqPairs = [];
        $possibleEndings = [
            'Conclusion',
            'Summary',
            'Final Thoughts',
            'Final Verdict',
            'Bottom Line',
            'Takeaway',
            'In Conclusion',
            'Overall',
            'Wrapping Up',
            'The Verdict',
            'Unbiased',
            'Unbiased take'
        ];

        preg_match_all('/<(h2|h3)[^>]*>(.*?)<\/\1>/is', $html, $matches, PREG_SET_ORDER);

        for ($i = 0; $i < count($matches); $i++) {
            $questionRaw = $matches[$i][2];
            $question = trim(strip_tags(html_entity_decode($questionRaw)));

            if (!str_contains($question, '?')) {
                continue;
            }

            $isEnding = false;
            foreach ($possibleEndings as $ending) {
                if (stripos($question, $ending) !== false) {
                    $isEnding = true;
                    break;
                }
            }
            if ($isEnding) {
                break;
            }

            $after = substr($html, strpos($html, $matches[$i][0]) + strlen($matches[$i][0]));
            if (preg_match('/<p[^>]*>(.*?)<\/p>/is', $after, $answerMatch)) {
                $answerHtml = trim($answerMatch[1]);
                $answerHtml = preg_replace('/\s+/', ' ', $answerHtml);
                $answerHtml = html_entity_decode($answerHtml);
                if (stripos($answerHtml, 'Join CommuniTrade') !== false) {
                    continue;
                }

                $faqPairs[] = [
                    'question' => $question,
                    'answer' => $answerHtml,
                ];
            }
        }

        return $faqPairs;
    }

    private function extractFaqSection($html)
    {
        // Normalize HTML para alisin entities at whitespace
        $normalizedHtml = html_entity_decode($html);
        $normalizedHtml = preg_replace('/\s+/', ' ', $normalizedHtml);

        // Hanapin FAQ heading (<h2> o <h3>) by text
        if (preg_match('/<h[2-3][^>]*>\s*(You may also be asking|Frequently Asked Questions)\s*<\/h[2-3]>/i', $normalizedHtml, $match, PREG_OFFSET_CAPTURE)) {
            $faqStart = $match[0][1];
        } elseif (preg_match('/<a[^>]*id=["\'](you-may-also-be-asking|frequently-asked-questions)["\'][^>]*>/i', $html, $match, PREG_OFFSET_CAPTURE)) {
            $faqStart = $match[0][1];
        }
        elseif (preg_match('/<a[^>]*id=["\'](you-may-also-be-asking|frequently-asked-questions-faq)["\'][^>]*>/i', $html, $match, PREG_OFFSET_CAPTURE)) {
            $faqStart = $match[0][1];
        }
              elseif (preg_match('/<a[^>]*id=["\'](you-may-also-be-asking|faqs)["\'][^>]*>/i', $html, $match, PREG_OFFSET_CAPTURE)) {
            $faqStart = $match[0][1];
        }
        
              elseif (preg_match('/<a[^>]*id=["\'](you-may-also-be-asking|faq)["\'][^>]*>/i', $html, $match, PREG_OFFSET_CAPTURE)) {
            $faqStart = $match[0][1];
        }
        else {
            return [$html, null];
        }

        $faqPart = substr($html, $faqStart);
        $contentPart = substr($html, 0, $faqStart);
        $faqPart = preg_replace('/<div[^>]*class="wp-block-spacer"[^>]*>.*?<\/div>/is', '', $faqPart);
        $faqPart = preg_replace('/<p>(\s|&nbsp;)*<\/p>/', '', $faqPart);

        return [trim($contentPart), trim($faqPart)];
    }


    private function fetchPostBySlug($slug)
    {
        $apiUrl = "https://blog.tradersunited.org/wp-json/wp/v2/posts?slug={$slug}&_embed=true";
        $response = Http::get($apiUrl);
        $posts = $response->json();
        return $posts[0] ?? null;
    }

    private function fetchMetaDescriptionFromUrl($url)
    {
    $apiUrl = 'https://blog.tradersunited.org/wp-json/rankmath/v1/getHead?url=' . urlencode($url);
    $response = Http::get($apiUrl);
    if (!$response->ok()) {
        return null;
    }
    $json = $response->json();
    if (!isset($json['head'])) {
        return null;
    }
    $headHtml = html_entity_decode($json['head']); 
    if (preg_match('/<meta\s+name=["\']description["\']\s+content=["\'](.*?)["\']\s*\/?>/i', $headHtml, $matches)) {
        return $matches[1] ?? null;
    }

    return null;
    }


}




