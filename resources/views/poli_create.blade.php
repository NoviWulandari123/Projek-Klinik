@extends('layouts.app_modern' , ['tittle' => 'Tambah Data Poli'])
@section('content')

    <div class="card">
        <h5 class="card-header fw-bold fs-2">Tambah Data Poli</h5>
        <div class="card-body">
           
            <form action="/poli" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="form-group mt-1 mb-3">
                    <label for="nama">Nama Poli</label>
                    <input type="text" class="form-control @error('nama') is-invalid @enderror"
                        id="nama" name="nama" value="{{ old('nama') }}">
                    <span class="text-danger">{{ $errors->first('nama') }}</span>
                </div>
    
                <div class="form-group mt-1 mb-3">
                    <label for="biaya">Biaya</label>
                    <input type="number" class="form-control @error('biaya') is-invalid @enderror"
                        id="biaya" name="biaya" value="{{ old('biaya') }}">
                    <span class="text-danger">{{ $errors->first('biaya') }}</span>
                </div>
    
                <div class="form-group mt-1 mb-3">
                    <label for="keterangan">Keterangan</label>
                    <textarea class="form-control @error('keterangan') is-invalid @enderror" id="keterangan" name="keterangan"
                        rows="3">{{ old('keterangan') }}</textarea>
                    <span class="text-danger">{{ $errors->first('keterangan') }}</span>
                </div>
    
                <button type="submit" class="btn btn-primary">SIMPAN</button>
            </form>
        </div>
    </div>
    
@endsection

