<?php

<form action="{{ route('mahasiswa.destroy', $item->id) }}" method="POST" style="display:inline;">
    @csrf
    @method('DELETE')

    <button type="submit" onclick="return confirm('Yakin ingin menghapus data?')">
        Hapus
    </button>
</form>