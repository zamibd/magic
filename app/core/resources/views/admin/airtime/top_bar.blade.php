<ul class="nav nav-tabs mb-4 topTap breadcrumb-nav" role="tablist">
    <button class="breadcrumb-nav-close"><i class="las la-times"></i></button>
    <li class="nav-item {{ menuActive('admin.airtime.countries') }}" role="presentation">
        <a href="{{ route('admin.airtime.countries') }}" class="nav-link text-dark" type="button">
            <i class="las la-globe"></i>@lang('Countries')
        </a>
    </li>
    <li class="nav-item {{ menuActive('admin.airtime.operators') }}" role="presentation">
        <a href="{{ route('admin.airtime.operators') }}" class="nav-link text-dark" type="button">
            <i class="las la-sim-card"></i>@lang('Operators')
        </a>
    </li>
</ul>
