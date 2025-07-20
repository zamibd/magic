@extends('admin.layouts.app')

@section('panel')
    <div class="row justify-content-center">

        <div class="col-md-12">
            <div class="show-filter mb-3 text-end">
                <button type="button" class="btn btn-outline--primary showFilterBtn btn-sm"><i class="las la-filter"></i>
                    @lang('Filter')</button>
            </div>
            <div class="card responsive-filter-card mb-4">
                <div class="card-body">
                    <form action="">
                        <div class="d-flex flex-wrap gap-4">
                            <div class="flex-grow-1">
                                <label>@lang('TRX/Username/Organization')</label>
                                <input type="search" name="search" value="{{ request()->search }}" class="form-control">
                            </div>

                            <div class="flex-grow-1">
                                <label>@lang('Date')</label>
                                <x-search-date-field :icon="false" />
                            </div>
                            <div class="flex-grow-1 align-self-end">
                                <button class="btn btn--primary w-100 h-45"><i class="fas fa-filter"></i>
                                    @lang('Filter')</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-12">
            <div class="card b-radius--10 bg--transparent shadow-none">
                <div class="card-body p-0">
                    <div class="table-responsive--sm table-responsive">
                        <table class="table--light style--two table bg-white">
                            <thead>
                                <tr>
                                    <th>@lang('Organization')</th>
                                    <th>@lang('Amount')</th>
                                    <th>@lang('User')</th>
                                    <th>@lang('Status')</th>
                                    <th>@lang('Paid At')</th>
                                    <th>@lang('Action')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($allInsurance as $insurance)
                                    <tr>
                                        <td>
                                            <span class="fw-bold d-block">{{ __($insurance->organization->name) }}</span>
                                        </td>
                                        <td>
                                            <div>
                                                <span class="fw-bold d-block">{{ showAmount($insurance->amount) }}</span>
                                                {{ $insurance->trx }}
                                            </div>
                                        </td>
                                        <td>
                                            <span class="fw-bold">{{ @$insurance->user->fullname }}</span>
                                            <br>
                                            <span class="small">
                                                <a
                                                   href="{{ route('admin.users.detail', @$insurance->user->id) }}"><span>@</span>{{ $insurance->user->username }}</a>
                                            </span>
                                        </td>
                                        <td>
                                            @php echo $insurance->statusBadge; @endphp
                                        </td>
                                        <td>
                                            <div>
                                                <span
                                                      class="fw-bold d-block">{{ showDateTime($insurance->created_at) }}</span>
                                                <span>{{ diffForHumans($insurance->created_at) }}</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="button--group">
                                                <button class="btn btn-sm btn-outline--primary actionBtn"
                                                        data-data="{{ $insurance }}"
                                                        data-amount="{{ showAmount($insurance->amount) }}">
                                                    <i class="la la-cog"></i> @lang('Action')
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td class="text-muted text-center" colspan="100%">{{ __($emptyMessage) }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table><!-- table end -->
                    </div>
                </div>
                @if ($allInsurance->hasPages())
                    <div class="card-footer py-4">
                        {{ paginateLinks($allInsurance) }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div id="actionModal" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="createModalLabel">@lang('Mobile Recharge')</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <i class="las la-times"></i>
                    </button>
                </div>
                <form class="form-horizontal" method="post" action="{{ route('admin.insurance.payment.change.status') }}">
                    @csrf
                    <input type="hidden" name="id" required>
                    <div class="modal-body">
                        <ul class="list-group list-group-flush mb-3">
                        </ul>
                        <div class="row">
                            <div class="col-lg-12 status-area">
                                <div class="form-group">
                                    <label>@lang('Select Status')</label>
                                    <select name="status" class="form-control select2" data-minimum-results-for-search="-1"
                                            required>
                                        <option value="">@lang('Select One')</option>
                                        <option value="{{ Status::APPROVED }}">@lang('Approve')</option>
                                        <option value="{{ Status::REJECTED }}">@lang('Reject')</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-12 reason d-none">
                                <div class="form-group">
                                    <label>@lang('Reason for Rejection')</label>
                                    <textarea name="message" class="form-control" rows="3">{{ old('message') }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn--primary h-45 w-100">@lang('Submit')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection


@push('script')
    <script>
        (function($) {
            "use strict";
            $('.actionBtn').on('click', function() {
                var modal = $('#actionModal');
                var data = $(this).data('data');
                var amount = $(this).data('amount');

                if (data.status != 0) { // 0 => Pending
                    modal.find('.modal-footer').addClass('d-none');
                    $('.status-area').addClass('d-none');
                } else {
                    modal.find('.modal-footer').removeClass('d-none');
                    $('.status-area').removeClass('d-none');
                }

                if (data.status == 2) { // 2 => Rejected
                    $('[name=message]').prop('readonly', true).val(data.admin_feedback).parents('.reason')
                        .removeClass('d-none');
                } else {
                    $('[name=message]').prop('readonly', false).val('').parents('.reason').addClass('d-none');
                }

                var html = `
                    <li class="list-group-item px-0 justify-content-between d-flex flex-wrap">
                        <span>@lang('Status')</span>
                        <span class='fw-bold'>${data.status_badge}</span>
                    </li>
                    <li class="list-group-item px-0 justify-content-between d-flex flex-wrap">
                        <span>@lang('Organization')</span>
                        <span class='fw-bold'>${data.organization.name}</span>
                    </li>
                    <li class="list-group-item px-0 justify-content-between d-flex flex-wrap">
                        <span>@lang('Amount')</span>
                        <span class='fw-bold'>${amount}</span>
                    </li>
                    <li class="list-group-item px-0 justify-content-between d-flex flex-wrap">
                        <span>@lang('Charge')</span>
                        <span class='fw-bold'>${data.charge}</span>
                    </li>
                    <li class="list-group-item px-0 justify-content-between d-flex flex-wrap">
                        <span>@lang('TRX')</span>
                        <span class='fw-bold'>${data.trx}</span>
                    </li>
                    <li class="list-group-item px-0 justify-content-between d-flex flex-wrap">
                        <span>@lang('User')</span>
                        <span class='fw-bold'>${data.user.firstname+' '+data.user.lastname}</span>
                    </li>
                `;

                modal.find('.list-group').html(html);
                modal.find('input[name=id]').val(data.id);
                modal.modal('show');
            });

            $('select[name=status]').on('change', function() {
                if ($(this).val() == 2) {
                    $('[name=message]').prop('required', true);
                    return $('.reason').removeClass('d-none');
                }
                $('[name=message]').prop('required', false);
                return $('.reason').addClass('d-none');
            }).change();

        })(jQuery);
    </script>
@endpush
