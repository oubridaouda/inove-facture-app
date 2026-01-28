<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDocumentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'document_type' => ['required', 'in:proforma,definitive,devis,bordereau'],
            'document_date' => ['required', 'date'],
            'client_id' => ['required', 'exists:clients,id'],
            'subtotal' => ['nullable', 'numeric', 'min:0'],
            'tax' => ['nullable', 'numeric', 'min:0'],
            'total' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'columns' => ['nullable', 'array', 'min:1'],
            'columns.*.title' => ['required_with:columns', 'string', 'max:100'],
            'columns.*.field' => ['required_with:columns', 'string', 'in:number,description,quantity,unit_price,total'],
            'columns.*.width' => ['nullable', 'string', 'max:10'],
            'columns.*.align' => ['nullable', 'string', 'in:left,center,right'],
            'status' => ['nullable', 'in:draft,sent,paid,cancelled'],

            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['nullable', 'exists:products,id'],
            'items.*.description' => ['required', 'string', 'max:500'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.unit_price' => ['required', 'numeric', 'min:0'],
            'items.*.total' => ['nullable', 'numeric', 'min:0'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'document_type.required' => 'Le type de document est obligatoire.',
            'document_type.in' => 'Le type de document n\'est pas valide.',
            'document_date.required' => 'La date est obligatoire.',
            'document_date.date' => 'La date n\'est pas valide.',
            'client_id.required' => 'Le client est obligatoire.',
            'client_id.exists' => 'Le client selectionne n\'existe pas.',

            'items.required' => 'Vous devez ajouter au moins un article.',
            'items.min' => 'Vous devez ajouter au moins un article.',
            'items.*.description.required' => 'La description de l\'article est obligatoire.',
            'items.*.quantity.required' => 'La quantite est obligatoire.',
            'items.*.quantity.min' => 'La quantite doit etre au moins 1.',
            'items.*.unit_price.required' => 'Le prix unitaire est obligatoire.',
        ];
    }
}
