@extends('layouts.app')

@section('content')
<div class="main-content">
    
    <!-- Header Page -->
    <div style="margin-bottom: 30px;">
        <h1 style="font-size: 28px; font-weight: 700; color: #1a5f35; margin-bottom: 5px;">
            <i class="fas fa-user"></i> Dashboard Pegawai
        </h1>
        <p style="color: #666; font-size: 14px;">
            Selamat datang, <strong>{{ Auth::user()->pegawai->nama ?? Auth::user()->name }}</strong> | 
            <i class="fas fa-calendar"></i> {{ date('d F Y') }}
        </p>
    </div>

    <!-- Info Pegawai -->
    <div class="card">
        <div class="card-header">
            <i class="fas fa-id-card"></i> Data Pegawai
        </div>
        <div class="card-body">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
                <div>
                    <p style="margin: 0 0 5px 0; color: #666; font-size: 13px;">
                        <i class="fas fa-hashtag"></i> NIP
                    </p>
                    <p style="margin: 0; font-weight: 600; color: #1a5f35;">{{ Auth::user()->nip }}</p>
                </div>
                <div>
                    <p style="margin: 0 0 5px 0; color: #666; font-size: 13px;">
                        <i class="fas fa-user"></i> Nama
                    </p>
                    <p style="margin: 0; font-weight: 600; color: #1a5f35;">{{ Auth::user()->pegawai->nama ?? '-' }}</p>
                </div>
                <div>
                    <p style="margin: 0 0 5px 0; color: #666; font-size: 13px;">
                        <i class="fas fa-briefcase"></i> Jabatan
                    </p>
                    <p style="margin: 0; font-weight: 600; color: #1a5f35;">{{ Auth::user()->pegawai->jabatan ?? '-' }}</p>
                </div>
                <div>
                    <p style="margin: 0 0 5px 0; color: #666; font-size: 13px;">
                        <i class="fas fa-building"></i> Unit Kerja
                    </p>
                    <p style="margin: 0; font-weight: 600; color: #1a5f35;">{{ Auth::user()->pegawai->unit_kerja ?? '-' }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="stats-container">
        
        <!-- Cuti Tersedia -->
        <div class="stat-card">
            <i class="fas fa-calendar-check" style="font-size: 28px; color: #1a5f35;"></i>
            <div class="number">{{ $cutiTersedia }} hari</div>
            <div class="label">Cuti Tersedia</div>
        </div>

        <!-- Pengajuan Pending -->
        <div class="stat-card pending">
            <i class="fas fa-clock" style="font-size: 28px; color: #ffa500;"></i>
            <div class="number">{{ $pengajuanPending }}</div>
            <div class="label">Pending</div>
        </div>

        <!-- Pengajuan Disetujui -->
        <div class="stat-card approved">
            <i class="fas fa-check" style="font-size: 28px; color: #28a745;"></i>
            <div class="number">{{ $pengajuanDisetujui }}</div>
            <div class="label">Disetujui</div>
        </div>

        <!-- Pengajuan Ditolak -->
        <div class="stat-card rejected">
            <i class="fas fa-times" style="font-size: 28px; color: #dc3545;"></i>
            <div class="number">{{ $pengajuanDitolak }}</div>
            <div class="label">Ditolak</div>
        </div>

    </div>

    <!-- Quick Actions -->
    <div class="card">
        <div class="card-header">
            <i class="fas fa-plus-circle"></i> Aksi Cepat
        </div>
        <div class="card-body">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 15px;">
                <a href="{{ route('pegawai.cuti.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Ajukan Cuti
                </a>
                <a href="{{ route('pegawai.cuti.index') }}" class="btn btn-primary">
                    <i class="fas fa-list"></i> Riwayat Cuti
                </a>
                <a href="{{ route('pegawai.cuti.calendar') }}" class="btn btn-primary">
                    <i class="fas fa-calendar-alt"></i> Kalender Cuti
                </a>
            </div>
        </div>
    </div>

    <!-- Recent Applications -->
    <div class="card">
        <div class="card-header">
            <i class="fas fa-history"></i> Riwayat Pengajuan Terbaru
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Jenis Cuti</th>
                            <th>Tanggal</th>
                            <th>Lama</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentCuti as $index => $cuti)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $cuti->jenisCuti->nama ?? '-' }}</td>
                            <td>
                                {{ \Carbon\Carbon::parse($cuti->tanggal_mulai)->format('d/m/Y') }} - 
                                {{ \Carbon\Carbon::parse($cuti->tanggal_selesai)->format('d/m/Y') }}
                            </td>
                            <td>{{ $cuti->lama_cuti }} hari</td>
                            <td>
                                @if($cuti->status == 'pending')
                                    <span class="status pending">Menunggu</span>
                                @elseif($cuti->status == 'approved')
                                    <span class="status approved">Disetujui</span>
                                @else
                                    <span class="status rejected">Ditolak</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('pegawai.cuti.show', $cuti->id) }}" class="btn btn-sm btn-primary">
                                    <i class="fas fa-eye"></i> Detail
                                </a>
                                @if($cuti->status == 'approved')
                                    <a href="{{ route('pegawai.surat-cuti', $cuti->id) }}" 
                                       class="btn btn-sm btn-success"
                                       target="_blank">
                                        <i class="fas fa-print"></i> Surat
                                    </a>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 30px; color: #999;">
                                <i class="fas fa-inbox"></i> Belum ada pengajuan cuti
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Cuti Info -->
    <div class="card">
        <div class="card-header">
            <i class="fas fa-info-circle"></i> Informasi Cuti
        </div>
        <div class="card-body">
            <div style="background: #f8f9fa; padding: 20px; border-radius: 5px;">
                <h5 style="color: #1a5f35; margin-bottom: 10px;">
                    <i class="fas fa-exclamation-triangle"></i> Perhatian
                </h5>
                <ul style="margin: 0; padding-left: 20px; color: #555; line-height: 1.8;">
                    <li>Pengajuan cuti harus diajukan minimal <strong>3 hari</strong> sebelum tanggal cuti.</li>
                    <li>Lampiran dokumen (jika diperlukan) dapat diupload saat pengajuan.</li>
                    <li>Status pengajuan dapat dicek kembali di menu <strong>Riwayat Cuti</strong>.</li>
                    <li>Surat cuti yang sudah disetujui dapat diunduh dan dicetak langsung dari HP.</li>
                </ul>
            </div>
        </div>
    </div>

</div>
@endsection