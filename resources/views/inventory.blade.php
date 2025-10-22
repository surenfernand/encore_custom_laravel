@extends('layouts.app')

@section('title', 'Inventory')

@section('content')
<div class="container-fluid pt-4" style="margin-top: 50px;">

    <div class="card mb-3" style="border: none;">
        <div class="card-body">
            <div class="d-flex justify-content-between">
                <div class="d-flex gap-2">
                    <select class="form-select form-select-sm" style="font-size: 0.7rem !important;">
                        <option>Number of Product | All</option>
                    </select>
                    <select class="form-select form-select-sm">
                        <option>Total Product | All</option>
                    </select>
                </div>
                <div class="input-group" style="max-width: 300px;">
                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-search"></i></span>
                    <input type="text" class="form-control border-start-0" placeholder="Search">
                </div>
            </div>
        </div>
    </div>


    <div class="d-flex justify-content-between mb-3">

        <ul class="nav nav-pills mb-3 fs-6">
            <li class="nav-item"><a class="nav-link active p-1" href="#">All</a></li>
            <li class="nav-item"><a class="nav-link p-1 font-small" href="#">Active</a></li>
            <li class="nav-item"><a class="nav-link p-1 font-small" href="#">Draft</a></li>
            <li class="nav-item"><a class="nav-link  p-1 font-small" href="#">Achieved</a></li>
        </ul>

        <div>
            <button class="btn btn-outline-secondary">Export</button>
            <button class="btn btn-outline-secondary">Import</button>
        </div>
    </div>


    <div id="productTable" class="table-responsive shadow-sm rounded p-2"></div>
    <table class="table mb-0">
        <thead class="table-light">
            <tr>
                <th style="width: 40px;"></th>
                <th>Product</th>
                <th>Status</th>
                <th>Inventory</th>
                <th>Sales Channels</th>
                <th>Markets</th>
                <th>Category</th>
                <th>Vendor</th>
                <th style="width: 60px;"></th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><input type="checkbox" class="form-check-input"></td>
                <td>
                    <div class="d-flex align-items-center gap-2">
                        <img src="https://via.placeholder.com/40" class="rounded" alt="product">
                        <div>
                            <strong>Men's Pro Long Sleeve</strong><br>
                            <small class="text-muted">Performance Shirt in DezTek Lite</small>
                        </div>
                    </div>
                </td>
                <td><span class="badge bg-secondary">Draft</span></td>
                <td>0 In Stock</td>
                <td>5</td>
                <td>2</td>
                <td>Activewear Tops</td>
                <td>Encore</td>
                <td class="text-center">
                    <i class="bi bi-eye cursor-pointer" data-bs-toggle="collapse" data-bs-target="#variant1"></i>
                </td>
            </tr>

            <!-- Collapsible Variants -->
            <tr id="variant1" class="collapse bg-light">
                <td colspan="9">
                    <div class="table-responsive">
                        <table class="table table-sm table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Variants</th>
                                    <th>Size</th>
                                    <th>Stock</th>
                                    <th>Price</th>
                                    <th>Discount</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Aqua</td>
                                    <td>M</td>
                                    <td>23</td>
                                    <td>$68</td>
                                    <td>0</td>
                                </tr>
                                <tr>
                                    <td>Blue</td>
                                    <td>L</td>
                                    <td>10</td>
                                    <td>$68</td>
                                    <td>0</td>
                                </tr>
                                <tr>
                                    <td>Black</td>
                                    <td>S</td>
                                    <td>10</td>
                                    <td>$68</td>
                                    <td>0</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </td>
            </tr>
        </tbody>
    </table>
</div>

</div>


@endsection