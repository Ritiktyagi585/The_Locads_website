<div data-licence-product class="w-full flex flex-col gap-[4px]" @if (old('enquiry_type') !== 'licence') hidden style="display: none;" @endif>
    <label for="licence-product" class="text-[14px] font-medium leading-[20px] text-[#4A5565]">Licence type</label>
    <select id="licence-product" name="licence_product" class="w-full h-[50px] border border-[#E5E7EB] rounded-[14px] px-[16px] bg-white text-[#101828]"
        @disabled(old('enquiry_type') !== 'licence') @if (old('enquiry_type') === 'licence') required @endif
        @error('licence_product') aria-invalid="true" aria-describedby="licence-product-error" @enderror>
        <option value="">Select a licence</option>
        <option value="cloud-cms" @selected(old('licence_product') === 'cloud-cms')>Cloud CMS</option>
        <option value="pen-drive" @selected(old('licence_product') === 'pen-drive')>Pen Drive</option>
    </select>
    @error('licence_product')
        <p id="licence-product-error" role="alert" class="text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>
<script>
    (() => {
        const fields = document.currentScript.previousElementSibling;
        const enquiryType = fields.closest('form').elements.enquiry_type;
        const product = fields.querySelector('select');

        const syncLicence = () => {
            const isLicence = enquiryType.value === 'licence';
            fields.hidden = !isLicence;
            fields.style.display = isLicence ? '' : 'none';
            product.disabled = !isLicence;
            product.required = isLicence;
        };

        enquiryType.addEventListener('change', syncLicence);
        window.addEventListener('pageshow', syncLicence);
        syncLicence();
    })();
</script>
