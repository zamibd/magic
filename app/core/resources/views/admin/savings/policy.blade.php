@extends('admin.layouts.app')

@section('panel')
    @push('topBar')
        @include('admin.savings.top_bar')
    @endpush

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('admin.savings.policy.update') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label>@lang('Policy')</label>
                            <textarea name="description" class="form-control nicEdit" rows="10">@php echo @$policy->data_values->description @endphp</textarea>
                        </div>
                        <button type="submit" class="btn btn--primary w-100 h-45">@lang('Submit')</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
