<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\User\PersonalInformationModel;
use App\Traits\CrudOperationTrait;
use App\Traits\ResponseTrait;
use Illuminate\Http\Request;
use Exception;
use DB;

class PersonalInformationController extends Controller
{

    use CrudOperationTrait, ResponseTrait;
    public function getRules()
    {
        return [
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name' => 'required|string|max:255',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|in:0,1,2',
            'address' => 'required|string|max:255',
        ];
    }
    public function onCreate(Request $request)
    {
        $userId = auth()->id();
        if (PersonalInformationModel::where('user_id', $userId)->exists()) {
            return $this->dataResponse('error', 409, __('response.record_exists'));
        }
        $currentDate = strtotime(now());
        $dateOfBirth = strtotime($request->date_of_birth);
        $age = $currentDate - $dateOfBirth;
        $request->merge([
            'user_id' => $userId,
            'age' => intVal(floor($age / (365 * 24 * 60 * 60)))
        ]);

        $additionalRules = [
            'user_id' => 'required|exists:users,id',
            'age' => 'required|integer|min:0',
        ];
        $rules = array_merge($this->getRules(), $additionalRules);

        return $this->createRecord(PersonalInformationModel::class, $rules, $request, 'User Personal Information');
    }

    public function onUpdate(Request $request, $id)
    {
        $fields = $request->validate($this->getRules());
        try {
            $record = PersonalInformationModel::find($id)->first();
            if (!$record) {
                return $this->dataResponse('error', 404, __('response.record_not_found'));
            }
            DB::beginTransaction();
            if (isset($fields['date_of_birth']) && !empty($fields['date_of_birth'])) {
                $dateOfBirth = strtotime($fields['date_of_birth']);
                $currentDate = strtotime(now());
                $age = $currentDate - $dateOfBirth;
                $fields['age'] = intVal(floor($age / (365 * 24 * 60 * 60)));
            }
            $record->update($fields);
            DB::commit();
            return $this->dataResponse('success', 200, __('response.update_success'), $record);
        } catch (Exception $exception) {
            DB::rollBack();
            return $this->dataResponse('error', 500, __('response.update_failed'), $exception->getMessage());
        }
    }

    public function onDelete($id)
    {
        return $this->deleteRecord(PersonalInformationModel::class, 'User Personal Information', $id);
    }

    public function onGet($id)
    {
        return $this->getRecordById(PersonalInformationModel::class, 'User Personal Information', $id);
    }

    public function onGetCurrent($status = null)
    {
        $whereFields = null;
        if ($status) {
            $whereFields = ['status' => $status];
        }
        return $this->getCurrentRecord(PersonalInformationModel::class, $whereFields, null, null, 'User Personal Information');
    }
}
