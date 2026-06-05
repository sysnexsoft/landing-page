@if ($data && count($data->productPackages) > 0)
<div>
    {{ Str::limit($data->name, 45) }}
    <br>
    <small class="mb-3" style="color: #7e7777; font-weight: bold;">Packages</small>
    <br>
    <small class="text-muted">Select one or more packages</small>
    <br>
    <div style="display: flex; flex-wrap: wrap; flex-direction: row; align-items: center; gap: 10px;">
        @foreach ($data->productPackages as $package)
            <label class="mb-0 small" style="cursor: pointer; display: flex; align-items: center; gap: 5px;"
                for="package_{{ $data->id }}_{{ $package->id }}">
                <input class="package_checkbox" type="checkbox"
                    name="modal_package_selection[]"
                    id="package_{{ $data->id }}_{{ $package->id }}"
                    value="{{ $package->id }}">
                {{ ucfirst($package->name) }} (৳ {{ $package->sale_price > 0 ? $package->sale_price : $package->price }})
            </label>
        @endforeach
    </div>
</div>
<input type="hidden" id="modal_product_id" value="{{ $data->id }}">
@else
<div class="text-center py-4">
    <p class="mb-0 text-muted">This product does not have any packages configured.</p>
</div>
@endif
