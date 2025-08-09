<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Traits\CrudOperationTrait;
use App\Traits\ResponseTrait;
use Illuminate\Http\Request;
use Exception;
use DB;

class EnrollAssignController extends Controller
{
    use CrudOperationTrait, ResponseTrait;
    public function getRules($id = null)
    {
        return [
            'name' => 'required',
            'password' => 'required|min:6',
            'password_confirmation' => 'required|same:password',
            'email' => 'required|unique:users,email,' . $id,
            'role_permission_id' => 'nullable|exists:role_permissions,id'
        ];
    }

    public function onCreate(Request $request)
    {
        $fields = $request->validate($this->getRules());
        try {
            $userId = auth()->id();
            DB::beginTransaction();
            User::create([
                'name' => $fields['name'],
                'password' => bcrypt($fields['password']),
                'email' => $fields['email'],
                'created_by' => $userId,
                'created_at' => now(),
            ]);
            DB::commit();
            return $this->dataResponse('success', 21, __('response.create_success'));
        } catch (Exception $exception) {
            DB::rollBack();
            return $this->dataResponse('error', 500, __('response.create_failed'), $exception->getMessage());
        }
    }

    public function onUpdate(Request $request, $id)
    {
        return $this->updateRecord(User::class, $this->getRules($id), $request, 'User', $id);
    }

    public function onDelete($id)
    {
        return $this->deleteRecord(User::class, 'User', $id);
    }


}
