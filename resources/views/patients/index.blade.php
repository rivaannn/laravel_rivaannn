@extends('layouts.app')

@section('title', 'Data Pasien')

@section('content')
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Data Pasien</h5>
        <a href="{{ route('patients.create') }}" class="btn btn-primary btn-sm">
          Tambah Pasien
        </a>
      </div>
      <div class="card-body">
        <!-- Filter Dropdown -->
        <div class="row mb-3">
          <div class="col-md-4">
            <label for="hospitalFilter" class="form-label">Filter berdasarkan Rumah Sakit</label>
            <select id="hospitalFilter" class="form-select">
              <option value="">-- Semua Rumah Sakit --</option>
              @foreach($hospitals as $hospital)
              <option value="{{ $hospital->id }}">{{ $hospital->name }}</option>
              @endforeach
            </select>
          </div>
        </div>

        <div class="table-responsive">
          <table class="table table-bordered table-sm">
            <thead>
              <tr>
                <th>ID</th>
                <th>Nama Pasien</th>
                <th>Alamat</th>
                <th>No Telepon</th>
                <th>Rumah Sakit</th>
                <th width="120">Aksi</th>
              </tr>
            </thead>
            <tbody id="patientTableBody">
              @forelse($patients as $patient)
              <tr id="patient-row-{{ $patient->id }}">
                <td>{{ $patient->id }}</td>
                <td>{{ $patient->name }}</td>
                <td>{{ $patient->address ?? '-' }}</td>
                <td>{{ $patient->phone ?? '-' }}</td>
                <td>{{ $patient->hospital->name ?? '-' }}</td>
                <td>
                  <a href="{{ route('patients.edit', $patient) }}" class="btn btn-warning btn-sm">
                    Edit
                  </a>
                  <button class="btn btn-danger btn-sm btn-delete" data-id="{{ $patient->id }}">
                    Hapus
                  </button>
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="6" class="text-center">Tidak ada data</td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        <div class="mt-3">
          {{ $patients->links() }}
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
  $(document).ready(function() {
    $('#hospitalFilter').on('change', function() {
        const hospitalId = $(this).val();

        $.ajax({
            url: '{{ route("patients.index") }}',
            type: 'GET',
            data: {
                hospital_id: hospitalId
            },
            dataType: 'json',
            success: function(patients) {
                let rows = '';

                if (patients.length > 0) {
                    patients.forEach(function(patient) {
                        rows += `
                            <tr id="patient-row-${patient.id}">
                                <td>${patient.id}</td>
                                <td>${patient.name}</td>
                                <td>${patient.address || '-'}</td>
                                <td>${patient.phone || '-'}</td>
                                <td>${patient.hospital ? patient.hospital.name : '-'}</td>
                                <td>
                                    <a href="/patients/${patient.id}/edit" class="btn btn-warning btn-sm">
                                        Edit
                                    </a>
                                    <button class="btn btn-danger btn-sm btn-delete" data-id="${patient.id}">
                                        Hapus
                                    </button>
                                </td>
                            </tr>
                        `;
                    });
                } else {
                    rows = '<tr><td colspan="6" class="text-center">Tidak ada data</td></tr>';
                }

                $('#patientTableBody').html(rows);
                attachDeleteEvent();
            },
            error: function(xhr) {
                console.error('Error:', xhr);
                alert('Terjadi kesalahan saat memfilter data!');
            }
        });
    });

    function attachDeleteEvent() {
        $('.btn-delete').off('click').on('click', function() {
            const patientId = $(this).data('id');

            if (confirm('Apakah Anda yakin ingin menghapus pasien ini?')) {
                $.ajax({
                    url: '/patients/' + patientId,
                    type: 'DELETE',
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            $('#patient-row-' + patientId).fadeOut(300, function() {
                                $(this).remove();

                                if ($('#patientTableBody tr').length === 0) {
                                    $('#patientTableBody').html(
                                        '<tr><td colspan="6" class="text-center">Tidak ada data</td></tr>'
                                    );
                                }
                            });

                            alert('Pasien berhasil dihapus!');
                        }
                    },
                    error: function(xhr) {
                        alert('Terjadi kesalahan saat menghapus data!');
                        console.error(xhr);
                    }
                });
            }
        });
    }

    attachDeleteEvent();
});
</script>
@endpush
