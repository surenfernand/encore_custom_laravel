@extends('layouts.app')

@section('title', 'Inventory')

@section('content')
<div class="container-fluid pt-4" style="margin-top: 50px;">

    <div class="card mb-3 rounded-0" style="border: none;">
        <div class="card-body">
            <div class="d-flex justify-content-between">
                <div class="d-flex gap-2">
                    <select class="form-select form-select-sm rounded-pill" style="font-size: 0.7rem !important; min-width: 170px;">
                        <option>Number of Product | All</option>
                    </select>
                    <select class="form-select form-select-sm rounded-pill" style="font-size: 0.7rem !important;">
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


    <div class="card mb-3 rounded-0" style="border: none;">
        <div class="card-body d-flex justify-content-between align-items-center">

            <div class="d-flex gap-2">
                <span class="badge p-2" style="color: #6b7280; background-color: #dfdfdfff;">All</span>
                <span class="badge p-2" style="color: #6b7280;">Active</span>
                <span class="badge p-2" style="color: #6b7280;">Draft</span>
                <span class="badge p-2" style="color: #6b7280;">Achieved</span>
            </div>


            <div class="d-flex gap-2">
                <button class="btn btn-outline-secondary btn-sm main_font px-2" >Export</button>
                <button class="btn btn-outline-secondary btn-sm main_font px-2">Import</button>
            </div>
        </div>

        <div id="productTable" class="table-responsive"></div>
        <table class="table mb-0">
        
        </table>
    </div>



</div>

</div>


@endsection