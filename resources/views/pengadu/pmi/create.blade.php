@extends('layouts.apppengadu')

@section('page-title', 'Tambah Data PMI')

@section('content')

<style>
    .pmi-form-page {
        padding: 8px 0 30px;
        color: #1e293b;
    }

    .pmi-form-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 23px;
    }

    .pmi-form-heading h4 {
        color: #123d35;
        font-size: 23px;
        font-weight: 800;
        margin-bottom: 5px;
    }

    .pmi-form-heading p {
        color: #64748b;
        font-size: 13px;
        margin: 0;
    }

    .btn-kembali {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 15px;
        border: 1px solid #dbe5df;
        border-radius: 9px;
        color: #475569;
        text-decoration: none;
        font-size: 13px;
        font-weight: 700;
        background: white;
        transition: .2s;
    }

    .btn-kembali:hover {
        background: #f1f8f4;
        color: #11765d;
    }

    .pmi-form-card {
        background: white;
        border: 1px solid #e5eee9;
        border-radius: 16px;
        box-shadow: 0 4px 18px rgba(15, 70, 55, .05);
        overflow: hidden;
    }

    .pmi-form-card-header {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 21px 24px;
        background: linear-gradient(120deg, #11765d, #14532d);
        color: white;
    }

    .pmi-form-card-header .header-icon {
        width: 45px;
        height: 45px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        background: rgba(255, 255, 255, .17);
        font-size: 21px;
    }

    .pmi-form-card-header h5 {
        font-size: 16px;
        font-weight: 800;
        margin: 0 0 4px;
    }

    .pmi-form-card-header p {
        font-size: 12px;
        opacity: .85;
        margin: 0;
    }

    .pmi-form-body {
        padding: 25px;
    }

    .form-section-title {
        display: flex;
        align-items: center;
        gap: 9px;
        color: #11765d;
        font-size: 14px;
        font-weight: 800;
        margin-bottom: 17px;
        padding-bottom: 11px;
        border-bottom: 1px solid #e8f0eb;
    }

    .form-section-title i {
        font-size: 17px;
    }

    .pmi-form-group {
        margin-bottom: 19px;
    }

    .pmi-form-group label {
        display: block;
        color: #334155;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .pmi-form-group label .required {
        color: #dc2626;
    }

    .pmi-form-control {
        width: 100%;
        min-height: 44px;
        padding: 10px 13px;
        border: 1px solid #dbe5df;
        border-radius: 9px;
        outline: none;
        color: #334155;
        background: white;
        font-size: 13px;
        transition: .2s;
    }

    .pmi-form-control:focus {
        border-color: #11765d;
        box-shadow: 0 0 0 3px rgba(17, 118, 93, .09);
    }

    .pmi-form-control.is-invalid {
        border-color: #dc2626;
    }

    .pmi-form-group textarea {
        min-height: 100px;
        resize: vertical;
    }

    .pmi-form-group small {
        display: block;
        color: #94a3b8;
        font-size: 11px;
        margin-top: 6px;
    }

    .pmi-error {
        color: #dc2626;
        font-size: 11px;
        margin-top: 6px;
    }

    .pmi-form-divider {
        margin: 9px 0 23px;
        border-color: #e8f0eb;
        opacity: 1;
    }

    .pmi-form-footer {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        flex-wrap: wrap;
        padding: 18px 25px;
        border-top: 1px solid #edf2ef;
        background: #fbfdfb;
    }

    .btn-batal {
        padding: 10px 18px;
        border: 1px solid #dbe5df;
        border-radius: 9px;
        color: #64748b;
        background: white;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
    }

    .btn-simpan {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 20px;
        border: none;
        border-radius: 9px;
        color: white;
        background: #11765d;
        font-size: 13px;
        font-weight: 700;
        transition: .2s;
    }

    .btn-simpan:hover {
        background: #0d604b;
        transform: translateY(-1px);
    }

    .pmi-info {
        display: flex;
        gap: 10px;
        padding: 13px 15px;
        border-radius: 10px;
        background: #effaf4;
        border: 1px solid #d5eddf;
        color: #166534;
        font-size: 12px;
        margin-bottom: 22px;
    }

    .pmi-info i {
        font-size: 17px;
        flex-shrink: 0;
    }

    @media(max-width: 576px) {
        .pmi-form-heading h4 {
            font-size: 20px;
        }

        .pmi-form-body {
            padding: 18px;
        }

        .pmi-form-footer {
            padding: 16px 18px;
        }

        .pmi-form-footer>* {
            flex: 1;
            justify-content: center;
            text-align: center;
        }
    }
</style>

<div class="pmi-form-page">

    {{-- HEADER --}}
    <div class="pmi-form-heading">
        <div>
            <h4>Tambah Data PMI</h4>
            <p>Lengkapi informasi Pekerja Migran Indonesia dengan benar.</p>
        </div>

        <a href="{{ route('pengadu.pmi.index') }}" class="btn-kembali">
            <i class="bi bi-arrow-left"></i>
            Kembali
        </a>
    </div>

    {{-- FORM CARD --}}
    <div class="pmi-form-card">

        <div class="pmi-form-card-header">
            <div class="header-icon">
                <i class="bi bi-person-vcard-fill"></i>
            </div>

            <div>
                <h5>Formulir Data Pekerja Migran</h5>
                <p>Isi seluruh informasi yang diperlukan pada formulir ini.</p>
            </div>
        </div>

        <form action="{{ route('pengadu.pmi.store') }}" method="POST">
            @csrf

            <div class="pmi-form-body">

                <div class="pmi-info">
                    <i class="bi bi-info-circle-fill"></i>
                    <div>
                        Kolom bertanda <strong>*</strong> wajib diisi.
                        Pastikan data PMI yang dimasukkan sudah benar.
                    </div>
                </div>

                {{-- IDENTITAS PMI --}}
                <div class="form-section-title">
                    <i class="bi bi-person-badge"></i>
                    Identitas Pekerja Migran
                </div>

                <div class="row">

                    <div class="col-md-6">
                        <div class="pmi-form-group">
                            <label>Nama Lengkap <span class="required">*</span></label>

                            <input
                                type="text"
                                name="nama"
                                class="pmi-form-control @error('nama') is-invalid @enderror"
                                value="{{ old('nama') }}"
                                placeholder="Masukkan nama lengkap PMI"
                                maxlength="100"
                                required>

                            @error('nama')
                            <div class="pmi-error">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="pmi-form-group">
                            <label>NIK</label>

                            <input
                                type="text"
                                name="nik"
                                class="pmi-form-control @error('nik') is-invalid @enderror"
                                value="{{ old('nik') }}"
                                placeholder="Masukkan 16 digit NIK"
                                maxlength="16"
                                inputmode="numeric">

                            <small>NIK bersifat opsional dan maksimal 16 karakter.</small>

                            @error('nik')
                            <div class="pmi-error">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="pmi-form-group">
                            <label>Jenis Kelamin</label>

                            <select
                                name="jeniskelamin"
                                class="pmi-form-control @error('jeniskelamin') is-invalid @enderror">
                                <option value="">-- Pilih Jenis Kelamin --</option>
                                <option value="L" {{ old('jeniskelamin') == 'L' ? 'selected' : '' }}>
                                    Laki-laki
                                </option>
                                <option value="P" {{ old('jeniskelamin') == 'P' ? 'selected' : '' }}>
                                    Perempuan
                                </option>
                            </select>

                            @error('jeniskelamin')
                            <div class="pmi-error">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="pmi-form-group">
                            <label>Tanggal Lahir</label>

                            <input
                                type="date"
                                name="tanggallahir"
                                class="pmi-form-control @error('tanggallahir') is-invalid @enderror"
                                value="{{ old('tanggallahir') }}"
                                max="{{ date('Y-m-d') }}">

                            @error('tanggallahir')
                            <div class="pmi-error">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="pmi-form-group">
                            <label>Nomor HP</label>

                            <input
                                type="text"
                                name="nohp"
                                class="pmi-form-control @error('nohp') is-invalid @enderror"
                                value="{{ old('nohp') }}"
                                placeholder="Contoh: 081234567890"
                                maxlength="20">

                            @error('nohp')
                            <div class="pmi-error">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="pmi-form-group">
                            <label>Status PMI <span class="required">*</span></label>

                            <select
                                name="statuspmi"
                                class="pmi-form-control @error('statuspmi') is-invalid @enderror"
                                required>
                                <option value="aktif" {{ old('statuspmi', 'aktif') == 'aktif' ? 'selected' : '' }}>
                                    Aktif
                                </option>

                                <option value="nonaktif" {{ old('statuspmi') == 'nonaktif' ? 'selected' : '' }}>
                                    Nonaktif
                                </option>
                            </select>

                            @error('statuspmi')
                            <div class="pmi-error">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                </div>

                <hr class="pmi-form-divider">

                {{-- INFORMASI PENEMPATAN --}}
                <div class="form-section-title">
                    <i class="bi bi-globe-americas"></i>
                    Informasi Negara dan Perusahaan
                </div>

                <div class="row">

                    <div class="col-md-6">
                        <div class="pmi-form-group">
                            <label>Negara Penempatan <span class="required">*</span></label>

                            <select
                                name="idnegara"
                                id="idnegara"
                                class="pmi-form-control @error('idnegara') is-invalid @enderror"
                                required>
                                <option value="">-- Pilih Negara --</option>

                                @foreach($negara as $item)
                                <option
                                    value="{{ $item->idnegara }}"
                                    {{ old('idnegara') == $item->idnegara ? 'selected' : '' }}>
                                    {{ $item->namnegara }}
                                </option>
                                @endforeach

                            </select>

                            @error('idnegara')
                            <div class="pmi-error">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="pmi-form-group">
                            <label>Perusahaan</label>

                            <select
                                name="idperusahaan"
                                id="idperusahaan"
                                class="pmi-form-control @error('idperusahaan') is-invalid @enderror">
                                <option value="">-- Pilih Perusahaan (Opsional) --</option>

                                @foreach($perusahaan as $item)
                                <option
                                    value="{{ $item->idperusahaan }}"
                                    data-negara="{{ $item->idnegara }}"
                                    {{ old('idperusahaan') == $item->idperusahaan ? 'selected' : '' }}>
                                    {{ $item->namaperusahaan }}
                                </option>
                                @endforeach

                            </select>

                            <small>Pilih negara terlebih dahulu. Perusahaan akan disesuaikan dengan negara tersebut.</small>

                            @error('idperusahaan')
                            <div class="pmi-error">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                </div>

                <hr class="pmi-form-divider">

                {{-- ALAMAT --}}
                <div class="form-section-title">
                    <i class="bi bi-geo-alt"></i>
                    Informasi Alamat
                </div>

                <div class="row">

                    <div class="col-md-6">
                        <div class="pmi-form-group">
                            <label>Alamat Asal PMI</label>

                            <textarea
                                name="alamat"
                                class="pmi-form-control @error('alamat') is-invalid @enderror"
                                placeholder="Masukkan alamat asal PMI">{{ old('alamat') }}</textarea>

                            @error('alamat')
                            <div class="pmi-error">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="pmi-form-group">
                            <label>Alamat Tempat Kerja</label>

                            <textarea
                                name="alamatkerja"
                                class="pmi-form-control @error('alamatkerja') is-invalid @enderror"
                                placeholder="Masukkan alamat tempat kerja PMI di negara penempatan">{{ old('alamatkerja') }}</textarea>

                            @error('alamatkerja')
                            <div class="pmi-error">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                </div>

            </div>

            {{-- TOMBOL FORM --}}
            <div class="pmi-form-footer">

                <a href="{{ route('pengadu.pmi.index') }}" class="btn-batal">
                    <i class="bi bi-x-circle me-1"></i>
                    Batal
                </a>

                <button type="submit" class="btn-simpan">
                    <i class="bi bi-check-circle-fill"></i>
                    Simpan Data PMI
                </button>

            </div>

        </form>

    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {

        const negaraSelect = document.getElementById('idnegara');
        const perusahaanSelect = document.getElementById('idperusahaan');

        if (!negaraSelect || !perusahaanSelect) {
            return;
        }

        const semuaPerusahaan = Array.from(perusahaanSelect.options).slice(1);
        const perusahaanLama = "{{ old('idperusahaan') }}";

        function filterPerusahaan() {

            const idNegara = negaraSelect.value;
            const perusahaanSebelumnya = perusahaanSelect.value;

            perusahaanSelect.innerHTML = '';

            const pilihanAwal = document.createElement('option');
            pilihanAwal.value = '';
            pilihanAwal.textContent = idNegara ?
                '-- Pilih Perusahaan (Opsional) --' :
                '-- Pilih Negara Terlebih Dahulu --';

            perusahaanSelect.appendChild(pilihanAwal);

            semuaPerusahaan.forEach(function(option) {

                if (option.dataset.negara === idNegara) {

                    const pilihan = option.cloneNode(true);

                    perusahaanSelect.appendChild(pilihan);
                }

            });

            if (
                Array.from(perusahaanSelect.options).some(
                    option => option.value === perusahaanSebelumnya
                )
            ) {
                perusahaanSelect.value = perusahaanSebelumnya;
            } else if (
                Array.from(perusahaanSelect.options).some(
                    option => option.value === perusahaanLama
                )
            ) {
                perusahaanSelect.value = perusahaanLama;
            }

        }

        negaraSelect.addEventListener('change', function() {
            perusahaanSelect.value = '';
            filterPerusahaan();
        });

        filterPerusahaan();

    });
</script>

@endsection