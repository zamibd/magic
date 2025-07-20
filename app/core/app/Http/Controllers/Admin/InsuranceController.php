<?php

namespace App\Http\Controllers\Admin;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Models\InsuranceData;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;

class InsuranceController extends Controller {
    public function all() {
        $pageTitle    = 'All Insurance Payment';
        $allInsurance = $this->getInsuranceData();
        return view('admin.insurance.list', compact('pageTitle', 'allInsurance'));
    }

    public function pending() {
        $pageTitle    = 'Pending Insurance Payment';
        $allInsurance = $this->getInsuranceData('pending');
        return view('admin.insurance.list', compact('pageTitle', 'allInsurance'));
    }

    public function completed() {
        $pageTitle    = 'Completed Insurance Payment';
        $allInsurance = $this->getInsuranceData('completed');
        return view('admin.insurance.list', compact('pageTitle', 'allInsurance'));
    }

    public function cancelled() {
        $pageTitle    = 'Cancelled Insurance Payment';
        $allInsurance = $this->getInsuranceData('cancelled');
        return view('admin.insurance.list', compact('pageTitle', 'allInsurance'));
    }

    private function getInsuranceData($scope = null) {
        $query = InsuranceData::orderBy('id', 'desc')->with('organization', 'user');

        if ($scope) {
            $query->$scope();
        }

        return $query->searchable(['organization:name', 'user:username', 'trx'])->dateFilter()->paginate(getPaginate());
    }

    public function changeStatus(Request $request) {
        $request->validate([
            'id'      => 'required',
            'status'  => 'required|in:1,2',
            'message' => 'required_if:status,==,2',
        ]);

        $insurancePayment = InsuranceData::where('status', Status::PENDING)->findOrFail($request->id);
        $organization     = $insurancePayment->organization;
        $user             = User::findOrFail($insurancePayment->user_id);

        if ($request->status == Status::APPROVED) {
            $insurancePayment->status = Status::APPROVED;
            $insurancePayment->save();

            notify($user, 'INSURANCE_PAYMENT_APPROVE', [
                'amount'       => showAmount($insurancePayment->amount, currencyFormat: false),
                'charge'       => showAmount($insurancePayment->charge, currencyFormat: false),
                'mobile'       => $insurancePayment->user->mobile,
                'organization' => $organization->name,
                'trx'          => $insurancePayment->trx,
                'time'         => showDateTime($insurancePayment->created_at, 'd/M/Y @h:i a'),
            ]);

            $notify[] = ['success', 'Insurance payment has been approved successfully'];
            return back()->withNotify($notify);
        }

        $insurancePayment->status         = Status::REJECTED;
        $insurancePayment->admin_feedback = $request->message;
        $insurancePayment->save();

        $user->balance += $insurancePayment->amount;
        $user->save();

        $transaction                = new Transaction();
        $transaction->user_id       = $user->id;
        $transaction->user_type     = 'USER';
        $transaction->before_charge = $insurancePayment->amount;
        $transaction->amount        = $insurancePayment->amount;
        $transaction->post_balance  = $user->balance;
        $transaction->charge        = 0;
        $transaction->charge_type   = '-';
        $transaction->trx_type      = '+';
        $transaction->remark        = 'reject_insurance_payment';
        $transaction->details       = 'Rejection of insurance payment';
        $transaction->receiver_id   = 0;
        $transaction->receiver_type = null;
        $transaction->trx           = getTrx();
        $transaction->save();

        notify($user, 'INSURANCE_PAYMENT_REJECT', [
            'amount'       => showAmount($insurancePayment->amount, currencyFormat: false),
            'charge'       => showAmount($insurancePayment->charge, currencyFormat: false),
            'mobile'       => $insurancePayment->user->mobile,
            'organization' => $organization->name,
            'trx'          => $insurancePayment->trx,
            'post_balance' => $user->balance,
            'reason'       => $request->message,
            'time'         => showDateTime($insurancePayment->created_at, 'd/M/Y @h:i a'),
        ]);

        $notify[] = ['success', 'Insurance payment has been rejected successfully'];
        return back()->withNotify($notify);
    }
}
