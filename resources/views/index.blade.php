@extends('layouts.app')

@section('title', 'Halaman Mahasiswa')

@section('content')
    @include('Layouts.header')

<div class="container mt-4">

    {{-- Jika pengguna belum login --}}
    @guest
        <div class="alert alert-danger">
            Anda belum login. Silakan login untuk melihat dashboard.
        </div>
    @endguest


    {{-- Jika pengguna sudah login --}}
    @auth

        <h3 class="mb-4">
            Selamat Datang, 
            <strong>{{ Auth::user()->name }}</strong>

            {{-- ⭐ Jika IPK di atas 3.50 --}}
            @php
                $ipkTinggi = false;
                foreach ($mahasiswa as $mhs) {
                    if ($mhs['ipk'] > 3.50) {
                        $ipkTinggi = true;
                        break;
                    }
                }
            @endphp

            @if ($ipkTinggi)
                ⭐
            @endif
        </h3>

        <h4>Data Mahasiswa</h4>

        <table class="table table-bordered table-striped mt-3">
            <thead class="table-dark">
                <tr>
                    <th>NIM</th>
                    <th>Nama</th>
                    <th>Prodi</th>
                    <th>SKS</th>
                    <th>IPK</th>
                    <th>Status</th>
                    <th>Kategori</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($mahasiswa as $mhs)
                <tr>
                    <td>{{ $mhs['nim'] }}</td>
                    <td>{{ $mhs['nama'] }}</td>
                    <td>{{ $mhs['prodi'] }}</td>
                    <td>{{ $mhs['sks'] }}</td>
                    <td>{{ $mhs['ipk'] }}</td>

                    {{-- Status Lulus --}}
                    <td>
                        @if ($mhs['sks'] < 144)
                            Belum Lulus
                        @else
                            Lulus
                        @endif
                    </td>

                    {{-- Kategori Mahasiswa --}}
                    <td>
                        @if ($mhs['sks'] < 80)
                            Mahasiswa Baru
                        @elseif ($mhs['sks'] >= 80 && $mhs['sks'] < 140)
                            Mahasiswa Madya
                        @else
                            Mahasiswa Akhir
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

    @endauth

</div>

@include('Layouts.footer')

@endsection
