<?php

namespace App\Http\Controllers;

class ModelPortfolioController extends Controller
{
    /**
     * Display every post, one per client at a time so the home page opens
     * with a spread of clients rather than one client's full set.
     *
     * @return \Illuminate\View\View
     */
    public function home()
    {
        $byClient = array_map(function ($slug) {
            return $this->postsForClient($slug);
        }, array_keys(config('portfolio.clients')));

        $posts = [];
        for ($round = 0; $round < max(array_map('count', $byClient)); $round++) {
            foreach ($byClient as $clientPosts) {
                if (isset($clientPosts[$round])) {
                    $posts[] = $clientPosts[$round];
                }
            }
        }

        return view('model.posts', [
            'title' => config('portfolio.name').' — '.config('portfolio.role'),
            'heading' => null,
            'posts' => $posts,
            'empty' => null,
        ]);
    }

    /**
     * Display all posts for a category.
     *
     * @param  string  $category
     * @return \Illuminate\View\View
     */
    public function category($category)
    {
        $details = config("portfolio.categories.{$category}") ?? abort(404);

        $posts = [];
        foreach ($this->clientsInCategory($category) as $slug => $client) {
            $posts = array_merge($posts, $this->postsForClient($slug));
        }

        return view('model.posts', [
            'title' => $details['title'].' — '.config('portfolio.name'),
            'heading' => $details['title'],
            'posts' => $posts,
            'empty' => "{$details['title']} work is coming soon.",
        ]);
    }

    /**
     * Display every client, grouped by category.
     *
     * @return \Illuminate\View\View
     */
    public function clients()
    {
        $sections = [];
        foreach (config('portfolio.categories') as $category => $details) {
            $clients = [];
            foreach ($this->clientsInCategory($category) as $slug => $client) {
                $clients[] = [
                    'slug' => $slug,
                    'name' => $client['name'],
                    'cover' => $this->postsForClient($slug)[0] ?? null,
                ];
            }
            $sections[] = ['title' => $details['title'], 'clients' => $clients];
        }

        return view('model.clients', [
            'title' => 'Clients — '.config('portfolio.name'),
            'sections' => $sections,
        ]);
    }

    /**
     * Display all posts for a single client.
     *
     * @param  string  $client
     * @return \Illuminate\View\View
     */
    public function client($client)
    {
        $details = config("portfolio.clients.{$client}") ?? abort(404);

        return view('model.posts', [
            'title' => $details['name'].' — '.config('portfolio.name'),
            'heading' => $details['name'],
            'posts' => $this->postsForClient($client),
            'empty' => "Work for {$details['name']} is coming soon.",
        ]);
    }

    /**
     * Display the about page, listing clients by category.
     *
     * @return \Illuminate\View\View
     */
    public function about()
    {
        $sections = [];
        foreach (config('portfolio.categories') as $category => $details) {
            $sections[] = [
                'title' => $details['title'],
                'clients' => $this->clientsInCategory($category),
            ];
        }

        return view('model.about', [
            'title' => 'About — '.config('portfolio.name'),
            'sections' => $sections,
        ]);
    }

    /**
     * Display the contact page.
     *
     * @return \Illuminate\View\View
     */
    public function contact()
    {
        return view('model.contact', [
            'title' => 'Contact — '.config('portfolio.name'),
        ]);
    }

    /**
     * Get the clients in a category, keyed by slug.
     *
     * @param  string  $category
     * @return array
     */
    private function clientsInCategory($category)
    {
        return array_filter(config('portfolio.clients'), function ($client) use ($category) {
            return $client['category'] === $category;
        });
    }

    /**
     * Build display data for each of a client's Instagram posts.
     *
     * @param  string  $slug
     * @return array
     */
    private function postsForClient($slug)
    {
        $client = config("portfolio.clients.{$slug}");
        $category = config("portfolio.categories.{$client['category']}.title");

        return array_map(function ($shortcode) use ($client, $category) {
            return [
                'url' => "https://www.instagram.com/p/{$shortcode}/",
                'embed' => "https://www.instagram.com/p/{$shortcode}/embed/",
                'client' => $client['name'],
                'category' => $category,
            ];
        }, $client['posts']);
    }
}
