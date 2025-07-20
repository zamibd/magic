@php
    $banner = getContent('banner.content', true);
    $appLink = @getContent('app_link.content',true)->data_values;
@endphp


<section class="banner-section pb-60">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="banner-content">
                    <h1 class="banner-content__title text-center">{{ __(@$banner->data_values->heading) }}</h1>
                    <p class="banner-content__desc text-center">{{ __(@$banner->data_values->subheading) }}</p>
                    <div class="banner-content__button flex-center gap-3 flex-align">
                        <a href="{{ @$appLink->user_app_download_link_android }}" >
                            <img src="{{ getImage('assets/images/frontend/app_link/' . @$appLink->play_store_image, '180x50') }}" alt="@lang('image')">
                        </a>
                        <a href="{{ @$appLink->user_app_download_link_ios }}" >
                            <img src="{{ getImage('assets/images/frontend/app_link/' . @$appLink->app_store_image, '180x50') }}" alt="@lang('image')">
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
