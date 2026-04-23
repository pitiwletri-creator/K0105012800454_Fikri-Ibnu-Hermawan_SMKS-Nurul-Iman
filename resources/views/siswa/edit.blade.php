<x-app-layout>

    <div
        class="ml-64 p-10 min-h-screen bg-gradient-to-br from-blue-50 via-purple-50 to-pink-50">

       <h2 class="text-xl font-bold text-black">Edit Data Siswa</h2>

        <div
            class="bg-white/70 backdrop-blur-lg p-10 rounded-3xl border border-blue-100 shadow-xl max-w-2xl">

            <form action="{{ route('siswa.update', $siswa->id_siswa) }}" method="POST">
                @csrf @method('PUT')

                <div class="mb-6">
                    <label class="block font-bold mb-2 text-sm text-gray-700">
                        NIS
                    </label>

                    <input
                        type="number"
                        value="{{ $siswa->nis }}"
                        readonly="readonly"
                        class="w-full border-gray-200 bg-gray-100 rounded-xl p-3 text-gray-500 cursor-not-allowed"></div>

                    <div class="mb-6">
                        <label class="block font-bold mb-2 text-sm text-gray-700">
                            Nama Lengkap
                        </label>

                        <input
                            type="text"
                            name="nama"
                            value="{{ $siswa->nama }}"
                            required="required"
                            class="w-full border-gray-300 rounded-xl p-3 focus:ring-purple-400 focus:border-purple-400"></div>

                        <div class="mb-6">
                            <label class="block font-bold mb-2 text-sm text-gray-700">
                                Kelas
                            </label>

                            <select
                                name="kelas"
                                class="w-full border-gray-300 rounded-xl p-3 focus:ring-purple-400 focus:border-purple-400">

                                @foreach(['X RPL', 'XI RPL', 'XII RPL'] as $id_kelas)

                                <option
                                    value="{{ $id_kelas }}"
                                    {{ $siswa->id_kelas == $id_kelas ? 'selected' : '' }}>
                                    {{ $id_kelas }}
                                </option>

                                @endforeach

                            </select>
                        </div>

                        <div class="mb-6">
                            <label class="block font-bold mb-2 text-sm text-gray-700">
                                Jenis Kelamin
                            </label>

                            <select
                                name="gender"
                                class="w-full border-gray-300 rounded-xl p-3 focus:ring-purple-400 focus:border-purple-400">

                                <option value="L" {{ $siswa->gender == 'L' ? 'selected' : '' }}>
                                    Laki-laki
                                </option>

                                <option value="P" {{ $siswa->gender == 'P' ? 'selected' : '' }}>
                                    Perempuan
                                </option>

                            </select>
                        </div>

                        <div class="flex gap-4">

                            <button type="submit" class="bg-black hover:bg-gray-800 text-white font-semibold py-2 px-6 rounded-lg transition duration-200">
    Update Data
</button>

                            <a
                                href="{{ route('siswa.index') }}"
                                class="bg-white border border-gray-200 text-gray-600 px-6 py-3 rounded-xl font-bold hover:bg-gray-100 transition">
                                Batal
                            </a>

                        </div>

                    </form>

                </div>

            </div>

        </x-app-layout>