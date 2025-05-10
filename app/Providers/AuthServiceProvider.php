<?php

namespace App\Providers;

// use Illuminate\Support\Facades\Gate;
use App\Models\Audit;
use App\Models\Block;
use App\Models\ContactUsForm;
use App\Models\DemoBookingForm;
use App\Models\Dropdown;
use App\Models\Faq;
use App\Models\FileExtension;
use App\Models\Menu;
use App\Models\News;
use App\Models\Page;
use App\Models\Role;
use App\Models\SeoLink;
use App\Models\Slider;
use App\Models\Translation;
use App\Models\TranslationCategory;
use App\Models\User;
use App\Models\Visitor;
use App\Policies\AuditPolicy;
use App\Policies\BlockPolicy;
use App\Policies\ContactUsFormPolicy;
use App\Policies\DemoBookingFormPolicy;
use App\Policies\DropdownPolicy;
use App\Policies\FaqPolicy;
use App\Policies\FileExtensionPolicy;
use App\Policies\HeaderImagePolicy;
use App\Policies\NewsPolicy;
use App\Policies\PagePolicy;
use App\Policies\RolePolicy;
use App\Policies\SeoLinkPolicy;
use App\Policies\SliderPolicy;
use App\Policies\TranslationCategoryPolicy;
use App\Policies\TranslationPolicy;
use App\Policies\UserPolicy;
use App\Policies\VisitorPolicy;
use App\View\Components\Layout\HeaderImage;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Audit::class => AuditPolicy::class,
        Block::class => BlockPolicy::class,
        ContactUsForm::class  => ContactUsFormPolicy::class,
        DemoBookingForm::class => DemoBookingFormPolicy::class,
        Dropdown::class => DropdownPolicy::class,
        Faq::class => FaqPolicy::class,
        FileExtension::class => FileExtensionPolicy::class,
        HeaderImage::class => HeaderImagePolicy::class,
        News::class => NewsPolicy::class,
        Page::class => PagePolicy::class,
        Role::class => RolePolicy::class,
        SeoLink::class => SeoLinkPolicy::class,
        Slider::class => SliderPolicy::class,
        TranslationCategory::class  => TranslationCategoryPolicy::class,
        Translation::class => TranslationPolicy::class,
        User::class => UserPolicy::class,
        Visitor::class => VisitorPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        //
    }
}
