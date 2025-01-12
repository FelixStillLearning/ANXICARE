<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Psikolog') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('admin.psikologs.update', $psikolog) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <!-- Psikolog Select -->
                        <div class="mb-4">
                            <label for="id" class="block text-sm font-medium">Select Psikolog</label>
                            <select name="id_user" id="id" class="mt-1 block w-full rounded-md border border-gray-300 py-1.5">
                                <option value="">Select a psikolog Member</option>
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
                            <label for="alamat">Alamat</label>
                            <textarea name="alamat" id="alamat" class="form-control">{{ old('alamat', $psikolog->alamat) }}</textarea>
                        </div>
                        <div class="form-group">
                            <label for="foto">Foto</label>
                            <input type="text" name="foto" id="foto" class="form-control" value="{{ old('foto', $psikolog->foto) }}">
                        </div>
                        <div class="form-group">
                            <label for="tanggal_lahir">Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir" id="tanggal_lahir" class="form-control" value="{{ old('tanggal_lahir', $psikolog->tanggal_lahir) }}">
                        </div>
                        <div class="form-group">
                            <label for="spesialisasi">Spesialisasi</label>
                            <input type="text" name="spesialisasi" id="spesialisasi" class="form-control" value="{{ old('spesialisasi', $psikolog->spesialisasi) }}">
                        </div>
                        <div class="form-group">
                            <label for="pengalaman_tahun">Pengalaman Tahun</label>
                            <input type="number" name="pengalaman_tahun" id="pengalaman_tahun" class="form-control" value="{{ old('pengalaman_tahun', $psikolog->pengalaman_tahun) }}">
                        </div>
                        <div class="form-group">
                            <label for="gelar">Gelar</label>
                            <input type="text" name="gelar" id="gelar" class="form-control" value="{{ old('gelar', $psikolog->gelar) }}">
                        </div>
                        <div class="form-group">
                            <label for="biaya_konsultasi">Biaya Konsultasi</label>
                            <input type="number" step="0.01" name="biaya_konsultasi" id="biaya_konsultasi" class="form-control" value="{{ old('biaya_konsultasi', $psikolog->biaya_konsultasi) }}">
                        </div>
                        <div class="form-group">
                            <label for="status_aktif">Status Aktif</label>
                            <select name="status_aktif" id="status_aktif" class="form-control">
                                <option value="1" {{ old('status_aktif', $psikolog->status_aktif) == '1' ? 'selected' : '' }}>Aktif</option>
                                <option value="0" {{ old('status_aktif', $psikolog->status_aktif) == '0' ? 'selected' : '' }}>Tidak Aktif</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">Update</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>