<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    /**
     * Display the specified page.
     *
     * @param  string  $page
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function show($page = 'home')
    {
        // Define allowed pages to prevent unauthorized access
        $allowedPages = ['home', 'about', 'contact', 'projects', 'people', 'places-and-spaces', 'films'];

        if (!in_array($page, $allowedPages)) {
            abort(404); // Page not found
        }

        // Special handling for films (redirect to Vimeo)
        if ($page === 'films') {
            return redirect('https://vimeo.com/user93899994');
        }

        // Dynamic data based on the current page
        $data = $this->getPageData($page);

        // Render the view dynamically (e.g., 'home' -> resources/views/home.blade.php)
        return view($page, $data);
    }

    /**
     * Get data for the specified page.
     *
     * @param  string  $page
     * @return array
     */
    private function getPageData($page)
    {
        // Example data; in a real app, fetch from database or config
        $pageData = [
            'home' => [
                'title' => 'Home - Charles Mooney Photography',
                'content' => 'Welcome to the portfolio!',
                'meta_description' => 'Photographer portfolio showcasing work.',
            ],
            'about' => [
                'title' => 'About Us',
                'content' => 'About the photographer...',
                'meta_description' => 'Learn about Charles Mooney Photography.',
            ],
            'contact' => [
                'title' => 'Contact Us',
                'content' => 'Get in touch...',
                'meta_description' => 'Contact details for Charles Mooney Photography.',
            ],
            'projects' => [
                'title' => 'Projects',
                'content' => 'View our projects...',
                'meta_description' => 'Explore photography projects.',
                'photos' => [
                    $this->modelManagementPhoto('images/projects/runway/runway-walk.jpg', 800, 1077, 'Runway', 'Walking the runway in a cropped brown double-breasted jacket and wide-leg trousers'),
                    $this->modelManagementPhoto('images/projects/runway/runway-lineup.jpg', 800, 1077, 'Runway Line-up', 'Runway line-up of models in brown tailoring'),
                ],
            ],
            'people' => [
                'title' => 'People',
                'content' => 'People photography...',
                'meta_description' => 'People-focused photography work.',
                'photos' => [
                    $this->modelManagementPhoto('images/people/modelmanagement/polaroid-studio.jpg', 1200, 1607, 'Polaroid', 'Polaroid-style full-length studio shot in a black t-shirt and black jeans'),
                    $this->modelManagementPhoto('images/people/modelmanagement/studio-grey-tee.jpg', 896, 1200, 'Studio', 'Studio digital in a grey t-shirt and black jeans'),
                    $this->modelManagementPhoto('images/people/modelmanagement/stairwell-group.jpg', 1080, 1616, 'Stairwell', 'Group editorial shot of four models on a stairwell'),
                    $this->modelManagementPhoto('images/people/modelmanagement/backstage-chandelier.jpg', 1200, 1200, 'Backstage', 'Backstage beneath a chandelier in an embroidered black jacket'),
                ],
            ],
            'places-and-spaces' => [
                'title' => 'Places and Spaces',
                'content' => 'Places and spaces photography...',
                'meta_description' => 'Places and spaces photography work.',
            ],
        ];

        return $pageData[$page] ?? [];
    }

    /**
     * Build a photo entry sourced from the ModelManagement.com profile.
     *
     * @param  string  $path  Path relative to the public directory
     * @param  int  $width
     * @param  int  $height
     * @param  string  $title
     * @param  string  $alt
     * @return array
     */
    private function modelManagementPhoto($path, $width, $height, $title, $alt)
    {
        return [
            'src' => $path,
            'width' => $width,
            'height' => $height,
            'title' => $title,
            'alt' => $alt,
            'source_url' => 'https://www.modelmanagement.com/model/haven-carty/?tab=photos',
            'source_name' => 'ModelManagement.com',
        ];
    }
}