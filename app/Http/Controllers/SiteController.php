<?php

namespace App\Http\Controllers;

use App\Models\Dropdown;
use App\Models\Faq;
use App\Models\News;
use App\Models\Page;
use App\Models\Product;
use App\Models\Slider;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class SiteController extends Controller
{
    public function index(Request $request){
        $homepage_intro_section = Dropdown::whereCategory(Dropdown::BLOCK_CATEGORY)
                ->whereSlug('homepage-intro-section')
                ->first()
                ?->blocks()->first();

        $homepage_clients_slider = Slider::whereCategory(Slider::HOMEPAGE_SLIDER)
            ->whereSlug('homepage-clients-slider')
            ->first();

        $homepage_second_section = Dropdown::whereCategory(Dropdown::BLOCK_CATEGORY)
            ->whereSlug('homepage-second-section')
            ->first()
            ?->blocks()->first();

        $homepage_third_section = Dropdown::whereCategory(Dropdown::BLOCK_CATEGORY)
            ->whereSlug('homepage-third-section')
            ->first()
            ?->blocks()->first();

        $homepage_fourth_section = Dropdown::whereCategory(Dropdown::BLOCK_CATEGORY)
            ->whereSlug('homepage-fourth-section')
            ->first()
            ?->blocks()->first();

        $homepage_fifth_section = Dropdown::whereCategory(Dropdown::BLOCK_CATEGORY)
            ->whereSlug('homepage-fifth-section')
            ->first()
            ?->blocks()->first();

        $homepage_testimonials_slider = Slider::whereCategory(Slider::HOMEPAGE_TESTIMONIALS_SLIDER)
                ->whereSlug('homepage-testimonials-slider')
                ->first();

        $homepage_sixth_section = Dropdown::whereCategory(Dropdown::BLOCK_CATEGORY)
                ->whereSlug('homepage-sixth-section')
                ->first()
                ?->blocks()->first();

        return $this->view('Site.homepage', [
            'homepage_intro_section' => $homepage_intro_section,
            'homepage_clients_slider' => $homepage_clients_slider,
            'homepage_second_section' => $homepage_second_section,
            'homepage_third_section' => $homepage_third_section,
            'homepage_fourth_section' => $homepage_fourth_section,
            'homepage_fifth_section' => $homepage_fifth_section,
            'homepage_testimonials_slider' => $homepage_testimonials_slider,
            'homepage_sixth_section' => $homepage_sixth_section,
        ]);
    }

    public function aboutUs(Request $request){
        $about_us_first_section = Dropdown::whereCategory(Dropdown::BLOCK_CATEGORY)
            ->whereSlug('about-us-first-section')
            ->first()
            ?->blocks()->first();

        $about_us_second_section = Dropdown::whereCategory(Dropdown::BLOCK_CATEGORY)
            ->whereSlug('about-us-second-section')
            ->first()
            ?->blocks()->first();

        $about_us_third_section = Dropdown::whereCategory(Dropdown::BLOCK_CATEGORY)
            ->whereSlug('about-us-third-section')
            ->first()
            ?->blocks()->first();

        $about_us_fourth_section = Dropdown::whereCategory(Dropdown::BLOCK_CATEGORY)
            ->whereSlug('about-us-fourth-section')
            ->first()
            ?->blocks()->first();

        $about_us_clients_section = Slider::whereCategory(Slider::ABOUT_US_SLIDER)
            ->whereSlug('about-us-clients-slider')
            ->first();

        return $this->view('Site.about-us', [
            'about_us_first_section' => $about_us_first_section,
            'about_us_second_section' => $about_us_second_section,
            'about_us_third_section' => $about_us_third_section,
            'about_us_fourth_section' =>  $about_us_fourth_section,
            'about_us_clients_section' => $about_us_clients_section,
        ]);
    }

    public function howItWorks(Request $request){
        $how_it_works_first_section = Dropdown::whereCategory(Dropdown::BLOCK_CATEGORY)
            ->whereSlug('how-it-works-first-section')
            ->first()
            ?->blocks()->first();

        $how_it_works_second_section = Dropdown::whereCategory(Dropdown::BLOCK_CATEGORY)
            ->whereSlug('how-it-works-second-section')
            ->first()
            ?->blocks()->first();

        $how_it_works_third_section = Dropdown::whereCategory(Dropdown::BLOCK_CATEGORY)
            ->whereSlug('how-it-works-third-section')
            ->first()
            ?->blocks()->first();

        $how_it_works_clients_section = Slider::whereCategory(Slider::HOW_IT_WORKS_SLIDER)
            ->whereSlug('how-it-works-clients-slider')
            ->first();

        $how_it_works_fourth_section = Dropdown::whereCategory(Dropdown::BLOCK_CATEGORY)
            ->whereSlug('how-it-works-fourth-section')
            ->first()
            ?->blocks()->first();

        $how_it_works_fifth_section = Dropdown::whereCategory(Dropdown::BLOCK_CATEGORY)
            ->whereSlug('how-it-works-fifth-section')
            ->first()
            ?->blocks()->first();

        $faqs = Faq::get();

        return $this->view('Site.how-it-works', [
            'how_it_works_first_section' => $how_it_works_first_section,
            'how_it_works_second_section' => $how_it_works_second_section,
            'how_it_works_third_section' => $how_it_works_third_section,
            'how_it_works_clients_section' => $how_it_works_clients_section,
            'how_it_works_fourth_section' =>  $how_it_works_fourth_section,
            'how_it_works_fifth_section' => $how_it_works_fifth_section,
            'faqs' => $faqs
        ]);
    }

    public function pricing(){
        $category_id = \request('package_id');
        $package_categories = Dropdown::has('packages')->get();
        $packages = Dropdown::whereCategory(Dropdown::PACKAGE_CATEGORY)
            ->when($category_id, function ($query) use ($category_id) {
                $query->where('id', $category_id);
            })
            ->first()?->packages()->get();
        $packages_brief_section = Dropdown::whereCategory(Dropdown::BLOCK_CATEGORY)
            ->whereSlug('packages-brief-section')
            ->first()?->blocks()->first();

        $pricing_first_section = Dropdown::whereCategory(Dropdown::BLOCK_CATEGORY)
            ->whereSlug('pricing-first-section')
            ->first()
            ?->blocks()->first();

        $pricing_second_section = Dropdown::whereCategory(Dropdown::BLOCK_CATEGORY)
            ->whereSlug('pricing-second-section')
            ->first()
            ?->blocks()->first();

        return $this->view('Site.pricing', [
            'package_categories' => $package_categories,
            'packages' => $packages,
            'pricing_first_section' => $pricing_first_section,
            'pricing_second_section' => $pricing_second_section,
            'packages_brief_section' => $packages_brief_section,
        ]);
    }

    public function productFeatures(){
        $product_features_first_section = Dropdown::whereCategory(Dropdown::BLOCK_CATEGORY)
            ->whereSlug('product-features-first-section')
            ->first()?->blocks()->first();
        $product_features_second_section = Dropdown::whereCategory(Dropdown::BLOCK_CATEGORY)
            ->whereSlug('product-features-second-section')
            ->first()?->blocks()->first();
        $product_features_third_section = Dropdown::whereCategory(Dropdown::BLOCK_CATEGORY)
            ->whereSlug('product-features-third-section')
            ->first()?->blocks()->first();
        $product_features_fourth_section = Dropdown::whereCategory(Dropdown::BLOCK_CATEGORY)
            ->whereSlug('product-features-fourth-section')
            ->first()?->blocks()->first();
        $product_features_fifth_section = Dropdown::whereCategory(Dropdown::BLOCK_CATEGORY)
            ->whereSlug('product-features-fifth-section')
            ->first()?->blocks()->first();

        return $this->view('Site.product-features', [
            'product_features_first_section' => $product_features_first_section,
            'product_features_second_section' => $product_features_second_section,
            'product_features_third_section' => $product_features_third_section,
            'product_features_fourth_section' => $product_features_fourth_section,
            'product_features_fifth_section' => $product_features_fifth_section,
        ]);
    }

    public function show(): bool|\Illuminate\Http\JsonResponse|string
    {
        $segments = \request()->segments();
        $prefix = implode(
            '/',
            array_slice($segments, \request()->route()->hasParameter('section') ? 2 : 1, -1)
        );

        $prefix = $prefix ?: null;
        $slug = last($segments);


        $page = Page::active()
            ->directAccess()
            ->whereSlug($slug)
            ->wherePrefix($prefix)
            ->first();

        if (!$page)
            throw new NotFoundHttpException();
        $view = strtolower(explode(' ', $page->view)[0]);
        return $this->view('Pages.' . $view, compact('page'));
    }

    public function sitemap(){
        $urls = [];

        $urls[] = [
            'loc' => '/',
            'lastmod' => Carbon::now()->toAtomString(),
            'changefreq' => 'daily',
            'priority' => '1.0'
        ];

        $urls[] = [
            'loc' => '/about-us',
            'lastmod' => Carbon::now()->toAtomString(),
            'changefreq' => 'monthly',
            'priority' => '0.8'
        ];

        $urls[] = [
            'loc' => '/how-it-works',
            'lastmod' => Carbon::now()->toAtomString(),
            'changefreq' => 'weekly',
            'priority' => '0.9'
        ];

        $urls[] = [
            'loc' => '/pricing',
            'lastmod' => Carbon::now()->toAtomString(),
            'changefreq' => 'daily',
            'priority' => '1.0'
        ];

        $urls[] = [
            'loc' => '/product-features',
            'lastmod' => Carbon::now()->toAtomString(),
            'changefreq' => 'daily',
            'priority' => '1.0'
        ];

        $urls[] = [
            'loc' => '/contact-us',
            'lastmod' => Carbon::now()->toAtomString(),
            'changefreq' => 'daily',
            'priority' => '1.0'
        ];

        $urls[] = [
            'loc' => '/book-a-demo',
            'lastmod' => Carbon::now()->toAtomString(),
            'changefreq' => 'daily',
            'priority' => '1.0'
        ];

        foreach (News::active()->get() as $news){
            $urls[] = [
                'loc' => '/news/' . $news->slug,
                'lastmod' => $news->updated_at->toAtomString(),
                'changefreq' => 'weekly',
                'priority' => '0.9'
            ];
        }

        foreach (Product::active()->get() as $product) {
            $urls[] = [
                'loc' => '/products/' . $product->slug,
                'lastmod' => $product->updated_at->toAtomString(),
                'changefreq' => 'daily',
                'priority' => '1.0'
            ];
            foreach ($product->features as $feature) {
                $urls[] = [
                    'loc' => '/products/' . $product->slug . '/features/' . $feature->slug,
                    'lastmod' => $product->updated_at->toAtomString(),
                    'changefreq' => 'daily',
                    'priority' => '1.0'
                ];
            }
        }

        foreach (Page::whereDirectAccess(true)->get() as $page) {
            $urls[] = [
                'loc' => '/' . $page->prefix . '/' . $page->slug,
                'lastmod' => $product->updated_at->toAtomString(),
                'changefreq' => 'weekly',
                'priority' => '0.9'
            ];
        }

        $xml = $this->generateSitemap($urls);

        return response($xml, 200)
            ->header('Content-Type', 'application/xml');
    }

    private function generateSitemap($urls)
    {
        $xml = new \SimpleXMLElement('<?xml version="1.0" encoding="UTF-8"?><urlset/>');
        $xml->addAttribute('xmlns', 'http://www.sitemaps.org/schemas/sitemap/0.9');

        foreach ($urls as $url) {
            foreach (config('app.locales') as $locale => $language) {
                $urlTag = $xml->addChild('url');
                $urlTag->addChild('loc', \URL::to('/' . $locale . $url['loc']));
                $urlTag->addChild('lastmod', $url['lastmod']);
                $urlTag->addChild('changefreq', $url['changefreq']);
                $urlTag->addChild('priority', $url['priority']);
            }
        }

        return $xml->asXML();
    }
}
