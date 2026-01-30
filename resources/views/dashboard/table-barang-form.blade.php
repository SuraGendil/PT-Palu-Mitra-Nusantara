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
                            <h4>Tambah Barang</h4>
                        </div>
                        <div class="form-validation">
                            <form class="form-valide" action="{{ route('dashboard.barang.store') }}" method="post">
                                @csrf
                                <div class="form-group row">
                                    <label class="col-lg-4 col-form-label" for="goods_id">Id Barang <span class="text-danger">*</span></label>
                                    <div class="col-lg-6">
                                        <select class="form-control" id="goods_id" name="goods_id" onchange="calculateTotalPrice()">
                                            <option value="" data-price="0">Pilih Barang</option>
                                            @foreach($goods as $good)
                                            <option value="{{ $good->id }}" data-price="{{ $good->unit_price }}">{{ $good->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-lg-4 col-form-label" for="user_id">Id User <span class="text-danger">*</span></label>
                                    <div class="col-lg-6">
                                        <select class="form-control" id="user_id" name="user_id">
                                            @foreach($users as $user)
                                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-lg-4 col-form-label" for="total_goods">Total Barang <span class="text-danger">*</span></label>
                                    <div class="col-lg-6">
                                        <input type="number" class="form-control" id="total_goods" name="total_goods" placeholder="Total Barang" oninput="calculateTotalPrice()">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-lg-4 col-form-label" for="total_price">Total Harga <span class="text-danger">*</span></label>
                                    <div class="col-lg-6">
                                        <input type="number" class="form-control" id="total_price" name="total_price" placeholder="Total Harga" readonly>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-lg-4 col-form-label" for="description">Deskripsi <span class="text-danger">*</span></label>
                                    <div class="col-lg-6">
                                        <textarea class="form-control" id="description" name="description" rows="5" placeholder="Deskripsi properti"></textarea>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-lg-4 col-form-label" for="purchase_date">Tanggal Pembelian <span class="text-danger">*</span></label>
                                    <div class="col-lg-6">
                                        <input type="date" class="form-control" id="purchase_date" name="purchase_date">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-lg-8 ml-auto">
                                        <button type="submit" class="btn btn-primary">Submit</button>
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

<script>
    function calculateTotalPrice() {
        const goodsSelect = document.getElementById('goods_id');
        const selectedOption = goodsSelect.options[goodsSelect.selectedIndex];
        const unitPrice = selectedOption.getAttribute('data-price');
        const totalGoods = document.getElementById('total_goods').value;
        const totalPriceInput = document.getElementById('total_price');

        const totalPrice = unitPrice * totalGoods;
        totalPriceInput.value = totalPrice;
    }
</script>
@endsection
