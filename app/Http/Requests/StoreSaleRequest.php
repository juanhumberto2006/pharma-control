<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSaleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.cantidad' => [
                'required',
                'integer',
                'min:1',
                'max:100',
            ],
            'items.*.precio_unitario' => 'required|numeric|min:0.01',
            'metodo_pago' => 'required|in:efectivo,tarjeta,transferencia,mixto',
            'descuento' => 'nullable|numeric|min:0',
            'cliente_id' => 'nullable',
            'autorizacion_supervisor' => 'nullable|exists:users,id',
        ];
    }

    public function messages(): array
    {
        return [
            'items.required' => 'Debe agregar al menos un producto.',
            'items.min' => 'Debe agregar al menos un producto.',
            'items.*.product_id.required' => 'El producto es requerido.',
            'items.*.product_id.exists' => 'El producto no existe.',
            'items.*.cantidad.required' => 'La cantidad es requerida.',
            'items.*.cantidad.min' => 'La cantidad minima es 1.',
            'items.*.cantidad.max' => 'La cantidad maxima por item es 100.',
            'items.*.precio_unitario.required' => 'El precio es requerido.',
            'items.*.precio_unitario.min' => 'El precio debe ser mayor a 0.',
            'metodo_pago.required' => 'Seleccione un metodo de pago.',
            'metodo_pago.in' => 'Metodo de pago no valido.',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            foreach ($this->items as $index => $item) {
                $product = \App\Models\Product::find($item['product_id']);
                
                if ($product && $product->unit_price != $item['precio_unitario']) {
                    $validator->errors()->add(
                        "items.{$index}.precio_unitario",
                        "El precio no coincide con el registrado. Precio registrado: {$product->unit_price}"
                    );
                }
            }

            $total = collect($this->items)->sum(fn($i) => $i['cantidad'] * $i['precio_unitario']);
            $descuento = $this->descuento ?? 0;

            if ($descuento > 0 && $descuento > ($total * 0.10) && !$this->autorizacion_supervisor) {
                $validator->errors()->add(
                    'autorizacion_supervisor',
                    'Se requiere autorizacion del supervisor para descuentos mayores al 10%.'
                );
            }
        });
    }
}
