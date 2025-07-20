<ul class="nav nav-tabs mb-4 topTap breadcrumb-nav" role="tablist">
    <button class="breadcrumb-nav-close"><i class="las la-times"></i></button>
    <li class="nav-item {{ menuActive('admin.reward.level.all') }}" role="presentation">
        <a href="{{ route('admin.reward.level.all') }}" class="nav-link text-dark" type="button">
            <i class="las la-trophy"></i> @lang('Levels')
        </a>
    </li>
    <li class="nav-item {{ menuActive('admin.reward.all') }}" role="presentation">
        <a href="{{ route('admin.reward.all') }}" class="nav-link text-dark" type="button">
            <i class="las la-award"></i> @lang('Rewards')
        </a>
    </li>
</ul>
