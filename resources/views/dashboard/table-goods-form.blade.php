@extends('partials/dashboard-body')
@section('body_section')
<div class="content-body">
    @include('breadcrumb')

    <div class="container-fluid">
        <div class="row">                            
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <div class="card-title d-flex justify-content-between align-items-center">
                            <h4>{{ isset($good) ? 'Edit Good' : 'Add Good' }}</h4>
                        </div>
                        <div class="form-validation">
                            <form class="form-valide" action="{{ isset($good) ? route('dashboard.goods.update', $good->id) : route('dashboard.goods.store') }}" method="post">
                                @csrf
                                @if(isset($good))
                                    @method('PUT')
                                @endif
                                <div class="form-group row">
                                    <label class="col-lg-4 col-form-label" for="name">Name <span class="text-danger">*</span></label>
                                    <div class="col-lg-6">
                                        <input type="text" class="form-control" id="name" name="name" value="{{ isset($good) ? $good->name : '' }}" placeholder="Name">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-lg-4 col-form-label" for="unit_price">Unit Price <span class="text-danger">*</span></label>
                                    <div class="col-lg-6">
                                        <input type="number" class="form-control" id="unit_price" name="unit_price" value="{{ isset($good) ? $good->unit_price : '' }}" placeholder="Unit Price">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-lg-4 col-form-label" for="description">Description <span class="text-danger">*</span></label>
                                    <div class="col-lg-6">
                                        <textarea class="form-control" id="description" name="description" rows="5" placeholder="Description">{{ isset($good) ? $good->description : '' }}</textarea>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-lg-8 ml-auto">
                                        <button type="submit" class="btn btn-primary">{{ isset($good) ? 'Update' : 'Submit' }}</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection