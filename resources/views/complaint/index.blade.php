<x-app>
    <x-slot:title>{{ $title }}</x-slot:title>
    
    <div class="card shadow-lg p-3">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="card-title mb-0">Daftar Keluhan Pelanggan</h5>
            <a href="{{ route('complaint.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Buat Laporan Baru</a>
        </div>
        <div class="table-responsive">
            <table class="table table-bordered table-striped w-100" id="data-table">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Tanggal</th>
                        <th scope="col">No. Resi</th>
                        @if(in_array(Auth::user()->role, ['Superadmin', 'Admin']))
                            <th scope="col">Pelapor</th>
                        @endif
                        <th scope="col">Subjek Keluhan</th>
                        <th scope="col">Status</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($complaints as $complaint)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $complaint->created_at->format('d M Y H:i') }}</td>
                            <td><span class="badge bg-secondary fs-6">{{ $complaint->shipment->tracking_number }}</span></td>
                            @if(in_array(Auth::user()->role, ['Superadmin', 'Admin']))
                                <td>{{ $complaint->user->name }}</td>
                            @endif
                            <td>
                                <strong>{{ $complaint->subject }}</strong>
                                <div class="small text-muted text-truncate" style="max-width: 250px;">
                                    {{ Str::limit($complaint->description, 50) }}
                                </div>
                            </td>
                            <td>
                                @if($complaint->status == 'Open')
                                    <span class="badge bg-danger"><i class="bi bi-envelope"></i> Open</span>
                                @elseif($complaint->status == 'Investigating')
                                    <span class="badge bg-warning text-dark"><i class="bi bi-search"></i> Investigating</span>
                                @else
                                    <span class="badge bg-success"><i class="bi bi-check-circle"></i> Closed</span>
                                @endif
                            </td>
                            <td>
                                @if(in_array(Auth::user()->role, ['Superadmin', 'Admin']))
                                    <a href="{{ route('complaint.edit', $complaint) }}" class="btn btn-sm btn-info text-white">
                                        <i class="bi bi-pencil-square"></i> Proses / Update
                                    </a>
                                @else
                                    <button class="btn btn-sm btn-light border" disabled>Lihat Detail (Mendatang)</button>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app>
