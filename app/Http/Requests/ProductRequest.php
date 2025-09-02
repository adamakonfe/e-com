<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'name' => 'required|string|max:255|min:3',
            'description' => 'required|string|min:10',
            'price' => 'required|numeric|min:0.01|max:999999.99',
            'brand' => 'required|string|max:100',
            'category' => 'required|string|max:100',
            'stock' => 'required|integer|min:0|max:99999',
            'size' => 'nullable|string|max:50',
            'color' => 'nullable|string|max:50',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'compare_price' => 'nullable|numeric|min:0|gt:price'
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'Le nom du produit est obligatoire',
            'name.min' => 'Le nom doit contenir au moins 3 caractères',
            'price.required' => 'Le prix est obligatoire',
            'price.min' => 'Le prix doit être supérieur à 0',
            'description.min' => 'La description doit contenir au moins 10 caractères',
            'image.max' => 'L\'image ne doit pas dépasser 2MB',
            'compare_price.gt' => 'Le prix de comparaison doit être supérieur au prix de vente'
        ];
    }
}