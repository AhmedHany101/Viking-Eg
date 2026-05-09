<?php

namespace App\Rules;
use Closure;
use Illuminate\Contracts\Validation\Rule;

class GmailEmail implements Rule
{
    public function passes($attribute, $value)
    {
        return strpos($value, '@gmail.com') !== false;
    }

    public function message()
    {
        return 'The :attribute must be a Gmail address.';
    }

    public function validate($attribute, $value, $parameters, $validator)
    {
        if (!$this->passes($attribute, $value)) {
            $validator->errors()->add($attribute, $this->message());
        }
    }

    public function withValidator($validator)
    {
        $validator->addExtension('gmail', function ($attribute, $value, $parameters, $validator) {
            $this->validate($attribute, $value, $parameters, $validator);
            return true;
        });
    }
}
