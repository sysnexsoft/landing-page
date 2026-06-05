<tr class="package-order-row" data-product-id="{{ $product->id }}" data-package-id="{{ $package->id }}" data-package-name="{{ $package->name }}">
    <input type="hidden" name="product_id[]" class="product_id" value="{{ $product->id }}">
    <input type="hidden" name="product_sku[]" class="product_sku" value="{{ $product->sku }}">
    <input type="hidden" name="package_id[]" class="package_id" value="{{ $package->id }}">
    <input type="hidden" name="product_type[]" class="product_type" value="package">
    <span class="package-label d-none">{{ $package->name }}</span>

    {{-- SKU & Stock --}}
    <td class="text-left sku">
        <span class="sku-name">{{ $product->sku }}</span>
        <br>
        @if ($product->stock > 0)
            <small class="text-success stock_in">Stock In</small>
        @else
            <small class="text-danger stock_out">Stock Out</small>
        @endif
    </td>
    <td class="text-left">
        {{ Str::limit($product->name, 45) }}

        @if ($package)
            <div class="package-lines mt-1">
                <small class="text-primary d-block"><b>Package:</b> {{ $package->name }}</small>
            </div>
            <button type="button" class="btn btn-xs btn-info edit_package_btn" data-product-id="{{ $product->id }}" data-package-id="{{ $package->id }}" style="padding: 0px 6px; font-size: 11px; margin-left: 5px; cursor: pointer;">Edit</button>
        @endif
    </td>
    <td>
        <input style="width: 60px;border: 1px solid #ddd;" min="1" type="number"
            class="form-control qty auto-select-number" name="qty[]" value="1">
        <input type="hidden" name="price[]" class="price"
            value="{{ $package->sale_price > 0 ? $package->sale_price : $package->price }}">
        <input type="hidden" name="total_price[]" class="total_price"
            value="{{ $package->sale_price > 0 ? $package->sale_price : $package->price }}">
    </td>
    <td class="total_price_display">
        {{ $package->sale_price > 0 ? number_format($package->sale_price, 2) : number_format($package->price, 2) }}
    </td>
    <td><i class="fa fa-trash remove_btn text-danger" style="cursor: pointer"></i></td>
</tr>

<script>
    $('.remove_btn').off('click').on('click', function() {
        var row = $(this).closest("tr");
        if (row.hasClass('package-order-row')) {
            var productId = row.find('.product_id').val();
            $('#prod_row tr').filter(function() {
                return $(this).find('.product_id').val() == productId;
            }).remove();
        } else {
            row.remove();
        }
        finalCalc();
    });
</script>
