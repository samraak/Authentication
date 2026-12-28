<?php

namespace App\Http\Requests;

use Auth;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
class StoreUserRequest extends FormRequest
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
           
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
            'password_confirmation' => ['required', 'same:password'],
           'role' => ['required', 'in:admin,manager,user'],
        ];
    }
    public function messages(): array
{
    return [
        'name.required' => 'Name is required.',
        'name.string' => 'Name must be a valid string.',
        'email.required' => 'Email is required.',
        'email.email' => 'Please enter a valid email address.',
        'password.required' => 'Password is required.',
        'password.string' => 'Password must be a valid string.',
        'role.required' => 'Role is Required.',
        
    ];
}
/**
      * Method failedValidation
      *
      * @param Validator $validator [explicite description]
      *
      * @return void
      */
     public function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json(
            [
                'success' => false,
                'message' => 'Validation Error',
                'errors' => $validator->errors()
            ],
            403
        ));
    }

    /**
     * Method failedAuthorization
     *
     * @return void
     */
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
