@php $user = auth()->user(); @endphp
<header class="header">
    <div class="header__top">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-3 col-sm-4 text-sm-start text-center d-sm-block d-none">
                    <a href="javascript:void(0)" class="header-username">{{ $user->fullname }}</a>
                </div>
                <div class="col-lg-9 col-sm-8">
                    
                </div>
            </div>
        </div>
    </div>
    <div class="header__bottom">
        <div class="container">
            
        </div>
    </div><!-- header__bottom end -->
</header>
