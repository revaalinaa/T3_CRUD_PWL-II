<?php

use App\Models\Mahasiswa;

{
    $mahasiswa = Mahasiswa::findOrFail($id);
    $mahasiswa->delete();

    return redirect()->route('mahasiswa.index')
        ->with('success', 'Data berhasil dihapus');
}