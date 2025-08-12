@extends('layouts.app_modern',['title' => 'Data Poli'])
@section('content')
	<div class="card">
		<h3 class="card-header fw-bold fs-2">Data Poli</h3>
		<div class="card-body">
		
        <a href="/poli/create" class="btn btn-primary">Tambah Data Poli</a>
		<table class="table table-striped">
			<thead>
				<tr>
				<th>No</th>
				<th>Nama</th>
				<th>Biaya</th>
				<th>Keterangan</th>
				<th>AKSI</th>

				</tr>
			</thead>
			<tbody>
                @forelse ($poli as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->nama }}</td>
                    <td>Rp {{ number_format((int) preg_replace('/[^0-9]/', '', $item->biaya), 0, ',', '.') }}
                    </td>
                    <td>{{ $item->keterangan ?? '-' }}</td>
                    <td>
                        <a href="/poli/{{ $item->id }}/edit" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('poli.destroy', $item->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data?')">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center">Belum ada data poli.</td>
                </tr>
                @endforelse
			</tbody>
		</table>
		{!! $poli->links() !!}
	</div>
	</div>
@endsection


