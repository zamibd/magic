<?php

namespace App\Http\Controllers\Api;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Lib\Api\UserActionProcess;
use App\Lib\FormProcessor;
use App\Models\InsuranceData;
use App\Models\InsuranceOrganization;
use App\Models\Transaction;
use App\Models\TransactionCharge;
use App\Models\UserAction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class InsuranceController extends Controller {
    public function insuranceOrganizations() {
        $notify[]               = "Insurance Organizations";
        $user                   = auth()->user();
        $insuranceOrganizations = InsuranceOrganization::active()->with('form')->whereHas('form')->get();
        $insuranceCharge        = TransactionCharge::where('slug', 'insurance_charge')->first();
        return responseSuccess('insurance_organizations', $notify, [
            'user'                    => $user,
            'otp_type'                => otpType(),
            'image_path'              => getFilePath('insurance_org'),
            'insurance_charge'        => $insuranceCharge,
            'insurance_organizations' => $insuranceOrganizations,
        ]);
    }

    public function insurancePayment(Request $request) {
        $baseRules = [
            'amount'          => 'required|gt:0',
            'organization_id' => 'required|exists:insurance_organizations,id',
            'otp_type'        => otpType(validation: true),
            'pin'             => 'required',
        ];

        $organizationForm = InsuranceOrganization::active()
            ->with('form')
            ->find($request->organization_id)?->form;

        $formData = $organizationForm?->form_data ?? [];

        $formProcessor = new FormProcessor();
        $dynamicRules  = $formProcessor->valueValidation($formData);

        $rules = array_merge($baseRules, $dynamicRules ?? []);

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors());
        }

        $user = auth()->user();

        if (!Hash::check($request->pin, $user->password)) {
            return responseError('invalid_pin', ['Provided PIN is incorrect.']);
        }

        $userData = $formProcessor->processFormData($request, $formData);

        $insuranceCharge = TransactionCharge::where('slug', 'insurance_charge')->first();

        if (!$insuranceCharge) {
            return responseError('validation_error', ['Insurance charge not found.']);
        }

        $fixedCharge   = $insuranceCharge->fixed_charge;
        $percentCharge = ($request->amount * $insuranceCharge->percent_charge) / 100;
        $chargeCap     = getAmount($insuranceCharge->cap);
        $totalCharge   = getAmount($fixedCharge + $percentCharge);

        if ($totalCharge > $chargeCap) {
            $totalCharge = $chargeCap;
        }

        $totalAmount = $request->amount + $totalCharge;

        if ($user->balance < $totalAmount) {
            return responseError('validation_error', ["You don't have enough balance to make this payment."]);
        }

        $userAction          = new UserActionProcess();
        $userAction->user_id = $user->id;
        $userAction->act     = 'insurance_payment';

        $userAction->details = [
            'amount'          => $request->amount,
            'total_amount'    => $totalAmount,
            'total_charge'    => $totalCharge,
            'organization_id' => $request->organization_id,
            'user_data'       => $userData,
            'done_route'      => 'api.insurance.payment.done',
        ];

        if (count(otpType())) {
            $userAction->type = $request->otp_type;
        }

        $userAction->submit();

        if ($userAction->verify_api_otp) {
            return responseSuccess('verify_otp', ['Verify OTP.'], [
                'action_id' => $userAction->action_id,
            ]);
        }

        return callApiMethod($userAction->next_route, $userAction->action_id);
    }

    public function insurancePaymentDone($actionId) {
        $user = auth()->user();

        $userAction = UserAction::where('user_id', $user->id)
            ->where('user_type', 'USER')
            ->where('is_api', Status::YES)
            ->where('is_used', Status::NO)
            ->where('id', $actionId)
            ->first();

        if (!$userAction) {
            $notify[] = 'Sorry! Unable to process';
            return responseError('validation_error', $notify);
        }

        $details = $userAction->details;

        if (@$userAction->details->total_amount > $user->balance) {
            $notify[] = 'Sorry! Insufficient balance';
            return responseError('validation_error', $notify);
        }

        $userAction->is_used = Status::YES;
        $userAction->save();

        $user->balance -= $details->total_amount;
        $user->save();

        $transaction                = new Transaction();
        $transaction->user_id       = $user->id;
        $transaction->user_type     = 'USER';
        $transaction->before_charge = $details->amount;
        $transaction->amount        = $details->total_amount;
        $transaction->post_balance  = $user->balance;
        $transaction->charge        = $details->total_charge;
        $transaction->charge_type   = '+';
        $transaction->trx_type      = '-';
        $transaction->remark        = 'insurance_payment';
        $transaction->details       = 'Insurance Payment';
        $transaction->receiver_id   = 0;
        $transaction->receiver_type = null;
        $transaction->trx           = getTrx();
        $transaction->save();

        $insuranceData            = new InsuranceData();
        $insuranceData->org_id    = $details->organization_id;
        $insuranceData->user_id   = $user->id;
        $insuranceData->user_data = $details->user_data;
        $insuranceData->amount    = $details->amount;
        $insuranceData->charge    = $details->total_charge;
        $insuranceData->trx       = $transaction->trx;
        $insuranceData->save();

        $notify[] = "Insurance payment successful";
        return responseSuccess('insurance_payment', $notify, [
            'insurance_data' => $insuranceData,
        ]);
    }

    public function paymentHistory() {
        $user          = auth()->user();
        $insuranceData = InsuranceData::with('organization')
            ->where('user_id', $user->id)
            ->orderBy('id', 'desc')
            ->get();

        if ($insuranceData->isEmpty()) {
            $notify[] = "Payment history not found";
            return responseError('payment_history', $notify);
        }

        $notify[] = "Payment History";
        return responseSuccess('payment_history', $notify, [
            'file_path'       => getFilePath('verify'),
            'payment_history' => $insuranceData,
        ]);
    }
}
