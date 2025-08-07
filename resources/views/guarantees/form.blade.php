<div class="mb-3">
    <label>Reference ID</label>
    <input type="text" name="reference_id" value="{{ old('reference_id', $guarantee->reference_id ?? '') }}" class="form-control" {{ isset($guarantee) ? 'readonly' : '' }}>
</div>

<div class="mb-3">
    <label>Type</label>
    <select name="type" class="form-control">
        @foreach(['Bank', 'Bid Bond', 'Insurance', 'Surety'] as $type)
            <option value="{{ $type }}" {{ (old('type', $guarantee->type ?? '') == $type) ? 'selected' : '' }}>{{ $type }}</option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label>Amount</label>
    <input type="number" name="amount" step="0.01" value="{{ old('amount', $guarantee->amount ?? '') }}" class="form-control">
</div>

<div class="mb-3">
    <label>Currency</label>
    <input type="text" name="currency" value="{{ old('currency', $guarantee->currency ?? '') }}" class="form-control">
</div>

<div class="mb-3">
    <label>Valid Until</label>
    <input type="date" name="valid_until" value="{{ old('valid_until', $guarantee->valid_until ?? '') }}" class="form-control">
</div>

<div class="mb-3">
    <label>Applicant Name</label>
    <input type="text" name="applicant_name" value="{{ old('applicant_name', $guarantee->applicant_name ?? '') }}" class="form-control">
</div>

<div class="mb-3">
    <label>Applicant Address</label>
    <textarea name="applicant_address" class="form-control">{{ old('applicant_address', $guarantee->applicant_address ?? '') }}</textarea>
</div>

<div class="mb-3">
    <label>Beneficiary Name</label>
    <input type="text" name="beneficiary_name" value="{{ old('beneficiary_name', $guarantee->beneficiary_name ?? '') }}" class="form-control">
</div>

<div class="mb-3">
    <label>Beneficiary Address</label>
    <textarea name="beneficiary_address" class="form-control">{{ old('beneficiary_address', $guarantee->beneficiary_address ?? '') }}</textarea>
</div>

@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif
