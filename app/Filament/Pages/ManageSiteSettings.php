<?php

namespace App\Filament\Pages;

use App\Filament\Components\FileUpload;
use App\Settings\Site;
use BezhanSalleh\FilamentShield\Traits\HasPageShield;
use Faker\Provider\Text;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Pages\SettingsPage;
use Filament\Resources\Concerns\Translatable;
use Illuminate\Contracts\Support\Htmlable;
use Mohamedsabil83\FilamentFormsTinyeditor\Components\TinyEditor;

class ManageSiteSettings extends SettingsPage
{
    use HasPageShield;
    protected static ?string $navigationGroup = "Site Settings";

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static string $settings = Site::class;

    public function getTitle(): string|Htmlable
    {
        return __("Site Settings");
    }

    public static function getNavigationLabel(): string
    {
        return __("Site Settings");
    }

    public function form(Form $form): Form
    {
        $tabs = [];
        foreach (config('app.locales') as $locale => $language){
            $tabs[] = Forms\Components\Tabs\Tab::make($language)->schema([
                Forms\Components\Grid::make()
                    ->columns(2)
                    ->schema([
                        FileUpload::make("fav_icon")
                            ->label(__("Fav Icon"))
                            ->multiple(false),
                        FileUpload::make("logo.{$locale}")
                            ->label(__("Logo") . "[{$language}]")
                            ->multiple(false),
                        FileUpload::make("footer_logo.{$locale}")
                            ->label(__("Footer Logo") . "[{$language}]")
                            ->multiple(false),
                    ]),
                Forms\Components\Grid::make()
                    ->columns(1)
                    ->schema([
                        TinyEditor::make('footer_about_text.' . $locale)
                            ->label(__("Footer About Text") ." [{$language}]"),
                        Forms\Components\TextInput::make("terms_and_conditions_link.$locale")
                            ->label(__("Terms And Conditions") . "[{$language}]"),
                        Forms\Components\TextInput::make("privacy_policy_link.{$locale}")
                            ->label(__("Privacy Policy") . "[{$language}]"),
                    ]),
                Forms\Components\Grid::make()
                    ->schema([
                        Forms\Components\TextInput::make('headquarter_longitude')
                            ->label(__("Headquarter longitude"))
                            ->numeric(),
                        Forms\Components\TextInput::make('headquarter_latitude')
                            ->label(__("Headquarter latitude"))
                            ->numeric(),
                        Forms\Components\TextInput::make("address.{$locale}")
                            ->label(__("Address") . "[{$language}]")
                            ->columnSpanFull(),
                        Forms\Components\TextInput::make('email')
                            ->label(__("Email"))
                            ->columnSpanFull(),
                        Forms\Components\TextInput::make('support_email')
                            ->label(__("Support Email"))
                            ->columnSpanFull()
                    ])
            ]);
        }
        return $form
            ->schema([
                Forms\Components\Grid::make(2)->schema([
                    Forms\Components\Grid::make(1)
                        ->schema([
                            Forms\Components\Tabs::make()
                                ->tabs($tabs)
                                ->columnSpan(1),
                            Forms\Components\Section::make()
                                ->heading(__("Site Links"))
                                ->schema([
                                    Forms\Components\TextInput::make('facebook_link')
                                        ->label(__("Facebook")),
                                    Forms\Components\TextInput::make('twitter_link')
                                        ->label(__("Twitter")),
                                    Forms\Components\TextInput::make('linkedin_link')
                                        ->label(__("Linkedin")),
                                    Forms\Components\TextInput::make("app_store_link")
                                        ->label(__("App Store")),
                                    Forms\Components\TextInput::make("play_store_link")
                                        ->label(__("Play Store")),
                                ])
                                ->columnSpan(1)
                                ->columns(1),
                        ])
                        ->columnSpan(1),
                    Forms\Components\Grid::make(1)
                        ->schema([
                            Forms\Components\Section::make()
                                ->schema([
                                    Forms\Components\TextInput::make('captcha_site_key')
                                        ->label(__("Captcha Site Key")),
                                    Forms\Components\TextInput::make('captcha_secret_key')
                                        ->label(__("Captcha Secret Key")),
                                    Forms\Components\Checkbox::make('enable_captcha')
                                        ->label(__("Enable Captcha"))
                                ]),
                            Forms\Components\Section::make()
                                ->schema([
                                    Forms\Components\TextInput::make("google_tag_code")
                                        ->label(__("Google Tag Code")),
                                    Forms\Components\TextInput::make("google_analytics_code")
                                        ->label(__("Google Analytics Code")),
                                    Forms\Components\TextInput::make("meta_pixel_code")
                                        ->label(__("Meta Pixel Code")),
                                    Forms\Components\TextInput::make('linked_in_partner_id')
                                        ->label(__("LinkedIn Partner")),
                                ]),
                            Forms\Components\Section::make()
                                ->schema([
                                    Forms\Components\TextInput::make("default_page_size")
                                        ->label(__("Default Page Size"))
                                        ->integer()
                                        ->minValue(1),
                                    Forms\Components\TextInput::make("insights_page_size")
                                        ->label(__("Insights Page Size"))
                                        ->integer()
                                        ->minValue(1),
                                    Forms\Components\TextInput::make('blogs_page_size')
                                        ->label(__("Blogs Page Size"))
                                        ->integer()
                                        ->minValue(1)
                                ]),
                            Forms\Components\Section::make()
                                ->schema([
                                    Forms\Components\TextInput::make("errors_in_manual_expense_reports")
                                        ->label(__("Errors In Manual Expense Reports"))
                                        ->integer()
                                        ->postfix('%')
                                        ->minValue(1),
                                    Forms\Components\TextInput::make("manual_report_submission_time")
                                        ->label(__("Manual Report Submission Time"))
                                        ->integer()
                                        ->postfix(__("Minutes"))
                                        ->minValue(1),
                                    Forms\Components\TextInput::make('additional_minutes_to_correct_single_expense_report')
                                        ->label(__("Additional Minutes To Correct Single Expense Report"))
                                        ->postfix(__("Minutes"))
                                        ->integer()
                                        ->minValue(1)
                                ]),
                            Forms\Components\Section::make()
                                ->schema([
                                    Forms\Components\TextInput::make('contact_us_mailing_list')
                                        ->label(__("Contact Us Mailing List")),
                                    Forms\Components\TextInput::make('book_a_demo_mailing_list')
                                        ->label(__("Book A Demo Mailing List"))
                                ])
                        ])
                        ->columnSpan(1)
                ])
            ]);
    }
}
