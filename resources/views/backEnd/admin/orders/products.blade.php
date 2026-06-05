<tr>
    <input type="hidden" name="product_id[]" class="product_id" value="{{$data->id}}">
    <input type="hidden" name="product_sku[]" class="product_sku" value="{{$data->sku}}">
    <input type="hidden" name="product_type[]" class="product_type" value="{{ $data->is_combo == 1 ? 'combo' : 'normal' }}">

    {{-- SKU & Stock --}}
    <td class="text-left sku">
        <span class="sku-name">{{$data->sku}}</span>
        <br>
        <small class="text-success stock_in {{ $data->stock > 0 ? 'd-block' : 'd-none' }}">Stock In</small>
        <small class="text-danger stock_out {{ $data->stock <= 0 ? 'd-block' : 'd-none' }}">Stock Out</small>
    </td>

    {{-- Product Name + Attributes --}}
    <td class="text-left">
        {{Str::limit($data->name,45)}}
        @if($data->has_variant ==1)
            <br>
            @foreach($data->get_choice_attributes() as $key => $item)
                <small><b>{{$item['attribute_name']}}: </b></small><br>
                <div style="display: flex; flex-wrap: wrap;flex-direction: row;align-items: center;gap: 10px">
                    @php($p=0)
                    @foreach($item['values'] as $key1 => $value)
                        <label class="mb-0 small" style="cursor: pointer;display: flex;align-items: center;gap: 5px"
                            for="attribute_choice_{{$data->id}}{{$key}}{{$key1}}">
                            <input type="radio" name="attribute_choice[{{$data->id}}][{{$key}}]" class="attr_checkbox"
                                   {{$p==0?'checked':""}} id="attribute_choice_{{$data->id}}{{$key}}{{$key1}}" value="{{$value}}" required>
                            {{$value}}
                        </label>
                        @php($p++)
                    @endforeach
                </div>
            @endforeach
        @endif
    </td>

    {{-- Quantity + Price --}}
    <td>
        <input style="width: 60px;border: 1px solid #ddd;" min="1" type="number" class="form-control qty" name="qty[]" id="qty2" value="1">
        <input type="hidden" name="price[]" id="price" class="price"
               value="{{$data->has_variant == 1 ? $attributes->price: ($data->sale_price>0?$data->sale_price: $data->price)}}">
        <input type="hidden" name="total_price[]" class="total_price"
               value="{{$data->has_variant == 1 ? $attributes->price: ($data->sale_price>0?$data->sale_price: $data->price)}}">
    </td>

    {{-- Total Price --}}
    <td class="total_price_display">{{$data->has_variant == 1 ? $attributes->price: ($data->sale_price>0?$data->sale_price: $data->price)}}</td>

    {{-- Remove --}}
    <td><i class="fa fa-trash remove_btn text-danger" style="cursor: pointer"></i></td>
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
</script>
