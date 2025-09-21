@extends('layouts.app_layout')

@section('title', 'Products')

@section('styles')
    {{-- Page-specific stylesheet for the products page --}}
    <link rel="stylesheet" href="{{ asset('css/products.css') }}">
@endsection

@section('content')
<div class="container py-4">
    <div class="row align-items-center mb-4 g-3">
        {{-- Page Title --}}
        <div class="col-12 col-md-6">
            <h1 class="fw-bold display-9 mb-0 text-white">Products</h1>
        </div>
        {{-- Add Product Button --}}
        <div class="col-12 col-md-6 d-flex justify-content-md-end justify-content-start">
            <button type="button" class="btn btn-custom-light btn-md shadow-sm" data-bs-toggle="modal" data-bs-target="#addProductModal">
                <i class="bi bi-plus-circle"></i> Add Product
            </button>
        </div>
    </div>

    <!-- Add Product Modal -->
    <div class="modal fade" id="addProductModal" tabindex="-1" aria-labelledby="addProductModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-semibold" id="addProductModalLabel">Add New Product</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="productForm">
                        <div class="mb-3">
                            <label for="productName" class="form-label">Product Name</label>
                            <input type="text" class="form-control" id="productName" name="productName" required>
                        </div>
                        <div class="mb-3">
                            <label for="quantity" class="form-label">Quantity</label>
                            <input type="number" class="form-control" id="quantity" name="quantity" min="1" required>
                        </div>
                        <div class="mb-3">
                            <label for="price" class="form-label">Price</label>
                            <input type="number" class="form-control" id="price" name="price" min="0" step="0.01" required>
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                        </div>
                        <button type="submit" class="btn btn-custom-light w-100 mt-2">Add Product</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- You can add your product table or grid here --}}
    <div class="product-list-placeholder text-center p-5 rounded-4">
        <p class="fs-4">Your products will be displayed here.</p>
    </div>

</div>

<script>
    // This script can remain here or be moved to a separate JS file
    document.addEventListener('DOMContentLoaded', function () {
        var productForm = document.getElementById('productForm');
        productForm.addEventListener('submit', function (e) {
            e.preventDefault();
            // Handle your form submission logic here (e.g., via AJAX)
            console.log('Form submitted!');
            
            // Hide the modal and reset the form
            var modal = bootstrap.Modal.getInstance(document.getElementById('addProductModal'));
            modal.hide();
            productForm.reset();
        });
    });
</script>
@endsection