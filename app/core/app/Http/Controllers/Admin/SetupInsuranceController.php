<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Lib\FormProcessor;
use App\Models\InsuranceOrganization;
use App\Rules\FileTypeValidate;
use Illuminate\Http\Request;

class SetupInsuranceController extends Controller
{
    public function all()
    {
        $pageTitle = 'Setup Insurance Organization';
        $insuranceOrganizations = InsuranceOrganization::searchable(['name'])->orderBy('id', 'desc')->paginate(getPaginate());
        return view('admin.insurance.all', compact('pageTitle', 'insuranceOrganizations'));
    }

    public function add(Request $request, $id = 0)
    {
        $imgValidation = $id ? 'nullable' : 'required';
        $request->validate([
            'name'              => 'required|string|max:40',
            'image'             => [$imgValidation, new FileTypeValidate(['png', 'jpg', 'jpeg'])],
            'short_description' => 'required|string|max:255',
        ]);

        if ($id) {
            $insuranceOrganization = InsuranceOrganization::findOrFail($id);
            $message               = 'Insurance organization updated successfully';
        } else {
            $insuranceOrganization = new InsuranceOrganization();
            $message               = 'Insurance organization added successfully';
        }

        $insuranceOrganization->name              = $request->name;
        $insuranceOrganization->short_description = $request->short_description;

        if ($request->hasFile('image')) {
            try {
                $old = $insuranceOrganization->image;
                $insuranceOrganization->image = fileUploader($request->image, getFilePath('insurance_org'), getFileSize('insurance_org'), $old);
            } catch (\Exception $e) {
                $notify[] = ['error', 'Image could not be uploaded'];
                return back()->withNotify($notify);
            }
        }

        $insuranceOrganization->save();

        $notify[] = ['success', $message];
        return back()->withNotify($notify);
    }

    public function status($id)
    {
        return InsuranceOrganization::changeStatus($id);
    }

    public function configure($id)
    {
        $pageTitle = 'Configure Insurance Organization';
        $bank      = InsuranceOrganization::findOrFail($id);
        return view('admin.insurance.form', compact('pageTitle', 'bank'));
    }

    public function saveConfigure($id)
    {
        $setup          = InsuranceOrganization::findOrFail($id);
        $formProcessor  = new FormProcessor();
        $generate       = $formProcessor->generate('setup_insurance_org_' . $setup->id, true);
        $setup->form_id = @$generate->id ?? 0;
        $setup->save();

        $notify[] = ['success', 'Insurance organization setup configured successfully'];
        return back()->withNotify($notify);
    }
}
