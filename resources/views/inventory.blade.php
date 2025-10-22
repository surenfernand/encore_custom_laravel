@extends('layouts.app')

@section('title', 'Inventory')

@section('content')
<h2>Inventory</h2>
<div class="d-flex justify-content-between my-3">
    <div><input type="text" class="form-control" placeholder="Search"></div>
    <div>
        <button class="btn btn-secondary">Export</button>
        <button class="btn btn-secondary">Import</button>
    </div>
</div>

<table class="table table-bordered align-middle">
    <thead class="table-light">
        <tr>
            <th></th>
            <th>Product</th>
            <th>Status</th>
            <th>Inventory</th>
            <th>Sales channels</th>
            <th>Markets</th>
            <th>Category</th>
            <th>Vendor</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><input type="checkbox"></td>
            <td>Men's Pro Long Sleeve<br>Performance Shirt in DezTek Lite</td>
            <td><span class="status-draft">Draft</span></td>
            <td>0 In Stock</td>
            <td>5</td>
            <td>2</td>
            <td>Activewear Tops</td>
            <td>Encore</td>
            <td class="text-center eye-btn" data-bs-toggle="collapse" data-bs-target="#variant1">
                <i class="bi bi-eye"></i>
            </td>
        </tr>
        <tr id="variant1" class="collapse variant-row">
            <td colspan="9">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Variants</th>
                            <th>Size</th>
                            <th>Stock</th>
                            <th>Prices</th>
                            <th>Discount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr><td>Aqua</td><td>M</td><td>23</td><td>$68</td><td>0</td></tr>
                        <tr><td>Blue</td><td>L</td><td>10</td><td>$68</td><td>0</td></tr>
                        <tr><td>Black</td><td>S</td><td>10</td><td>$68</td><td>0</td></tr>
                    </tbody>
                </table>
            </td>
        </tr>
    </tbody>
</table>
@endsection
