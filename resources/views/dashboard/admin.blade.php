@extends('layouts.app')

@section('content')
<div class="main-content">
    
    <!-- Header Page -->
    <div style="margin-bottom: 30px;">
        <h1 style="font-size: 28px; font-weight: 700; color: #1a5f35; margin-bottom: 5px;">
            <i class="fas fa-tachometer-alt"></i> Dashboard Admin
        </h1>
        <p style="color: #666; font-size: 14px;">
            Selamat datang, <strong>{{ Auth::user()->pegawai->nama ?? Auth::user()->name }}</strong> | 
            <i class="fas fa-calendar"></i> {{ date('d F Y') }}
        </p>
    </div>

    <!-- Statistics Cards -->
    <div class="stats-container">
        
        <!-- Total Pegawai -->
        <div class="stat-card">
            <i class="fas fa-users" style="font-size: 28px; color: #1a5f35;"></i>
            <div class="number">{{ $totalPegawai }}</div>
            <div class="label">Total Pegawai</div>
        </div>

        <!-- Cuti Pending -->
        <div class="stat-card pending">
            <i class="fas fa-clock" style="font-size: 28px; color: #ffa500;"></i>
            <div class="number">{{ $cutiPending }}</div>
            <div class="label">Cuti Pending</div>
        </div>

        <!-- Cuti Approved -->
        <div class="stat-card approved">
            <i class="fas fa-check-circle" style="font-size: 28px; color: #28a745;"></i>
            <div class="number">{{ $cutiApproved }}</div>
            <div class="label">Cuti Disetujui</div>
        </div>

        <!-- Cuti Rejected -->
        <div class="stat-card rejected">
            <i class="fas fa-times-circle" style="font-size: 28px; color: #dc3545;"></i>
            <div class="number">{{ $cutiRejected }}</div>
            <div class="label">Cuti Ditolak</div>
        </div>

    </div>

    <!-- Quick Actions -->
    <div class="card">
        <div class="card-header">
            <i class="fas fa-bolt"></i> Aksi Cepat
        </div>
        <div class="card-body">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 15px;">
                <a href="{{ route('admin.pegawai.index') }}" class="btn btn-primary">
                    <i class="fas fa-users"></i> Data Pegawai
                </a>
                <a href="{{ route('admin.jenis-cuti.index') }}" class="btn btn-primary">
                    <i class="fas fa-list"></i> Jenis Cuti
                </a>
                <a href="{{ route('admin.cuti.index') }}" class="btn btn-primary">
                    <i class="fas fa-file-alt"></i> Semua Pengajuan
                </a>
                <a href="{{ route('admin.laporan.index') }}" class="btn btn-primary">
                    <i class="fas fa-chart-bar"></i> Laporan
                </a>
            </div>
        </div>
    </div>

    <!-- Recent Applications -->
    <div class="card">
        <div class="card-header">
            <i class="fas fa-history"></i> Pengajuan Cuti Terbaru
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Pegawai</th>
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
                            <td>{{ $cuti->pegawai->nama ?? '-' }}</td>
                            <td>{{ $cuti->jenisCuti->nama ?? '-' }}</td>
                            <td>{{ \Carbon\Carbon::parse($cuti->tanggal_mulai)->format('d/m/Y') }}</td>
                            <td>{{ $cuti->lama_cuti }} hari</td>
                            <td>
                                @if($cuti->status == 'pending')
                                    <span class="status pending">Pending</span>
                                @elseif($cuti->status == 'approved')
                                    <span class="status approved">Disetujui</span>
                                @else
                                    <span class="status rejected">Ditolak</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.cuti.show', $cuti->id) }}" class="btn btn-sm btn-primary">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 30px; color: #999;">
                                <i class="fas fa-inbox"></i> Belum ada pengajuan cuti
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- System Info -->
    <div class="card">
        <div class="card-header">
            <i class="fas fa-info-circle"></i> Informasi Sistem
        </div>
        <div class="card-body">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
                <div>
                    <p style="margin: 0 0 5px 0; color: #666; font-size: 13px;">
                        <i class="fas fa-server"></i> Versi Sistem
                    </p>
                    <p style="margin: 0; font-weight: 600; color: #1a5f35;">v2.0 Laravel</p>
                </div>
                <div>
                    <p style="margin: 0 0 5px 0; color: #666; font-size: 13px;">
                        <i class="fas fa-database"></i> Total Pengajuan
                    </p>
                    <p style="margin: 0; font-weight: 600; color: #1a5f35;">{{ $totalPengajuan }} cuti</p>
                </div>
                <div>
                    <p style="margin: 0 0 5px 0; color: #666; font-size: 13px;">
                        <i class="fas fa-user-shield"></i> Login Terakhir
                    </p>
                    <p style="margin: 0; font-weight: 600; color: #1a5f35;">
                        {{ Auth::user()->last_login ? \Carbon\Carbon::parse(Auth::user()->last_login)->diffForHumans() : '-' }}
                    </p>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection