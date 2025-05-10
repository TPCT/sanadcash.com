@extends('layouts.main')

@section('title', __("site.Pricing"))
@section('id', 'Pricing')

@section('content')
    <x-layout.header-image title="{{__('site.Pricing')}}"></x-layout.header-image>
    @if($pricing_first_section)
        <section class="HowItWorks-1st-Section">
            <div class="container section-Topic-container my-5">
                <h2>{{$pricing_first_section->title}}</h2>
                {!! $pricing_first_section->description !!}
            </div>
            <div class="container Blogs-Cards">
                @foreach($pricing_first_section->features ?? [] as $feature)
                    <div class="Blogs-card">
                        <div class="blog-card-icon">
                            <img src="{{asset('/storage/' . $feature['image'])}}" alt="" />
                        </div>
                        <h2>{{$feature['title'][$language]}}</h2>
                        {!! $feature['description'][$language] !!}

                        @if ($feature['link'][$language])
                            <a href="{{$feature['link'][$language]}}">
                                @lang('site.Get Started')
                                <img
                                        class="readmore-arrow"
                                        src="{{asset("/images/icons/arrow-right.png")}}"
                                        alt=""
                                />
                            </a>
                        @endif
                    </div>
                @endforeach
            </div>
        </section>

        @if ($pricing_first_section->buttons)
            <div class="container d-flex justify-content-center gap-4 mt-5 mb-5">
                @if ($pricing_first_section->buttons[0])
                    <a href="{{$pricing_first_section->buttons[0]['url'][$language]}}">
                        <button class="main-btn">{{$pricing_first_section->buttons[0]['text'][$language]}}</button>
                    </a>
                @endif
                @if (isset($pricing_first_section->buttons[1]))
                    <a href="{{$pricing_first_section->buttons[1]['url'][$language]}}">
                        <button class="secondary-btn">{{$pricing_first_section->buttons[1]['text'][$language]}}</button>
                    </a>
                @endif
            </div>
        @endif
    @endif

    <section class="pricing-table-section">
        <div class="container section-Topic-container my-2 pt-4">
{{--            <span>@lang('site.PRICING_TABLE_TITLE')</span>--}}
            <h2>@lang('site.PRICING_TABLE_BRIEF')</h2>
        </div>
        <div class="container pricing-table-container">
            @if(count($package_categories) > 1)
                <div
                        class="div table-toggle-box d-flex justify-content-center gap-2 mb-4"
                >
                    <ul class="nav nav-pills mb-0" id="pills-tab" role="tablist">
                        @foreach($package_categories as $index => $package_category)
                            <li class="nav-item" role="presentation">
                                <button
                                        class="btn btn-secondary @if($loop->index == 0) active @endif package-selector"
                                        data-bs-toggle="pill"
                                        type="button"
                                        role="tab"
                                        aria-selected="false"
                                        data-package-id="{{$package_category->id}}"
                                >
                                    {{$package_category->title}}
                                </button>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="tab-content" id="pills-tabContent">
                <div
                        class="tab-pane fade active show"
                        id="pills-contact"
                        role="tabpanel"
                        aria-labelledby="pills-contact-tab"
                >
                    <table class="table">
                        <thead>
                        <tr>
                            <th scope="col">
                                <p>@lang('site.Advantages')</p>
                            </th>
                            @foreach($packages as $package)
                                <th scope="col">
                                    <p>{{$package->name}}</p>
                                    <h2>@lang('site.Minimum') {{$package->minimum_users}} @lang('site.Users')</h2>
                                    <div style="visibility: @if($package->offer_title) visible @else hidden @endif"><p>{{$package->offer_title ?: "offer"}}</p></div>
                                </th>
                            @endforeach
                        </tr>
                        </thead>
                        <tbody>
                        @foreach(\App\Models\Dropdown::whereCategory(\App\Models\Dropdown::PACKAGE_FEATURE)->active()->get() as $feature)
                            <tr class="{{$feature->slug}}-row">
                                <td>{{$feature->title}}</td>
                                @foreach($packages as $package)
                                    @if(!isset($package->features[$feature->slug]))
                                        <td></td>
                                    @elseif ($package->features[$feature->slug]['checkbox'])
                                        <td>
                                            <i class="fa-solid fa-check"></i>
                                        </td>
                                    @elseif ($package->features[$feature->slug]['coming-soon'])
                                        <td colspan="{{count($packages)}}">
                                            @lang('site.Coming Soon')
                                        </td>
                                        @break
                                    @else
                                        <td>
                                            {{$package->features[$feature->slug][app()->getLocale()]}}
                                        </td>
                                    @endif
                                @endforeach
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @if($packages_brief_section)
            <div class="container mt-2 packages-brief-section">
                {!! $packages_brief_section->description !!}
            </div>
        @endif

    </section>

    @if ($pricing_second_section)
        <section class="Pricing-3rd-section">
            <div class="container Pricing-3rd-section-container">
                <div>
                    <h2>{{$pricing_second_section->title}}</h2>
                    {!! $pricing_second_section->description !!}

                    @if ($pricing_second_section->buttons[0])
                        <a href="{{$pricing_second_section->buttons[0]['url'][$language]}}">
                            <button class="main-btn">{{$pricing_second_section->buttons[0]['text'][$language]}}</button>
                        </a>
                    @endif
                    @if (isset($pricing_second_section->buttons[1]))
                        <a href="{{$pricing_second_section->buttons[1]['url'][$language]}}">
                            <button class="secondary-btn">{{$pricing_second_section->buttons[1]['text'][$language]}}</button>
                        </a>
                    @endif
                </div>
                <img src="{{asset('/storage/' . $pricing_second_section->media)}}" alt="" />
            </div>
        </section>
    @endif

@endsection

@push('script')
    <script>
        $(".package-selector").on('click', function(){
            $("#pills-tabContent").load('{{route('site.pricing')}}?package_id=' + $(this).data('package-id') + " #pills-tabContent")
        })
    </script>
@endpush