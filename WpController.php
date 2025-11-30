<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Taxonomy;
use Illuminate\Support\Str;

class WpController extends Controller
{
    private function generateTableOfContents($content)
    {
        $pattern = '/<h([2-6])\s+class=["\'].*?["\']>(.*?)<\/h\1>/i';

        preg_match_all($pattern, $content, $matches, PREG_SET_ORDER);

        $tableOfContents = '';
        $previousHeadingLevel = 0;

        foreach ($matches as $match) {
            $headingLevel = $match[1];
            $headingText = strip_tags($match[2]);
            $headingId = Str::slug($headingText, '-');

            // If heading level is greater, open a new nested list
            while ($headingLevel > $previousHeadingLevel) {
                $tableOfContents .= '<ol>';
                $previousHeadingLevel++;
            }

            // If heading level is smaller, close nested lists
            while ($headingLevel < $previousHeadingLevel) {
                $tableOfContents .= '</ol>';
                $previousHeadingLevel--;
            }

            $tableOfContents .= '<li><a href="#' . $headingId . '">' . $headingText . '</a></li>';

            // Replace the heading in the content with an anchor tag
            $content = str_replace($match[0], '<h' . $headingLevel . ' id="' . $headingId . '">' . $match[2] . '</h' . $headingLevel . '>', $content);
        }

        // Close any remaining open nested lists
        while ($previousHeadingLevel > 0) {
            $tableOfContents .= '</ol>';
            $previousHeadingLevel--;
        }

        return array($tableOfContents, $content);
    }


    public function index()
    {
        // Array of post slugs to exclude
        $excludedPostNames = ['navigation', 'wp-global-styles-twentytwentythree', 'wp-global-styles-twentytwentytwo', 'wp-global-styles-tailpress', 'home', 'header', 'kategori-2', 'blok-pola-tanpa-judul-3', 'blok-pola-tanpa-judul-2', 'blok-pola-tanpa-judul',
        //New WP Block 11/2024
            'wp-global-styles-twentytwentyfour', '327efe6d-f4ba-4a5a-b715-2f66a3549c59', 'a8d8d539-4265-4a44-8bc4-f23b3b3a1c57', '64a475b4-652b-4af7-bf13-1e480201f527', 'kubio-globals', 'blog', 'front_page', '404-header', 'single', 'single-product', 'search', 'page', 'page-with-right-sidebar', 'page-with-left-sidebar', 'index', 'full-width', 'front-page', 'archive-product', '404', '1994', '1993', '2009-autosave-v1', '2008-autosave-v1', 'sidebar', 'page-sidebar', 'front-header', 'footer', 'logo-payou-biru-1-2', 'tentang', 'layanan', 'faq', 'kontak', '1989-autosave-v1', 'blank', 'archive', 'kubio-page-sidebar', 'kubio-header', 
            'kubio-front-header', 'kubio-footer', 'kubio-page-with-right-sidebar', 'kubio-page-with-left-sidebar', 'kubio-full-width', 'comments', 'post-meta', 'single', 'search', 'page', 'index', 'blog-alternative', '09dbe397-9e61-4ca8-b0e6-b452554df985', 'cb722bf0-fe75-4ef0-acdf-c01a2c53a0f2', '5b7f2421fcfdb2979f58ed2ef86ba8c5', '6ff5f2b50e66638ab18c3f62f0c690bd', 'b53dcd50-c722-4e32-a49b-e0529968c943', 'def620c1-6c98-4d71-b228-87701b5be324', 'security-dashboard', '2911', '2912', '2913', '2918', '2917', '2916', '2915', '2914', 'security-dashboard-2', '2921', '2922', '2923', '2924', '2925', '2928', '2927', '2926', '39aeecd755b8bb458bc3c56d0394effe', '531982a53e92aed9f38caf71867d3ffe', '6317499442c5fe11c87709d8010c99c2', 'd5467c14c763bf6def021582266a7985', 'e43ef0f42c73e37613e29e02c9ea62e2', '675dcac40bd1127fa69c0241c49b6190', '787ee39af5a94307f5d4222fcef42991', 'a0feb0a7bd8de1786b0504a39cb6385c',
            'single-no-separators', 'header-large-dark', 'header-small-dark', 'page-no-separators', 'page-large-header', '2ba51b79-79cf-48a2-a9cd-28a95ff291a4',
            'wp-global-styles-twentytwentyfive'];

        // Get all posts for the "Blog" tab excluding specified slugs
        $allPosts = Post::published()
            ->whereNotIn('post_name', $excludedPostNames)
            ->latest()
            ->paginate(12);

        // Array of category IDs or slugs to exclude from the tabs, 12 is Tak-Berkategori
        $excludedCategories = [1];

        // Get all categories using Corcel
        $categories = Taxonomy::where('taxonomy', 'category')
            ->whereNotIn('term_id', $excludedCategories)
            ->get();

        // Fetch posts for each category excluding specified slugs
        $postsByCategory = [];
        foreach ($categories as $category) {
            $categoryId = $category->term_id;
            $categoryName = $category->term->name;
            $posts = Post::whereHas('termRelationships', function ($query) use ($categoryId) {
                $query->join('term_taxonomy', 'term_relationships.term_taxonomy_id', '=', 'term_taxonomy.term_taxonomy_id')
                    ->where('term_taxonomy.taxonomy', '=', 'category')
                    ->where('term_taxonomy.term_taxonomy_id', '=', $categoryId);
            })
                ->where('post_status', 'publish') // Add this line to filter only published posts
                ->whereNotIn('post_name', $excludedPostNames)
                ->latest()
                ->get();

            $postsByCategory[$categoryName] = $posts;
        }
        // dd($postsByCategory);

        $TopPost = Post::published()
            ->whereNotIn('post_name', $excludedPostNames)
            ->orderBy('count', 'desc')
            ->take(3)
            ->get();

        $navbarCategories = Taxonomy::where('taxonomy', 'category')
            ->whereNotIn('term_id', $excludedCategories)
            ->take(5)
            ->get();

        // Fetch posts for each navbar category
        $navbarPostsByCategory = [];
        foreach ($navbarCategories as $category) {
            $categoryId = $category->term_id;
            $categoryName = $category->term->name;
            $posts = Post::whereHas('termRelationships', function ($query) use ($categoryId) {
                $query->join('term_taxonomy', 'term_relationships.term_taxonomy_id', '=', 'term_taxonomy.term_taxonomy_id')
                    ->where('term_taxonomy.taxonomy', '=', 'category')
                    ->where('term_taxonomy.term_taxonomy_id', '=', $categoryId);
            })
                ->where('post_status', 'publish') // Add this line to filter only published posts
                ->whereNotIn('post_name', $excludedPostNames)
                ->latest()
                ->get();

            $navbarPostsByCategory[$categoryName] = $posts;
        }

        $title = 'Artikel PaYou';
        return view('blogs', compact('allPosts', 'postsByCategory', 'TopPost', 'navbarPostsByCategory', 'title'))->with('paginator', $allPosts);
    }



