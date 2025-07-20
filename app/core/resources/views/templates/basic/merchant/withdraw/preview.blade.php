@extends($activeTemplate.'layouts.merchant_master')

@section('content')
<div class="row justify-content-center mt-5">
    <div class="col-xl-6 col-lg-6 col-md-8">
       <form action="" method="POST">
           @csrf
            <div class="d-widget shadow-sm">
                <div class="d-widget__header text-center">
                    <h6>{{__($withdraw->method->name)}}</h6>
                </div>
                <div class="d-widget__content">
                    <ul class="cmn-list-two text-center">
                        <li>
                            @lang('Requested Amount '):
                            <strong>{{showAmount($withdraw->amount)}} </strong>
                        </li>
                        <li>
                            @lang('Withdraw Charge '):
                            <strong>{{showAmount($withdraw->charge)}}</strong>
                        </li>
                        <li>
                            @lang('You will get '): <strong> {{showAmount($withdraw->final_amount)}}</strong>
                        </li>
                        <li>
                            @lang('Your balance will be '): <strong> {{showAmount(merchant()->balance - $withdraw->amount)}}</strong>
                        </li>
                    </ul>

                    @include($activeTemplate.'partials.otp_type')
                    
                </div>
                <div class="d-widget__footer text-center border-0 pb-3">
                    <button type="submit" class="btn btn-md w-100 d-block btn--base">@lang('Confirm') <i class="las la-long-arrow-alt-right"></i></button>
                </div>
            </div><!-- d-widget end -->
       </form>
    </div>
</div>
@endsection

