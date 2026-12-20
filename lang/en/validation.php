<?php

/*
| Form error messages in English (spec 3.1: shown in red, under the field they refer to).
*/
return [
    'required' => 'The :attribute field is required.',
    'string' => 'The :attribute field must be text.',
    'integer' => 'The :attribute field is not valid.',
    'numeric' => 'The :attribute field must be a number.',
    'in' => 'The selected :attribute is not valid.',
    'exists' => 'The selected :attribute is not valid.',
    'unique' => 'The :attribute is already in use.',
    'same' => 'The :attribute and :other fields must match.',
    'regex' => 'The :attribute format is not valid.',
    'date_format' => 'The :attribute is not a valid date.',
    'before_or_equal' => 'The :attribute cannot be after :date.',
    'min' => ['string' => 'The :attribute must have at least :min characters.'],
    'max' => ['string' => 'The :attribute may have at most :max characters.'],
    'between' => ['numeric' => 'The :attribute must be between :min and :max.'],

    'custom' => [
        'username' => [
            'required' => 'Enter a username.',
            'min' => 'The username must have between 3 and 20 characters.',
            'max' => 'The username must have between 3 and 20 characters.',
            'regex' => 'The username may contain only letters and digits.',
            'unique' => 'This username is already taken.',
        ],
        'email' => [
            'required' => 'Enter an email address.',
            'max' => 'The email may have at most 100 characters.',
            'regex' => 'Enter an email in the format name@domain.extension.',
            'unique' => 'This email is already in use.',
        ],
        'password' => [
            'required' => 'Enter a password.',
            'min' => 'The password must have between 8 and 30 characters.',
            'max' => 'The password must have between 8 and 30 characters.',
            'regex' => 'The password must contain at least one letter and at least one digit.',
        ],
        'password_confirmation' => [
            'required' => 'Confirm the password.',
            'same' => 'The passwords do not match.',
        ],
        'type' => [
            'required' => 'Choose the type: Income or Expense.',
            'in' => 'Choose the type: Income or Expense.',
        ],
        'amount' => [
            'required' => 'Enter the amount.',
            'regex' => 'The amount must be between 0.01 and 999,999.99, with at most 2 decimals.',
            'numeric' => 'The amount must be between 0.01 and 999,999.99, with at most 2 decimals.',
            'between' => 'The amount must be between 0.01 and 999,999.99, with at most 2 decimals.',
        ],
        'date' => [
            'required' => 'Enter the date.',
            'date_format' => 'The date is not valid.',
            'before_or_equal' => 'The date cannot be in the future.',
        ],
        'category_id' => [
            'required' => 'Choose a category.',
            'integer' => 'Choose a category from the list.',
            'exists' => 'Choose a category from the list, of the selected type.',
        ],
        'description' => [
            'max' => 'The description may have at most 100 characters.',
        ],
        'name' => [
            'required' => 'Enter the category name.',
            'min' => 'The name must have between 2 and 30 characters.',
            'max' => 'The name must have between 2 and 30 characters.',
            'unique' => 'A category with this name and type already exists.',
        ],
        'budget_amount' => [
            'required' => 'Enter the budget amount.',
            'range' => 'The budget amount must be between 1.00 and 999,999.99, with at most 2 decimals.',
        ],
    ],

    'attributes' => [
        'username' => 'username',
        'email' => 'email',
        'password' => 'password',
        'password_confirmation' => 'password confirmation',
        'type' => 'type',
        'amount' => 'amount',
        'date' => 'date',
        'category_id' => 'category',
        'description' => 'description',
        'name' => 'name',
        'month' => 'month',
        'year' => 'year',
    ],
];
