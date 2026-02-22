@csrf

<div class="mb-3">
    <label class="form-label">Nama</label>
    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
           value="{{ old('name', $employee->name ?? '') }}" placeholder="5-20 karakter">
    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Umur</label>
    <input type="number" name="age" class="form-control @error('age') is-invalid @enderror"
           value="{{ old('age', $employee->age ?? '') }}" placeholder="> 20">
    @error('age') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Alamat</label>
    <input type="text" name="address" class="form-control @error('address') is-invalid @enderror"
           value="{{ old('address', $employee->address ?? '') }}" placeholder="10-40 karakter">
    @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">No. Telp</label>
    <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror"
           value="{{ old('phone', $employee->phone ?? '') }}" placeholder="contoh: 08123456789">
    @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>