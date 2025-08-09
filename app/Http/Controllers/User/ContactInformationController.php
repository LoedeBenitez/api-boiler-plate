<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\User\ContactInformationModel;
use App\Traits\CrudOperationTrait;
use App\Traits\ResponseTrait;
use Illuminate\Http\Request;

class ContactInformationController extends Controller
{
    use CrudOperationTrait, ResponseTrait;
    public function getRules($id = null)
    {
        return [
            'email' => 'required|unique:user_contact_informations,email,' . $id,
            'phone_number' => 'required|unique:user_contact_informations,phone_number,' . $id,
        ];
    }

    public function onCreate(Request $request)
    {
        $userId = auth()->id();
        if (ContactInformationModel::where('user_id', $userId)->exists()) {
            return $this->dataResponse('error', 409, __('response.record_exists'));
        }
        $request->merge([
            'user_id' => $userId,
        ]);

        $additionalRules = [
            'user_id' => 'required|exists:users,id',
        ];
        $rules = array_merge($this->getRules(), $additionalRules);

        return $this->createRecord(ContactInformationModel::class, $rules, $request, 'User Contact Information');
    }

    public function onUpdate(Request $request, $id)
    {
        return $this->updateRecord(ContactInformationModel::class, $this->getRules($id), $request, 'User Contact Information', $id);
    }

    public function onDelete($id)
    {
        return $this->deleteRecord(ContactInformationModel::class, 'User Contact Information', $id);
    }

    public function onGet($userId)
    {
        return $this->getRecordById(ContactInformationModel::class, 'User Contact Information', $userId);
    }

    public function onGetCurrent($status = null)
    {
        $whereFields = null;
        if ($status) {
            $whereFields = ['status' => $status];
        }
        return $this->getCurrentRecord(ContactInformationModel::class, $whereFields, null, null, 'User Contact Information');
    }
}
