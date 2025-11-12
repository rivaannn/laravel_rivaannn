@extends('layouts.app')

@section('title', 'Tambah Pasien')

@section('content')
<div class="row">
  <div class="col-md-8 mx-auto">
    <div class="card">
      <div class="card-header">
        <h5 class="mb-0">Tambah Pasien</h5>
      </div>
      <div class="card-body">
        <form action="{{ route('patients.store') }}" method="POST">
          @csrf

          <div class="mb-3">
            <label for="name" class="form-label">Nama Pasien <span class="text-danger">*</span></label>
            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name"
              value="{{ old('name') }}" required>
            @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="mb-3">
            <label for="address" class="form-label">Alamat</label>
            <textarea class="form-control @error('address') is-invalid @enderror" id="address" name="address"
              rows="3">{{ old('address') }}</textarea>
            @error('address')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="mb-3">
            <label for="phone" class="form-label">No Telepon</label>
            <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone"
              value="{{ old('phone') }}">
            @error('phone')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="mb-3">
            <label for="hospital_id" class="form-label">Rumah Sakit <span class="text-danger">*</span></label>
            <select class="form-select @error('hospital_id') is-invalid @enderror" id="hospital_id" name="hospital_id"
              required>
              <option value="">-- Pilih Rumah Sakit --</option>
              @foreach($hospitals as $hospital)
              <option value="{{ $hospital->id }}" {{ old('hospital_id')==$hospital->id ? 'selected' : '' }}>
                {{ $hospital->name }}
              </option>
              @endforeach
            </select>
            @error('hospital_id')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="d-flex justify-content-between">
            <a href="{{ route('patients.index') }}" class="btn btn-secondary">
              Kembali
            </a>
            <button type="submit" class="btn btn-primary">
              Simpan
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
