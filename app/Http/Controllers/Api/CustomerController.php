<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CustomerResource;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;



class CustomerController extends Controller

{
    public function index()

    {

        return CustomerResource::collection(
            Customer::orderBy('name')->paginate(15)

        );

    }


public function store(Request $request)

{

    $data = $request->validate([

        'name' => ['required', 'string', 'max:255'],

        'email' => ['required', 'email', 'unique:customers,email'],

        'company' => ['nullable', 'string', 'max:255'],

    ]);



    $customer = Customer::create($data);



    return (new CustomerResource($customer))

        ->response()

        ->setStatusCode(201);

}



public function show(Customer $customer)

{

    return new CustomerResource($customer);

}



public function update(Request $request, Customer $customer)

{

    $data = $request->validate([

        'name' => ['sometimes', 'required', 'string', 'max:255'],

        'email' => ['sometimes', 'required', 'email', Rule::unique('customers', 'email')->ignore($customer->id)],

        'company' => ['nullable', 'string', 'max:255'],

    ]);



    $customer->update($data);



    return new CustomerResource($customer);

}



public function destroy(Customer $customer)

{

    $customer->delete();



    return response()->noContent();

}

}