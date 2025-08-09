<?php
namespace App\Traits;
use Exception;
use DB;

trait CrudOperationTrait
{
    use ResponseTrait;

    public function createRecord($model, $rules, $request, $modelName, $path = null)
    {
        $fields = $request->validate($rules);
        try {
            DB::beginTransaction();
            $record = new $model();
            $record->fill($fields);
            $record->created_by_id = auth()->id() ?? null;
            if ($request->hasFile('attachment')) {
                $attachmentPath = $request->file('attachment')->store($path);
                $filePath = env('APP_URL') . '/storage/' . substr($attachmentPath, 7); // Remove 'public/' from the path
                $request->attachment = $filePath;
            }
            $record->save();
            DB::commit();
            return $this->dataResponse('success', 201, $modelName . ': ' . __('response.create_success'), $record);
        } catch (Exception $exception) {
            DB::rollBack();
            return $this->dataResponse('error', 500, $modelName . ': ' . __('response.create_failed'), $exception->getMessage());
        }
    }

    public function updateRecord($model, $rules, $request, $modelName, $id, $path = null)
    {
        $fields = $request->validate($rules);

        try {
            $record = $model::find($id);
            if (!$record) {
                return $this->dataResponse('error', 404, $modelName . ': ' . __('response.record_not_found'));
            }
            $record->updated_by_id = auth()->id() ?? null;
            $record->update($fields);
            if ($request->hasFile('attachment')) {
                $attachmentPath = $request->file('attachment')->store($path);
                $filePath = env('APP_URL') . '/storage/' . substr($attachmentPath, 7); // Remove 'public/' from the path
                $request->attachment = $filePath;
            }
            $record->save();
            return $this->dataResponse('success', 200, $modelName . ': ' . __('response.update_success'), $record);
        } catch (Exception $exception) {
            return $this->dataResponse('error', 500, $modelName . ': ' . __('response.update_failed'), $exception->getMessage());
        }
    }

    public function deleteRecord($model, $modelName, $id)
    {
        try {
            DB::beginTransaction();
            $record = $model::find($id);
            if (!$record) {
                return $this->dataResponse('error', 404, $modelName . ': ' . __('response.record_not_found'));
            }
            $record->delete();
            DB::commit();
            return $this->dataResponse('success', 200, $modelName . ': ' . __('response.delete_success'));
        } catch (Exception $exception) {
            DB::rollBack();
            return $this->dataResponse('error', 500, $modelName . ': ' . __('response.delete_failed'), $exception->getMessage());
        }
    }

    public function getRecordById($model, $modelName, $id)
    {
        try {
            $record = $model::find($id);
            if (!$record) {
                return $this->dataResponse('error', 404, $modelName . ': ' . __('response.record_not_found'));
            }
            return $this->dataResponse('success', 200, $modelName . ': ' . __('response.record_found'), $record);
        } catch (Exception $exception) {
            return $this->dataResponse('error', 500, $modelName . ': ' . __('response.record_not_found'), $exception->getMessage());
        }
    }

    public function getAllRecords($model, $modelName)
    {
        try {
            $records = $model::all();
            return $this->dataResponse('success', 200, $modelName . ': ' . __('response.record_found'), $records);
        } catch (Exception $exception) {
            return $this->dataResponse('error', 500, $modelName . ': ' . __('response.record_not_found'), $exception->getMessage());
        }
    }

    public function getCurrentRecord($model, $whereFields, $withFields, $orderFields, $modelName, $triggerOr = false, $notNullFields = null)
    {
        try {
            $query = $model::query();
            if ($withFields) {
                $query->with($withFields);
            }
            if ($whereFields) {
                foreach ($whereFields as $field => $value) {
                    if ($triggerOr) {
                        $query->orWhere($field, $value[0], $value[1]);
                    } else {
                        $query->where($field, $value);
                    }
                }
            }
            if ($notNullFields) {
                foreach ($notNullFields as $field) {
                    $query->whereNotNull($field);
                }
            }
            if ($orderFields) {
                foreach ($orderFields as $field => $direction) {
                    $query->orderBy($field, $direction);
                }
            }
            $record = $query->get();
            if ($record->isEmpty()) {
                return $this->dataResponse('error', 404, $modelName . ': ' . __('response.record_not_found'));
            }
            return $this->dataResponse('success', 200, $modelName . ': ' . __('response.record_found'), $record);
        } catch (Exception $exception) {
            return $this->dataResponse('error', 500, $modelName . ': ' . __('response.record_not_found'), $exception->getMessage());
        }
    }
}
