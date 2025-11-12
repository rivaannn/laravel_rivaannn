@extends('layouts.app')

@section('title', 'Data Rumah Sakit')

@section('content')
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Data Rumah Sakit</h5>
        <a href="{{ route('hospitals.create') }}" class="btn btn-primary btn-sm">
          Tambah Rumah Sakit
        </a>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-bordered table-sm">
            <thead>
              <tr>
                <th>ID</th>
                <th>Nama Rumah Sakit</th>
                <th>Alamat</th>
                <th>Email</th>
                <th>Telepon</th>
                <th width="120">Aksi</th>
              </tr>
            </thead>
            <tbody id="hospitalTableBody">
              @forelse($hospitals as $hospital)
              <tr id="hospital-row-{{ $hospital->id }}">
                <td>{{ $hospital->id }}</td>
                <td>{{ $hospital->name }}</td>
                <td>{{ $hospital->address ?? '-' }}</td>
                <td>{{ $hospital->email ?? '-' }}</td>
                <td>{{ $hospital->phone ?? '-' }}</td>
                <td>
                  <a href="{{ route('hospitals.edit', $hospital) }}" class="btn btn-warning btn-sm">
                    Edit
                  </a>
                  <button class="btn btn-danger btn-sm btn-delete" data-id="{{ $hospital->id }}">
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
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
  $(document).ready(function() {
    $('.btn-delete').on('click', function() {
        const hospitalId = $(this).data('id');

        if (confirm('Apakah Anda yakin ingin menghapus rumah sakit ini?')) {
            $.ajax({
                url: '/hospitals/' + hospitalId,
                type: 'DELETE',
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        $('#hospital-row-' + hospitalId).fadeOut(300, function() {
                            $(this).remove();

                            if ($('#hospitalTableBody tr').length === 0) {
                                $('#hospitalTableBody').html(
                                    '<tr><td colspan="6" class="text-center">Tidak ada data</td></tr>'
                                );
                            }
                        });

                        alert('Rumah sakit berhasil dihapus!');
                    }
                },
                error: function(xhr) {
                    alert('Terjadi kesalahan saat menghapus data!');
                    console.error(xhr);
                }
            });
        }
    });
});
</script>
@endpush