    public function show($postName)
    {
        $post = Post::published()->where('post_name', $postName)->first();

        $excludedPostNames = ['navigation', 'wp-global-styles-twentytwentythree', 'wp-global-styles-twentytwentytwo', 'halo-dunia', 'header', 'laman-contoh', 'wp-global-styles-tailpress', 'beranda-blog', 'home', 'wp-global-styles-twentytwentyfour','cb722bf0-fe75-4ef0-acdf-c01a2c53a0f2','09dbe397-9e61-4ca8-b0e6-b452554df985','даркнет-кракен-ссылка-площадка-онион','kubio-page-sidebar','page','kubio-full-width','single','kubio-page-with-left-sidebar','search','software-toko-minimarket-yang-cocok-untuk-usaha-anda'];

        $TopPost = Post::published()
            ->whereNotIn('post_name', $excludedPostNames)
            ->orderBy('count', 'desc')
            ->take(3)
            ->get();

        $randomPost = Post::Published()
            ->whereNotIn('post_name', $excludedPostNames)
            ->get()
            ->shuffle()
            ->take(3);

        $sessionKey = 'post_' . $post->post_name . '_viewed';

        if (!session($sessionKey)) {
            $post->update([
                'count' => $post->count + 1
            ]);
            $post->save();
            session([$sessionKey => true]);
        }

        if (!$post) {
            abort(404); // Handle the case where the post is not found
        }

        // Get the category name associated with the post, or set a default value
        $categoryName = ''; // Initialize an empty category name
        if ($post->categories) {
            foreach ($post->categories as $category) {
                $categoryName = $category->term->name;
                break; // Get the first category associated with the post
            }
        } else {
            $categoryName = 'Uncategorized'; // Set a default category name if the post has no categories
        }

        // Get $postsByCategory just like you do in the index method
        $excludedPostNames = ['navigation', 'wp-global-styles-twentytwentythree'];
        $excludedCategories = [1];
        $categories = Taxonomy::where('taxonomy', 'category')
            ->whereNotIn('term_id', $excludedCategories)
            ->get();

        $postsByCategory = [];
        foreach ($categories as $category) {
            $categoryId = $category->term_id;
            $categoryName = $category->term->name;
            $posts = Post::published()
                ->whereNotIn('post_name', $excludedPostNames)
                ->whereExists(function ($query) use ($categoryId) {
                    $query->selectRaw(1)
                        ->from('term_relationships')
                        ->join('term_taxonomy', 'term_relationships.term_taxonomy_id', '=', 'term_taxonomy.term_taxonomy_id')
                        ->where('posts.ID', '=', 'term_relationships.object_id')
                        ->where('term_taxonomy.taxonomy', '=', 'category')
                        ->where('term_taxonomy.term_taxonomy_id', '=', $categoryId);
                })
                ->latest()
                ->get();
            $postsByCategory[$categoryName] = $posts;
        }


        // dd($postsByCategory);
        // dd($post);
        // Generate table of contents and modify post content
        list($tableOfContents, $modifiedPostContent) = $this->generateTableOfContents($post->post_content);

        $data = [
            'title' => $post->post_title,
            'post' => $post,
            'tableOfContents' => $tableOfContents,
            'modifiedPostContent' => $modifiedPostContent,
            'selectedCategory' => $categoryName,
            'postsByCategory' => $postsByCategory, // Pass $postsByCategory to the view
            'TopPost' => $TopPost,
            'RandomPost' => $randomPost,
        ];

        return view('posts.shows', $data);
    }
}
