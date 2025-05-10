<?php

namespace App\Http\Controllers;

use App\Models\Dropdown;
use App\Models\News;
use App\Settings\Site;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $view_all_blogs = \request('view_all_blogs');
        $view_all_insights = \request('view_all_insights');

        $blogs = News::whereNewsCategory(News::BLOGS)
            ->when(!$view_all_blogs, function($query) use ($view_all_blogs) {
                return $query->limit(app(Site::class)->blogs_page_size);
            })
            ->get();

        $insights = News::whereNewsCategory(News::INSIGHTS)
            ->when(!$view_all_insights, function($query) use ($view_all_insights) {
                return $query->limit(app(Site::class)->insights_page_size);
            })
            ->get();

        return $this->view('News.index', [
            'blogs' => $blogs,
            'insights' => $insights,
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show($locale, News $news)
    {
        $latest_news = News::whereNewsCategory($news->news_category)
            ->limit(4)
            ->where('id', '!=' , $news->id)
            ->get();

        return $this->view('News.show', [
            'news' => $news,
            'latest_news' => $latest_news,
        ]);
    }
}
