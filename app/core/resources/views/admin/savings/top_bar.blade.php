<ul class="nav nav-tabs mb-4 topTap breadcrumb-nav" role="tablist">
    <button class="breadcrumb-nav-close"><i class="las la-times"></i></button>
    <li class="nav-item {{ menuActive('admin.savings.interval.all') }}" role="presentation">
        <a href="{{ route('admin.savings.interval.all') }}" class="nav-link text-dark" type="button">
            <i class="las la-list"></i> @lang('Intervals')
        </a>
    </li>
    <li class="nav-item {{ menuActive('admin.savings.tenure.all') }}" role="presentation">
        <a href="{{ route('admin.savings.tenure.all') }}" class="nav-link text-dark" type="button">
            <i class="las la-clock"></i> @lang('Tenure')
        </a>
    </li>
    <li class="nav-item {{ menuActive(['admin.savings.org.*']) }}" role="presentation">
        <a href="{{ route('admin.savings.org.all') }}" class="nav-link text-dark" type="button">
            <i class="las la-city"></i> @lang('Organizations')
        </a>
    </li>
    <li class="nav-item {{ menuActive(['admin.savings.nominee.form']) }}" role="presentation">
        <a href="{{ route('admin.savings.nominee.form') }}" class="nav-link text-dark" type="button">
            <i class="las la-cog"></i> @lang('Nominee Form Config')
        </a>
    </li>
    <li class="nav-item {{ menuActive(['admin.savings.policy.index']) }}" role="presentation">
        <a href="{{ route('admin.savings.policy.index') }}" class="nav-link text-dark" type="button">
            <i class="la la-user-shield"></i> @lang('Policy')
        </a>
    </li>
</ul>
