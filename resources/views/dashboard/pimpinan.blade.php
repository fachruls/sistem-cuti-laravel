@extends('layouts.app')

@section('content')
<div class="main-content">
    
    <!-- Header Page -->
    <div style="margin-bottom: 30px;">
        <h1 style="font-size: 28px; font-weight: 700; color: #1a5f35; margin-bottom: 5px;">
            <i class="fas fa-user-tie"></i> Dashboard Pimpinan
        </h1>
        <p style="color: #666; font-size: 14px;">
            Selamat datang, <strong>{{ Auth::user()->pegawai->nama ?? Auth::user()->name }}</strong> | 
            <i class="fas fa-calendar"></i> {{ date('d F Y') }}
        </p>
    </div>

    <!-- Statistics Cards -->
    <div class="stats-container">
        
        <!-- Menunggu Approval -->
        <div class="stat-card pending">
            <i class="fas fa-bell" style="font-size: 28px; color: #ffa500;"></i>
            <div class="number">{{ $pendingApproval }}</div>
            <div class="label">Menunggu Approval</div>
        </div>

        <!-- Disetujui Bulan Ini -->
        <div class="stat-card approved">
            <i class="fas fa-check-double" style="font-size: 28px; color: #28a745;"></i>
            <div class="number">{{ $approvedBulanIni }}</div>
            <div class="label">Disetujui Bulan Ini</div>
        </div>

        <!-- Ditolak Bulan Ini -->
        <div class="stat-card rejected">
            <i class="fas fa-times" style="font-size: 28px; color: #dc3545;"></i>
            <div class="number">{{ $rejectedBulanIni }}</div>
            <div class="label">Ditolak Bulan Ini</div>
        </div>

        <!-- Total Pegawai -->
        <div class="stat-card">
            <i class="fas fa-users" style="font-size: 28px; color: #1a5f35;"></i>
            <div class="number">{{ $totalPegawai }}</div>
            <div class="label">Jumlah Pegawai</div>
        </div>

    </div>

    <!-- Quick Actions -->
    <div class="card">
        <div class="card-header">
            <i class="fas fa-tasks"></i> Tugas Saya
        </div>
        <div class="card-body">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 15px;">
                <a href="{{ route('pimpinan.cuti.pending') }}" class="btn btn-primary">
                    <i class="fas fa-clock"></i> Cuti Pending
                </a>
                <a href="{{ route('pimpinan.cuti.history') }}" class="btn btn-primary">
                    <i class="fas fa-history"></i> Riwayat Approval
                </a>
                <a href="{{ route('pimpinan.laporan.index') }}" class="btn btn-primary">
                    <i class="fas fa-file-pdf"></i> Cetak Laporan
                </a>
            </div>
        </div>
    </div>

    <!-- Pending Approvals -->
    <div class="card">
        <div class="card-header">
            <i class="fas fa-hourglass-half"></i> Pengajuan Menunggu Persetujuan
        </div>
        <div class="card-body">
            @if($pendingCuti->count() > 0)
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Pegawai</th>
                                <th>Jabatan</th>
                                <th>Jenis Cuti</th>
                                <th>Tanggal</th>
                                <th>Lama</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pendingCuti as $index => $cuti)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $cuti->pegawai->nama ?? '-' }}</td>
                                <td>{{ $cuti->pegawai->jabatan ?? '-' }}</td>
                                <td>{{ $cuti->jenisCuti->nama ?? '-' }}</td>
                                <td>
                                    {{ \Carbon\Carbon::parse($cuti->tanggal_mulai)->format('d/m/Y') }} - 
                                    {{ \Carbon\Carbon::parse($cuti->tanggal_selesai)->format('d/m/Y') }}
                                </td>
                                <td>{{ $cuti->lama_cuti }} hari</td>
                                <td>
                                    <a href="{{ route('pimpinan.cuti.approve', $cuti->id) }}" 
                                       class="btn btn-sm btn-success"
                                       onclick="return confirm('Setujui pengajuan cuti ini?')">
                                        <i class="fas fa-check"></i> Setuju
                                    </a>
                                    <a href="{{ route('pimpinan.cuti.reject', $cuti->id) }}" 
                                       class="btn btn-sm btn-danger"
                                       onclick="return confirm('Tolak pengajuan cuti ini?')">
                                        <i class="fas fa-times"></i> Tolak
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div style="text-align: center; padding: 40px; color: #666;">
                    <i class="fas fa-check-circle" style="font-size: 48px; color: #28a745; margin-bottom: 15px;"></i>
                    <h4 style="color: #28a745; margin-bottom: 10px;">Tidak Ada Pengajuan Pending</h4>
                    <p>Semua pengajuan cuti sudah diproses.</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Recent Approved -->
    <div class="card">
        <div class="card-header">
            <i class="fas fa-check-circle"></i> Cuti yang Baru Disetujui
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Pegawai</th>
                            <th>Tanggal Approval</th>
                            <th>Cetak Surat</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentApproved as $index => $cuti)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $cuti->pegawai->nama ?? '-' }}</td>
                            <td>{{ \Carbon\Carbon::parse($cuti->updated_at)->format('d/m/Y H:i') }}</td>
                            <td>
                                <a href="{{ route('pimpinan.surat-cuti', $cuti->id) }}" 
                                   class="btn btn-sm btn-primary"
                                   target="_blank">
                                    <i class="fas fa-print"></i> Cetak
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" style="text-align: center; padding: 30px; color: #999;">
                                Belum ada cuti yang disetujui
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection