<tr>
    {{-- Hidden Fields --}}
    <input type="hidden" name="product_id[]" class="product_id" value="{{ $item->product_id }}">
    <input type="hidden" name="product_sku[]" class="product_sku" value="{{ $item->product_sku }}">
    <input type="hidden" name="product_type[]" class="product_type" value="{{ $pType }}">
    <input type="hidden" name="package_id[]" class="package_id" value="{{ $packageId }}">

    {{-- SKU & Stock Display --}}
    <td class="text-left sku">
        <span class="sku-name">{{ $item->product_sku }}</span>
        <br>
        @if ($item->get_product && $item->get_product->stock > 0)
            <small class="text-success stock_in d-block">Stock In</small>
        @else
            <small class="text-danger stock_out d-block">Stock Out</small>
        @endif
    </td>

    {{-- Product Name + Details --}}
    <td class="text-left">
        {{ \Illuminate\Support\Str::limit($item->get_product->name, 45) }}

        @if ($pType === 'package' && $item->get_product)
            <br>
            @php $rowUnique = uniqid(); @endphp
            <small><b>Packages</b></small><br>
            <div style="display: flex; flex-wrap: wrap; flex-direction: row; align-items: center; gap: 10px;">
                @foreach ($item->get_product->productPackages as $pkg)
                    <label class="mb-0 small" style="cursor: pointer; display: flex; align-items: center; gap: 5px;"
                        for="package_choice_{{ $rowUnique }}_{{ $pkg->id }}">
                        <input class="package_row_checkbox" type="radio"
                            name="package_choice_{{ $rowUnique }}"
                            id="package_choice_{{ $rowUnique }}_{{ $pkg->id }}"
                            value="{{ $pkg->id }}"
                            {{ $pkg->id == $packageId ? 'checked' : '' }}
                            required>
                        {{ ucfirst($pkg->name) }}
                    </label>
                @endforeach
            </div>
        @elseif ($pType === 'combo')
            <br><small class="text-info"><b>Combo Product</b></small>
        @elseif ($pType === 'variant')
            <br>
            @foreach ($item->get_product->get_choice_attributes as $attrKey => $item2)
                @php
                    $attrTitle = $item2->get_attribute->title;
                    $selectedValue = $item->variants[$attrTitle] ?? null;
                @endphp
                <small><b>{{ ucfirst($attrTitle) }}:</b></small><br>
                <div style="display: flex; flex-wrap: wrap; flex-direction: row; align-items: center; gap: 10px;">
                    @foreach ($item2->get_choice_attribute_items as $optKey => $value)
                        <label class="mb-0 small" style="cursor: pointer; display: flex; align-items: center; gap: 5px;"
                            for="attribute_choice_{{ $item->product_sku }}{{ $attrKey }}{{ $optKey }}">
                            <input type="radio"
                                name="attribute_choice[{{ $item->product_sku }}][{{ $attrTitle }}]"
                                class="attr_checkbox"
                                value="{{ $value->attribute_item_name }}"
                                id="attribute_choice_{{ $item->product_sku }}{{ $attrKey }}{{ $optKey }}"
                                {{ strtolower($selectedValue) == strtolower($value->attribute_item_name) ? 'checked' : '' }}
                                required>
                            {{ $value->attribute_item_name }}
                        </label>
                    @endforeach
                </div>
            @endforeach
        @endif
    </td>

    {{-- Quantity + Price --}}
    <td>
        <input style="width: 60px; border: 1px solid #ddd;"
            min="1" type="number"
            class="form-control qty" name="qty[]"
            value="{{ $item->qty ?? 1 }}">
        <input type="hidden" name="price[]" class="price" value="{{ $item->price }}">
        <input type="hidden" name="total_price[]" class="total_price" value="{{ $item->price * ($item->qty ?? 1) }}">
    </td>

    {{-- Total Price Display --}}
    <td class="total_price_display">
        {{ number_format($item->price * ($item->qty ?? 1), 2) }}
    </td>

    {{-- Remove Button --}}
    <td><i class="fa fa-trash remove_btn text-danger" style="cursor: pointer;"></i></td>
</tr>

<script>
    $(document).on('keyup change', '.qty', function() {
        let qty = parseInt($(this).val()) || 0;
        let price = parseFloat($(this).closest('tr').find('.price').val()) || 0;
        let total = qty * price;
        $(this).closest('tr').find('.total_price_display').text(total.toFixed(2));
        finalCalc();
    });

    $(document).on('click', '.remove_btn', function() {
        $(this).closest("tr").remove();
        finalCalc();
    });

    $(document).on('change', '.package_row_checkbox', function() {
        var package_id = $(this).val();
        var product_id = $(this).closest('tr').find('.product_id').val();
        var parent = $(this).closest('tr');
        var current_qty = parent.find('.qty').val();

        $('.loader').css('display', 'block');
        $.ajax({
            url: '{{ route('admin.ajax.get.package.row') }}',
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                product_id: product_id,
                package_id: package_id
            },
            success: function(data) {
                var newRow = $(data);
                newRow.find('.qty').val(current_qty);
                parent.replaceWith(newRow);
                newRow.find('.qty').trigger('change');
                $('.loader').css('display', 'none');
            }
        });
    });
</script>
