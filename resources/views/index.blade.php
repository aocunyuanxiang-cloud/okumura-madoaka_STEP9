<h1>商品一覧</h1>

<form action="{{ route('products.index') }}" method="GET" class="my-3">
    <div class="row align-items-center">
        <div class="col-auto">
            <input type="text" name="product-name" class="form-control" placeholder="商品名を入力" value="{{ request('product-name') }}">
        </div>

        <div class="col-auto">
            <input type="number" name="min_price" class="form-control" placeholder="最低価格" value="{{ request('min_price') }}">
        </div>

        <div class="col-auto">
            ～
        </div>

        <div class="col-auto">
            <input type="number" name="max_price" class="form-control" placeholder="最高価格" value="{{ request('max_price') }}">
        </div>

        <div class="col-auto">
            <button type="submit" class="btn btn-primary">検索</button>
        </div>
    </div>
</form>

<table>
    <thead>
        <tr>
            <th>商品番号</th>
            <th>商品名</th>
            <th>商品説明</th>
            <th>画像</th>
            <th>料金(￥)</th>
            <th></th>
        </tr>
    </thead>

    <tbody>
        @foreach($products as $product)
        <tr>
            <td>{{ $product->id }}</td>
            <td>{{ $product->product_name }}</td>
            <td>{{ $product->description }}</td>
            <td>
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" width="70">
                @else
                    画像なし
                @endif
            </td>
            <td>{{ $product->price }}</td>
            <td>
                <button type="button">詳細</button>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>