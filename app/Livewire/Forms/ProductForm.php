<?php

namespace App\Livewire\Forms;

use App\Models\Product;
use Livewire\Attributes\Validate;
use Livewire\Form;

class ProductForm extends Form
{
    public ?Product $product;

    #[Validate('required|string|max:255', as:'product name')]
    public $name;
    #[Validate('nullable|string|max:1000')]
    public $description;
    #[Validate('nullable|integer|min:0')]
    public $stock = 0;
    #[Validate('required|numeric|min:0')]
    public $price;

    public function setProduct(Product $product) {
        $this->product = $product;
        $this->name = $product->name;
        $this->description = $product->description;
        $this->stock = $product->stock;
        $this->price = $product->price;
    }

    public function store() {
        $this->validate();
        Product::create([
            'name' => $this->name,
            'description' => $this->description,
            'price' => $this->price,
            'stock' => $this->stock,
        ]);
    }

    public function update() {
        $this->validate();
        $this->product->update($this->all());
    }
}