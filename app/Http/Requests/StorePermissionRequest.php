<?php

namespace App\Http\Requests;
use Auth;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;

class StorePermissionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {  
       if(Auth::user()->role_id==1){
        return true;
       }
       else
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'permission_name' => 'required|string|unique:permissions,permission_name',
        ];
    }
     public function failedAuthorization()
    {
        throw new HttpResponseException(response()->json(
            [
                'success' => false,
                'message' => 'This action is unauthorized',
                'errors' => [
                    'authorization' => ['You do not have permission.']
                ]
            ],
            403
        ));
    }
}
