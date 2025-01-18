<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Manage Konsultasis') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('admin.pasiens.update', $pasien) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <!-- Pasien Select -->
                        <div class="mb-4">
                            <label for="id" class="block text-sm font-medium">Select Pasien</label>
                            <select name="id_user" id="id" class="mt-1 block w-full rounded-md border border-gray-300 py-1.5">
                                <option value="">Select a pasien Member</option>
                                @foreach ($users as $s)
                                    <option value="{{ $s->id }}"
                                        {{ old('id') == $s->id ? 'selected' : '' }}>
                                        {{ $s->name}} - {{ $s->jenis_kelamin }} - {{ $s->no_hp }}
                                    </option>
                                @endforeach
                            </select>
                            @error('id_user')
                                <span class="text-sm text-red-500">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="tanggal_lahir">Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir" id="tanggal_lahir" class="form-control" value="{{ old('tanggal_lahir', $pasien->tanggal_lahir ?? '') }}">
                        </div>
                        <div class="form-group">
                            <label for="alamat">Alamat</label>
                            <textarea name="alamat" id="alamat" class="form-control">{{ old('alamat', $pasien->alamat ?? '') }}</textarea>
                        </div>
                        <div class="form-group">
                            <label for="foto">Foto</label>
                            <input type="text" name="foto" id="foto" class="form-control" value="{{ old('foto', $pasien->foto ?? '') }}">
                        </div>
                        <div class="form-group">
                            <label for="riwayat_penyakit">Riwayat Penyakit</label>
                            <textarea name="riwayat_penyakit" id="riwayat_penyakit" class="form-control">{{ old('riwayat_penyakit', $pasien->riwayat_penyakit ?? '') }}</textarea>
                        </div>
                        <div class="form-group">
                            <label for="tingkat_kecemasan">Tingkat Kecemasan</label>
                            <select name="tingkat_kecemasan" id="tingkat_kecemasan" class="form-control">
                                <option value="ringan" {{ old('tingkat_kecemasan', $pasien->tingkat_kecemasan) == 'ringan' ? 'selected' : '' }}>Ringan</option>
                                <option value="sedang" {{ old('tingkat_kecemasan', $pasien->tingkat_kecemasan) == 'sedang' ? 'selected' : '' }}>Sedang</option>
                                <option value="berat" {{ old('tingkat_kecemasan', $pasien->tingkat_kecemasan) == 'berat' ? 'selected' : '' }}>Berat</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="gejala">Gejala</label>
                            <textarea name="gejala" id="gejala" class="form-control">{{ old('gejala', $pasien->gejala ?? '') }}</textarea>
                        </div>
                        <div class="form-group">
                            <label for="preferensi_psikolog">Preferensi Psikolog</label>
                            <select name="preferensi_psikolog" id="preferensi_psikolog" class="form-control">
                                <option value="pria" {{ old('preferensi_psikolog', $pasien->preferensi_psikolog) == 'pria' ? 'selected' : '' }}>Pria</option>
                                <option value="wanita" {{ old('preferensi_psikolog', $pasien->preferensi_psikolog) == 'wanita' ? 'selected' : '' }}>Wanita</option>
                                <option value="tidak_peduli" {{ old('preferensi_psikolog', $pasien->preferensi_psikolog) == 'tidak_peduli' ? 'selected' : '' }}>Tidak Peduli</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="status_pernikahan">Status Pernikahan</label>
                            <select name="status_pernikahan" id="status_pernikahan" class="form-control">
                                <option value="Belum Menikah" {{ old('status_pernikahan', $pasien->status_pernikahan) == 'Belum Menikah' ? 'selected' : '' }}>Belum Menikah</option>
                                <option value="Menikah" {{ old('status_pernikahan', $pasien->status_pernikahan) == 'Menikah' ? 'selected' : '' }}>Menikah</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="pekerjaan">Pekerjaan</label>
                            <input type="text" name="pekerjaan" id="pekerjaan" class="form-control" value="{{ old('pekerjaan', $pasien->pekerjaan ?? '') }}">
                        </div>
                        <div class="form-group">
                            <label for="kontak_darurat">Kontak Darurat</label>
                            <input type="text" name="kontak_darurat" id="kontak_darurat" class="form-control" value="{{ old('kontak_darurat', $pasien->kontak_darurat ?? '') }}">
                        </div>
                        <div class="form-group">
                            <label for="catatan_psikolog">Catatan Psikolog</label>
                            <textarea name="catatan_psikolog" id="catatan_psikolog" class="form-control">{{ old('catatan_psikolog', $pasien->catatan_psikolog ?? '') }}</textarea>
                        </div>
                        <div class="form-group">
                            <label for="skor_kesehatan_mental">Skor Kesehatan Mental</label>
                            <input type="number" name="skor_kesehatan_mental" id="skor_kesehatan_mental" class="form-control" value="{{ old('skor_kesehatan_mental', $pasien->skor_kesehatan_mental ?? '') }}">
                        </div>
                        <div class="form-group">
                            <label for="terakhir_login">Terakhir Login</label>
                            <input type="datetime-local" name="terakhir_login" id="terakhir_login" class="form-control" value="{{ old('terakhir_login', $pasien->terakhir_login ?? '') }}">
                        </div>
                        <div class="form-group">
                            <label for="jumlah_sesi">Jumlah Sesi</label>
                            <input type="number" name="jumlah_sesi" id="jumlah_sesi" class="form-control" value="{{ old('jumlah_sesi', $pasien->jumlah_sesi ?? '') }}">
                        </div>
                        <button type="submit" class="btn btn-primary">Update</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>