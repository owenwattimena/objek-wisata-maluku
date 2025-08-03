@extends('admin.templates.index')

@section('content')
<div class="container mt-4">
    <h4>Tambah Biaya Wisata untuk: {{ $wisata->nama }}</h4>

    <form action="{{ route('master.wisata.biaya.store', ['wisataId'=>$wisata->id]) }}" method="POST">
        @csrf
        @include('admin.master.wisata.rute._form')
    </form>
</div>
@endsection

@section('scripts')
<script>
    function toggleBiayaFieldBasedOnLokasi() {
        const selected = document.getElementById('lokasi_umum_id');
        const selectedOption = selected.options[selected.selectedIndex];
        if (!selectedOption) return;

        const text = selectedOption.textContent.toLowerCase();
        if (text.includes('hotel') || text.includes('penginapan')) {
            document.getElementById('biaya_wrapper').classList.add('d-none');
        } else {
            document.getElementById('biaya_wrapper').classList.remove('d-none');
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        toggleBiayaFieldBasedOnLokasi();
    });

    document.getElementById('lokasi_umum_id').addEventListener('change', toggleBiayaFieldBasedOnLokasi);
</script>
@endsection
